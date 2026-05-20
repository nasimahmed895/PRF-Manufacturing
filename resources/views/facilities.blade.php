<x-layouts.app title="Facilities"
    metaDescription="Explore PRF Fashion manufacturing facilities, production capability, skilled workforce, and modern garment manufacturing infrastructure in Bangladesh.">
    <section class="relative overflow-hidden border-b border-forest/60 bg-forest">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=2000&q=80"
                alt="" class="h-full w-full object-cover" loading="eager" decoding="async">
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/40"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-28 sm:px-6 lg:px-8">
            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">Facilities</p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Modern garment manufacturing built for quality and scale
            </h1>

            <p class="reveal mt-6 max-w-2xl text-lg leading-relaxed text-mint/85">
                PRF Fashion operates a dedicated apparel manufacturing facility designed to support efficient
                production, consistent quality control, and dependable bulk order fulfillment for fashion brands and
                wholesale buyers.
            </p>
            <p class="mt-4 text-base leading-relaxed text-mint/80">
                We also support custom design development, private label production, fabric sourcing, and sample
                creation for international fashion brands and retailers.
            </p>
        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">

            <div class="reveal lg:col-span-5 space-y-5">
                <h2 class="font-serif text-3xl text-emerald sm:text-4xl">
                    Factory overview
                </h2>

                <p class="text-base leading-relaxed text-mint/80">
                    Our manufacturing facility combines skilled manpower, organized production systems, and dedicated
                    workspace to ensure smooth garment manufacturing operations from cutting and sewing to finishing and
                    quality inspection.
                </p>
                <p class="mt-4 text-base leading-relaxed text-mint/80">
                    Our production system is optimized for custom apparel manufacturing, including OEM, ODM, and private
                    label orders with flexible design and fabric options.
                </p>
            </div>

            <div class="reveal lg:col-span-7 grid gap-6 sm:grid-cols-2">
                @foreach ([
        [
            'title' => 'Custom production workflow',
            'copy' => 'End-to-end OEM & ODM garment manufacturing with structured workflow from design to bulk production.',
        ],
        [
            'title' => 'Private label manufacturing',
            'copy' => 'We produce custom branded apparel for fashion labels, retailers, and startup clothing brands.',
        ],
        [
            'title' => 'Sampling & development',
            'copy' => 'We develop prototypes, samples, and fit approvals before bulk production begins.',
        ],
        [
            'title' => 'Quality-controlled production',
            'copy' => 'Every custom order goes through strict inspection to ensure consistent export-grade quality.',
        ],
    ] as $card)
                    <article class="glass-panel glass-panel-hover rounded-2xl p-6">
                        <h3 class="font-serif text-xl text-mint">{{ $card['title'] }}</h3>

                        <p class="mt-3 text-sm leading-relaxed text-mint/75">
                            {{ $card['copy'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-forest/60 bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="reveal max-w-3xl space-y-4">
                <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                    Production capability & operations
                </h2>

                <p class="text-base leading-relaxed text-mint/80">
                    Our facility is designed to support scalable apparel production while maintaining reliable quality
                    standards and operational efficiency.
                </p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach ([['label' => 'Production efficiency', 'bar' => 95], ['label' => 'Order fulfillment capability', 'bar' => 90], ['label' => 'Quality control performance', 'bar' => 92]] as $metric)
                    <div class="reveal glass-panel rounded-2xl p-6">
                        <p class="text-sm font-semibold text-emerald">{{ $metric['label'] }}</p>

                        <div class="mt-4 h-2 rounded-full bg-primary/60">
                            <div class="h-2 rounded-full bg-emerald transition-[width] duration-1000 ease-out"
                                data-bar="{{ $metric['bar'] }}" style="width:0"></div>
                        </div>

                        <p class="mt-3 font-serif text-3xl text-mint">{{ $metric['bar'] }}%</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <h2 class="reveal font-serif text-3xl text-emerald sm:text-4xl">
                Company growth timeline
            </h2>

            <div class="mt-10 space-y-8">
                @foreach ([['year' => '2020', 'title' => 'PRF Fashion established', 'desc' => 'Started garment manufacturing and wholesale operations in Dhaka, Bangladesh.'], ['year' => '2021', 'title' => 'Production expansion', 'desc' => 'Expanded workforce and increased manufacturing capability for bulk apparel orders.'], ['year' => '2023', 'title' => 'Growing brand partnerships', 'desc' => 'Built strong relationships with fashion brands and retail businesses across Bangladesh.'], ['year' => '2025', 'title' => 'Scalable manufacturing growth', 'desc' => 'Reached production capacity of 70,000–80,000 garments per month with continued operational development.']] as $milestone)
                    <article class="reveal relative border-l border-emerald/40 pl-8">

                        <span class="absolute -left-1.5 top-1.5 h-3 w-3 rounded-full bg-emerald shadow-glow-sm"></span>

                        <p class="text-xs font-semibold uppercase tracking-widest text-emerald">
                            {{ $milestone['year'] }}
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-mint">
                            {{ $milestone['title'] }}
                        </h3>

                        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-mint/75">
                            {{ $milestone['desc'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

                <figure class="reveal overflow-hidden rounded-2xl border border-mint/15 shadow-glow">
                    <img src="https://images.unsplash.com/photo-1565514020126-6059ebc1d93d?auto=format&fit=crop&w=1400&q=80"
                        alt="Industrial textile manufacturing floor" class="min-h-[20rem] h-full w-full object-cover"
                        loading="lazy" decoding="async">
                </figure>

                <div class="reveal space-y-5">
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Production infrastructure
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        PRF Fashion maintains dedicated factory infrastructure to support efficient garment production,
                        bulk manufacturing requirements, and reliable order delivery for fashion brands and wholesale
                        clients.
                    </p>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([['k' => 'Monthly capacity', 'v' => '80K+ garments'], ['k' => 'Factory space', 'v' => '9,000 sq ft'], ['k' => 'Workforce', 'v' => '200+ employees'], ['k' => 'Business support', 'v' => 'Wholesale & manufacturing']] as $stat)
                            <div class="rounded-xl border border-mint/20 bg-primary/35 p-4">
                                <p class="text-xs uppercase tracking-widest text-emerald">
                                    {{ $stat['k'] }}
                                </p>

                                <p class="mt-2 font-serif text-2xl text-mint">
                                    {{ $stat['v'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
