<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    // Menampilkan daftar semua surat
    public function index()
    {
        $surats = Surat::latest()->get();
        return view('surat.index', compact('surats'));
    }

    // Menampilkan form untuk upload surat baru
    public function create()
    {
        return view('surat.create');
    }

    // Menyimpan data surat dan file PDF yang di-upload
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nomor_surat' => 'required|string|unique:surats',
            'judul' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string',
            'kategori' => 'required|in:Masuk,Keluar',
            'file_pdf' => 'required|file|mimes:pdf|max:2048' // max 2MB
        ]);

        // 2. Simpan File PDF
        if ($request->hasFile('file_pdf')) {
            // Simpan file di dalam folder 'storage/app/public/pdf_surat'
            // Nama file akan di-generate secara acak untuk menghindari duplikasi
            $path = $request->file('file_pdf')->store('public/pdf_surat');
        }

        // 3. Simpan Data ke Database
        Surat::create([
            'nomor_surat' => $request->nomor_surat,
            'judul' => $request->judul,
            'tanggal_surat' => $request->tanggal_surat,
            'pengirim' => $request->pengirim,
            'kategori' => $request->kategori,
            'file_path' => $path // Simpan path file yang sudah di-store
        ]);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diarsipkan!');
    }

    // Menampilkan detail surat dan preview PDF
    public function show(Surat $surat)
    {
        // Dapatkan URL yang bisa diakses publik dari file_path
        $url = Storage::url($surat->file_path);
        return view('surat.show', compact('surat', 'url'));
    }
}