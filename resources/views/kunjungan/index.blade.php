<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-lg border border-[#2EC4B6] bg-[#2EC4B6]/15 p-4 text-sm font-medium text-[#011627]">{{ session('success') }}</div>
            @endif

            <div class="rounded-xl border border-gray-200 bg-[#FDFFFC] p-6 shadow-sm">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-[#011627]">Data Kunjungan UKS</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('kunjungan.index') }}" class="flex flex-wrap gap-2">
                            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa / keluhan"
                                class="w-48 rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            <button type="submit" class="rounded-lg bg-[#011627] px-4 py-2 text-sm font-medium text-[#FDFFFC]">Cari</button>
                        </form>
                        <a href="{{ route('kunjungan.export.excel', request()->query()) }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Export Excel</a>
                        <a href="{{ route('kunjungan.export.pdf', request()->query()) }}" class="rounded-lg bg-[#E71D36] px-3 py-2 text-sm font-semibold text-white hover:brightness-95">Export PDF</a>
                        <a href="{{ route('kunjungan.create') }}" class="rounded-lg bg-[#2EC4B6] px-4 py-2 text-sm font-semibold text-[#011627] hover:brightness-95">+ Catat Kunjungan</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-[#011627]">
                        <thead class="bg-[#011627] text-xs uppercase text-[#FDFFFC]">
                            <tr>
                                <th class="border border-gray-600 px-4 py-3 text-center">No</th>
                                <th class="border border-gray-600 px-4 py-3">Waktu</th>
                                <th class="border border-gray-600 px-4 py-3">Siswa</th>
                                <th class="border border-gray-600 px-4 py-3">Keluhan</th>
                                <th class="border border-gray-600 px-4 py-3">Obat Diberikan</th>
                                <th class="border border-gray-600 px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kunjungan as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10">
                                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $kunjungan->firstItem() + $index }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-xs text-gray-600">{{ $item->tanggal_kunjungan->format('d M Y, H:i') }}</td>
                                    <td class="border border-gray-300 px-4 py-3 font-semibold">
                                        {{ $item->siswa->nama ?? '—' }}
                                        <div class="text-xs font-normal text-gray-500">{{ $item->siswa->kelas ?? '' }}</div>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->keluhan }}</td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        {{ $item->obat->nama_obat ?? '—' }} ({{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }})
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('kunjungan.edit', $item) }}" class="rounded-md bg-[#FF9F1C] px-3 py-1 text-xs font-semibold text-[#011627]">Edit</a>
                                            <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kunjungan ini dan kembalikan stok obat?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-[#E71D36] px-3 py-1 text-xs font-semibold text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="border border-gray-300 px-4 py-8 text-center text-gray-400">Belum ada data kunjungan UKS.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $kunjungan->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
