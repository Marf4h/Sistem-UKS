<x-app-layout>
    @php
        $daftarKategori = ['Tablet', 'Sirup', 'Kapsul', 'Salep', 'P3K', 'Lainnya'];
    @endphp
    <div class="py-10" x-data="{
        showAdd: false,
        showEdit: false,
        editUrl: '',
        editData: { nama_obat: '', kategori: 'Tablet', jumlah_stok: 0, satuan: '' },
        openEdit(item, url) {
            this.editData = {
                nama_obat: item.nama_obat,
                kategori: item.kategori,
                jumlah_stok: item.jumlah_stok,
                satuan: item.satuan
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

                {{-- Header: Judul, Search + Filter Kategori, & Tombol Tambah --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#011627]">Data Obat &amp; P3K</h2>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3">
                        {{-- Form Pencarian & Filter Kategori --}}
                        <form method="GET" action="{{ route('obat.index') }}" class="flex flex-wrap items-center justify-end gap-2">
                            <select name="kategori" onchange="this.form.submit()"
                                class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                                <option value="">Semua Kategori</option>
                                @foreach ($daftarKategori as $kat)
                                    <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama obat..."
                                class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6] w-52">

                            <button type="submit"
                                class="px-3.5 py-2 bg-[#011627] text-[#FDFFFC] text-sm font-medium rounded-lg hover:opacity-90 transition">
                                Cari
                            </button>

                            @if (request('search') || request('kategori'))
                                <a href="{{ route('obat.index') }}" class="text-sm text-gray-500 hover:text-[#E71D36]">
                                    Reset
                                </a>
                            @endif
                        </form>

                        {{-- Tombol Tambah (Khusus Admin) --}}
                        @if (auth()->user()->role === 'admin')
                            <button @click="showAdd = true" type="button"
                                class="px-4 py-2 bg-[#2EC4B6] text-[#011627] text-sm font-semibold rounded-lg hover:brightness-95 transition">
                                + Tambah Obat
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Tabel Data Obat --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-[#011627] border-collapse border border-gray-300">
                        <thead class="text-xs uppercase bg-[#011627] text-[#FDFFFC]">
                            <tr>
                                <th class="px-4 py-3 border border-gray-600 w-12 text-center">No</th>
                                <th class="px-4 py-3 border border-gray-600 w-24 text-center">Gambar</th>
                                <th class="px-4 py-3 border border-gray-600">Nama Obat</th>
                                <th class="px-4 py-3 border border-gray-600">Kategori</th>
                                <th class="px-4 py-3 border border-gray-600 text-center">Stok</th>
                                <th class="px-4 py-3 border border-gray-600">Satuan</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-4 py-3 border border-gray-600 text-center w-40">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($obat as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10 transition">
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        {{ $obat->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_obat }}"
                                                class="w-12 h-12 object-cover rounded-lg mx-auto border border-gray-200">
                                        @else
                                            <div class="w-12 h-12 rounded-lg mx-auto bg-gray-100 border border-gray-200 flex items-center justify-center text-[10px] text-gray-400">
                                                No Img
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 font-semibold">
                                        {{ $item->nama_obat }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-[#011627]/10 text-[#011627]">
                                            {{ $item->kategori }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $item->jumlah_stok <= 5 ? 'bg-[#E71D36]/15 text-[#E71D36]' : 'bg-[#2EC4B6]/20 text-[#011627]' }}">
                                            {{ $item->jumlah_stok }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        {{ $item->satuan }}
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="px-4 py-3 border border-gray-300 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    @click="openEdit(@js($item), '{{ route('obat.update', $item->id) }}')"
                                                    class="px-3 py-1 bg-[#FF9F1C] text-[#011627] text-xs font-semibold rounded-md hover:brightness-95 transition">
                                                    Edit
                                                </button>

                                                <form action="{{ route('obat.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus obat {{ $item->nama_obat }}?')">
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
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                        class="px-4 py-8 text-center text-gray-400 border border-gray-300">
                                        Data obat tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-5">
                    {{ $obat->links() }}
                </div>
            </div>
        </div>

        {{-- ================= MODAL TAMBAH OBAT ================= --}}
        <div x-show="showAdd" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showAdd = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-md overflow-hidden" @click.away="showAdd = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Tambah Data Obat</h3>
                    <button type="button" @click="showAdd = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Nama Obat</label>
                        <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Contoh: Paracetamol 500mg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Kategori</label>
                        <select name="kategori" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            @foreach(['Tablet', 'Sirup', 'Kapsul', 'Salep', 'P3K', 'Lainnya'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Stok</label>
                            <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', 0) }}" min="0" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Satuan</label>
                            <input type="text" name="satuan" value="{{ old('satuan') }}" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                                placeholder="Strip / Botol / Pcs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Gambar Obat (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#011627] file:text-[#FDFFFC] hover:file:opacity-90">
                        <p class="text-xs text-gray-400 mt-1">Format JPG/PNG/WEBP, maks. 2MB.</p>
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

        {{-- ================= MODAL EDIT OBAT ================= --}}
        <div x-show="showEdit" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showEdit = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-md overflow-hidden" @click.away="showEdit = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Edit Data Obat</h3>
                    <button type="button" @click="showEdit = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form :action="editUrl" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Nama Obat</label>
                        <input type="text" name="nama_obat" x-model="editData.nama_obat" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Kategori</label>
                        <select name="kategori" x-model="editData.kategori" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            @foreach(['Tablet', 'Sirup', 'Kapsul', 'Salep', 'P3K', 'Lainnya'] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Stok</label>
                            <input type="number" name="jumlah_stok" x-model="editData.jumlah_stok" min="0" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Satuan</label>
                            <input type="text" name="satuan" x-model="editData.satuan" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Ganti Gambar (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#011627] file:text-[#FDFFFC] hover:file:opacity-90">
                        <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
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