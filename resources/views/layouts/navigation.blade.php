<nav x-data="{ open: false }" class="bg-[#011627] border-b border-[#2EC4B6]/30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Judul Teks -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg text-[#FDFFFC] tracking-tight">
                        Sistem <span class="text-[#2EC4B6]">UKS</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('kunjungan.index')" :active="request()->routeIs('kunjungan.*')">
                        Kunjungan
                    </x-nav-link>
                    <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">
                        Data Siswa
                    </x-nav-link>
                    <x-nav-link :href="route('obat.index')" :active="request()->routeIs('obat.*')">
                        Data Obat
                    </x-nav-link>
                </div>
            </div>

            <!-- Dropdown User -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#FDFFFC] hover:text-[#2EC4B6] focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#FDFFFC] hover:text-[#2EC4B6] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#011627] border-t border-white/10">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('dashboard') }}" class="block py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-[#2EC4B6]' : 'text-[#FDFFFC]/80' }}">Dashboard</a>
            <a href="{{ route('kunjungan.index') }}" class="block py-2 text-sm font-medium {{ request()->routeIs('kunjungan.*') ? 'text-[#2EC4B6]' : 'text-[#FDFFFC]/80' }}">Kunjungan</a>
            <a href="{{ route('siswa.index') }}" class="block py-2 text-sm font-medium {{ request()->routeIs('siswa.*') ? 'text-[#2EC4B6]' : 'text-[#FDFFFC]/80' }}">Data Siswa</a>
            <a href="{{ route('obat.index') }}" class="block py-2 text-sm font-medium {{ request()->routeIs('obat.*') ? 'text-[#2EC4B6]' : 'text-[#FDFFFC]/80' }}">Data Obat</a>
        </div>

        <div class="pt-4 pb-3 border-t border-white/10 px-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="font-medium text-base text-[#FDFFFC]">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-[#FDFFFC]/60">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ auth()->user()->role === 'admin' ? 'bg-[#FF9F1C] text-[#011627]' : 'bg-[#2EC4B6] text-[#011627]' }}">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left py-2 text-sm font-semibold text-[#E71D36]">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>