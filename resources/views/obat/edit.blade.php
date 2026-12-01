<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="mt-3 text-2xl font-bold text-[#011627]">Edit Obat &amp; P3K</h1>
            </div>

            @if ($errors->any())
                <div class="rounded-lg border border-[#E71D36] bg-[#E71D36]/10 p-4 text-sm text-[#E71D36]">Periksa kembali data yang dimasukkan.</div>
            @endif

            <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-gray-200 bg-[#FDFFFC] p-6 shadow-sm">
                @csrf
                @method('PUT')
                @include('obat._form')
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('obat.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Batal</a>
                    <button type="submit" class="rounded-lg bg-[#FF9F1C] px-4 py-2 text-sm font-semibold text-[#011627] hover:brightness-95">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
