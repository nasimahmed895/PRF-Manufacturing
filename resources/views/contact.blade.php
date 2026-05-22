<x-layouts.app title="Contact"
    metaDescription="Contact PRF Fashion for garment manufacturing, wholesale apparel supply, bulk production inquiries, and business partnerships in Bangladesh.">
    <section class="border-b border-forest/60 bg-primary py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <p class="reveal text-xs font-semibold uppercase tracking-[0.35em] text-emerald">
                Contact
            </p>

            <h1 class="reveal mt-4 max-w-3xl font-serif text-4xl text-mint sm:text-5xl">
                Let's discuss your garment manufacturing and wholesale requirements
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
                    </div>
                </div>
            </div>

            <div class="reveal lg:col-span-7 space-y-8">

                {{-- Global error banner --}}
                @if ($errors->any())
                    <div class="rounded-xl border border-red-500/40 bg-red-900/30 px-5 py-4 text-sm text-red-300">
                        <p class="mb-2 font-semibold">Please fix the following errors:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    class="space-y-5 rounded-2xl border border-mint/20 bg-primary/50 p-2 sm:p-8 shadow-glow-sm backdrop-blur-md"
                    action="{{ route('contact.submit') }}" method="post" id="contactForm">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">

                        {{-- Name --}}
                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="name">
                                Full name <span class="text-red-400">*</span>
                            </label>

                            <input class="input-premium mt-2 @error('name') border-red-500/60 @enderror" id="name"
                                name="name" type="text" autocomplete="name" required value="{{ old('name') }}">

                            @error('name')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Company --}}
                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="company">
                                Company Name
                            </label>

                            <input class="input-premium mt-2 @error('company') border-red-500/60 @enderror"
                                id="company" name="company" type="text" autocomplete="organization"
                                value="{{ old('company') }}">

                            @error('company')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-1">

                        {{-- Email --}}
                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="email">
                                Email Address
                            </label>

                            <input class="input-premium mt-2 @error('email') border-red-500/60 @enderror" id="email"
                                name="email" type="email" autocomplete="email" value="{{ old('email') }}">

                            @error('email')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>


                    </div>

                    <div class="grid gap-5 sm:grid-cols-1">
                        {{-- Phone with country code --}}
                        <div>
                            <label class="text-xs uppercase tracking-widest text-emerald" for="phone_number">
                                Phone Number <span class="text-red-400">*</span>
                            </label>

                            {{-- Hidden combined field sent to server --}}
                            <input type="hidden" name="phone" id="phone" value="{{ old('phone', '+880') }}"">

                            <div class="mt-2 flex gap-2 @error('phone') ring-1 ring-red-500/60 rounded-lg @enderror">

                                <div class="space-y-2 sm:space-y-0 sm:flex w-full sm:gap-2">
                                    <select id="phone_code" class="input-premium sm:w-36 shrink-0 pr-2 w-full text-sm"
                                        aria-label="Country code">
                                        <option value="+880"
                                            {{ str_starts_with(old('phone', ''), '+880') ? 'selected' : '' }}>🇧🇩 +880
                                        </option>
                                        <option value="+1"
                                            {{ str_starts_with(old('phone', ''), '+1') ? 'selected' : '' }}>🇺🇸 +1
                                        </option>
                                        <option value="+44"
                                            {{ str_starts_with(old('phone', ''), '+44') ? 'selected' : '' }}>🇬🇧 +44
                                        </option>
                                        <option value="+91"
                                            {{ str_starts_with(old('phone', ''), '+91') ? 'selected' : '' }}>🇮🇳 +91
                                        </option>
                                        <option value="+971"
                                            {{ str_starts_with(old('phone', ''), '+971') ? 'selected' : '' }}>🇦🇪 +971
                                        </option>
                                        <option value="+966"
                                            {{ str_starts_with(old('phone', ''), '+966') ? 'selected' : '' }}>🇸🇦 +966
                                        </option>
                                        <option value="+65"
                                            {{ str_starts_with(old('phone', ''), '+65') ? 'selected' : '' }}>🇸🇬 +65
                                        </option>
                                        <option value="+60"
                                            {{ str_starts_with(old('phone', ''), '+60') ? 'selected' : '' }}>🇲🇾 +60
                                        </option>
                                        <option value="+86"
                                            {{ str_starts_with(old('phone', ''), '+86') ? 'selected' : '' }}>🇨🇳 +86
                                        </option>
                                        <option value="+81"
                                            {{ str_starts_with(old('phone', ''), '+81') ? 'selected' : '' }}>🇯🇵 +81
                                        </option>
                                        <option value="+82"
                                            {{ str_starts_with(old('phone', ''), '+82') ? 'selected' : '' }}>🇰🇷 +82
                                        </option>
                                        <option value="+49"
                                            {{ str_starts_with(old('phone', ''), '+49') ? 'selected' : '' }}>🇩🇪 +49
                                        </option>
                                        <option value="+33"
                                            {{ str_starts_with(old('phone', ''), '+33') ? 'selected' : '' }}>🇫🇷 +33
                                        </option>
                                        <option value="+39"
                                            {{ str_starts_with(old('phone', ''), '+39') ? 'selected' : '' }}>🇮🇹 +39
                                        </option>
                                        <option value="+34"
                                            {{ str_starts_with(old('phone', ''), '+34') ? 'selected' : '' }}>🇪🇸 +34
                                        </option>
                                        <option value="+31"
                                            {{ str_starts_with(old('phone', ''), '+31') ? 'selected' : '' }}>🇳🇱 +31
                                        </option>
                                        <option value="+61"
                                            {{ str_starts_with(old('phone', ''), '+61') ? 'selected' : '' }}>🇦🇺 +61
                                        </option>
                                        <option value="+64"
                                            {{ str_starts_with(old('phone', ''), '+64') ? 'selected' : '' }}>🇳🇿 +64
                                        </option>
                                        <option value="+55"
                                            {{ str_starts_with(old('phone', ''), '+55') ? 'selected' : '' }}>🇧🇷 +55
                                        </option>
                                        <option value="+7"
                                            {{ str_starts_with(old('phone', ''), '+7') ? 'selected' : '' }}>🇷🇺 +7
                                        </option>
                                        <option value="+90"
                                            {{ str_starts_with(old('phone', ''), '+90') ? 'selected' : '' }}>🇹🇷 +90
                                        </option>
                                        <option value="+92"
                                            {{ str_starts_with(old('phone', ''), '+92') ? 'selected' : '' }}>🇵🇰 +92
                                        </option>
                                        <option value="+94"
                                            {{ str_starts_with(old('phone', ''), '+94') ? 'selected' : '' }}>🇱🇰 +94
                                        </option>
                                        <option value="+977"
                                            {{ str_starts_with(old('phone', ''), '+977') ? 'selected' : '' }}>🇳🇵 +977
                                        </option>
                                        <option value="+20"
                                            {{ str_starts_with(old('phone', ''), '+20') ? 'selected' : '' }}>🇪🇬 +20
                                        </option>
                                        <option value="+27"
                                            {{ str_starts_with(old('phone', ''), '+27') ? 'selected' : '' }}>🇿🇦 +27
                                        </option>
                                    </select>

                                    <input class="input-premium w-full flex-1" id="phone_number" type="tel"
                                        placeholder="1712345678" autocomplete="tel-national" inputmode="numeric"
                                        minlength="10" maxlength="11" pattern="[0-9]{10,11}"
                                        title="Enter 10 or 11 digits"
                                        value="{{ old('phone') ? preg_replace('/^\+\d+/', '', old('phone')) : '' }}">
                                </div>
                            </div>

                            @error('phone')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Topic --}}
                    <div>
                        <label class="text-xs uppercase tracking-widest text-emerald" for="topic">
                            Inquiry Type
                        </label>

                        <select class="input-premium mt-2" id="topic" name="topic">
                            <option value="Garment Manufacturing"
                                {{ old('topic') === 'Garment Manufacturing' ? 'selected' : '' }}>Garment
                                Manufacturing</option>
                            <option value="Wholesale Supply"
                                {{ old('topic') === 'Wholesale Supply' ? 'selected' : '' }}>Wholesale Supply
                            </option>
                            <option value="Bulk Production Order"
                                {{ old('topic') === 'Bulk Production Order' ? 'selected' : '' }}>Bulk Production
                                Order</option>
                            <option value="Business Partnership"
                                {{ old('topic') === 'Business Partnership' ? 'selected' : '' }}>Business Partnership
                            </option>
                        </select>
                    </div>

                    {{-- Message --}}
                    <div>
                        <label class="text-xs uppercase tracking-widest text-emerald" for="message">
                            Message <span class="text-red-400">*</span>
                        </label>

                        <textarea class="input-premium mt-2 min-h-[9rem] @error('message') border-red-500/60 @enderror" id="message"
                            name="message" required>{{ old('message') }}</textarea>

                        @error('message')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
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
            </div>
        </div>
    </section>

    <script>
        (function() {
            const form = document.getElementById('contactForm');
            const codeSelect = document.getElementById('phone_code');
            const numberInput = document.getElementById('phone_number');
            const hidden = document.getElementById('phone');

            function combine() {
                const code = codeSelect.value;
                const num = numberInput.value.trim().replace(/^0+/, ''); // strip leading zeros after code
                hidden.value = num ? code + num : '';
            }

            codeSelect.addEventListener('change', combine);
            numberInput.addEventListener('input', combine);

            // Run once on load to handle old() restore
            combine();

            numberInput.addEventListener('input', function() {
                const digits = this.value.replace(/\D/g, '');
                if (digits.length < 10) {
                    this.setCustomValidity('Phone number must be at least 10 digits.');
                } else if (digits.length > 11) {
                    this.setCustomValidity('Phone number must not exceed 11 digits.');
                } else {
                    this.setCustomValidity('');
                }
            });

            form.addEventListener('submit', function(e) {
                combine();
                const digits = numberInput.value.replace(/\D/g, '');
                if (digits.length < 10 || digits.length > 11) {
                    e.preventDefault();
                    numberInput.focus();
                    numberInput.setCustomValidity(
                        digits.length === 0 ?
                        'Phone number is required.' :
                        'Phone number must be 10 or 11 digits.'
                    );
                    numberInput.reportValidity();
                } else {
                    numberInput.setCustomValidity('');
                }
            });
        })();
    </script>
    <script>
        const phoneCode = document.getElementById('phone_code');
        const phoneNumber = document.getElementById('phone_number');
        const phoneHidden = document.getElementById('phone');
        const form = document.getElementById('contactForm');

        function updatePhone() {
            phoneHidden.value = `${phoneCode.value}${phoneNumber.value}`;
        }

        phoneCode.addEventListener('change', updatePhone);
        phoneNumber.addEventListener('input', updatePhone);

        form.addEventListener('submit', updatePhone);

        // Initial load
        updatePhone();
    </script>
</x-layouts.app>
