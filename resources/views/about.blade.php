@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-[614px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover grayscale-[20%] brightness-50"
                data-alt="stately modern office building with large glass windows reflecting a majestic sunset over a northern boreal forest landscape"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6IIIGg0k_c_ni08ufTGA2c_g1enN6oZkSRk2hA53XU0fY3PdjU2FNpoMlqOPFCQDNZ9bszN5qg2sX1FeAu4KiEgYRb6UCESJfa98RovNSWWvqUUjFKJI_BLBuJ2yaYTbMM8-_kwRDj88FUmV27ci00E2ocszNGPImV32bu7rS9atYKgRCNvV1BdhhfVB1hfASkw9yQ24SRG3vOGRmJd_T4G-sKbIPi6FI17TyT-OfZTfr2iH4NS3M1kb5LsfD7UuFnax8y1Tic6M" />
            <div class="absolute inset-0 bg-gradient-to-r from-primary to-transparent opacity-80"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
            <div class="max-w-2xl">
                <span class="text-yellow-500 font-bold tracking-widest text-sm uppercase mb-4 block">Institutional
                    Stability</span>
                <h1 class="font-headline-xl text-white mb-6">Building the Future of Buffalo Narrows</h1>
                <p class="font-body-lg text-slate-200 leading-relaxed">The Buffalo Narrows Economic Development Corporation
                    is dedicated to fostering sustainable growth, community prosperity, and industrial excellence in
                    Saskatchewan's northern frontier.</p>
            </div>
        </div>
    </section>
    <!-- Mission & Values (Bento Layout) -->
    <section class="max-w-7xl mx-auto px-8 py-stack-lg">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <div
                class="md:col-span-8 bg-surface-container border-t-4 border-secondary p-12 shadow-sm relative overflow-hidden group">
                <div class="relative z-10">
                    <h2 class="font-headline-lg text-primary mb-6">Our Mission</h2>
                    <p class="font-body-lg text-on-surface-variant leading-relaxed max-w-xl">
                        To empower the residents and businesses of Buffalo Narrows through strategic investments,
                        institutional transparency, and sustainable economic initiatives that honor our heritage while
                        embracing the global marketplace.
                    </p>
                </div>
                <span
                    class="material-symbols-outlined text-[120px] absolute -right-8 -bottom-8 text-primary/5 group-hover:scale-110 transition-transform duration-700">account_balance</span>
            </div>
            <div class="md:col-span-4 bg-primary text-white p-12 flex flex-col justify-center">
                <h3 class="font-headline-md text-secondary-fixed mb-4">Integrity First</h3>
                <p class="text-primary-fixed-dim font-body-md">We uphold the highest standards of financial governance and
                    ethical leadership in every venture we pursue.</p>
            </div>
            <div class="md:col-span-4 bg-surface-container-high p-12 flex flex-col justify-between">
                <div>
                    <span class="material-symbols-outlined text-secondary text-4xl mb-6">diversity_3</span>
                    <h3 class="font-headline-md text-primary mb-4">Community Focused</h3>
                </div>
                <p class="text-on-surface-variant font-body-md">Ensuring that local voices are the architects of our
                    regional economic expansion.</p>
            </div>
            <div class="md:col-span-8 relative group overflow-hidden">
                <img class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-105"
                    data-alt="industrial architectural details of a modern manufacturing facility with high-tech equipment and warm lighting"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCVTnBsKeQJHvjw2cWvZQXGh8APUx1QN8Lq-tSHc5W6KJrfc-D_fT947JUJOBwuF9z_eq2ILIZyAIGDMEWR5X1skQoAgWYYU6nEMqIYreFJd900uVcHFnl178AG3arPLKOawFonmZI0jPujCS6GTxSa3UOYgUXPvv_FExf9K-h5y-Oio1vbGLRs3r8ersiHwTtM_MKnnSHEpIeCN8bJlnjyG_FVL1VtF2jgx4gRRoHA7ztQ4mOZu4Ws-GKvZn3CRSPYlU_Z8jrRh-M" />
                <div class="absolute inset-0 bg-primary/40 group-hover:bg-primary/20 transition-colors"></div>
                <div class="absolute bottom-8 left-8">
                    <p class="text-white font-headline-md">Industrial Innovation</p>
                </div>
            </div>
        </div>
    </section>
    <!-- History Timeline (Asymmetric) -->
    <section class="bg-surface-container-lowest py-stack-lg">
        <div class="max-w-7xl mx-auto px-8">
            <div class="mb-16 text-center max-w-2xl mx-auto">
                <h2 class="font-headline-xl text-primary mb-4">Our History</h2>
                <div class="h-1 w-24 bg-secondary mx-auto"></div>
            </div>
            <div class="relative space-y-24">
                <!-- Vertical Line -->
                <div class="absolute left-1/2 top-0 bottom-0 w-px bg-outline-variant hidden md:block"></div>
                <!-- 1994 -->
                <div class="flex flex-col md:flex-row items-center gap-12 relative">
                    <div class="md:w-1/2 text-right">
                        <span class="text-secondary font-black text-6xl opacity-20 block mb-4">1994</span>
                        <h3 class="font-headline-md text-primary mb-2">Foundation</h3>
                        <p class="font-body-md text-on-surface-variant">The Buffalo Narrows EDC was established to manage
                            municipal resources and drive regional development projects, focused on local sustainability.
                        </p>
                    </div>
                    <div class="w-4 h-4 bg-primary border-4 border-secondary-fixed rounded-full z-10 hidden md:block"></div>
                    <div class="md:w-1/2">
                        <img class="w-full aspect-video object-cover grayscale shadow-lg"
                            data-alt="monochrome vintage photograph of a small municipal office building with historical charm"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA6vnX7KxOV5jVX4zJ1HhnYCGzl8n-kO2NBOI1Kn2ufOHxyUEYsch5HDBrTxwl3YFZXPBAuALkOJCu_d9CJJ-LtUWPG0_TBMvyqQdeiFOvp6f9gyld76kaK448JEn9NpKjQu7Wwo60Gz2dRaFiZK8MWMTvWid0egYrQKtpd80HgdpUCvLgMlDPkUmWsiPGNtTmewS7QP-0Ne8AM4s1Xzi8-w7FRnXJr73F8hGI9wtpo4FiAedqaV0RxDmXnfqbeihwxCbieygzo4NA" />
                    </div>
                </div>
                <!-- 2012 -->
                <div class="flex flex-col md:flex-row-reverse items-center gap-12 relative">
                    <div class="md:w-1/2 text-left">
                        <span class="text-secondary font-black text-6xl opacity-20 block mb-4">2012</span>
                        <h3 class="font-headline-md text-primary mb-2">Industrial Pivot</h3>
                        <p class="font-body-md text-on-surface-variant">Expansion into institutional partnerships and heavy
                            industry services, marking a new era of financial scale and operational complexity.</p>
                    </div>
                    <div class="w-4 h-4 bg-primary border-4 border-secondary-fixed rounded-full z-10 hidden md:block"></div>
                    <div class="md:w-1/2">
                        <img class="w-full aspect-video object-cover shadow-lg"
                            data-alt="modern industrial factory floor with high-end machinery and professional workers in safety gear"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBTSIU7HiJK79OhI5SuoESwnGWXGDARqs4jnvoeqXgWsUtClVtp63PV4fn0QpLciHGm8WOHfMjYQd1UlkuzxUUG52YpDdMLlTOZjPFYpnB0o0N4RRGiSbNCH9lIDJnPj7fUMkve3Q7FTvouDRx7mhVpU2DDSD4JZrP7EScyk1xPO9-hftg9cJ1EklMYoF6rDy7mJ-LYH0M3vdNYujyyH2nXjG-1rhlHbESfWPdbeELcbtyoImuNFOD5g0yYNRWKn3I6SSA5zQ2ffC8" />
                    </div>
                </div>
                <!-- Today -->
                <div class="flex flex-col md:flex-row items-center gap-12 relative">
                    <div class="md:w-1/2 text-right">
                        <span class="text-secondary font-black text-6xl opacity-20 block mb-4">Present</span>
                        <h3 class="font-headline-md text-primary mb-2">The Digital Horizon</h3>
                        <p class="font-body-md text-on-surface-variant">Integrating advanced technology and global financial
                            models to ensure Buffalo Narrows remains a leader in the Saskatchewan North.</p>
                    </div>
                    <div class="w-4 h-4 bg-primary border-4 border-secondary-fixed rounded-full z-10 hidden md:block"></div>
                    <div class="md:w-1/2">
                        <div
                            class="bg-primary-container p-8 text-on-primary-container h-full flex flex-col justify-center shadow-lg border-l-4 border-secondary">
                            <span class="material-symbols-outlined text-secondary text-5xl mb-4">rocket_launch</span>
                            <p class="font-headline-md">Modernizing our future with institutional stability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Leadership -->
    <section class="max-w-7xl mx-auto px-8 py-stack-lg">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
            <div class="max-w-2xl">
                <h2 class="font-headline-xl text-primary mb-4">Executive Leadership</h2>
                <p class="font-body-lg text-on-surface-variant">Driven by a board of directors with centuries of combined
                    experience in governance, finance, and industrial operations.</p>
            </div>
            <button
                class="border-2 border-secondary text-secondary px-8 py-3 font-bold hover:bg-secondary hover:text-white transition-all uppercase tracking-widest text-xs">
                View Full Board
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Leader 1 -->
            <div class="group">
                <div class="relative overflow-hidden mb-6 aspect-[4/5]">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
                        data-alt="professional portrait of a senior male executive in a sharp navy suit with a confident, welcoming expression"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYJUl_I5SAWHNETICuaREdUt--GhTWjd3sUzgk71oGKn_qQzCo4knYqsOAkH4LBH2pUr9j9hxFilO1Le5-SAG1i6JFeIEEOly0QrzlIxx0OwBsWYMPFtJtli4RN7RjixRqNSzUPohtnEEpLybVid5iK5FdzyML3znt2h_iEprfvrZ269eR2ZtRRhxIjoclexAZsMt2U0GtECK2E18Ydj4OaXFDYioCUbXCiiN9K-NcVqptNX6WtRfNZ9U08IsrCldeUlxmvJ2dSpo" />
                    <div
                        class="absolute bottom-0 left-0 right-0 bg-primary/90 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-primary-fixed-dim text-sm italic">"Our commitment to the north is unwavering. We
                            build for generations, not quarters."</p>
                    </div>
                </div>
                <h4 class="font-headline-md text-primary">Chief Executive Officer</h4>
                <p class="text-secondary font-bold text-sm tracking-tighter uppercase mb-2">Executive Leadership</p>
            </div>
            <!-- Leader 2 -->
            <div class="group">
                <div class="relative overflow-hidden mb-6 aspect-[4/5]">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
                        data-alt="professional portrait of a confident female business leader in a stylish blazer with a blurred modern office background"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYGY6OjBrUEhVAd1rXX1UDYGaIn8JqH1_E98ORzkH97trRv9n_3pBneDryMCLWFAqi4OdfHWBJnLZcVrfrlpq_BN80deFG9D8Quvlv8GrwPGt2UuhJh8AfxgcxljMzzu_-eRURex4tE_EmTaDKQrmEEJO71Zy5IYu7QfYxJTN54XRXRsaGVOd0wJXkcWknlaIFr4oZJKQ-wq4Vs-Tw4GMDTGgQ-UFn7uC6kZAjpOC5gl_2VUjChEVeMjO61VOB-iIqu7FWR3DI3PM" />
                    <div
                        class="absolute bottom-0 left-0 right-0 bg-primary/90 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-primary-fixed-dim text-sm italic">"Governance is the bedrock of institutional trust.
                            We lead with transparency."</p>
                    </div>
                </div>
                <h4 class="font-headline-md text-primary">Director of Finance</h4>
                <p class="text-secondary font-bold text-sm tracking-tighter uppercase mb-2">Corporate Governance</p>
            </div>
            <!-- Leader 3 -->
            <div class="group">
                <div class="relative overflow-hidden mb-6 aspect-[4/5]">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
                        data-alt="professional portrait of a male director in a charcoal suit, arms crossed, exuding authority and institutional expertise"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD970TA6RlUZB-sUBP5-7_5F9KWxYu34K5uDQV0qza1rdu_ZLcsc_2PgrCXIz1CI6esCejA-ee25xwumOk0G7Y3N8AFxktsKsd3fiEeDi2Cug7pt87nZlaJ0v7qs5YdPemdwedNDjoMqJk3PT-FJ3znegP8AJwHykexaZEnMvCCAaUojwGlVYzmZ8b7xPvDa0k5E6kXtgRRIUUkFYfgQzQeTCzkpGV3RnHosMfThbPX9uTjGbNrfn1wI_or-fHjp8wpxD9cXBestu4" />
                    <div
                        class="absolute bottom-0 left-0 right-0 bg-primary/90 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-primary-fixed-dim text-sm italic">"Scaling industry through community-first
                            strategies creates lasting value."</p>
                    </div>
                </div>
                <h4 class="font-headline-md text-primary">Head of Industrial Strategy</h4>
                <p class="text-secondary font-bold text-sm tracking-tighter uppercase mb-2">Operations</p>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="bg-primary py-24 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-secondary-container/10 -skew-x-12 translate-x-1/2"></div>
        <div class="max-w-7xl mx-auto px-8 relative z-10 text-center">
            <h2 class="font-headline-xl text-white mb-8">Ready to Partner with Us?</h2>
            <div class="flex flex-wrap justify-center gap-6">
                <button
                    class="bg-secondary text-white px-10 py-4 font-bold text-lg hover:bg-on-secondary-container transition-all">
                    Investment Opportunities
                </button>
                <button
                    class="bg-transparent border-2 border-primary-fixed text-primary-fixed px-10 py-4 font-bold text-lg hover:bg-primary-fixed hover:text-primary transition-all">
                    Get in Touch
                </button>
            </div>
        </div>
    </section>
@endsection