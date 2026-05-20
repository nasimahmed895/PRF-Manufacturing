<x-layouts.app title="Products"
    metaDescription="Explore PRF Fashion apparel products including men’s shirts, polo shirts, ladies’ shirts, T-shirts, and wholesale garment manufacturing solutions.">
    <section class="relative overflow-hidden border-b py-10 sm:py-20 border-forest/60 bg-forest">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=2000&q=80"
                alt="" class="h-full w-full object-cover" loading="eager" decoding="async">
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/40"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Product Categories
            </p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Quality apparel manufacturing for fashion brands and wholesale buyers
            </h1>

            <p class="reveal mt-6 max-w-2xl text-lg leading-relaxed text-mint/80">
                PRF Fashion specializes in manufacturing shirts, polo shirts, T-shirts, and fashion apparel with
                reliable production quality, scalable manufacturing support, and competitive wholesale solutions.
            </p>
            <p class="reveal mt-2 max-w-2xl text-lg leading-relaxed text-mint/80">
                We support custom design development, private label manufacturing, fabric sourcing, sampling, and bulk
                production for global fashion brands and retailers.
            </p>
        </div>
    </section>


    <section class="bg-forest py-16 sm:py-20" data-product-grid>
        <div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 lg:flex-row lg:items-start lg:px-8">
            <aside class="reveal lg:sticky lg:top-28 lg:w-64 lg:flex-shrink-0">
                <p class="text-xs font-semibold uppercase tracking-widest text-emerald">Categories</p>
                <div class="mt-4 flex flex-wrap gap-2 lg:flex-col">
                    @foreach (['all' => 'All', 'Jackets' => 'Jackets', 'Windbreakers' => 'Windbreakers', 'Workwear' => 'Workwear', 'Safety Wear' => 'Safety Wear', 'Bottoms' => 'Bottoms', 'Eco Essentials' => 'Eco Essentials'] as $key => $label)
                        <button type="button" data-filter="{{ $key }}"
                            aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                            class="rounded-full border border-mint/25 px-4 py-2 text-left text-sm font-medium text-mint transition hover:border-emerald hover:text-emerald aria-pressed:bg-emerald aria-pressed:text-primary lg:w-full">{{ $label }}</button>
                    @endforeach
                </div>
            </aside>

            <div class="grid flex-1 gap-8 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    <article data-product-card data-category="{{ $product['category'] }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-mint/15 bg-primary/50 shadow-glow-sm transition hover:border-emerald/35 hover:shadow-glow">
                        <div class="relative overflow-hidden">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy" decoding="async">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent opacity-0 transition duration-500 group-hover:opacity-100">
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col gap-4 p-6">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-emerald">{{ $product['category'] }}</p>
                                <h2 class="mt-2 font-serif text-xl text-mint">{{ $product['name'] }}</h2>
                            </div>
                            <button type="button"
                                class="mt-auto inline-flex items-center justify-center rounded-lg border border-mint px-4 py-2 text-sm font-semibold text-mint transition hover:bg-forest focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                                data-quick-view="{{ $product['name'] }}|{{ $product['category'] }}">Quick View</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <dialog data-quick-dialog
        class="w-[min(100%,28rem)] rounded-2xl border border-mint/25 bg-primary p-8 text-mint shadow-glow">

        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-emerald" data-qv-cat>
                    Product Category
                </p>

                <h2 class="mt-2 font-serif text-2xl" data-qv-title>
                    Apparel Product
                </h2>
            </div>

            <button type="button" data-close-qv
                class="rounded-full border border-mint/30 px-3 py-1 text-xs font-semibold text-mint hover:border-emerald">
                Close
            </button>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-mint/75">
            PRF Fashion provides quality garment manufacturing and wholesale supply services tailored to fashion brands,
            retailers, and bulk apparel buyers. Contact us for production details, custom manufacturing support, and
            wholesale inquiries.
        </p>

        <a href="{{ route('contact') }}"
            class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-emerald py-3 text-sm font-semibold text-primary transition hover:bg-forest hover:text-mint">
            Request Product Inquiry
        </a>
    </dialog>
</x-layouts.app>
