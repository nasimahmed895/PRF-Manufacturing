<x-layouts.app title="Achievements"
    metaDescription="Explore PRF Fashion achievements, manufacturing growth, production milestones, client partnerships, and business development in Bangladesh’s apparel industry.">
    <section class="border-b border-forest/60 bg-forest">
        <div class="absolute inset-0 opacity-40">
            <img src="{{ asset('web-image/Achievements/Achievements_h.webp') }}" alt="" class="h-[66%] w-full object-cover"
                loading="eager" decoding="async">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/40"></div>
        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">

            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Achievements
            </p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Growing through quality manufacturing, trusted partnerships, and consistent performance
            </h1>
        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-10 lg:grid-cols-12">

                <div class="reveal lg:col-span-4 space-y-4">
                    <h2 class="font-serif text-3xl text-emerald sm:text-4xl">
                        Business milestones
                    </h2>

                    <p class="text-sm leading-relaxed text-mint/75">
                        PRF Fashion continues to strengthen its position in Bangladesh’s apparel industry through
                        reliable manufacturing operations, workforce development, and long-term client relationships.
                    </p>

                    <div class="rounded-2xl border border-mint/15 bg-primary/60 p-6">
                        <p class="text-xs uppercase tracking-widest text-emerald">
                            Recent achievement
                        </p>

                        <p class="mt-3 font-serif text-2xl text-mint">
                            Expanded monthly production capacity
                        </p>

                        <p class="mt-2 text-sm text-mint/70">
                            Successfully scaling operations to produce approximately 70,000–80,000 garments per month.
                        </p>
                    </div>
                </div>

                <div class="reveal lg:col-span-8 space-y-6">
                    @foreach ([['title' => 'Manufacturing growth milestone', 'year' => '2025', 'org' => 'Expanded operational production capability and factory development'], ['title' => 'Client partnership expansion', 'year' => '2024', 'org' => 'Strengthened relationships with fashion brands and retail businesses'], ['title' => 'Workforce development achievement', 'year' => '2023', 'org' => 'Built a skilled team of more than 200 manufacturing professionals']] as $award)
                        <article
                            class="glass-panel glass-panel-hover flex flex-col gap-2 rounded-2xl p-6 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <h3 class="font-serif text-xl text-mint">
                                    {{ $award['title'] }}
                                </h3>

                                <p class="text-sm text-mint/70">
                                    {{ $award['org'] }}
                                </p>
                            </div>

                            <span class="font-serif text-3xl text-emerald">
                                {{ $award['year'] }}
                            </span>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="border-t border-forest/60 bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">

                <!-- Content Text Column -->
                <!-- Content Text Column -->
                <div class="reveal lg:col-span-5 space-y-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                        Compliance & Factory Infrastructure
                    </p>

                    <h2 class="font-serif text-3xl text-mint sm:text-4xl">
                        Official Trade License & Operations
                    </h2>

                    <p class="text-sm leading-relaxed text-mint/75">
                        PRF Fashion operates with full transparency and legal compliance under Dhaka North City
                        Corporation. Our official business trade license validates our commitment to secure, structured,
                        and long-term corporate manufacturing from our dedicated hub at Adabor, Mohammadpur.
                    </p>

                    <!-- Factory & Operations Quick Facts -->
                    <div class="grid grid-cols-2 gap-4 border-t border-mint/10 pt-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-emerald">Total Factory Infrastructure
                            </p>
                            <p class="font-serif text-lg text-mint">9,000 Sq Ft</p>
                            <p class="text-xs text-mint/60">4.5K Manufacturing / 4.5K Design</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-emerald">Combined Team Experience</p>
                            <p class="font-serif text-lg text-mint">6+ Years</p>
                            <p class="text-xs text-mint/60">In apparel industry management</p>
                        </div>
                    </div>

                    <!-- Core Expertise Tags -->
                    <div class="space-y-2 border-t border-mint/10 pt-4">
                        <p class="text-[11px] uppercase tracking-wider text-emerald">Specialized Production Core</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (['Men’s & Ladies’ Shirts', 'Polo Shirts', 'T-Shirts', 'Bulk Wholesale', 'custom apparel manufacturing'] as $tag)
                                <span class="rounded bg-primary/40 px-2 py-1 text-xs text-mint/80 border border-mint/5">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-2">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-emerald/30 bg-emerald/10 px-4 py-1.5 text-xs font-medium text-emerald">
                            ✓ Regulated & Verified Business Entity
                        </span>
                    </div>
                </div>

                <!-- Image Show Column -->
                <div class="reveal lg:col-span-7">
                    <div
                        class="relative overflow-hidden rounded-2xl border border-mint/15 bg-primary/40 p-3 shadow-glow-sm">
                        <img src="{{ asset('web-image/Achievements/trade-license.webp') }}"
                            alt="PRF Fashion Official Business Trade License"
                            class="w-full rounded-xl h-4/5 object-contain transition-transform duration-500 hover:scale-[1.02]"
                            loading="lazy" decoding="async">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="border-y border-forest/60 bg-forest py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <h2 class="reveal font-serif text-3xl text-mint sm:text-4xl">
                Operational achievements
            </h2>

            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ([['label' => 'Monthly production capacity', 'n' => 80, 'suffix' => 'K'], ['label' => 'Skilled workforce', 'n' => 2000, 'suffix' => '+'], ['label' => 'Client business growth', 'n' => 90, 'suffix' => '%']] as $metric)
                    <article
                        class="reveal rounded-2xl border border-mint/15 bg-primary/35 p-6 text-center shadow-glow-sm">

                        <p class="text-xs uppercase tracking-widest text-emerald">
                            {{ $metric['label'] }}
                        </p>

                        <p class="mt-4 font-serif text-4xl text-mint">
                            <span data-counter="{{ $metric['n'] }}">0</span>{{ $metric['suffix'] }}
                        </p>
                    </article>
                @endforeach
            </div>

        </div>
    </section>

    <section class="bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <h2 class="reveal font-serif text-3xl text-emerald sm:text-4xl">
                Brand & client partnerships
            </h2>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ([['p' => 'Umbrella', 'd' => 'Supplying quality apparel products through reliable garment manufacturing support.'], ['p' => 'Joe’s', 'd' => 'Supporting fashion retail operations with dependable production capability.'], ['p' => 'Inspire & Inspire Manz Shop', 'd' => 'Providing apparel manufacturing services for growing fashion businesses.'], ['p' => 'Azran', 'd' => 'Maintaining consistent product quality and production support for retail supply needs.']] as $row)
                    <article class="reveal border-l-2 border-emerald pl-6">

                        <h3 class="font-serif text-xl text-mint">
                            {{ $row['p'] }}
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-mint/75">
                            {{ $row['d'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
