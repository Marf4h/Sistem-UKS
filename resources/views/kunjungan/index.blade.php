<x-app-layout>
    <div class="py-10" x-data="{
        showAdd: {{ request('tambah') ? 'true' : 'false' }},
        showEdit: false,
        editUrl: '',
        editData: {
            siswa_id: '',
            obat_id: '',
            tanggal_kunjungan: '',
            keluhan: '',
            jumlah_obat: 1,
            tindakan: ''
        },
        openEdit(item, tanggalFormatted, url) {
            this.editData = {
                siswa_id: item.siswa_id,
                obat_id: item.obat_id,
                tanggal_kunjungan: tanggalFormatted,
                keluhan: item.keluhan,
                jumlah_obat: item.jumlah_obat,
                tindakan: item.tindakan ?? ''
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

                {{-- Header: Judul, Search + Filter Tanggal, & Tombol Tambah --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#011627]">Data Kunjungan UKS</h2>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3">
                        {{-- Form Filter Tanggal & Pencarian --}}
                        <form method="GET" action="{{ route('kunjungan.index') }}" class="flex flex-wrap items-center justify-end gap-2">
                            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                                onchange="this.form.submit()"
                                class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari siswa / keluhan..."
                                class="rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6] w-52">

                            <button type="submit"
                                class="px-3.5 py-2 bg-[#011627] text-[#FDFFFC] text-sm font-medium rounded-lg hover:opacity-90 transition">
                                Cari
                            </button>

                            @if (request('search') || request('tanggal'))
                                <a href="{{ route('kunjungan.index') }}" class="text-sm text-gray-500 hover:text-[#E71D36]">
                                    Reset
                                </a>
                            @endif
                        </form>

                        {{-- Tombol Catat Kunjungan (Admin & User Petugas Piket) --}}
                        <button @click="showAdd = true" type="button"
                            class="px-4 py-2 bg-[#2EC4B6] text-[#011627] text-sm font-semibold rounded-lg hover:brightness-95 transition">
                            + Catat Kunjungan
                        </button>
                    </div>
                </div>

                {{-- Tabel Data Kunjungan --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-[#011627] border-collapse border border-gray-300">
                        <thead class="text-xs uppercase bg-[#011627] text-[#FDFFFC]">
                            <tr>
                                <th class="px-4 py-3 border border-gray-600 w-12 text-center">No</th>
                                <th class="px-4 py-3 border border-gray-600">Waktu</th>
                                <th class="px-4 py-3 border border-gray-600">Siswa</th>
                                <th class="px-4 py-3 border border-gray-600">Keluhan &amp; Tindakan</th>
                                <th class="px-4 py-3 border border-gray-600">Obat Diberikan</th>
                                @if (auth()->user()->role === 'admin')
                                    <th class="px-4 py-3 border border-gray-600 text-center w-40">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kunjungan as $index => $item)
                                <tr class="hover:bg-[#2EC4B6]/10 transition">
                                    <td class="px-4 py-3 border border-gray-300 text-center">
                                        {{ $kunjungan->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 text-xs text-gray-600 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 font-semibold">
                                        {{ $item->siswa->nama ?? '-' }}
                                        <div class="text-xs text-gray-500 font-normal">
                                            {{ $item->siswa->kelas ?? '' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        <p class="font-medium text-[#011627]">{{ $item->keluhan }}</p>
                                        @if ($item->tindakan)
                                            <p class="text-xs text-gray-500 mt-0.5">Tindakan: {{ $item->tindakan }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        <span class="inline-block px-2.5 py-1 text-xs font-semibold rounded-full bg-[#2EC4B6]/20 text-[#011627]">
                                            {{ $item->obat->nama_obat ?? '-' }} ({{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }})
                                        </span>
                                    </td>
                                    @if (auth()->user()->role === 'admin')
                                        <td class="px-4 py-3 border border-gray-300 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    @click="openEdit(
                                                        @js($item),
                                                        '{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('Y-m-d\TH:i') }}',
                                                        '{{ route('kunjungan.update', $item->id) }}'
                                                    )"
                                                    class="px-3 py-1 bg-[#FF9F1C] text-[#011627] text-xs font-semibold rounded-md hover:brightness-95 transition">
                                                    Edit
                                                </button>

                                                <form action="{{ route('kunjungan.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus data kunjungan ini? Stok obat akan dikembalikan otomatis.')">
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
                                        Belum ada data kunjungan UKS.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-5">
                    {{ $kunjungan->links() }}
                </div>
            </div>
        </div>

        {{-- ================= MODAL TAMBAH KUNJUNGAN ================= --}}
        <div x-show="showAdd" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showAdd = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-lg overflow-hidden" @click.away="showAdd = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Catat Kunjungan UKS</h3>
                    <button type="button" @click="showAdd = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form action="{{ route('kunjungan.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Siswa</label>
                        <select name="siswa_id" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswas as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama }} ({{ $s->kelas }} - {{ $s->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Tanggal &amp; Waktu Kunjungan</label>
                        <input type="datetime-local" name="tanggal_kunjungan"
                            value="{{ old('tanggal_kunjungan', now()->format('Y-m-d\TH:i')) }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Keluhan</label>
                        <textarea name="keluhan" rows="2" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Contoh: Pusing, demam ringan, luka gores">{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-[#011627] mb-1">Obat Diberikan</label>
                            <select name="obat_id" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                                <option value="">-- Pilih Obat --</option>
                                @foreach ($obats as $o)
                                    <option value="{{ $o->id }}" {{ old('obat_id') == $o->id ? 'selected' : '' }}>
                                        {{ $o->nama_obat }} (Stok: {{ $o->stok }} {{ $o->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Jumlah</label>
                            <input type="number" name="jumlah_obat" value="{{ old('jumlah_obat', 1) }}" min="1" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Tindakan (Opsional)</label>
                        <input type="text" name="tindakan" value="{{ old('tindakan') }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
                            placeholder="Contoh: Istirahat 30 menit di UKS">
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

        {{-- ================= MODAL EDIT KUNJUNGAN ================= --}}
        <div x-show="showEdit" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showEdit = false">
            <div class="bg-[#FDFFFC] rounded-xl shadow-xl w-full max-w-lg overflow-hidden" @click.away="showEdit = false">
                <div class="bg-[#011627] px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-[#FDFFFC]">Edit Data Kunjungan</h3>
                    <button type="button" @click="showEdit = false" class="text-[#FDFFFC]/70 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form :action="editUrl" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Siswa</label>
                        <select name="siswa_id" x-model="editData.siswa_id" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                            @foreach ($siswas as $s)
                                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas }} - {{ $s->nis }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Tanggal &amp; Waktu Kunjungan</label>
                        <input type="datetime-local" name="tanggal_kunjungan" x-model="editData.tanggal_kunjungan" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Keluhan</label>
                        <textarea name="keluhan" rows="2" x-model="editData.keluhan" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"></textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-[#011627] mb-1">Obat Diberikan</label>
                            <select name="obat_id" x-model="editData.obat_id" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                                @foreach ($obats as $o)
                                    <option value="{{ $o->id }}">{{ $o->nama_obat }} (Stok: {{ $o->stok }} {{ $o->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#011627] mb-1">Jumlah</label>
                            <input type="number" name="jumlah_obat" x-model="editData.jumlah_obat" min="1" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#011627] mb-1">Tindakan (Opsional)</label>
                        <input type="text" name="tindakan" x-model="editData.tindakan"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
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