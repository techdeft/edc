@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[750px] flex items-center overflow-hidden bg-primary">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover opacity-40 mix-blend-overlay"
                src="file:///C:/Users/Bankola/.gemini/antigravity/brain/81373adb-3364-4bff-bbe1-5fb7b842e12a/buffalo_narrows_hero_1777384823830.png" 
                alt="Buffalo Narrows Landscape" />
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/70 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
            <div class="max-w-3xl">
                <span
                    class="inline-block py-1 px-4 rounded-full bg-secondary-container text-on-secondary-fixed-variant font-label-sm mb-6 uppercase tracking-widest border border-secondary/30">
                    Economic Development Corporation
                </span>
                <h1 class="font-headline-xl text-white mb-6 leading-tight">
                    Building on Our <span class="text-secondary-fixed">Strengths.</span>
                </h1>
                <p class="text-body-lg text-slate-300 mb-10 max-w-2xl leading-relaxed">
                    Buffalo Narrows is the strategic hub of Northwest Saskatchewan. We bridge traditional values with modern economic opportunities to secure a prosperous future for our community.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button
                        class="bg-secondary text-white px-8 py-4 rounded-lg font-bold flex items-center gap-2 hover:bg-surface-tint transition-all group shadow-lg shadow-secondary/20">
                        Explore Opportunities
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                    <button
                        class="border-2 border-white/30 text-white px-8 py-4 rounded-lg font-bold hover:bg-white/10 transition-all backdrop-blur-sm">
                        About BNEDC
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats Overlay -->
        <div class="absolute bottom-12 left-8 right-8 max-w-7xl mx-auto hidden lg:flex gap-12 text-white">
            <div class="flex items-center gap-4">
                <span class="text-3xl font-black text-secondary-fixed">1,400</span>
                <span class="text-sm uppercase tracking-wider text-slate-400">Population</span>
            </div>
            <div class="w-px h-10 bg-white/20"></div>
            <div class="flex items-center gap-4">
                <span class="text-3xl font-black text-secondary-fixed">3</span>
                <span class="text-sm uppercase tracking-wider text-slate-400">Major Lakes</span>
            </div>
            <div class="w-px h-10 bg-white/20"></div>
            <div class="flex items-center gap-4">
                <span class="text-3xl font-black text-secondary-fixed">10km</span>
                <span class="text-sm uppercase tracking-wider text-slate-400">White Sand Dunes</span>
            </div>
        </div>
    </section>

    <!-- The Hub Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="font-headline-lg text-primary mb-6 leading-tight">The Gateway to the <span class="text-secondary">Northwest.</span></h2>
                <p class="text-body-lg text-on-surface-variant mb-8 leading-relaxed">
                    Located 425 km northwest of Prince Albert, Buffalo Narrows borders the magnificent Churchill Lake and Little Peter Pond Lake. We are a proud community where tradition meets progress.
                </p>
                <ul class="space-y-6">
                    <li class="flex gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/5 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-primary">landscape</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary mb-1">Strategic Location</h4>
                            <p class="text-sm text-on-surface-variant">Central access to Big Peter Pond Lake and regional island networks.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/5 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-primary">diversity_1</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary mb-1">Rich Heritage</h4>
                            <p class="text-sm text-on-surface-variant">A vibrant community of traditional land users including hunting, fishing, and trapping.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="relative">
                <div class="aspect-square bg-slate-100 rounded-2xl overflow-hidden shadow-2xl">
                    <img class="w-full h-full object-cover" 
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIM_C8xtqUsvuMUfs8AcOxvBvJvOmBGC5BPvxoj65KPhrU30vHyRweJW5hJfMwSKW2GOg-Ii62sBP7Tia0fhcEbnjjMBoQalvqjpMdqgt6eUSEMzJxVaDdhtjvyZ83OQMl7TA5NZ0y4nOpwPryF_F4eNM9gKVO0_TDgD0OqDeA4e3kuod5DnQZGsfSX6R4QGMWIWdW5SotFEK1Puc3eTneqR4ubSRaVo0szHzVJbJIgzsL7zLajIhaDsM_Dn00Qbl6-diJUsRK9Kk" 
                        alt="Buffalo Narrows Community" />
                </div>
                <div class="absolute -bottom-6 -left-6 bg-secondary text-white p-8 rounded-xl shadow-xl max-w-[240px]">
                    <p class="font-serif italic text-lg leading-relaxed">"More than a great place to visit; it is a great place to live."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Natural Assets Grid -->
    <section class="py-24 bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16">
                <h2 class="font-headline-lg text-primary mb-4">Natural Assets & Recreation</h2>
                <div class="w-24 h-1 bg-secondary mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Sand Dunes -->
                <div class="md:col-span-8 relative h-[450px] rounded-3xl overflow-hidden group shadow-xl">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                        src="file:///C:/Users/Bankola/.gemini/antigravity/brain/81373adb-3364-4bff-bbe1-5fb7b842e12a/buffalo_narrows_sand_dunes_1777384845549.png" 
                        alt="Buffalo Narrows Sand Dunes" />
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-10">
                        <span class="inline-block px-3 py-1 bg-secondary text-white text-xs font-bold rounded-full mb-4 uppercase tracking-widest">Natural Wonder</span>
                        <h3 class="font-headline-md text-white mb-2">10km Pure White Sand Dunes</h3>
                        <p class="text-slate-300 max-w-xl">One of the most impressive beaches in Canada, located on the southeast side of Big Buffalo Lake.</p>
                    </div>
                </div>
                
                <!-- Recreation Card -->
                <div class="md:col-span-4 bg-primary text-white rounded-3xl p-10 flex flex-col justify-between shadow-xl">
                    <div>
                        <span class="material-symbols-outlined text-secondary text-5xl mb-6">sailing</span>
                        <h3 class="font-headline-md mb-4 text-secondary-fixed">Year-Round Adventure</h3>
                        <p class="text-slate-300 leading-relaxed">From world-class fishing and boating in the summer to snowmobiling and skiing in the winter.</p>
                    </div>
                    <button class="w-full py-4 border border-secondary/50 rounded-xl font-bold hover:bg-secondary transition-colors text-secondary-fixed">View Directory</button>
                </div>

                <!-- Island Access -->
                <div class="md:col-span-4 bg-white p-8 rounded-3xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <span class="material-symbols-outlined text-primary text-4xl mb-4">waves</span>
                    <h4 class="font-bold text-primary mb-2 text-xl">Island Networks</h4>
                    <p class="text-on-surface-variant text-sm mb-6">Endless islands, bays, and rivers accessible all year round for sightseeing and touring.</p>
                    <a href="#" class="text-primary font-bold flex items-center gap-2 hover:gap-4 transition-all">Explore Waterways <span class="material-symbols-outlined">chevron_right</span></a>
                </div>

                <!-- Wildlife -->
                <div class="md:col-span-4 bg-white p-8 rounded-3xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <span class="material-symbols-outlined text-primary text-4xl mb-4">nature</span>
                    <h4 class="font-bold text-primary mb-2 text-xl">Boreal Wildlife</h4>
                    <p class="text-on-surface-variant text-sm mb-6">An abundance of wildlife, fish, and diverse bird species in their natural habitat.</p>
                    <a href="#" class="text-primary font-bold flex items-center gap-2 hover:gap-4 transition-all">Nature Guide <span class="material-symbols-outlined">chevron_right</span></a>
                </div>

                <!-- Economic Opportunity -->
                <div class="md:col-span-4 bg-secondary-fixed text-primary p-8 rounded-3xl shadow-lg flex flex-col justify-between">
                    <span class="material-symbols-outlined text-4xl mb-4">trending_up</span>
                    <h4 class="font-bold mb-2 text-xl">Economic Growth</h4>
                    <p class="text-on-secondary-fixed-variant text-sm mb-6">Invest in the regional hub of Northwest Saskatchewan. Phase 2 developments coming soon.</p>
                    <a href="#" class="font-black flex items-center gap-2 hover:gap-4 transition-all">View Portfolios <span class="material-symbols-outlined">arrow_forward</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-primary text-white text-center relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-8 relative z-10">
            <h2 class="font-headline-lg mb-8 leading-tight">Ready to Build Your Future in <span class="text-secondary-fixed">Buffalo Narrows?</span></h2>
            <p class="text-body-lg text-slate-300 mb-12">
                Whether you are looking for a new place to call home or a strategic investment opportunity, we are here to facilitate your success.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <button class="bg-secondary text-white px-10 py-4 rounded-full font-bold hover:scale-105 transition-transform">
                    Contact BNEDC Office
                </button>
                <button class="border-2 border-white text-white px-10 py-4 rounded-full font-bold hover:bg-white hover:text-primary transition-all">
                    Latest News & Events
                </button>
            </div>
        </div>
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-secondary/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary/10 rounded-full blur-3xl -ml-32 -mb-32"></div>
    </section>
@endsection