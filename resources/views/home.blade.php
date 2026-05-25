<x-layouts.app title="Home"
    metaDescription="PRF Fashion is a trusted garment manufacturing and wholesale company in Bangladesh specializing in shirts, polo shirts, and T-shirt production for fashion brands, retailers, and wholesale buyers."
    :transparent-nav="true">
    <section class="relative flex min-h-screen items-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('/web-image/home page/hero.webp') }}" alt="hero"
                class="h-full w-full scale-105 object-cover" loading="eager" decoding="async">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="pointer-events-none absolute -left-24 top-24 h-72 w-72 rounded-full bg-emerald/20 blur-3xl animate-float"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute bottom-10 right-0 h-96 w-96 rounded-full bg-mint/10 blur-3xl animate-float"
                style="animation-delay: 1.2s" aria-hidden="true"></div>
        </div>
        <div class="relative mx-auto flex max-w-7xl flex-col gap-10 px-4 pb-24 pt-40 sm:px-6 lg:px-8 lg:pb-32 lg:pt-44">
            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">Bangladesh garment
                manufacturing partner</p>
            <div class="reveal max-w-4xl space-y-6" style="transition-delay: 80ms">
                <h1 class="font-serif text-4xl leading-tight text-balance text-mint sm:text-5xl lg:text-6xl">
                    Reliable Apparel Manufacturing & Wholesale Solutions
                </h1>
                <p class="max-w-2xl text-lg leading-relaxed text-mint/85 sm:text-xl">
                    PRF Fashion provides custom apparel manufacturing and private-label production for shirts, polo
                    shirts, and T-shirts — supporting fashion brands, retailers, and wholesale buyers across Bangladesh.
                </p>
            </div>
            <div class="reveal flex flex-wrap gap-4" style="transition-delay: 140ms">
                <a href="{{ route('facilities') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-emerald px-6 py-3 text-sm font-semibold text-primary shadow-glow-sm transition hover:bg-forest hover:text-mint focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/50">
                    Explore Our Facilities
                </a>
                <a href="{{ route('sustainability') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-mint px-6 py-3 text-sm font-semibold text-mint transition hover:bg-forest focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40">
                    Our Production Standards
                </a>
            </div>
        </div>
    </section>

    <section class="relative bg-primary py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald/40 to-transparent"
            aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex max-w-3xl flex-col gap-4">
                <h2 class="font-serif text-3xl text-emerald sm:text-4xl">Company overview</h2>
                <p class="text-base leading-relaxed text-mint/80">
                    PRF Fashion is a Bangladesh-based garment manufacturing and wholesale company focused on delivering
                    quality apparel production, dependable service, and scalable manufacturing support for growing
                    fashion businesses.
                </p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['label' => 'Years of industry experience', 'suffix' => '+', 'value' => 30, 'note' => 'Combined garment manufacturing expertise'], ['label' => 'Dedicated workforce', 'suffix' => '+', 'value' => 200, 'note' => 'Skilled production professionals'], ['label' => 'Monthly production capacity', 'suffix' => 'K+', 'value' => 80, 'note' => 'Garments manufactured every month'], ['label' => 'Monthly business turnover', 'suffix' => 'Cr+', 'value' => 1, 'note' => 'Estimated monthly revenue']] as $stat)
                    <article class="reveal glass-panel glass-panel-hover rounded-2xl p-8">
                        <p class="text-xs font-semibold uppercase tracking-widest text-emerald">{{ $stat['label'] }}</p>
                        <p class="mt-6 font-serif text-4xl text-mint sm:text-5xl">
                            <span data-counter="{{ $stat['value'] }}">0</span>{{ $stat['suffix'] }}
                        </p>
                        <p class="mt-4 text-sm text-mint/70">{{ $stat['note'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-forest py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl space-y-4">
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">Manufacturing facilities</h2>
                    <p class="text-base leading-relaxed text-mint/80">
                        Our production facility is equipped to manage bulk garment manufacturing with consistent quality
                        standards, experienced manpower, and efficient production management.
                    </p>
                </div>

                <a href="{{ route('facilities') }}"
                    class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-emerald transition hover:text-mint lg:mt-0">
                    View facility details
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="mt-14 grid gap-8 lg:grid-cols-2">
                @foreach ([
        [
            'title' => 'Men’s Shirt Production',
            'capacity' => '30K+ pcs / month',
            'lines' => 'Bulk manufacturing support',
            'badges' => ['Quality Control', 'Bulk Orders'],
            'img' => asset('web-image/home page/1_ Shirt.webp'),
        ],

        [
            'title' => 'Polo Shirt Manufacturing',
            'capacity' => '20K+ pcs / month',
            'lines' => 'Flexible production system',
            'badges' => ['Wholesale Supply', 'Custom Orders'],
            'img' => asset('web-image/home page/2_ Polo-01.webp'),
        ],

        [
            'title' => 'Ladies’ Apparel Production',
            'capacity' => '15K+ pcs / month',
            'lines' => 'Fashion-focused manufacturing',
            'badges' => ['Retail Support', 'Quality Fabric'],
            'img' => asset('web-image/home page/3_ladis.webp'),
        ],

        [
            'title' => 'T-Shirt Manufacturing Unit',
            'capacity' => '15K+ pcs / month',
            'lines' => 'Scalable production process',
            'badges' => ['Timely Delivery', 'Production Efficiency'],
            'img' => asset('web-image/home page/3_t_shart.webp'),
        ],
    ] as $facility)
                    <article
                        class="reveal group relative overflow-hidden rounded-2xl border border-mint/15 bg-primary/40 shadow-glow-sm">
                        <div class="relative h-72 overflow-hidden">
                            <img src="{{ $facility['img'] }}" alt=""
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy" decoding="async">

                            <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/20 to-transparent">
                            </div>

                            {{--  <div
                                class="absolute inset-x-0 bottom-0 translate-y-2 p-8 opacity-90 transition duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                                <div class="rounded-xl border border-mint/20 bg-primary/80 p-5 backdrop-blur-md">
                                    <p class="text-xs uppercase tracking-widest text-emerald">Production Features</p>

                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($facility['badges'] as $badge)
                                            <span
                                                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint">{{ $badge }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>  --}}
                        </div>

                        <div class="space-y-3 p-8">
                            <h3 class="font-serif text-2xl text-mint">{{ $facility['title'] }}</h3>

                            <div class="flex flex-wrap gap-6 text-sm text-mint/75">
                                <p><span class="text-emerald">Capacity</span> · {{ $facility['capacity'] }}</p>
                                <p><span class="text-emerald">Service</span> · {{ $facility['lines'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-primary py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald">Specialty service</p>
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">Embroidery & Finishing</h2>
                    <p class="text-base leading-relaxed text-mint/80">
                        Precision embroidery and detailed finishing services for branding, logos, and decorative
                        elements — applied directly in-house to maintain quality and turnaround standards.
                    </p>
                </div>
            </div>

            {{-- Video --}}
            <div class="reveal mt-14 overflow-hidden rounded-2xl border border-mint/15 shadow-glow-sm">
                <div class="relative">
                    <video data-autoplay-video src="{{ asset('web-image/embroidery/embroidery-3.mp4') }}" muted=true
                        loop playsinline preload="metadata" class="w-full object-cover" style="max-height: 520px;"
                        aria-label="Embroidery process demonstration">
                    </video>
                    <div
                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-primary/60 via-transparent to-transparent">
                    </div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-emerald/40 bg-primary/70 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-emerald backdrop-blur-sm">
                            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald"></span>
                            In-House Embroidery Process
                        </span>
                    </div>
                </div>
            </div>

            {{-- 2 Images --}}
            <div class="mt-8 grid gap-8 sm:grid-cols-2">
                <article
                    class="reveal group relative overflow-hidden rounded-2xl border border-mint/15 bg-forest/40 shadow-glow-sm">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('web-image/embroidery/embroidery-1.jpeg') }}" alt="Embroidery detail work"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/10 to-transparent">
                        </div>
                    </div>
                    <div class="space-y-2 p-8">
                        <h3 class="font-serif text-2xl text-mint">Logo & Brand Embroidery</h3>
                        <p class="text-sm leading-relaxed text-mint/70">Custom thread embroidery for brand logos,
                            labels, and decorative patterns with precision stitch control.</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span
                                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint">High
                                Detail</span>
                            <span
                                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint">Custom
                                Design</span>
                        </div>
                    </div>
                </article>

                <article
                    class="reveal group relative overflow-hidden rounded-2xl border border-mint/15 bg-forest/40 shadow-glow-sm">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('web-image/embroidery/embroidery-2.jpeg') }}"
                            alt="Embroidery finishing work"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/10 to-transparent">
                        </div>
                    </div>
                    <div class="space-y-2 p-8">
                        <h3 class="font-serif text-2xl text-mint">Decorative Finishing</h3>
                        <p class="text-sm leading-relaxed text-mint/70">Specialty finishing techniques for polo shirts,
                            T-shirts, and formal wear — elevating product presentation and value.</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span
                                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint">In-House</span>
                            <span
                                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint">Bulk
                                Ready</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-forest py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-14 lg:grid-cols-12 lg:items-start">
                <div class="reveal lg:col-span-5">
                    <h2 class="font-serif text-3xl text-emerald sm:text-4xl">Why businesses choose PRF Fashion</h2>

                    <p class="mt-6 text-base leading-relaxed text-mint/80">
                        We combine garment manufacturing expertise, production efficiency, and dependable service to
                        support fashion brands, retailers, and wholesale businesses with confidence.
                    </p>

                    <div class="mt-10 grid grid-cols-2 gap-6 text-sm text-mint/80">
                        @foreach ([['t' => 'Experienced team', 'd' => '30+ years combined expertise'], ['t' => 'Bulk production', 'd' => 'Scalable manufacturing support'], ['t' => 'Quality assurance', 'd' => 'Strict production monitoring'], ['t' => 'Wholesale service', 'd' => 'Efficient market supply'], ['t' => 'Reliable delivery', 'd' => 'Production timeline management'], ['t' => 'Competitive pricing', 'd' => 'Cost-effective manufacturing']] as $item)
                            <div class="rounded-xl border border-mint/15 bg-primary/60 p-4">
                                <p class="font-semibold text-mint">{{ $item['t'] }}</p>
                                <p class="mt-2 text-xs text-mint/65">{{ $item['d'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reveal space-y-8 lg:col-span-7">
                    @foreach ([['label' => 'Production efficiency', 'pct' => 95], ['label' => 'Order fulfillment capability', 'pct' => 90], ['label' => 'Quality control performance', 'pct' => 92], ['label' => 'Client satisfaction focus', 'pct' => 96]] as $row)
                        <div>
                            <div class="flex items-baseline justify-between gap-4">
                                <p class="text-sm font-semibold text-mint">{{ $row['label'] }}</p>
                                <p class="font-serif text-3xl text-emerald"><span
                                        data-counter="{{ $row['pct'] }}">0</span>%</p>
                            </div>

                            <div class="mt-3 h-2 rounded-full bg-forest/60">
                                <div class="h-2 rounded-full bg-emerald transition-[width] duration-1000 ease-out"
                                    data-bar="{{ $row['pct'] }}" style="width:0"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-forest py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal max-w-3xl space-y-4">
                <h2 class="font-serif text-3xl text-mint sm:text-4xl">Trusted business relationships</h2>

                <p class="text-base leading-relaxed text-mint/80">
                    PRF Fashion proudly works with fashion brands and retail businesses across Bangladesh, delivering
                    quality apparel products and dependable manufacturing support.
                </p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                @foreach (['Umbrella', 'Joe’s', 'Inspire', 'Inspire Manz Shop', 'Azran'] as $cert)
                    <article
                        class="reveal glass-panel glass-panel-hover flex min-h-[9rem] flex-col justify-between rounded-2xl p-6 text-center">
                        <p class="font-serif text-xl text-emerald">{{ $cert }}</p>
                        <p class="text-xs uppercase tracking-widest text-mint/55">Business Partner</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-primary py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                <div class="reveal space-y-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald">About PRF Fashion</p>

                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Building trusted garment manufacturing partnerships
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        Established in 2020, PRF Fashion has grown into a reliable garment manufacturing and wholesale
                        company serving fashion brands, retailers, and distributors throughout Bangladesh.
                    </p>

                    <p class="text-base leading-relaxed text-mint/80">
                        Our company focuses on quality production, scalable manufacturing, and long-term business
                        relationships. With a skilled workforce and dedicated factory infrastructure, we continue to
                        support the growing apparel market with professionalism and consistency.
                    </p>
                </div>

                <div class="reveal relative">
                    <div class="absolute -inset-6 rounded-[2rem] bg-mint-glow opacity-70 blur-2xl" aria-hidden="true">
                    </div>

                    <figure class="relative overflow-hidden rounded-[1.75rem] border border-mint/15 shadow-glow">
                        <img src="{{ asset('web-image/home page/h_ About.webp') }}"
                            alt="Corporate leadership reviewing manufacturing strategy"
                            class="h-full w-full object-cover" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
