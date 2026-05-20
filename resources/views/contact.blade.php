<x-layouts.app title="Contact"
    metaDescription="Contact PRF Fashion for garment manufacturing, wholesale apparel supply, bulk production inquiries, and business partnerships in Bangladesh.">
    <section class="border-b border-forest/60 bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Contact
            </p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Let’s discuss your garment manufacturing and wholesale requirements
            </h1>

            <p class="reveal mt-6 max-w-2xl text-lg text-mint/80">
                Contact PRF Fashion for bulk apparel manufacturing, wholesale garment supply, production support, and
                business partnership inquiries.
            </p>
        </div>
    </section>

    <section class="bg-forest py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 lg:grid-cols-12 lg:px-8">

            <div class="reveal lg:col-span-5 space-y-8">

                <div>
                    <h2 class="font-serif text-2xl text-mint">
                        Corporate office
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-mint/80">
                        PRF Fashion<br>
                        Tutor Adabor Bazar Road<br>
                        House No. 40/2, Mohammadpur 1207<br>
                        Dhaka, Bangladesh
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-emerald">
                        Contact information
                    </h3>

                    <ul class="mt-4 space-y-3 text-sm text-mint/85">
                        <li>
                            <span class="text-emerald">Phone</span> · 0164426148
                        </li>

                        <li>
                            <span class="text-emerald">Email</span> · prfmanufacturing@gmail.com
                        </li>

                        <li>
                            <span class="text-emerald">Business Type</span> · Garment Manufacturing & Wholesale
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-emerald">
                        Social
                    </h3>

                    <div class="mt-3 flex flex-wrap gap-3">
                        <a href="https://www.facebook.com/profile.php?id=61581757006436&utm_source=chatgpt.com"
                            target="_blank"
                            class="rounded-full border border-mint/30 px-4 py-2 text-xs font-semibold text-mint transition hover:border-emerald">
                            Facebook
                        </a>

                        {{--  <a href="https://prffashion.com" target="_blank"
                            class="rounded-full border border-mint/30 px-4 py-2 text-xs font-semibold text-mint transition hover:border-emerald">
                            Website
                        </a>  --}}
                    </div>
                </div>
            </div>

            <div class="reveal lg:col-span-7 space-y-8">

                <form
                    class="space-y-5 rounded-2xl border border-mint/20 bg-primary/50 p-8 shadow-glow-sm backdrop-blur-md"
                    action="{{ route('contact.submit') }}" method="post">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="name">
                                Full name
                            </label>

                            <input class="input-premium mt-2" id="name" name="name" type="text"
                                autocomplete="name" required>
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="company">
                                Company Name
                            </label>

                            <input class="input-premium mt-2" id="company" name="company" type="text"
                                autocomplete="organization">
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="email">
                                Email Address
                            </label>

                            <input class="input-premium mt-2" id="email" name="email" type="email"
                                autocomplete="email">
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="phone">
                                Phone Number
                            </label>

                            <input class="input-premium mt-2" id="phone" name="phone" type="text" required>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs uppercase tracking-widest text-emerald" for="topic">
                            Inquiry Type
                        </label>

                        <select class="input-premium mt-2" id="topic" name="topic">
                            <option>Garment Manufacturing</option>
                            <option>Wholesale Supply</option>
                            <option>Bulk Production Order</option>
                            <option>Business Partnership</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs uppercase tracking-widest text-emerald" for="message">
                            Message
                        </label>

                        <textarea class="input-premium mt-2 min-h-[9rem]" id="message" name="message" required></textarea>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-emerald py-3 text-sm font-semibold text-primary transition hover:bg-forest hover:text-mint focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/50">
                        Send Inquiry
                    </button>

                    @if (session('status'))
                        <p class="text-center text-sm text-emerald" role="status">
                            {{ session('status') }}
                        </p>
                    @endif
                </form>

                {{--  <div class="overflow-hidden rounded-2xl border border-mint/20 shadow-glow-sm">
                    <iframe title="Corporate campus map"
                        class="h-72 w-full invert-[0.15] hue-rotate-15 contrast-[1.05] saturate-0" loading="lazy"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=90.375%2C23.78%2C90.485%2C23.84&amp;layer=mapnik"></iframe>
                </div>  --}}
            </div>
        </div>
    </section>
</x-layouts.app>
