@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[870px] flex items-center overflow-hidden bg-primary">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover opacity-30 mix-blend-overlay"
                data-alt="Modern high-rise architectural detail with glass and steel reflecting a dramatic sunset sky in royal purple and gold tones"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxt7c_1xcvnmp8ofEmbPkAbCTF3r5pqIzU41SjTi-ZAxkReWJVjalAluNedZp5BEAg3FjuaPjIPD9ztC2Iz2aDUlsB4H81r44i9aN3wfu-2pCzWjvfgUXkjHf01_5h_cwd2cDPy5nx_4yscsJQkRhJakPAXx4VR9tJLnB1xu8Uia45-c4ipSAhHb0n6UNmcWDibX6WN5IG6_s2fWFk_XPkz05QO-P1GHKlgLbZrb7rVcBle4tz-0XHtSeHC6w7zzoauV6_V6KzBkc" />
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/80 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
            <div class="max-w-3xl">
                <span
                    class="inline-block py-1 px-4 rounded-full bg-secondary-container text-on-secondary-fixed-variant font-label-sm mb-6 uppercase tracking-widest">Institutional
                    Stability</span>
                <h1 class="font-headline-xl text-white mb-6 leading-tight">Modernizing Our Future with <span
                        class="text-secondary-fixed">Commanding Trust</span></h1>
                <p class="text-body-lg text-slate-300 mb-10 max-w-2xl leading-relaxed">Buffalo Narrows EDC bridges
                    traditional values with contemporary high-energy financial growth. We secure our community's
                    prosperity through institutional stability and forward-thinking prestige.</p>
                <div class="flex flex-wrap gap-4">
                    <button
                        class="bg-primary-container text-white px-8 py-4 rounded-lg font-bold flex items-center gap-2 hover:bg-surface-tint transition-all group">
                        Explore Opportunities
                        <span
                            class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                    <button
                        class="border-2 border-secondary-fixed text-secondary-fixed px-8 py-4 rounded-lg font-bold hover:bg-secondary-fixed/10 transition-all">
                        Our Governance
                    </button>
                </div>
            </div>
        </div>
        <!-- Floating Data Module -->
        <div
            class="absolute right-8 bottom-8 hidden xl:block bg-surface-container-lowest/10 backdrop-blur-md border border-white/10 p-8 rounded-xl shadow-2xl max-w-sm">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-full bg-secondary-fixed flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary">trending_up</span>
                </div>
                <div>
                    <p class="text-slate-400 font-label-sm uppercase tracking-wider">Current Growth Rate</p>
                    <p class="text-white font-headline-md font-bold">+12.4% YoY</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="h-1 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full bg-secondary-fixed w-3/4"></div>
                </div>
                <p class="text-body-md text-slate-300">Strategic investments in local infrastructure and regional
                    modernization projects.</p>
            </div>
        </div>
    </section>
    <!-- Value Propositions (Bento Grid) -->
    <section class="tonal-layering-with-stack-lg-padding max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="font-headline-lg text-primary mb-4">Strategic Pillars of Growth</h2>
            <div class="w-24 h-1 bg-secondary mx-auto"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <!-- Large Card -->
            <div
                class="md:col-span-8 group bg-white rounded-xl shadow-sm border-t-4 border-secondary p-10 flex flex-col justify-between hover:shadow-xl transition-shadow">
                <div>
                    <div class="flex justify-between items-start mb-8">
                        <span class="material-symbols-outlined text-5xl text-primary">account_balance</span>
                        <span class="text-primary/10 font-black text-6xl">01</span>
                    </div>
                    <h3 class="font-headline-md text-primary mb-4">Institutional Investment</h3>
                    <p class="text-body-md text-on-surface-variant max-w-lg mb-8 leading-relaxed">We leverage
                        large-scale capital to drive sustainable development in Buffalo Narrows, focusing on
                        long-term infrastructure and industrial modernization that honors our heritage while
                        embracing the future.</p>
                </div>
                <div
                    class="flex items-center gap-2 text-primary font-bold cursor-pointer group-hover:gap-4 transition-all">
                    View Investment Framework <span class="material-symbols-outlined">chevron_right</span>
                </div>
            </div>
            <!-- Tall Card -->
            <div
                class="md:col-span-4 bg-primary text-white rounded-xl p-10 flex flex-col justify-end relative overflow-hidden">
                <img class="absolute inset-0 w-full h-full object-cover opacity-20"
                    data-alt="A professional business meeting with tablets and financial charts on a sleek dark marble table"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnmEmMPHtvqbtt8oLsrSfP_LHBojhtYDQjpCjJfPbLiQfH5nLr9bcC1FpybtEGfX9tPTttODkaHXGD0W0h2UVSdpkxkQu5GfipETDEKLbzBDx7--oWogs_dCexqsl1IDgDfWCfD0l7ioadRGYonw7JSfXBHeFIWQCkCuIc_8co7tlyQis-C1Arw0bg_iSSkmkkj-fy9icD1IvrSTP7f66PBjeF1qriNVViaQ8PSJHLMnmVrJJbJvsjBzgBKtkAftMynCMhUhyVplQ" />
                <div class="relative z-10">
                    <h3 class="font-headline-md mb-4 text-secondary-fixed">Economic Resilience</h3>
                    <p class="text-body-md text-slate-300 mb-6">Diversifying our regional portfolio to ensure
                        multi-generational stability.</p>
                    <button
                        class="bg-secondary-fixed text-primary w-full py-3 rounded font-bold hover:bg-secondary transition-colors">Strategic
                        Plan</button>
                </div>
            </div>
            <!-- Small Card 1 -->
            <div
                class="md:col-span-4 bg-surface-container p-8 rounded-xl border border-outline-variant hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-primary mb-6 text-4xl">groups</span>
                <h3 class="font-headline-md text-primary mb-2">Community Trust</h3>
                <p class="text-body-md text-on-surface-variant">Transparency in governance and accountability to our
                    local stakeholders.</p>
            </div>
            <!-- Small Card 2 -->
            <div
                class="md:col-span-4 bg-surface-container p-8 rounded-xl border border-outline-variant hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-primary mb-6 text-4xl">lightbulb</span>
                <h3 class="font-headline-md text-primary mb-2">Modern Innovation</h3>
                <p class="text-body-md text-on-surface-variant">Supporting tech-forward enterprises that create
                    high-value local employment.</p>
            </div>
            <!-- Small Card 3 -->
            <div
                class="md:col-span-4 bg-secondary-fixed p-8 rounded-xl flex items-center justify-between group cursor-pointer">
                <div>
                    <h3 class="font-headline-md text-primary mb-1">Join Us</h3>
                    <p class="text-body-md text-on-secondary-fixed-variant">Inquire about partnerships</p>
                </div>
                <span
                    class="material-symbols-outlined text-primary text-4xl group-hover:translate-x-2 transition-transform">arrow_forward</span>
            </div>
        </div>
    </section>
    <!-- Stats Section -->
    <section class="bg-primary text-white py-20 mt-stack-lg">
        <div class="max-w-7xl mx-auto px-8 grid grid-cols-2 lg:grid-cols-4 gap-12 text-center">
            <div>
                <p class="text-5xl font-serif font-black text-secondary-fixed mb-2">$140M+</p>
                <p class="text-slate-400 font-label-sm uppercase tracking-widest">Assets Under Management</p>
            </div>
            <div>
                <p class="text-5xl font-serif font-black text-secondary-fixed mb-2">45+</p>
                <p class="text-slate-400 font-label-sm uppercase tracking-widest">Active Partnerships</p>
            </div>
            <div>
                <p class="text-5xl font-serif font-black text-secondary-fixed mb-2">1.2k</p>
                <p class="text-slate-400 font-label-sm uppercase tracking-widest">Jobs Created</p>
            </div>
            <div>
                <p class="text-5xl font-serif font-black text-secondary-fixed mb-2">15yr</p>
                <p class="text-slate-400 font-label-sm uppercase tracking-widest">Strategic Vision</p>
            </div>
        </div>
    </section>
    <!-- Call to Action -->
    <section class="tonal-layering-with-stack-lg-padding px-8 bg-white relative">
        <div
            class="max-w-5xl mx-auto bg-surface-container-low rounded-2xl overflow-hidden shadow-2xl flex flex-col md:flex-row">
            <div class="p-12 md:w-3/5">
                <h2 class="font-headline-lg text-primary mb-6">Ready to Invest in Our Collective Future?</h2>
                <p class="text-body-lg text-on-surface-variant mb-8 leading-relaxed">Whether you are an
                    institutional partner or a local entrepreneur, Buffalo Narrows EDC provides the stable
                    foundation required for ambitious growth.</p>
                <form class="space-y-4">
                    <div class="relative">
                        <label class="block font-label-sm text-primary mb-1">NAME</label>
                        <input
                            class="w-full border-0 border-b-2 border-outline-variant focus:border-secondary transition-all py-2 bg-transparent outline-none"
                            type="text" />
                    </div>
                    <div class="relative">
                        <label class="block font-label-sm text-primary mb-1">EMAIL ADDRESS</label>
                        <input
                            class="w-full border-0 border-b-2 border-outline-variant focus:border-secondary transition-all py-2 bg-transparent outline-none"
                            type="email" />
                    </div>
                    <button
                        class="mt-8 bg-primary text-white px-10 py-4 rounded-lg font-bold shadow-lg hover:shadow-primary/20 transition-all">Submit
                        Inquiry</button>
                </form>
            </div>
            <div class="md:w-2/5 bg-primary relative min-h-[300px]">
                <img class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale hover:grayscale-0 transition-all duration-700"
                    data-alt="Professional financial analyst review documents in a sleek modern office setting with golden hour lighting"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxtz8lXMIwfZxiN3Yu7BXjn-HiTjvebkcnfHtYgCmwW1Q5oBR-DCWAhr2PO1gpYh_59fHCwo8ac-rL_MAQ6cXOux56ukV353q8i9og5dkNcB_-AHSlWKWGSxe0g5A5EhwCMC7AssXEBYqaRJuv4ovhp50oEBMkXmvHpiF55vz4sN0AIqetseOgFKRasYxdr-79iejul7kMd6ll_sBtV1VrcuoANXQuNkq2UK5TRMslvw1tT4NXyGRBPyu7cv93QJvO31CAcC4-feQ" />
                <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-8">
                    <div class="border-l-4 border-secondary-fixed pl-6">
                        <p class="text-white italic text-body-md">"The institution that builds today, secures
                            tomorrow."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection