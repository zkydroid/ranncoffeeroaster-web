<footer
    class="relative overflow-hidden bg-[#211712] text-white"
>

    {{-- Decorative glow --}}
    <div
        class="absolute -bottom-40 -left-40 h-[400px] w-[400px] rounded-full bg-[#9e6241]/20 blur-[120px]"
    ></div>

    <div
        class="absolute -right-40 -top-40 h-[400px] w-[400px] rounded-full bg-[#b77850]/10 blur-[120px]"
    ></div>


    <div
        class="relative mx-auto max-w-7xl px-6 pb-8 pt-20 lg:px-8"
    >

        {{-- TOP --}}
        <div
            class="grid gap-12 border-b border-white/10 pb-14 md:grid-cols-2 lg:grid-cols-[1.4fr_.7fr_.7fr]"
        >

            {{-- BRAND --}}
            <div>

                <a
                    href="#home"
                    class="inline-flex items-center gap-3"
                >

                    <div
                        class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-full bg-[#b4734a]"
                    >
                        <img
                            src="{{ asset('favicon.svg') }}"
                            alt="Logo Rann Coffee Roasters"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div>

                        <div class="text-lg font-semibold">
                            Rann Coffee
                        </div>

                        <div
                            class="mt-1 text-[9px] font-semibold uppercase tracking-[.30em] text-white/45"
                        >
                            Roasters
                        </div>

                    </div>

                </a>


                <h2
                    class="font-display mt-7 max-w-lg text-3xl font-medium leading-tight sm:text-4xl"
                >
                    Roasting coffee with
                    <span class="italic text-[#d49469]">
                        character.
                    </span>
                </h2>


                <p
                    class="mt-5 max-w-md text-sm leading-7 text-white/50"
                >
                    Espresso bar dan roasted beans Arabika &amp; Robusta
                    untuk home brewer, coffee shop, restaurant dan kebutuhan bisnis.
                </p>

            </div>


            {{-- NAVIGATION --}}
            <div>

                <h3
                    class="text-[10px] font-bold uppercase tracking-[.24em] text-[#cf9873]"
                >
                    Explore
                </h3>

                <div
                    class="mt-6 flex flex-col gap-4 text-sm text-white/65"
                >

                    <a
                        href="#coffee"
                        class="transition hover:translate-x-1 hover:text-white"
                    >
                        Our Coffee
                    </a>

                    <a
                        href="#espresso-bar"
                        class="transition hover:translate-x-1 hover:text-white"
                    >
                        Espresso Bar
                    </a>

                    <a
                        href="#roastery"
                        class="transition hover:translate-x-1 hover:text-white"
                    >
                        Roastery
                    </a>

                    <a
                        href="#wholesale"
                        class="transition hover:translate-x-1 hover:text-white"
                    >
                        Wholesale
                    </a>

                    <a
                        href="#why-rann"
                        class="transition hover:translate-x-1 hover:text-white"
                    >
                        About Us
                    </a>

                </div>

            </div>


            {{-- SOCIAL --}}
            <div>

                <h3
                    class="text-[10px] font-bold uppercase tracking-[.24em] text-[#cf9873]"
                >
                    Connect
                </h3>

                <div
                    class="mt-6 flex flex-col gap-4 text-sm text-white/65"
                >

                    <a
                        href="https://www.instagram.com/rann.coffeeroasters"
                        target="_blank"
                        rel="noopener"
                        class="flex items-center justify-between transition hover:text-white"
                    >
                        @rann.coffeeroasters
                        <span>↗</span>
                    </a>

                    <a
                        href="https://wa.me/6287856112999"
                        target="_blank"
                        class="flex items-center justify-between transition hover:text-white"
                    >
                        WhatsApp
                        <span>↗</span>
                    </a>

                </div>

            </div>

        </div>


        {{-- BOTTOM --}}
        <div
            class="flex flex-col justify-between gap-4 pt-7 text-xs text-white/35 sm:flex-row sm:items-center"
        >

            <p>
                © {{ date('Y') }} Rann Coffee Roasters.
                All rights reserved.
            </p>


            <div class="flex items-center gap-2">

                <span
                    class="inline-block h-2 w-2 rounded-full bg-green-400"
                ></span>

                <span>
                    Espresso Bar &amp; Roastery • Parepare
                </span>

            </div>

        </div>

    </div>

</footer>