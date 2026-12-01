<div>
    <label for="nama_obat" class="block text-sm font-medium text-[#011627]">Nama obat / perlengkapan</label>
    <input id="nama_obat" name="nama_obat" type="text" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" required maxlength="100"
        class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
    @error('nama_obat') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="kategori" class="block text-sm font-medium text-[#011627]">Kategori</label>
        <input id="kategori" name="kategori" type="text" value="{{ old('kategori', $obat->kategori ?? '') }}" required maxlength="50"
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('kategori') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="satuan" class="block text-sm font-medium text-[#011627]">Satuan</label>
        <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $obat->satuan ?? '') }}" required maxlength="30" placeholder="contoh: tablet, pcs"
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('satuan') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="jumlah_stok" class="block text-sm font-medium text-[#011627]">Jumlah stok</label>
        <input id="jumlah_stok" name="jumlah_stok" type="number" value="{{ old('jumlah_stok', $obat->jumlah_stok ?? 0) }}" min="0" required
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('jumlah_stok') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="tanggal_kadaluarsa" class="block text-sm font-medium text-[#011627]">Tanggal kedaluwarsa</label>
        <input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date"
            value="{{ old('tanggal_kadaluarsa', isset($obat) ? $obat->tanggal_kadaluarsa?->format('Y-m-d') : '') }}" required
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('tanggal_kadaluarsa') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label for="gambar" class="block text-sm font-medium text-[#011627]">Gambar (opsional)</label>
    @if (isset($obat) && $obat->gambar)
        <img src="{{ asset('storage/' . $obat->gambar) }}" alt="{{ $obat->nama_obat }}" class="mb-3 h-24 w-24 rounded-lg border border-gray-200 object-cover">
    @endif
    <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp"
        class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2">
    <p class="mt-1 text-xs text-gray-500">Format JPG, PNG, atau WEBP; ukuran maksimal 2 MB. Kosongkan jika gambar tidak ingin diganti.</p>
    @error('gambar') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>
