@php
    $tanggalKunjungan = isset($kunjungan)
        ? $kunjungan->tanggal_kunjungan->format('Y-m-d\TH:i')
        : now()->format('Y-m-d\TH:i');
@endphp

<div>
    <label for="siswa_id" class="block text-sm font-medium text-[#011627]">Siswa</label>
    <select id="siswa_id" name="siswa_id" required
        class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        <option value="">Pilih siswa</option>
        @foreach ($siswas as $siswaOption)
            <option value="{{ $siswaOption->id }}" @selected((string) old('siswa_id', $kunjungan->siswa_id ?? '') === (string) $siswaOption->id)>
                {{ $siswaOption->nama }} ({{ $siswaOption->kelas }})
            </option>
        @endforeach
    </select>
    @error('siswa_id') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>

<div>
    <label for="tanggal_kunjungan" class="block text-sm font-medium text-[#011627]">Tanggal &amp; waktu kunjungan</label>
    <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="datetime-local"
        value="{{ old('tanggal_kunjungan', $tanggalKunjungan) }}" required
        class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
    @error('tanggal_kunjungan') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>

<div>
    <label for="keluhan" class="block text-sm font-medium text-[#011627]">Keluhan</label>
    <textarea id="keluhan" name="keluhan" rows="3" required
        class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]"
        placeholder="Contoh: pusing atau luka gores">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
    @error('keluhan') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 sm:grid-cols-[1fr_10rem]">
    <div>
        <label for="obat_id" class="block text-sm font-medium text-[#011627]">Obat yang diberikan</label>
        <select id="obat_id" name="obat_id" required
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
            <option value="">Pilih obat</option>
            @foreach ($obats as $obatOption)
                <option value="{{ $obatOption->id }}" @selected((string) old('obat_id', $kunjungan->obat_id ?? '') === (string) $obatOption->id)>
                    {{ $obatOption->nama_obat }} (stok {{ $obatOption->jumlah_stok }} {{ $obatOption->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="jumlah_obat" class="block text-sm font-medium text-[#011627]">Jumlah</label>
        <input id="jumlah_obat" name="jumlah_obat" type="number" min="1"
            value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}" required
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('jumlah_obat') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
</div>
