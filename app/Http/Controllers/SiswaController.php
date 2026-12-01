<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $this->siswaQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('siswa'));
    }

    public function exportExcel(Request $request)
    {
        $rows = $this->siswaQuery($request)->latest()->get()
            ->map(fn (Siswa $siswa) => [
                $siswa->nama,
                $siswa->kelas,
                $siswa->jurusan,
                $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                $siswa->no_hp,
            ])->all();

        return Excel::download(new ArrayExport(
            ['Nama', 'Kelas', 'Jurusan', 'Jenis Kelamin', 'Nomor HP'],
            $rows,
        ), 'data-siswa.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $siswa = $this->siswaQuery($request)->latest()->get();

        return Pdf::loadView('exports.siswa', compact('siswa'))
            ->setPaper('a4', 'landscape')
            ->download('data-siswa.pdf');
    }

    private function siswaQuery(Request $request)
    {
        return Siswa::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('kelas', 'like', "%{$search}%")
                        ->orWhere('jurusan', 'like', "%{$search}%");
                });
            });
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:15',
            'jurusan' => 'required|string|max:25',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required|string|max:15',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:15',
            'jurusan' => 'required|string|max:25',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required|string|max:15',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->kunjungan()->exists()) {
            return redirect()->route('siswa.index')
                ->with('error', 'Siswa tidak bisa dihapus karena masih tercatat dalam kunjungan UKS.');
        }

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
