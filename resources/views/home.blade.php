<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Photos Myrtle — Memories That Last</title>
    <meta name="description" content="Award-winning souvenir photography capturing the essence of memorable experiences at hospitality venues, beaches and national parks.">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind (Play CDN) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink:   '#0c0c0d',
                        coal:  '#16161a',
                        cream: '#f6f1e7',
                        gold:  '#c9a45c',
                        golddk:'#a8843f',
                    },
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans:  ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        html { -webkit-font-smoothing: antialiased; }
        .tracking-mega { letter-spacing: 0.35em; }
        .hero-slide { transition: opacity 1.2s ease-in-out; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .animate-marquee { animation: marquee 35s linear infinite; }
        .marquee-track:hover { animation-play-state: paused; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream text-ink font-sans antialiased">

{{-- ============================ NAVBAR ============================ --}}
<header id="nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex items-center justify-between h-20">
            <a href="#top" class="flex flex-col leading-none">
                <span class="font-serif text-2xl font-semibold tracking-wide">Photos</span>
                <span class="text-[10px] tracking-mega uppercase text-gold -mt-1">Myrtle</span>
            </a>

            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                <a href="#services"  class="nav-link hover:text-gold transition">Services</a>
                <a href="#portfolio" class="nav-link hover:text-gold transition">Portfolio</a>
                <a href="#about"     class="nav-link hover:text-gold transition">Who We Are</a>
                <a href="#partners"  class="nav-link hover:text-gold transition">Our Partners</a>
                <a href="#contact"   class="nav-link hover:text-gold transition">Let's Work Together</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="#contact" class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-full bg-ink text-cream text-sm font-medium hover:bg-gold hover:text-ink transition">Book Today</a>
                <button id="menuBtn" class="lg:hidden p-2" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobileMenu" class="lg:hidden hidden bg-ink/95 backdrop-blur text-cream">
        <nav class="flex flex-col px-6 py-4 gap-4 text-sm">
            <a href="#services"  class="py-1">Services</a>
            <a href="#portfolio" class="py-1">Portfolio</a>
            <a href="#about"     class="py-1">Who We Are</a>
            <a href="#partners"  class="py-1">Our Partners</a>
            <a href="#contact"   class="py-1">Let's Work Together</a>
            <a href="#contact"   class="mt-2 inline-flex justify-center px-5 py-2.5 rounded-full bg-gold text-ink font-medium">Book Today</a>
        </nav>
    </div>
</header>

{{-- ============================ HERO ============================ --}}
<section id="top" class="relative h-screen min-h-[640px] flex items-center justify-center text-center text-cream overflow-hidden">
    {{-- Slides --}}
    <div id="heroSlides" class="absolute inset-0">
        @foreach ([
            'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1920&q=80',
            'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80',
            'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
        ] as $i => $img)
            <div class="hero-slide absolute inset-0 bg-cover bg-center {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}"
                 data-slide="{{ $i }}"
                 style="background-image:url('{{ $img }}')"></div>
        @endforeach
        <div class="absolute inset-0 bg-gradient-to-b from-ink/60 via-ink/40 to-ink/80"></div>
    </div>

    <div class="relative z-10 px-6 max-w-4xl">
        <p class="text-xs sm:text-sm tracking-mega uppercase text-gold mb-6">Award-Winning Souvenir Photography</p>
        <h1 class="font-serif text-5xl sm:text-7xl md:text-8xl font-semibold leading-none mb-6">Memories<br><span class="italic text-gold">that last</span></h1>
        <p class="max-w-xl mx-auto text-base sm:text-lg text-cream/85 font-light mb-10">Capturing the essence of your most memorable experiences along the Grand Strand — at the table, on the boardwalk and across the Myrtle Beach shoreline.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#contact"   class="px-8 py-3.5 rounded-full bg-gold text-ink font-medium hover:bg-cream transition">Book Today</a>
            <a href="#portfolio" class="px-8 py-3.5 rounded-full border border-cream/50 text-cream font-medium hover:bg-cream hover:text-ink transition">View Portfolio</a>
        </div>
    </div>

    {{-- Dots --}}
    <div id="heroDots" class="absolute bottom-8 inset-x-0 flex justify-center gap-3 z-10">
        @for ($i = 0; $i < 3; $i++)
            <button class="hero-dot w-2.5 h-2.5 rounded-full bg-cream/40 transition" data-dot="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
        @endfor
    </div>
</section>

{{-- ============================ ABOUT ============================ --}}
<section id="about" class="py-24 sm:py-32 bg-cream">
    <div class="mx-auto max-w-6xl px-6 grid md:grid-cols-2 gap-14 items-center">
        <div class="relative">
            <img src="{{ asset('images/my-photo-logo.jpeg') }}" alt="MY Photo logo" class="rounded-2xl shadow-2xl w-full h-auto object-contain">
            <div class="absolute -bottom-6 -right-6 bg-ink text-cream rounded-2xl px-8 py-6 shadow-xl hidden sm:block">
                <p class="font-serif text-4xl font-semibold text-gold">5+</p>
                <p class="text-xs uppercase tracking-widest text-cream/70">Years of moments</p>
            </div>
        </div>
        <div>
            <p class="text-xs tracking-mega uppercase text-golddk mb-4">Who We Are</p>
            <h2 class="font-serif text-4xl sm:text-5xl font-semibold leading-tight mb-6">The award-winning souvenir photography company.</h2>
            <p class="text-lg text-ink/70 font-light leading-relaxed mb-5">We strive to create memorable moments together and make an impact in each and everyone's journey. Our foundation is our customers' loyalty.</p>
            <p class="text-ink/60 leading-relaxed mb-8">From hospitality venues and beachfront resorts to the Myrtle Beach boardwalk and oceanfront, our photographers are there to capture the moments that matter — and turn them into keepsakes you'll treasure forever.</p>
            <a href="#contact" class="inline-flex items-center gap-2 font-medium text-ink border-b-2 border-gold pb-1 hover:text-gold transition">
                Let's work together
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================ SERVICES ============================ --}}
<section id="services" class="py-24 sm:py-32 bg-ink text-cream">
    <div class="mx-auto max-w-7xl px-6">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <p class="text-xs tracking-mega uppercase text-gold mb-4">What We Do</p>
            <h2 class="font-serif text-4xl sm:text-5xl font-semibold">Services crafted around your story</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ([
                ['Souvenir Photography', 'On-site photography for restaurants, resorts and hospitality venues — guests leave with a printed keepsake of their visit.', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80'],
                ['Professional Photo Shoots', 'Families, couples, engagements and proposals — beautifully directed sessions on location or in studio.', 'https://images.unsplash.com/photo-1537633552985-df8429e8048b?auto=format&fit=crop&w=800&q=80'],
                ['Events', 'Birthday parties, family reunions and celebrations, with photo booth rentals and instant prints available.', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80'],
            ] as $s)
                <article class="group rounded-2xl overflow-hidden bg-coal ring-1 ring-white/5 hover:ring-gold/50 transition">
                    <div class="h-56 overflow-hidden">
                        <img src="{{ $s[2] }}" alt="{{ $s[0] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="p-8">
                        <h3 class="font-serif text-2xl font-semibold mb-3 group-hover:text-gold transition">{{ $s[0] }}</h3>
                        <p class="text-cream/60 text-sm leading-relaxed mb-6">{{ $s[1] }}</p>
                        <a href="#contact" class="text-sm font-medium text-gold inline-flex items-center gap-2">Learn more
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================ PORTFOLIO ============================ --}}
<section id="portfolio" class="py-24 sm:py-32 bg-cream">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12">
            <div>
                <p class="text-xs tracking-mega uppercase text-golddk mb-4">Portfolio</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-semibold">Moments we've captured</h2>
            </div>
            <a href="#contact" class="inline-flex items-center gap-2 font-medium border-b-2 border-gold pb-1 hover:text-gold transition self-start">Buy digital pictures</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ([
                'photo-1519225421980-715cb0215aed','photo-1511285560929-80b456fea0bc','photo-1469371670807-013ccf25f16a',
                'photo-1465495976277-4387d4b0b4c6','photo-1520854221256-17451cc331bf','photo-1606800052052-a08af7148866',
                'photo-1525258946800-98cfd641d0de','photo-1583939003579-730e3918a45a',
            ] as $i => $id)
                <div class="overflow-hidden rounded-xl {{ $i % 3 === 0 ? 'row-span-2 aspect-[3/4]' : 'aspect-square' }} group">
                    <img src="https://images.unsplash.com/{{ $id }}?auto=format&fit=crop&w=600&q=80" alt="Portfolio image" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================ PARTNERS (marquee) ============================ --}}
{{--<section id="partners" class="py-20 bg-coal text-cream overflow-hidden">--}}
{{--    <div class="mx-auto max-w-7xl px-6 text-center mb-12">--}}
{{--        <p class="text-xs tracking-mega uppercase text-gold mb-3">Our Partners</p>--}}
{{--        <h2 class="font-serif text-3xl sm:text-4xl font-semibold">Trusted by the hospitality industry</h2>--}}
{{--    </div>--}}

