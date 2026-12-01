<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-lg border border-[#2EC4B6] bg-[#2EC4B6]/15 p-4 text-sm font-medium text-[#011627]">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-lg border border-[#E71D36] bg-[#E71D36]/10 p-4 text-sm font-medium text-[#E71D36]">{{ session('error') }}</div>
            @endif

            <div class="rounded-xl border border-gray-200 bg-[#FDFFFC] p-6 shadow-sm">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-[#011627]">Data Obat &amp; P3K</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('obat.index') }}" class="flex flex-wrap gap-2">
                            <select name="kategori" class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                                <option value="">Semua kategori</option>
                                @foreach ($daftarKategori as $kategori)
                                    <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat"
                                class="w-48 rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </form>
                        <a href="{{ route('obat.export.excel', request()->query()) }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Export Excel</a>
                        <a href="{{ route('obat.export.pdf', request()->query()) }}" class="rounded-lg bg-[#E71D36] px-3 py-2 text-sm font-semibold text-white hover:brightness-95">Export PDF</a>
                        <a href="{{ route('obat.create') }}" class="rounded-lg bg-[#2EC4B6] px-4 py-2 text-sm font-semibold text-[#011627] hover:brightness-95">+ Tambah Obat</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-[#011627]">
                        <thead class="bg-[#011627] text-xs uppercase text-[#FDFFFC]">
                            <tr>
                                <th class="border border-gray-600 px-4 py-3 text-center">No</th>
                                <th class="border border-gray-600 px-4 py-3 text-center">Gambar</th>
                                <th class="border border-gray-600 px-4 py-3">Nama Obat</th>
                                <th class="border border-gray-600 px-4 py-3">Kategori</th>
                                <th class="border border-gray-600 px-4 py-3 text-center">Stok</th>
                                <th class="border border-gray-600 px-4 py-3">Satuan</th>
                                <th class="border border-gray-600 px-4 py-3">Kedaluwarsa</th>
                                <th class="border border-gray-600 px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($obat as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10">
                                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $obat->firstItem() + $index }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-center">
                                        @if ($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_obat }}" class="mx-auto h-12 w-12 rounded-lg object-cover">
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3 font-semibold">{{ $item->nama_obat }}</td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->kategori }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-center">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $item->jumlah_stok <= 5 ? 'bg-[#E71D36]/15 text-[#E71D36]' : 'bg-[#2EC4B6]/20 text-[#011627]' }}">{{ $item->jumlah_stok }}</span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->satuan }}</td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span>{{ $item->tanggal_kadaluarsa?->format('d M Y') }}</span>
                                            @if ($item->tanggal_kadaluarsa?->lt(today()))
                                                <span class="rounded-full bg-[#E71D36]/15 px-2 py-0.5 text-xs font-semibold text-[#E71D36]">Kedaluwarsa</span>
                                            @elseif ($item->tanggal_kadaluarsa?->lte(today()->addDays(30)))
                                                <span class="rounded-full bg-[#FF9F1C]/25 px-2 py-0.5 text-xs font-semibold text-[#7A4300]">Segera kedaluwarsa</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('obat.edit', $item) }}" class="rounded-md bg-[#FF9F1C] px-3 py-1 text-xs font-semibold text-[#011627]">Edit</a>
                                            <form action="{{ route('obat.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus obat {{ $item->nama_obat }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-[#E71D36] px-3 py-1 text-xs font-semibold text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="border border-gray-300 px-4 py-8 text-center text-gray-400">Data obat tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $obat->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
