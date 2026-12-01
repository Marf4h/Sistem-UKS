<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Kartu Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-[#FDFFFC] p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Siswa</p>
                    <p class="text-3xl font-bold text-[#011627] mt-2">{{ $totalSiswa }}</p>
                </div>

                <div class="bg-[#FDFFFC] p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Jenis Obat & P3K</p>
                    <p class="text-3xl font-bold text-[#011627] mt-2">{{ $totalObat }}</p>
                </div>

                <div class="bg-[#FDFFFC] p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Kunjungan</p>
                    <p class="text-3xl font-bold text-[#011627] mt-2">{{ $totalKunjungan }}</p>
                </div>

                <div class="bg-[#FDFFFC] p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Kunjungan Hari Ini</p>
                    <p class="text-3xl font-bold text-[#E71D36] mt-2">{{ $kunjunganHariIni }}</p>
                </div>
            </div>

            {{-- Kunjungan Terbaru & Stok Menipis --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Tabel Kunjungan Terbaru --}}
                <div class="lg:col-span-2 bg-[#FDFFFC] rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-lg text-[#011627]">Kunjungan Terbaru</h3>
                        <a href="{{ route('kunjungan.create') }}" class="px-4 py-2 bg-[#2EC4B6] text-[#011627] font-semibold text-sm rounded-lg hover:brightness-95 transition">
                            + Catat Kunjungan
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-[#011627] border-collapse border border-gray-300">
                            <thead class="text-xs uppercase bg-[#011627] text-[#FDFFFC]">
                                <tr>
                                    <th class="px-4 py-3 text-left border border-gray-600">Siswa</th>
                                    <th class="px-4 py-3 text-left border border-gray-600">Keluhan</th>
                                    <th class="px-4 py-3 text-left border border-gray-600">Obat</th>
                                    <th class="px-4 py-3 text-left border border-gray-600">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjunganTerbaru as $item)
                                    <tr class="hover:bg-[#2EC4B6]/10 transition">
                                        <td class="px-4 py-3 border border-gray-300 font-semibold">
                                            {{ $item->siswa->nama ?? '-' }}
                                            <div class="text-xs text-gray-500 font-normal">{{ $item->siswa->kelas ?? '' }}</div>
                                        </td>
                                        <td class="px-4 py-3 border border-gray-300">{{ Str::limit($item->keluhan, 35) }}</td>
                                        <td class="px-4 py-3 border border-gray-300">
                                            <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded bg-[#2EC4B6]/20 text-[#011627]">
                                                {{ $item->obat->nama_obat ?? '-' }} ({{ $item->jumlah_obat }})
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 border border-gray-300 text-xs text-gray-600">
                                            {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d M Y, H:i') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-400 border border-gray-300">
                                            Belum ada data kunjungan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Peringatan Stok Obat Menipis --}}
                <div class="bg-[#FDFFFC] rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-lg text-[#011627] mb-5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#E71D36]"></span>
                        Stok Menipis (&le; 5)
                    </h3>
                    <ul class="divide-y divide-gray-200 text-sm">
                        @forelse ($obatMenipis as $item)
                            <li class="py-3 flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-[#011627]">{{ $item->nama_obat }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->kategori }}</p>
                                </div>
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-[#E71D36]/15 text-[#E71D36]">
                                    Sisa {{ $item->jumlah_stok }} {{ $item->satuan }}
                                </span>
                            </li>
                        @empty
                            <li class="py-6 text-center text-gray-400">Semua stok obat aman.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
