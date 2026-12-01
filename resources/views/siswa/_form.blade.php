<div>
    <label for="nama" class="block text-sm font-medium text-[#011627]">Nama lengkap</label>
    <input id="nama" name="nama" type="text" value="{{ old('nama', $siswa->nama ?? '') }}" required maxlength="100"
        class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
    @error('nama') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="kelas" class="block text-sm font-medium text-[#011627]">Kelas</label>
        <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $siswa->kelas ?? '') }}" required maxlength="15"
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('kelas') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="jurusan" class="block text-sm font-medium text-[#011627]">Jurusan</label>
        <input id="jurusan" name="jurusan" type="text" value="{{ old('jurusan', $siswa->jurusan ?? '') }}" required maxlength="25"
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('jurusan') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="jenis_kelamin" class="block text-sm font-medium text-[#011627]">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
            <option value="">Pilih jenis kelamin</option>
            <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="no_hp" class="block text-sm font-medium text-[#011627]">Nomor HP</label>
        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $siswa->no_hp ?? '') }}" required maxlength="15"
            class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        @error('no_hp') <p class="mt-1 text-sm text-[#E71D36]">{{ $message }}</p> @enderror
    </div>
</div>
