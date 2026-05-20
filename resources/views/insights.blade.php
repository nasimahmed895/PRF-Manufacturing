<x-layouts.app title="Insights"
    metaDescription="Read PRF Fashion insights on garment manufacturing, apparel production, fashion industry trends, wholesale business growth, and manufacturing operations in Bangladesh.">
    <section class="border-b border-forest/60 bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Insights
            </p>

            <h1 class="reveal mt-4 max-w-4xl font-serif text-4xl text-mint sm:text-5xl">
                Industry insights, manufacturing knowledge, and business growth updates
            </h1>

            <p class="reveal mt-6 max-w-2xl text-lg text-mint/80">
                Explore articles and updates focused on garment manufacturing, fashion production, wholesale apparel
                business, and the growing Bangladesh apparel industry.
            </p>
        </div>
    </section>

    @php
        $feature = $articles[0];
        $rest = array_slice($articles, 1);
    @endphp

    <section class="bg-forest py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <article class="reveal grid gap-10 lg:grid-cols-12 lg:items-center">

                <div class="lg:col-span-7">
                    <a href="#" class="group block overflow-hidden rounded-2xl border border-mint/15 shadow-glow">

                        <img src="{{ $feature['image'] }}" alt=""
                            class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.02]"
                            loading="eager" decoding="async">
                    </a>
                </div>

                <div class="lg:col-span-5 space-y-5">

                    <p class="text-xs uppercase tracking-widest text-emerald">
                        {{ $feature['category'] }}
                    </p>

                    <h2 class="font-serif text-3xl leading-tight text-mint sm:text-4xl">
                        <a href="#" class="transition hover:text-emerald">
                            {{ $feature['title'] }}
                        </a>
                    </h2>

                    <p class="text-base leading-relaxed text-mint/80">
                        {{ $feature['excerpt'] }}
                    </p>

                    <p class="text-sm text-mint/50">
                        {{ $feature['date'] }}
                    </p>
                </div>
            </article>
        </div>
    </section>

    <section class="bg-primary py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-10 md:grid-cols-2">
                @foreach ($rest as $article)
                    <article class="reveal flex flex-col gap-5 border-b border-forest/60 pb-10 md:border-b-0 md:pb-0">

                        <a href="#" class="group overflow-hidden rounded-2xl border border-mint/15">

                            <img src="{{ $article['image'] }}" alt=""
                                class="aspect-[5/3] w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy" decoding="async">
                        </a>

                        <div class="space-y-3">

                            <p class="text-xs uppercase tracking-widest text-emerald">
                                {{ $article['category'] }}
                            </p>

                            <h3 class="font-serif text-2xl text-mint">
                                <a href="#" class="transition hover:text-emerald">
                                    {{ $article['title'] }}
                                </a>
                            </h3>

                            <p class="text-sm leading-relaxed text-mint/75">
                                {{ $article['excerpt'] }}
                            </p>

                            <p class="text-xs text-mint/45">
                                {{ $article['date'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
