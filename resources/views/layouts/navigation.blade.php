<nav x-data="{ open: false }"
    class="bg-[#FAF9F6]/90 backdrop-blur-md border-b-2 border-[#8FBC8F]/30 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-24 items-center">

            <!-- Logo (Simplified Vintage) -->
            <div class="flex items-center">
                <a href="{{ route('welcome') }}" class="group flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-[#2F4F4F] rounded-full flex items-center justify-center text-[#FAF9F6] font-serif text-xl border-2 border-[#8FBC8F] group-hover:scale-110 transition-transform shadow-sm">
                        I
                    </div>
                    <span
                        class="font-serif text-2xl text-[#2F4F4F] tracking-wide group-hover:text-[#556B2F] transition-colors">
                        Inventaris<span class="text-[#8FBC8F]">Sekolah</span>
                    </span>
                </a>
            </div>

            <!-- Settings / Auth -->
            <div class="hidden sm:flex sm:items-center sm:gap-8">
                @auth
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
                        <div @click="open = ! open"
                            class="cursor-pointer flex items-center gap-2 group p-2 rounded-md hover:bg-[#F4E4BC]/30 transition-colors">
                            <span class="text-sm font-serif italic text-gray-600 group-hover:text-[#2F4F4F]">Selamat datang,
                                <span class="font-bold text-[#556B2F] not-italic">{{ Auth::user()->name }}</span></span>
                            <svg class="fill-current h-4 w-4 text-[#556B2F] group-hover:rotate-180 transition-transform duration-300"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>

                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right bg-[#FAF9F6] ring-1 ring-[#8FBC8F] ring-opacity-30 focus:outline-none"
                            style="display: none;">

                            <div class="py-1">
                                <a href="{{ route('student.history') }}"
                                    class="block px-4 py-2 text-sm font-serif text-[#2F4F4F] hover:bg-[#F4E4BC]/50 hover:text-[#556B2F] transition-colors">
                                    Riwayat Peminjaman
                                </a>



                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm font-serif text-[#2F4F4F] hover:bg-[#F4E4BC]/50 hover:text-[#556B2F] transition-colors">
                                        Dashboard Admin
                                    </a>
                                    <div class="border-t border-[#8FBC8F]/20 my-1"></div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="block px-4 py-2 text-sm font-serif text-red-700/80 hover:bg-red-50 hover:text-red-800 transition-colors">
                                        Keluar
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-6">
                        <a href="{{ route('login') }}"
                            class="text-sm font-serif font-bold text-[#556B2F] hover:italic transition">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="px-6 py-2 bg-[#2F4F4F] text-[#FAF9F6] text-sm font-serif rounded-sm shadow hover:bg-[#556B2F] hover:shadow-md transition duration-300">
                            Mendaftar
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-[#556B2F] hover:text-[#2F4F4F] hover:bg-[#F4E4BC]/50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#FAF9F6] border-t border-[#8FBC8F]/30">
        <div class="pt-4 pb-4 border-t border-gray-200 px-4 space-y-3">
            @auth
                <div class="font-serif text-lg text-[#2F4F4F] border-b border-[#8FBC8F]/20 pb-2 mb-2">
                    {{ Auth::user()->name }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();" class="text-[#556B2F]">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            @else
                <x-responsive-nav-link :href="route('login')" class="text-[#556B2F]">
                    {{ __('Masuk') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')" class="text-[#556B2F]">
                    {{ __('Daftar') }}
                </x-responsive-nav-link>
            @endauth
        </div>
    </div>
</nav>