<!-- TopNavBar -->
<header x-data="{ open: false }"
    class="bg-purple-950 dark:bg-slate-950 docked full-width top-0 z-50 border-b border-yellow-600/30 shadow-lg shadow-purple-900/20">
    <nav class="flex justify-between items-center w-full px-4 md:px-8 py-4 max-w-7xl mx-auto">
        <div class="flex items-center gap-4">
            <span class="text-xl md:text-2xl font-serif font-black tracking-tight text-white">Buffalo Narrows EDC</span>
        </div>

        <!-- Desktop Nav -->
        <div class="hidden md:flex items-center space-x-6">
            <a class="text-yellow-500 border-b-2 border-yellow-500 pb-1 font-bold font-serif" href="/">Home</a>
            <a class="{{ request()->routeIs('about') ? 'text-yellow-500 border-b-2 border-yellow-500 pb-1 font-bold font-serif' : 'text-slate-100 hover:text-yellow-200 transition-colors font-serif font-bold' }}"
                href="{{ route('about') }}">About Us</a>
            <a class="text-slate-100 hover:text-yellow-200 transition-colors font-serif font-bold"
                href="#">Directory</a>
            <a class="text-slate-100 hover:text-yellow-200 transition-colors font-serif font-bold" href="#">News &
                Events</a>
            <a class="text-slate-100 hover:text-yellow-200 transition-colors font-serif font-bold" href="#">Links</a>
            <a class="text-slate-100 hover:text-yellow-200 transition-colors font-serif font-bold" href="#">Contact
                Us</a>
        </div>

        <div class="flex items-center gap-4 md:gap-6">
            <!-- Search (Desktop) -->
            <div class="hidden lg:block relative">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-yellow-500/70">search</span>
                <input
                    class="bg-purple-900/40 border-none rounded-full py-2 pl-10 pr-4 text-white placeholder-purple-200 focus:ring-1 focus:ring-yellow-500 w-32 transition-all"
                    placeholder="Search..." type="text" />
            </div>

            <!-- CTA Button -->
            <button
                class="hidden sm:block bg-yellow-500 text-purple-950 px-5 py-2 rounded-full font-bold hover:bg-yellow-400 transition-transform scale-95 active:scale-90 text-sm">
                Inquire Now
            </button>

            <!-- Mobile Menu Toggle -->
            <button @click="open = !open" class="md:hidden text-white p-2">
                <span class="material-symbols-outlined text-3xl" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="md:hidden bg-purple-900 border-t border-yellow-600/30 px-4 py-6 space-y-4 shadow-xl">
        <a class="block text-yellow-500 font-bold font-serif text-lg" href="/" @click="open = false">Home</a>
        <a class="block text-slate-100 hover:text-yellow-200 font-serif font-bold text-lg" href="{{ route('about') }}"
            @click="open = false">About Us</a>
        <a class="block text-slate-100 hover:text-yellow-200 font-serif font-bold text-lg" href="#"
            @click="open = false">Directory</a>
        <a class="block text-slate-100 hover:text-yellow-200 font-serif font-bold text-lg" href="#"
            @click="open = false">News & Events</a>
        <a class="block text-slate-100 hover:text-yellow-200 font-serif font-bold text-lg" href="#"
            @click="open = false">Links</a>
        <a class="block text-slate-100 hover:text-yellow-200 font-serif font-bold text-lg" href="#"
            @click="open = false">Contact Us</a>

        <div class="pt-4 border-t border-purple-800">
            <button
                class="w-full bg-yellow-500 text-purple-950 px-6 py-3 rounded-xl font-bold hover:bg-yellow-400 transition-colors">
                Inquire Now
            </button>
        </div>
    </div>
</header>