{{--    <div class="relative">--}}
{{--        <div class="marquee-track flex w-max animate-marquee gap-16 items-center opacity-70">--}}
{{--            @php $partners = ['Oceanfront Resort','The Grand Hotel','Beachcomber','Pinnacle Lodge','Marina Bay','Sunset Grille','Coastal Inn','Summit Parks','Harbor House','Azure Spa']; @endphp--}}
{{--            @foreach (array_merge($partners, $partners) as $p)--}}
{{--                <span class="font-serif text-2xl sm:text-3xl whitespace-nowrap text-cream/80">{{ $p }}</span>--}}
{{--            @endforeach--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</section>--}}

{{-- ============================ AWARDS / MEMBERSHIPS ============================ --}}
<section class="py-20 bg-cream">
    <div class="mx-auto max-w-5xl px-6 text-center">
        <p class="text-xs tracking-mega uppercase text-golddk mb-10">Memberships &amp; Awards</p>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
            @foreach ([
                ['Award-Winning','Souvenir Photography'],
                ['PPA','Member'],
                ['5-Star','Customer Rated'],
                ['Certified','Hospitality Partner'],
            ] as $a)
                <div class="flex flex-col items-center gap-3">
                    <svg class="w-12 h-12 text-gold" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75 12 21l-4.5-2.25M16.5 18.75V14m0 4.75 3-1.5m-7.5-1.5a5.25 5.25 0 1 0 0-10.5 5.25 5.25 0 0 0 0 10.5Zm-4.5 1.5V14m0 4.75-3-1.5"/></svg>
                    <div>
                        <p class="font-serif text-lg font-semibold leading-tight">{{ $a[0] }}</p>
                        <p class="text-xs uppercase tracking-widest text-ink/50">{{ $a[1] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================ NEWSLETTER ============================ --}}
{{--<section id="newsletter" class="py-24 bg-ink text-cream">--}}
{{--    <div class="mx-auto max-w-3xl px-6 text-center">--}}
{{--        <p class="text-xs tracking-mega uppercase text-gold mb-4">Stay in the picture</p>--}}
{{--        <h2 class="font-serif text-4xl sm:text-5xl font-semibold mb-4">Get <span class="text-gold">10% off</span> your first photoshoot</h2>--}}
{{--        <p class="text-cream/60 mb-10">Join our newsletter for exclusive offers, behind-the-scenes moments and early access to seasonal sessions.</p>--}}

