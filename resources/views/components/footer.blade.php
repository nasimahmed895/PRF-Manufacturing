<footer class="border-t border-forest bg-primary text-mint">

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12">

            <!-- Brand -->
            <div class="lg:col-span-4">

                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-3 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/50">

                    <x-logo class="h-10 w-auto text-emerald" />

                    <span class="font-serif text-2xl tracking-tight">
                        PRF <span class="text-mint">Fashion</span>
                    </span>
                </a>

                <p class="mt-6 max-w-sm text-sm leading-relaxed text-mint/80">
                    A Bangladesh-based custom apparel design and manufacturing company delivering shirts, polos,
                    T-shirts, and fully customized garment solutions for fashion brands and wholesale buyers with
                    scalable production capacity and consistent quality.
                </p>
            </div>

            <!-- Explore + Capabilities -->
            <div class="grid gap-10 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-2">

                <div>
                    <h2 class="font-serif text-lg text-emerald">Explore</h2>

                    <ul class="mt-4 space-y-3 text-sm text-mint/85">
                        <li><a class="transition hover:text-emerald" href="{{ route('facilities') }}">Facilities</a>
                        </li>
                        <li><a class="transition hover:text-emerald" href="{{ route('products') }}">Products</a></li>
                        <li><a class="transition hover:text-emerald"
                                href="{{ route('sustainability') }}">Sustainability</a></li>
                        <li><a class="transition hover:text-emerald" href="{{ route('achievements') }}">Achievements</a>
                        </li>
                        <li><a class="transition hover:text-emerald" href="{{ route('insights') }}">Insights</a></li>
                        <li><a class="transition hover:text-emerald" href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-serif text-lg text-emerald">Capabilities</h2>

                    <ul class="mt-4 space-y-3 text-sm text-mint/85">
                        <li>Custom Apparel Design & Manufacturing</li>
                        <li>Men’s Shirts Production</li>
                        <li>Polo Shirts Manufacturing</li>
                        <li>T-Shirts & Casual Wear Production</li>
                        <li>Kids & Ladies Apparel Manufacturing</li>
                        <li>Wholesale & Bulk Garment Supply</li>
                    </ul>
                </div>
            </div>

            <!-- Connect -->
            <div class="lg:col-span-3">

                <h2 class="font-serif text-lg text-emerald">Connect</h2>

                <div class="mt-4 flex flex-wrap gap-3">

                    <!-- Facebook -->
                    <a href="https://www.facebook.com/profile.php?id=61581757006436"
                        class="rounded-full border border-mint/30 p-2 text-mint transition hover:border-emerald hover:text-emerald focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                        aria-label="Facebook">

                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M22 12a10 10 0 1 0-11.6 9.9v-7H8v-3h2.4V9.7c0-2.4 1.4-3.7 3.6-3.7 1 0 2 .2 2 .2v2.3h-1.1c-1.1 0-1.4.7-1.4 1.4V12H16l-.5 3h-2.5v7A10 10 0 0 0 22 12Z" />
                        </svg>
                    </a>

                </div>

                <ul class="mt-5 space-y-2 text-sm text-mint/80">

                    <li>
                        <span class="text-emerald">Email</span> ·
                        <a href="mailto:prfmanufacturing@gmail.com" class="hover:text-emerald">
                            prfmanufacturing@gmail.com
                        </a>
                    </li>

                    <li>
                        <span class="text-emerald">Phone</span> ·
                        <a href="tel:+880164426148" class="hover:text-emerald">
                            +880 1644-26148
                        </a>
                    </li>

                    <li class="mt-4">
                        <span class="text-emerald">Address</span> ·
                        <span class="text-mint/80">
                            Kaliganj, Gazipur, Dhaka, Bangladesh
                        </span>
                    </li>

                </ul>

                <p class="mt-8 text-xs leading-relaxed text-mint/55">
                    PRF Fashion operates with a focus on custom apparel design, manufacturing excellence, ethical
                    production practices, and long-term global apparel partnerships.
                </p>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div
            class="mt-14 flex flex-col gap-4 border-t border-forest/80 pt-8 text-xs text-mint/50 sm:flex-row sm:items-center sm:justify-between">

            <p>&copy; {{ date('Y') }} PRF Fashion. All rights reserved.</p>

            <p class="text-mint/45">
                Custom apparel design, manufacturing & wholesale solutions from Bangladesh.
            </p>

        </div>
    </div>
</footer>
