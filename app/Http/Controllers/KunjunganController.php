<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                  ->orWhereHas('siswa', function ($sq) use ($search) {
                    $sq->where('nama', 'like', "%{$search}%")
                         ->orWhere('kelas', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan',$request->tanggal);
        }

        $kunjungan = $query->latest('tanggal_kunjungan')->paginate(10)->withQueryString();

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'obat_id'           => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required|string',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($validated['obat_id']);

        if ($obat->jumlah_stok < $validated['jumlah_obat']) {
            return back()
                ->withErrors(['jumlah_obat' => "Stok {$obat->nama_obat} tidak mencukupi (tersisa {$obat->jumlah_stok} {$obat->satuan})."])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $obat) {
            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dicatat dan stok obat otomatis berkurang.');
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'obat_id'           => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required|string',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $obatBaru = Obat::findOrFail($validated['obat_id']);
        $stokTersedia = ($obatBaru->id === $kunjungan->obat_id)
            ? $obatBaru->jumlah_stok + $kunjungan->jumlah_obat
            : $obatBaru->jumlah_stok;

        if ($stokTersedia < $validated['jumlah_obat']) {
            return back()
                ->withErrors(['jumlah_obat' => "Stok {$obatBaru->nama_obat} tidak mencukupi (maksimal {$stokTersedia} {$obatBaru->satuan})."])
                ->withInput();
        }

        DB::transaction(function () use ($kunjungan, $validated, $obatBaru) {
            if ($obatLama = Obat::find($kunjungan->obat_id)) {
                $obatLama->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }

            $obatBaru->decrement('jumlah_stok', $validated['jumlah_obat']);
            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui dan stok obat disesuaikan.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            if ($kunjungan->obat) {
                $kunjungan->obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan dihapus dan stok obat dikembalikan.');
    }

}
