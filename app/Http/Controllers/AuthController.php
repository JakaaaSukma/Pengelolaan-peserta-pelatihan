<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Models\RegistrationToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const TOKEN_SESSION_KEY = 'registration_token_gate';
    private const TOKEN_TTL_SECONDS = 2700; // 45 menit
    private const PENDING_GOOGLE_SESSION_KEY = 'pending_google_registration';
    private const PENDING_GOOGLE_TTL_SECONDS = 1200; // 20 menit

    private function googleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    /**
     * Validate that the session-held registration token still matches the current active DB token.
     */
    private function resolveVerifiedRegistrationToken(Request $request): ?RegistrationToken
    {
        $gate = $request->session()->get(self::TOKEN_SESSION_KEY);
        if (! is_array($gate)) {
            return null;
        }

        $verifiedAt = (int) ($gate['verified_at'] ?? 0);
        if ($verifiedAt <= 0 || (now()->timestamp - $verifiedAt) > self::TOKEN_TTL_SECONDS) {
            $request->session()->forget(self::TOKEN_SESSION_KEY);

            return null;
        }

        $active = RegistrationToken::active();
        if (! $active) {
            $request->session()->forget(self::TOKEN_SESSION_KEY);

            return null;
        }

        if ($active->id !== (int) ($gate['id'] ?? 0) || ! hash_equals($active->token_hash, (string) ($gate['hash'] ?? ''))) {
            $request->session()->forget(self::TOKEN_SESSION_KEY);

            return null;
        }

        return $active;
    }

    private function storeVerifiedTokenInSession(Request $request, RegistrationToken $token): void
    {
        $request->session()->put(self::TOKEN_SESSION_KEY, [
            'id' => $token->id,
            'hash' => $token->token_hash,
            'verified_at' => now()->timestamp,
        ]);
    }

    private function resolvePendingGoogleRegistration(Request $request): ?array
    {
        $pending = $request->session()->get(self::PENDING_GOOGLE_SESSION_KEY);
        if (! is_array($pending) || empty($pending['email'])) {
            return null;
        }

        $expiresAt = (int) ($pending['expires_at'] ?? 0);
        if ($expiresAt <= now()->timestamp) {
            $request->session()->forget(self::PENDING_GOOGLE_SESSION_KEY);

            return null;
        }

        return $pending;
    }

    private function createMemberFromGoogle(array $googleProfile, RegistrationToken $token): User
    {
        $email = strtolower(trim((string) $googleProfile['email']));
        $googleId = (string) ($googleProfile['sub'] ?? '');
        $name = mb_strtoupper(trim((string) ($googleProfile['name'] ?? explode('@', $email)[0])));
        $picture = $googleProfile['picture'] ?? null;

        return DB::transaction(function () use ($email, $googleId, $name, $picture, $token) {
            $createdUser = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId ?: null,
                'google_avatar' => $picture,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(40)),
                'role' => 'member',
                'registration_token_id' => $token->id,
            ]);

            MemberProfile::create([
                'user_id' => $createdUser->id,
                'email_aktif' => $createdUser->email,
                'tahap_saat_ini' => 'pendaftaran',
                'is_profile_complete' => false,
            ]);

            $token->increment('usage_count');

            return $createdUser;
        });
    }

    private function redirectAuthenticatedUser(User $user, ?string $welcomeMessage = null): RedirectResponse
    {
        if ($user->isTrainer()) {
            $redirect = redirect()->intended(route('trainer.dashboard'));
            return $welcomeMessage ? $redirect->with('success', $welcomeMessage) : $redirect;
        }

        $profile = $user->profile;
        if (! $profile || ! $profile->is_profile_complete) {
            return redirect()->route('member.onboarding')
                ->with('info', 'Selamat datang! Silakan lengkapi formulir data Calon Peserta Magang terlebih dahulu.');
        }

        $redirect = redirect()->intended(route('member.dashboard'));
        return $welcomeMessage ? $redirect->with('success', $welcomeMessage) : $redirect;
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        return view('auth.login', [
            'googleConfigured' => $this->googleConfigured(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginKey = 'login:' . strtolower(trim($credentials['email'])) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($loginKey, 5)) {
            $seconds = RateLimiter::availableIn($loginKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($loginKey);
            $request->session()->regenerate();
            $user = Auth::user();

            return $this->redirectAuthenticatedUser($user, 'Selamat datang kembali, ' . $user->name . '!');
        }

        RateLimiter::hit($loginKey, 60);

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $verifiedToken = $this->resolveVerifiedRegistrationToken($request);
        $pendingGoogle = $this->resolvePendingGoogleRegistration($request);

        return view('auth.register', [
            'googleConfigured' => $this->googleConfigured(),
            'tokenVerified' => $verifiedToken !== null && $pendingGoogle === null,
            'verifiedTokenLabel' => $verifiedToken?->label,
            'verifiedTokenHint' => $verifiedToken?->token_hint,
            'hasActiveToken' => RegistrationToken::active() !== null,
            'pendingGoogle' => $pendingGoogle,
        ]);
    }

    public function verifyRegistrationToken(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $rateKey = 'reg-token-verify:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);

            return back()->withErrors([
                'registration_token' => "Terlalu banyak percobaan token yang salah. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $validated = $request->validate([
            'registration_token' => ['required', 'string', 'min:4', 'max:64'],
        ], [
            'registration_token.required' => 'Token pendaftaran dari Trainer wajib dimasukkan.',
            'registration_token.min' => 'Format token terlalu pendek.',
            'registration_token.max' => 'Format token melebihi batas karakter.',
        ]);

        $token = RegistrationToken::verify($validated['registration_token']);
        if (! $token) {
            RateLimiter::hit($rateKey, 60);

            return back()->withErrors([
                'registration_token' => 'Token pendaftaran tidak valid atau sudah diganti oleh Trainer. Silakan minta token terbaru.',
            ]);
        }

        RateLimiter::clear($rateKey);

        $pendingGoogle = $this->resolvePendingGoogleRegistration($request);
        if ($pendingGoogle) {
            $email = strtolower(trim((string) $pendingGoogle['email']));
            $googleId = (string) ($pendingGoogle['sub'] ?? '');

            $user = User::where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if (! $user) {
                $user = $this->createMemberFromGoogle($pendingGoogle, $token);
            }

            $request->session()->forget([self::PENDING_GOOGLE_SESSION_KEY, self::TOKEN_SESSION_KEY]);
            Auth::login($user, false);
            $request->session()->regenerate();

            return $this->redirectAuthenticatedUser(
                $user,
                'Token terverifikasi! Akun Google (' . $user->email . ') berhasil dibuat. Silakan lengkapi identitas Anda.'
            );
        }

        $this->storeVerifiedTokenInSession($request, $token);

        return redirect()->route('register')
            ->with('success', 'Token pendaftaran terverifikasi! Silakan buat akun menggunakan Gmail atau formulir akun biasa.');
    }

    public function cancelPendingGoogle(Request $request): RedirectResponse
    {
        $request->session()->forget(self::PENDING_GOOGLE_SESSION_KEY);

        return redirect()->route('login')
            ->with('info', 'Pendaftaran menggunakan akun Google dibatalkan.');
    }

    public function resetRegistrationToken(Request $request): RedirectResponse
    {
        $request->session()->forget(self::TOKEN_SESSION_KEY);

        return redirect()->route('register')
            ->with('info', 'Sesi token direset. Masukkan token pendaftaran dari Trainer untuk melanjutkan.');
    }

    public function register(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $verifiedToken = $this->resolveVerifiedRegistrationToken($request);

        if (! $verifiedToken && $request->filled('registration_token')) {
            $rateKey = 'reg-token-verify:' . $request->ip();
            if (RateLimiter::tooManyAttempts($rateKey, 5)) {
                $seconds = RateLimiter::availableIn($rateKey);

                return redirect()->route('register')->withErrors([
                    'registration_token' => "Terlalu banyak percobaan token yang salah. Silakan coba lagi dalam {$seconds} detik.",
                ]);
            }

            $verifiedToken = RegistrationToken::verify($request->input('registration_token'));
            if (! $verifiedToken) {
                RateLimiter::hit($rateKey, 60);
            } else {
                RateLimiter::clear($rateKey);
            }
        }

        if (! $verifiedToken) {
            return redirect()->route('register')->withErrors([
                'registration_token' => 'Token pendaftaran dari Trainer wajib diverifikasi terlebih dahulu atau sudah tidak berlaku.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'code_reff' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9\-_\/ ]+$/'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk melalui halaman login.',
            'code_reff.required' => 'Code reff wajib diisi (silahkan minta code reff ke admin).',
            'code_reff.max' => 'Code reff maksimal 60 karakter.',
            'code_reff.regex' => 'Format code reff hanya boleh berisi huruf, angka, spasi, -, _, atau /.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated, $verifiedToken) {
            $createdUser = User::create([
                'name' => mb_strtoupper(trim($validated['name'])),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'member',
                'registration_token_id' => $verifiedToken->id,
            ]);

            MemberProfile::create([
                'user_id' => $createdUser->id,
                'code_reff' => mb_strtoupper(trim($validated['code_reff'])),
                'email_aktif' => $createdUser->email,
                'tahap_saat_ini' => 'pendaftaran',
                'is_profile_complete' => false,
            ]);

            $verifiedToken->increment('usage_count');

            return $createdUser;
        });

        $request->session()->forget(self::TOKEN_SESSION_KEY);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('member.onboarding')
            ->with('success', 'Akun peserta berhasil dibuat! Silakan lengkapi formulir Calon Peserta Magang.');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $isRegisterIntent = $request->query('mode') === 'register';

        if ($isRegisterIntent && ! $this->resolveVerifiedRegistrationToken($request)) {
            return redirect()->route('register')
                ->withErrors(['registration_token' => 'Masukkan dan verifikasi Token Pendaftaran dari Trainer terlebih dahulu sebelum mendaftar dengan akun Gmail.']);
        }

        if (! $this->googleConfigured()) {
            $route = $isRegisterIntent ? 'register' : 'login';

            return redirect()->route($route, ['via' => 'gmail'])
                ->with('info', 'Login otomatis Google OAuth membutuhkan GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET di .env. Gunakan formulir di bawah memakai alamat Gmail Anda.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->put('google_oauth_mode', $isRegisterIntent ? 'register' : 'login');

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->googleConfigured()) {
            return redirect()->route('register')
                ->with('error', 'Konfigurasi Google OAuth belum aktif.');
        }

        $expectedState = $request->session()->pull('google_oauth_state');
        $oauthMode = $request->session()->pull('google_oauth_mode', 'login');
        $incomingState = (string) $request->query('state');

        if (! $expectedState || ! hash_equals($expectedState, $incomingState)) {
            return redirect()->route($oauthMode === 'register' ? 'register' : 'login')
                ->with('error', 'Sesi autentikasi Google tidak valid. Silakan coba lagi.');
        }

        if ($request->filled('error') || ! $request->filled('code')) {
            return redirect()->route($oauthMode === 'register' ? 'register' : 'login')
                ->with('info', 'Autentikasi menggunakan akun Google dibatalkan.');
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
            'code' => $request->query('code'),
        ]);

        if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
            return redirect()->route('register')
                ->with('error', 'Gagal memverifikasi otorisasi dengan Google. Silakan coba kembali.');
        }

        $profileResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://openidconnect.googleapis.com/v1/userinfo');

        if (! $profileResponse->successful() || ! $profileResponse->json('email')) {
            return redirect()->route('register')
                ->with('error', 'Tidak dapat mengambil alamat email dari akun Google Anda.');
        }

        if (! filter_var($profileResponse->json('email_verified'), FILTER_VALIDATE_BOOLEAN)) {
            return redirect()->route($oauthMode === 'register' ? 'register' : 'login')
                ->with('error', 'Alamat email pada akun Google Anda belum terverifikasi. Silakan verifikasi email di Google terlebih dahulu.');
        }

        $googleUser = $profileResponse->json();
        $email = strtolower(trim((string) $googleUser['email']));
        $googleId = (string) ($googleUser['sub'] ?? '');

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $verifiedToken = $this->resolveVerifiedRegistrationToken($request);
            if (! $verifiedToken) {
                $request->session()->put(self::PENDING_GOOGLE_SESSION_KEY, [
                    'sub' => $googleId,
                    'email' => $email,
                    'name' => mb_strtoupper(trim((string) ($googleUser['name'] ?? explode('@', $email)[0]))),
                    'picture' => $googleUser['picture'] ?? null,
                    'expires_at' => now()->timestamp + self::PENDING_GOOGLE_TTL_SECONDS,
                ]);

                return redirect()->route('register')
                    ->with('info', 'Akun Google (' . $email . ') belum terdaftar. Silakan masukkan Token Pendaftaran dari Trainer terlebih dahulu untuk melanjutkan.');
            }

            $user = $this->createMemberFromGoogle([
                'sub' => $googleId,
                'email' => $email,
                'name' => $googleUser['name'] ?? explode('@', $email)[0],
                'picture' => $googleUser['picture'] ?? null,
            ], $verifiedToken);

            $request->session()->forget([self::TOKEN_SESSION_KEY, self::PENDING_GOOGLE_SESSION_KEY]);
        } else {
            if ($user->isTrainer() && blank($user->google_id)) {
                return redirect()->route('login')
                    ->with('error', 'Akun instruktur harus masuk menggunakan email dan kata sandi resmi.');
            }

            $user->forceFill([
                'google_id' => $user->google_id ?: ($googleId ?: null),
                'google_avatar' => $googleUser['picture'] ?? $user->google_avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            if ($user->isMember()) {
                MemberProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'email_aktif' => $user->email,
                        'tahap_saat_ini' => 'pendaftaran',
                        'is_profile_complete' => false,
                    ]
                );
            }
        }

        Auth::login($user, false);
        $request->session()->regenerate();

        return $this->redirectAuthenticatedUser($user, 'Berhasil masuk dengan akun Google (' . $user->email . ').');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
