<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();

        return view('admin.lapangan.index', compact('lapangans'));
    }

    // Menampilkan detail lapangan
    public function show($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view('admin.lapangan.show', compact('lapangan'));
    }

    public function create()
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|max:255',
            'jenis' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
        ]);

        $data = $request->except('gambar');

        $gambar = $request->file('gambar');
        $namaGambar = time() . '_' . $gambar->getClientOriginalName();

        $gambar->move(public_path('lapangan'), $namaGambar);

        $data['gambar'] = $namaGambar;

        Lapangan::create($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|max:255',
            'jenis' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {

            if ($lapangan->gambar && File::exists(public_path('lapangan/' . $lapangan->gambar))) {
                File::delete(public_path('lapangan/' . $lapangan->gambar));
            }

            $gambar = $request->file('gambar');
            $namaGambar = time() . '_' . $gambar->getClientOriginalName();

            $gambar->move(public_path('lapangan'), $namaGambar);

            $data['gambar'] = $namaGambar;
        }

        $lapangan->update($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        if ($lapangan->gambar && File::exists(public_path('lapangan/' . $lapangan->gambar))) {
            File::delete(public_path('lapangan/' . $lapangan->gambar));
        }

        $lapangan->delete();

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $lapangans = Lapangan::latest()->get();

        $pdf = Pdf::loadView('admin.lapangan.pdf', compact('lapangans'));

        return $pdf->download('laporan-data-lapangan.pdf');
    }
}
