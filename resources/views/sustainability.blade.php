<x-layouts.app title="Sustainability"
    metaDescription="Explore PRF Fashion’s commitment to responsible garment manufacturing, quality production standards, workforce development, and long-term business sustainability.">
    <section class="relative overflow-hidden border-b border-forest/60 bg-primary">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=2000&q=80"
                alt="" class="h-full w-full object-cover" loading="eager" decoding="async">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/40"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-10 sm:py-16 sm:px-6 lg:px-8">
            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Sustainability
            </p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Responsible manufacturing with long-term business commitment
            </h1>

            <p class="reveal mt-6 max-w-2xl text-lg leading-relaxed text-mint/80">
                PRF Fashion is committed to maintaining responsible production practices, workforce development, product
                quality, and operational sustainability to support long-term growth in the apparel industry.
            </p>
        </div>
    </section>

    <section class="bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-10 lg:grid-cols-2">

                <div class="reveal space-y-5">
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Responsible production goals
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        Our company focuses on maintaining production efficiency, quality control, workforce support,
                        and reliable operational standards across every stage of garment manufacturing.
                    </p>

                    <ul class="space-y-4 text-sm text-mint/80">
                        <li class="flex gap-3">
                            <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-emerald"></span>
                            Continuous improvement in manufacturing quality and operational efficiency
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-emerald"></span>
                            Responsible workforce management and safe production environment
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-emerald"></span>
                            Long-term commitment to reliable manufacturing partnerships
                        </li>
                    </ul>
                </div>

                <div class="reveal space-y-6 rounded-2xl border border-mint/15 bg-primary/40 p-8 backdrop-blur-md">
                    @foreach ([['label' => 'Production efficiency', 'val' => 95], ['label' => 'Operational consistency', 'val' => 90], ['label' => 'Quality management focus', 'val' => 92]] as $row)
                        <div>
                            <div class="flex justify-between text-sm font-semibold text-mint">
                                <span>{{ $row['label'] }}</span>

                                <span class="font-serif text-xl text-emerald">
                                    <span data-counter="{{ $row['val'] }}">0</span>%
                                </span>
                            </div>

                            <div class="mt-3 h-2 rounded-full bg-forest/70">
                                <div class="h-2 rounded-full bg-emerald transition-[width] duration-1000 ease-out"
                                    data-bar="{{ $row['val'] }}" style="width:0"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="reveal max-w-3xl space-y-4">
                <h2 class="font-serif text-3xl text-emerald sm:text-4xl">
                    Manufacturing standards
                </h2>

                <p class="text-base leading-relaxed text-mint/80">
                    PRF Fashion follows structured manufacturing processes focused on quality production, operational
                    reliability, and customer satisfaction.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([['t' => 'Quality-focused production', 'b' => 'Maintaining consistency across garment manufacturing operations'], ['t' => 'Efficient manufacturing system', 'b' => 'Organized workflow supporting timely order completion'], ['t' => 'Reliable business support', 'b' => 'Long-term service commitment for fashion brands and wholesale buyers']] as $card)
                    <article class="reveal glass-panel glass-panel-hover rounded-2xl p-7">

                        <h3 class="font-serif text-xl text-mint">
                            {{ $card['t'] }}
                        </h3>

                        <p class="mt-3 text-sm text-mint/75">
                            {{ $card['b'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-forest/60 bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-12 lg:grid-cols-2">

                <div class="reveal space-y-5">
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Workforce responsibility
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        We value our workforce and maintain a professional production environment that supports
                        teamwork, operational discipline, and continuous skill development.
                    </p>
                </div>

                <div class="reveal space-y-5">
                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Long-term business growth
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        PRF Fashion continues to invest in manufacturing capability, production quality, and customer
                        relationships to strengthen our position in Bangladesh’s apparel industry.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <h2 class="reveal font-serif text-3xl text-emerald sm:text-4xl">
                Company development timeline
            </h2>

            <div class="mt-10 grid gap-8 lg:grid-cols-3">
                @foreach ([['y' => '2020', 'd' => 'PRF Fashion officially started garment manufacturing and wholesale operations in Dhaka.'], ['y' => '2022', 'd' => 'Expanded workforce and strengthened apparel production capability for bulk orders.'], ['y' => '2025', 'd' => 'Continued growth in production capacity, client partnerships, and manufacturing operations.']] as $step)
                    <article class="reveal rounded-2xl border border-mint/15 bg-primary/60 p-6">

                        <p class="text-xs font-semibold uppercase tracking-widest text-emerald">
                            {{ $step['y'] }}
                        </p>

                        <p class="mt-3 text-sm leading-relaxed text-mint/80">
                            {{ $step['d'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
