<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\RegistrationToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistrationTokenController extends Controller
{
    public function index(): View
    {
        $activeToken = RegistrationToken::ensureInitialToken(Auth::user());
        $plainToken = $activeToken->decryptPlainToken();
        $history = RegistrationToken::with('creator')
            ->latest('id')
            ->take(10)
            ->get();

        return view('trainer.registration-token.index', compact(
            'activeToken',
            'plainToken',
            'history'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'custom_token' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'label' => ['nullable', 'string', 'max:100'],
        ], [
            'custom_token.required' => 'Token kustom wajib diisi.',
            'custom_token.min' => 'Token minimal terdiri dari 6 karakter.',
            'custom_token.max' => 'Token maksimal 40 karakter.',
            'custom_token.regex' => 'Token hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
        ]);

        RegistrationToken::issue(
            $validated['custom_token'],
            Auth::user(),
            filled($validated['label'] ?? null) ? trim($validated['label']) : 'Token Kustom Trainer'
        );

        return redirect()->route('trainer.registration-token.index')
            ->with('success', 'Token pendaftaran berhasil diperbarui dan dienkripsi. Token lama otomatis tidak berlaku.');
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
        ]);

        RegistrationToken::issue(
            RegistrationToken::generateSecureCode(),
            Auth::user(),
            filled($validated['label'] ?? null) ? trim($validated['label']) : 'Token Acak Aman'
        );

        return redirect()->route('trainer.registration-token.index')
            ->with('success', 'Token pendaftaran acak baru berhasil dibuat dan dienkripsi. Token lama otomatis dinonaktifkan.');
    }
}
