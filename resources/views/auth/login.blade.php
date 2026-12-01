<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-[#011627]">Masuk ke Akun</h2>
        <p class="text-sm text-gray-500 mt-0.5">Silakan login untuk mengelola data UKS.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-lg bg-[#2EC4B6]/15 border border-[#2EC4B6] text-[#011627] text-sm font-medium">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-[#E71D36]/10 border border-[#E71D36] text-[#E71D36] text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[#011627] mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="email@mail.com"
                class="w-full rounded-lg border-gray-300 text-sm text-[#011627] focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[#011627] mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-lg border-gray-300 text-sm text-[#011627] focus:border-[#2EC4B6] focus:ring-[#2EC4B6]">
        </div>

        <div class="pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-[#2EC4B6] shadow-sm focus:ring-[#2EC4B6]">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit"
                class="w-full py-2.5 px-4 bg-[#2EC4B6] text-[#011627] font-bold text-sm rounded-lg hover:brightness-95 transition">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>