{{--        @if (session('subscribed'))--}}
{{--            <div class="mb-6 rounded-full bg-gold/15 text-gold px-6 py-3 text-sm">{{ session('subscribed') }}</div>--}}
{{--        @endif--}}

{{--        <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">--}}
{{--            @csrf--}}
{{--            <input type="email" name="email" required placeholder="your@email.com"--}}
{{--                   class="flex-1 px-6 py-3.5 rounded-full bg-coal text-cream placeholder-cream/40 ring-1 ring-white/10 focus:ring-gold focus:outline-none">--}}
{{--            <button class="px-8 py-3.5 rounded-full bg-gold text-ink font-medium hover:bg-cream transition whitespace-nowrap">Claim 10% Off</button>--}}
{{--        </form>--}}
{{--        @error('email') <p class="mt-3 text-sm text-red-400">{{ $message }}</p> @enderror--}}
{{--    </div>--}}
{{--</section>--}}

{{-- ============================ CONTACT ============================ --}}
<section id="contact" class="py-24 sm:py-32 bg-cream">
    <div class="mx-auto max-w-6xl px-6 grid md:grid-cols-2 gap-16">
        <div>
            <p class="text-xs tracking-mega uppercase text-golddk mb-4">Let's Work Together</p>
            <h2 class="font-serif text-4xl sm:text-5xl font-semibold mb-6 leading-tight">Tell us about your moment.</h2>
            <p class="text-ink/60 leading-relaxed mb-10">Whether you're a hospitality partner or planning a personal shoot, we'd love to hear from you.</p>

            <ul class="space-y-5 text-sm">
{{--                <li class="flex items-center gap-4">--}}
{{--                    <span class="w-10 h-10 rounded-full bg-ink text-gold flex items-center justify-center shrink-0">--}}
{{--                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>--}}
{{--                    </span>--}}
{{--                    <a href="mailto:contact@thehollywoodpictures.com" class="hover:text-gold transition">contact@thehollywoodpictures.com</a>--}}
{{--                </li>--}}
                <li class="flex items-center gap-4">
                    <span class="w-10 h-10 rounded-full bg-ink text-gold flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                    </span>
                    <a href="tel:+18438000030" class="hover:text-gold transition">+1 (843) 800-0030</a>
                </li>
                <li class="flex items-center gap-4">
                    <span class="w-10 h-10 rounded-full bg-ink text-gold flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </span>
                    <span>5301 S kings hwy, Myrtle Beach, SC 29575</span>
                </li>
            </ul>
        </div>

{{--        <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10">--}}
{{--            @if (session('contacted'))--}}
{{--                <div class="mb-6 rounded-xl bg-gold/15 text-golddk px-5 py-3 text-sm">{{ session('contacted') }}</div>--}}
{{--            @endif--}}
{{--            <form action="{{ route('contact') }}" method="POST" class="space-y-5">--}}
{{--                @csrf--}}
{{--                <div>--}}
{{--                    <label class="block text-xs uppercase tracking-widest text-ink/50 mb-2">Name</label>--}}
{{--                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-lg bg-cream/60 ring-1 ring-ink/10 focus:ring-gold focus:outline-none">--}}
{{--                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <label class="block text-xs uppercase tracking-widest text-ink/50 mb-2">Email</label>--}}
{{--                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-lg bg-cream/60 ring-1 ring-ink/10 focus:ring-gold focus:outline-none">--}}
{{--                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <label class="block text-xs uppercase tracking-widest text-ink/50 mb-2">Message</label>--}}
{{--                    <textarea name="message" rows="4" required class="w-full px-4 py-3 rounded-lg bg-cream/60 ring-1 ring-ink/10 focus:ring-gold focus:outline-none">{{ old('message') }}</textarea>--}}
{{--                    @error('message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror--}}
{{--                </div>--}}
{{--                <button class="w-full py-3.5 rounded-full bg-ink text-cream font-medium hover:bg-gold hover:text-ink transition">Send Message</button>--}}
{{--            </form>--}}
{{--        </div>--}}
    </div>
</section>

{{-- ============================ FOOTER ============================ --}}
<footer class="bg-ink text-cream pt-20 pb-10">
    <div class="mx-auto max-w-7xl px-6">
        <div class="grid md:grid-cols-4 gap-12 mb-16">
            <div class="md:col-span-1">
                <span class="font-serif text-3xl font-semibold">Photos</span>
                <span class="block text-[10px] tracking-mega uppercase text-gold">Myrtle</span>
                <p class="mt-5 text-sm text-cream/50 leading-relaxed">Memories that last. Award-winning souvenir photography.</p>
            </div>

            <div>
                <h4 class="text-xs uppercase tracking-widest text-cream/40 mb-5">Explore</h4>
                <ul class="space-y-3 text-sm text-cream/70">
                    <li><a href="#services"  class="hover:text-gold transition">Services</a></li>
                    <li><a href="#portfolio" class="hover:text-gold transition">Portfolio</a></li>
                    <li><a href="#about"     class="hover:text-gold transition">Who We Are</a></li>
{{--                    <li><a href="#partners"  class="hover:text-gold transition">Our Partners</a></li>--}}
                </ul>
            </div>

{{--            <div>--}}
{{--                <h4 class="text-xs uppercase tracking-widest text-cream/40 mb-5">Get In Touch</h4>--}}
{{--                <ul class="space-y-3 text-sm text-cream/70">--}}
{{--                    <li><a href="#contact" class="hover:text-gold transition">Let's Work Together</a></li>--}}
{{--                    <li><a href="#contact" class="hover:text-gold transition">Become a Partner</a></li>--}}
{{--                    <li><a href="#newsletter" class="hover:text-gold transition">Buy Digital Pictures</a></li>--}}
{{--                </ul>--}}
{{--            </div>--}}

            <div>
                <h4 class="text-xs uppercase tracking-widest text-cream/40 mb-5">Follow</h4>
                <div class="flex flex-wrap gap-3">
                    @foreach (['Instagram'] as $social)
                        <a href="https://www.instagram.com/photosmyrtle?igsh=MTE1dXkxMzhmMWd0bw==" class="px-3 py-1.5 rounded-full text-xs ring-1 ring-white/15 text-cream/70 hover:bg-gold hover:text-ink hover:ring-gold transition">{{ $social }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row justify-between gap-3 text-xs text-cream/40">
            <p>&copy; {{ date('Y') }} Photos Myrtle. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-cream transition">Privacy Policy</a>
                <a href="#" class="hover:text-cream transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

{{-- ============================ SCRIPTS ============================ --}}
<script>
    // Sticky nav background on scroll
    const nav = document.getElementById('nav');
    const onScroll = () => {
        if (window.scrollY > 40) {
            nav.classList.add('bg-cream/95', 'backdrop-blur', 'shadow-sm', 'text-ink');
        } else {
            nav.classList.remove('bg-cream/95', 'backdrop-blur', 'shadow-sm', 'text-ink');
        }
    };
    window.addEventListener('scroll', onScroll); onScroll();

    // Mobile menu
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    mobileMenu?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileMenu.classList.add('hidden')));

    // Hero carousel
    const slides = [...document.querySelectorAll('.hero-slide')];
    const dots = [...document.querySelectorAll('.hero-dot')];
    let current = 0;
    const show = (i) => {
        slides.forEach((s, idx) => s.style.opacity = idx === i ? '1' : '0');
        dots.forEach((d, idx) => d.classList.toggle('bg-gold', idx === i));
        dots.forEach((d, idx) => d.classList.toggle('bg-cream/40', idx !== i));
        current = i;
    };
    dots.forEach((d, i) => d.addEventListener('click', () => show(i)));
    show(0);
    setInterval(() => show((current + 1) % slides.length), 5000);
</script>
</body>
</html>
