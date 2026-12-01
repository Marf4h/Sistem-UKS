<x-app-layout>
    <div class="py-10" x-data="{
        showAdd: false,
        showEdit: false,
        editUrl: '',
        editData: { nis: '', nama: '', kelas: '', jenis_kelamin: 'L' },
        openEdit(item, url) {
            this.editData = {
                nis: item.nis,
                nama: item.nama,
                kelas: item.kelas,
                jenis_kelamin: item.jenis_kelamin
            };
            this.editUrl = url;
            this.showEdit = true;
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div class="p-4 rounded-lg bg-[#2EC4B6]/15 border border-[#2EC4B6] text-[#011627] text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi Error Validasi --}}
            @if ($errors->any())
                <div class="p-4 rounded-lg bg-[#E71D36]/10 border border-[#E71D36] text-[#E71D36] text-sm">
                    <p class="font-bold mb-1">Gagal menyimpan data:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Card Utama --}}
            <div class="bg-[#FDFFFC] rounded-xl shadow-sm border border-gray-200 p-6">

                {{-- Header Card: Judul, Search, & Tombol Tambah --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#011627]">Data Siswa</h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Form Pencarian --}}
                        <form method="GET" action="{{ route('siswa.index') }}" class="flex items-center gap-2">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari NIS / Nama / Kelas..."
                                class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6] w-56">
                            <button type="submit"
                                class="px-3.5 py-2 bg-[#011627] text-[#FDFFFC] text-sm font-medium rounded-lg hover:opacity-90 transition">
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('siswa.index') }}" class="text-sm text-gray-500 hover:text-[#E71D36]">
                                    Reset
                                </a>
                            @endif
                        </form>

                        {{-- Tombol Tambah (Khusus Admin) --}}
                        @if(auth()->user()->role === 'admin')
                            <button @click="showAdd = true" type="button"
                                class="px-4 py-2 bg-[#2EC4B6] text-[#011627] text-sm font-semibold rounded-lg hover:brightness-95 transition">
                                + Tambah Siswa
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Tabel Data Siswa --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-[#011627] border-collapse border border-gray-300">
                        <thead class="text-xs uppercase bg-[#011627] text-[#FDFFFC]">
                            <tr>
                                <th class="px-4 py-3 border border-gray-600 w-12 text-center">No</th>
                                <th class="px-4 py-3 border border-gray-600">NIS</th>
                                <th class="px-4 py-3 border border-gray-600">Nama Lengkap</th>
                                <th class="px-4 py-3 border border-gray-600">Kelas</th>
                                <th class="px-4 py-3 border border-gray-600 text-center">Jenis Kelamin</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-4 py-3 border border-gray-600 text-center w-40">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswa as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10 transition">
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        {{ $siswa->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 font-mono text-xs">
                                        {{ $item->nis }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 font-semibold">
                                        {{ $item->nama }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        {{ $item->kelas }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $item->jenis_kelamin === 'L' ? 'bg-[#011627]/10 text-[#011627]' : 'bg-[#FF9F1C]/20 text-[#011627]' }}">
                                            {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="px-4 py-3 border border-gray-300 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    @click="openEdit(@js($item), '{{ route('siswa.update', $item->id) }}')"
                                                    class="px-3 py-1 bg-[#FF9F1C] text-[#011627] text-xs font-semibold rounded-md hover:brightness-95 transition">
                                                    Edit
                                                </button>

                                                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $item->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-[#E71D36] text-[#FDFFFC] text-xs font-semibold rounded-md hover:brightness-95 transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}"
                                        class="px-4 py-8 text-center text-gray-400 border border-gray-300">
                                        Data siswa tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-5">
                    {{ $siswa->links() }}
                </div>
            </div>
        </div>

        {{-- ================= MODAL TAMBAH SISWA ================= --}}
        <div x-show="showAdd" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showAdd = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-md overflow-hidden" @click.away="showAdd = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Tambah Data Siswa</h3>
                    <button type="button" @click="showAdd = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form action="{{ route('siswa.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis') }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Contoh: 2024004">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Nama lengkap siswa">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas') }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Contoh: XI PPLG 1">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" @click="showAdd = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold bg-[#2EC4B6] text-[#011627] rounded-lg hover:brightness-95">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================= MODAL EDIT SISWA ================= --}}
        <div x-show="showEdit" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showEdit = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-md overflow-hidden" @click.away="showEdit = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Edit Data Siswa</h3>
                    <button type="button" @click="showEdit = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form :action="editUrl" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">NIS</label>
                        <input type="text" name="nis" x-model="editData.nis" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" x-model="editData.nama" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Kelas</label>
                        <input type="text" name="kelas" x-model="editData.kelas" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" x-model="editData.jenis_kelamin" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" @click="showEdit = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold bg-[#FF9F1C] text-[#011627] rounded-lg hover:brightness-95">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>