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
                        <h1 class="text-xl font-bold text-[#011627]">Data Siswa</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="GET" action="{{ route('siswa.index') }}" class="flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kelas / jurusan"
                                class="w-56 rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </form>
                        <a href="{{ route('siswa.export.excel', request()->query()) }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Export Excel</a>
                        <a href="{{ route('siswa.export.pdf', request()->query()) }}" class="rounded-lg bg-[#E71D36] px-3 py-2 text-sm font-semibold text-white hover:brightness-95">Export PDF</a>
                        <a href="{{ route('siswa.create') }}" class="rounded-lg bg-[#2EC4B6] px-4 py-2 text-sm font-semibold text-[#011627] hover:brightness-95">+ Tambah Siswa</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-[#011627]">
                        <thead class="bg-[#011627] text-xs uppercase text-[#FDFFFC]">
                            <tr>
                                <th class="border border-gray-600 px-4 py-3 text-center">No</th>
                                <th class="border border-gray-600 px-4 py-3">Nama</th>
                                <th class="border border-gray-600 px-4 py-3">Kelas</th>
                                <th class="border border-gray-600 px-4 py-3">Jurusan</th>
                                <th class="border border-gray-600 px-4 py-3">Jenis Kelamin</th>
                                <th class="border border-gray-600 px-4 py-3">Nomor HP</th>
                                <th class="border border-gray-600 px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswa as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10">
                                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $siswa->firstItem() + $index }}</td>
                                    <td class="border border-gray-300 px-4 py-3 font-semibold">{{ $item->nama }}</td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->kelas }}</td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->jurusan }}</td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="border border-gray-300 px-4 py-3">{{ $item->no_hp }}</td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('siswa.edit', $item) }}" class="rounded-md bg-[#FF9F1C] px-3 py-1 text-xs font-semibold text-[#011627]">Edit</a>
                                            <form action="{{ route('siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data siswa {{ $item->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-[#E71D36] px-3 py-1 text-xs font-semibold text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="border border-gray-300 px-4 py-8 text-center text-gray-400">Data siswa tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $siswa->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
