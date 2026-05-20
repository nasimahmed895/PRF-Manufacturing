<x-layouts.app title="Inquiry Received — PRF Fashion Partnership">

    <section class="relative flex min-h-screen items-center bg-primary py-24 overflow-hidden">
        <div
            class="absolute inset-0 opacity-5 bg-[radial-gradient(#059669_1px,transparent_1px)] [background-size:16px_16px]">
        </div>

        <div class="relative mx-auto max-w-4xl px-6 text-center">

            <p class="text-lg font-semibold uppercase tracking-[0.3em] text-emerald mb-3">
                Inquiry Confirmation
            </p>

            <h1 class="font-serif text-4xl text-mint sm:text-5xl tracking-tight max-w-2xl mx-auto">
                Your request has been successfully submitted
            </h1>

            <p class="mt-4 text-mint/75 text-lg leading-relaxed max-w-2xl mx-auto">
                Thank you. Our merchandising and production team has received your inquiry and will review your
                requirements,
                including product type, volume, and delivery timeline.
            </p>

            <div class="mt-16 grid gap-8 sm:grid-cols-3 text-left">

                <div
                    class="glass-panel rounded-2xl p-8 border-2 border-mint/10 bg-forest/40 shadow-xl transition-all duration-300 hover:border-emerald/30">
                    <!-- নম্বর ব্যাজের সাইজ w-6 h-6 থেকে বাড়িয়ে w-10 h-10 এবং টেক্সট xl করা হয়েছে -->
                    <div
                        class="text-emerald font-serif text-xl font-black bg-emerald/20 w-10 h-10 rounded-xl flex items-center justify-center mb-5 border border-emerald/40 shadow-[0_0_15px_rgba(5,150,105,0.25)]">
                        01
                    </div>
                    <!-- হেডিং text-base থেকে বাড়িয়ে text-xl এবং font-bold করা হয়েছে -->
                    <h3 class="font-serif text-xl text-mint font-bold tracking-tight">Requirement Review</h3>
                    <!-- কপি টেক্সট text-xs থেকে বাড়িয়ে text-base (পরিষ্কার পড়ার জন্য) করা হয়েছে -->
                    <p class="mt-3 text-base text-mint/80 leading-relaxed">
                        Our team evaluates your product specifications, quantity, and technical requirements.
                    </p>
                </div>

                <div
                    class="glass-panel rounded-2xl p-8 border-2 border-mint/10 bg-forest/40 shadow-xl transition-all duration-300 hover:border-emerald/30">
                    <div
                        class="text-emerald font-serif text-xl font-black bg-emerald/20 w-10 h-10 rounded-xl flex items-center justify-center mb-5 border border-emerald/40 shadow-[0_0_15px_rgba(5,150,105,0.25)]">
                        02
                    </div>
                    <h3 class="font-serif text-xl text-mint font-bold tracking-tight">Costing & Feasibility</h3>
                    <p class="mt-3 text-base text-mint/80 leading-relaxed">
                        We prepare factory-level pricing and assess production scheduling availability.
                    </p>
                </div>

                <div
                    class="glass-panel rounded-2xl p-8 border-2 border-mint/10 bg-forest/40 shadow-xl transition-all duration-300 hover:border-emerald/30">
                    <div
                        class="text-emerald font-serif text-xl font-black bg-emerald/20 w-10 h-10 rounded-xl flex items-center justify-center mb-5 border border-emerald/40 shadow-[0_0_15px_rgba(5,150,105,0.25)]">
                        03
                    </div>
                    <h3 class="font-serif text-xl text-mint font-bold tracking-tight">Follow-up Communication</h3>
                    <p class="mt-3 text-base text-mint/80 leading-relaxed">
                        A dedicated representative will contact you within 24 business hours.
                    </p>
                </div>

            </div>


            <div
                class="mt-10 rounded-2xl border border-emerald/20 bg-forest/60 p-5 text-left flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h4 class="text-xl font-semibold text-mint font-serif">
                        Need urgent production confirmation?
                    </h4>
                    <p class="text-xxl text-mint/65 mt-0.5">
                        For time-sensitive or bulk orders, you may contact our partner desk directly.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald animate-pulse"></span>
                    <a href="tel:0164426148"
                        class="font-serif text-2xl font-bold text-emerald hover:underline tracking-wide">
                        +880 164426148
                    </a>
                </div>

            </div>

            <div class="mt-12 flex flex-col gap-4 sm:flex-row sm:justify-center">

                <a href="{{ route('home') }}"
                    class="inline-flex py-3 px-2 items-center justify-center rounded-xl bg-emerald  text-sm font-bold text-primary shadow-glow-sm hover:bg-emerald/90">
                    Return to Home
                </a>

                <a href="{{ route('products') }}"
                    class="inline-flex py-3 px-2 items-center justify-center rounded-xl border border-mint/20  text-sm font-semibold text-mint hover:border-emerald hover:bg-mint/5">
                    Explore Product Programs
                </a>

            </div>

        </div>
    </section>

</x-layouts.app>
