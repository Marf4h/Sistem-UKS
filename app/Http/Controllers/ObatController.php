<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $obat = $this->obatQuery($request)->latest()->paginate(10)->withQueryString();

        $daftarKategori = Obat::select('kategori')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('obat.index', compact('obat', 'daftarKategori'));
    }

    public function exportExcel(Request $request)
    {
        $rows = $this->obatQuery($request)->latest()->get()
            ->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kategori,
                $obat->jumlah_stok,
                $obat->satuan,
                $obat->tanggal_kadaluarsa?->format('Y-m-d'),
            ])->all();

        return Excel::download(new ArrayExport(
            ['Nama Obat', 'Kategori', 'Stok', 'Satuan', 'Tanggal Kedaluwarsa'],
            $rows,
        ), 'data-obat.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $obat = $this->obatQuery($request)->latest()->get();

        return Pdf::loadView('exports.obat', compact('obat'))
            ->setPaper('a4', 'landscape')
            ->download('data-obat.pdf');
    }

    private function obatQuery(Request $request)
    {
        $query = Obat::query();

        if ($request->filled('search')) {
            $query->where('nama_obat', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        return $query;
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('obat', 'public');
        }

        Obat::create($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        if ($request->hasFile('gambar')) {
            if ($obat->gambar) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('obat', 'public');
        }

        $obat->update($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return redirect()->route('obat.index')
                ->with('error', 'Obat tidak bisa dihapus karena masih digunakan dalam data kunjungan UKS.');
        }

        if ($obat->gambar) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}
