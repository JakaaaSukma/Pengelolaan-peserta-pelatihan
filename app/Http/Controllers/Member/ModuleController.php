<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\TrainingModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $categories = TrainingModule::select('kategori')->distinct()->pluck('kategori');

        return view('member.modules.index', compact('modules', 'categories'));
    }

    public function preview($id)
    {
        $module = TrainingModule::findOrFail($id);

        return $module->streamFile(false);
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

