<nav x-data="{ open: false }" class="bg-[#EE4D2D] text-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <!-- Kiri: Logo TokoKita + Menu Utama (Dashboard & Pesanan) -->
            <div class="flex items-center gap-8">
                <!-- Brand Logo TokoKita -->
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 group">
                    <div class="text-white">
                        <svg class="w-8 h-8 fill-current group-hover:scale-105 transition duration-200" viewBox="0 0 24 24">
                            <path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h2v2c0 .55.45 1 1 1s1-.45 1-1V8h6v2c0 .55.45 1 1 1s1-.45 1-1V8h2v12z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white">TokoKita</span>
                </a>

                <!-- Navigation Links (Dashboard & Pesanan) -->
                <div class="hidden sm:flex sm:items-center sm:gap-2">
                    <a href="{{ route('admin.products.index') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition duration-150 flex items-center gap-2 {{ request()->routeIs('admin.products.*') ? 'bg-black/20 text-white shadow-inner' : 'text-orange-100 hover:bg-black/10 hover:text-white' }}">
                        Dashboard
                    </a>
                    
                    <a href="/orders" 
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition duration-150 flex items-center gap-2 text-orange-100 hover:bg-black/10 hover:text-white">
                        Pesanan
                    </a>
                </div>
            </div>

            <!-- Kanan: Dropdown Akun Admin TokoKita -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-bold text-slate-800 bg-white hover:bg-orange-50 transition duration-150 focus:outline-none shadow-sm">
                            <span>Admin TokoKita</span>
                            <svg class="w-4 h-4 fill-current text-slate-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile') ?? '#'">
                            Profil Saya
                        </x-dropdown-link>

                        <!-- Authentication / Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600 font-semibold">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button for Mobile -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-orange-100 hover:text-white hover:bg-black/10 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-orange-700 border-t border-orange-600">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-white bg-black/10">Dashboard</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-orange-100 hover:bg-black/10">Pesanan</a>
        </div>
        <div class="pt-4 pb-3 border-t border-orange-600 px-4">
            <div class="text-base font-bold text-white">{{ Auth::user()->name ?? 'Admin TokoKita' }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-red-200 font-bold">Keluar</button>
            </form>
        </div>
    </div>
</nav>