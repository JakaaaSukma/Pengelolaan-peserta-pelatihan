<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingModule;
use App\Services\SafeFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingModule::with(['trainer', 'training'])->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('judul', 'like', "%{$s}%")
                  ->orWhere('deskripsi', 'like', "%{$s}%")
                  ->orWhere('kategori', 'like', "%{$s}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tipe') && $request->tipe !== 'all') {
            if ($request->tipe === 'pdf') {
                $query->where('file_type', 'pdf');
            } elseif ($request->tipe === 'ppt') {
                $query->whereIn('file_type', ['ppt', 'pptx']);
            }
        }

        $modules = $query->paginate(9)->withQueryString();
        $trainings = Training::latest('tanggal')->get();
        $categories = TrainingModule::select('kategori')->distinct()->pluck('kategori');

        return view('trainer.modules.index', compact('modules', 'trainings', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'kategori' => 'required|string|max:100',
            'training_id' => 'nullable|exists:trainings,id',
            'modul_file' => 'required|file|mimes:pdf,ppt,pptx|max:25600',
        ], [
            'judul.required' => 'Judul modul pelatihan wajib diisi.',
            'kategori.required' => 'Kategori materi wajib dipilih.',
            'modul_file.required' => 'Berkas modul pelatihan (PDF/PPT/PPTX) wajib diunggah.',
            'modul_file.mimes' => 'Format berkas harus berupa Dokumen PDF (.pdf) atau Presentasi PowerPoint (.ppt, .pptx).',
            'modul_file.max' => 'Ukuran berkas maksimal 25 MB.',
        ]);

        $file = $request->file('modul_file');
        $guessedExt = strtolower((string) $file->guessExtension());
        if (! in_array($guessedExt, ['pdf', 'ppt', 'pptx'], true)) {
            $fallbackExt = strtolower((string) $file->getClientOriginalExtension());
            $guessedExt = in_array($fallbackExt, ['pdf', 'ppt', 'pptx'], true) ? $fallbackExt : 'pdf';
        }

        $safeDisplayName = SafeFileService::sanitizeFilename($file->getClientOriginalName(), 'modul.' . $guessedExt);
        if (! str_ends_with(strtolower($safeDisplayName), '.' . $guessedExt)) {
            $safeDisplayName .= '.' . $guessedExt;
        }

        $fileSize = $file->getSize();
        $savedFileName = Str::slug($request->judul) . '-' . Str::random(10) . '.' . $guessedExt;
        $path = $file->storeAs('training_modules', $savedFileName, 'local');

        TrainingModule::create([
            'trainer_id' => $request->user()->id,
            'training_id' => $request->training_id ?: null,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'file_path' => $path,
            'file_name' => $safeDisplayName,
            'file_type' => $guessedExt,
            'file_size' => $fileSize,
            'downloads_count' => 0,
        ]);

        return redirect()->route('trainer.modules.index')->with('success', 'Modul pelatihan berhasil diunggah.');
    }

    public function preview($id)
    {
        $module = TrainingModule::findOrFail($id);

        return $module->streamFile(false);
    }

    public function destroy($id)
    {
        $module = TrainingModule::findOrFail($id);

        if ($module->file_path) {
            Storage::disk('local')->delete($module->file_path);
            Storage::disk('public')->delete($module->file_path);
        }

        $module->delete();

        return redirect()->route('trainer.modules.index')->with('success', 'Modul pelatihan berhasil dihapus.');
    }

    public function download($id)
    {
        $module = TrainingModule::findOrFail($id);

        if (! $module->hasStoredFile()) {
            return back()->with('error', 'Berkas modul tidak ditemukan di penyimpanan server.');
        }

        $module->increment('downloads_count');

        return $module->streamFile(true);
    }
}

