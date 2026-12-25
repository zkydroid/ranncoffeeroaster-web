<header
    id="main-navbar"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-500"
>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            id="navbar-inner"
            class="mt-4 flex h-[72px] items-center justify-between rounded-full
                   border border-[#ead8c7]
                   bg-gradient-to-r from-[#fffaf4]/95 via-[#f7eadf]/95 to-[#fff8f0]/95
                   px-5
                   shadow-[0_10px_40px_rgba(89,55,35,0.10)]
                   backdrop-blur-xl
                   transition-all duration-500
                   lg:px-6"
        >

            {{-- BRAND --}}
            <a
                href="#home"
                class="group flex items-center gap-3"
            >

                <div
                    class="relative flex h-11 w-11 items-center justify-center overflow-hidden rounded-full
                           bg-gradient-to-br from-[#3c281e] via-[#6f4631] to-[#b6754d]
                           text-white
                           shadow-[0_6px_18px_rgba(86,53,34,0.25)]
                           transition-all duration-500
                           group-hover:rotate-[-8deg]
                           group-hover:scale-105
                           group-hover:shadow-[0_8px_25px_rgba(164,103,63,0.35)]"
                >
                    <img
                        src="{{ asset('favicon.svg') }}"
                        alt="Logo Rann Coffee Roasters"
                        class="h-full w-full object-cover"
                    >

                    <div
                        class="absolute -bottom-5 -right-5 h-12 w-12 rounded-full bg-[#f4a66e]/50 blur-xl"
                    ></div>
                </div>


                <div class="leading-tight">

                    <div
                        class="text-[15px] font-bold tracking-tight text-[#2c201a] transition-colors duration-300 group-hover:text-[#a3623c]"
                    >
                        Rann Coffee
                    </div>

                    <div
                        class="mt-1 text-[9px] font-semibold uppercase tracking-[.30em] text-[#987b68]"
                    >
                        Roasters
                    </div>

                </div>

            </a>


            {{-- =====================================================
                DESKTOP NAVIGATION
            ===================================================== --}}
            <nav
                class="hidden items-center gap-1 rounded-full
                    border border-[#eadbcf]
                    bg-white/50
                    p-1.5
                    text-[13px] font-medium
                    shadow-inner
                    backdrop-blur
                    lg:flex"
            >

                {{-- COFFEE --}}
                <a
                    href="#coffee"
                    class="nav-link group relative rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#a96841]
                        hover:text-white
                        hover:shadow-[0_6px_18px_rgba(169,104,65,0.25)]"
                >
                    Coffee
                </a>


                {{-- ABOUT DROPDOWN --}}
                <div class="group/nav relative">

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full
                            px-3.5 py-2.5
                            text-[#65564d]
                            transition-all duration-300
                            group-hover/nav:bg-[#b7784f]
                            group-hover/nav:text-white
                            group-hover/nav:shadow-[0_6px_18px_rgba(183,120,79,0.20)]"
                    >
                        About

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-3.5 w-3.5 transition-transform duration-300 group-hover/nav:rotate-180"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m19 9-7 7-7-7"
                            />
                        </svg>
                    </button>


                    {{-- Dropdown --}}
                    <div
                        class="pointer-events-none absolute left-1/2 top-full
                            w-[245px]
                            -translate-x-1/2 translate-y-3
                            pt-4
                            opacity-0
                            transition-all duration-300
                            group-hover/nav:pointer-events-auto
                            group-hover/nav:translate-y-0
                            group-hover/nav:opacity-100"
                    >

                        <div
                            class="overflow-hidden rounded-[1.4rem]
                                border border-[#eadbcf]
                                bg-[#fffaf5]/95
                                p-2
                                shadow-[0_20px_50px_rgba(64,40,26,0.16)]
                                backdrop-blur-xl"
                        >

                            {{-- WHY RANN --}}
                            <a
                                href="#why-rann"
                                class="group/item flex items-center gap-3
                                    rounded-xl px-4 py-3
                                    transition
                                    hover:bg-[#f1e2d5]"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center
                                        rounded-full bg-[#ead8ca]
                                        text-xs text-[#9c6341]"
                                >
                                    01
                                </span>

                                <div>

                                    <p
                                        class="text-xs font-semibold text-[#392920]
                                            transition group-hover/item:text-[#9c603c]"
                                    >
                                        Why Rann Coffee
                                    </p>

                                    <p
                                        class="mt-1 text-[9px] text-[#9a8578]"
                                    >
                                        What makes us different
                                    </p>

                                </div>
                            </a>


                            {{-- PHILOSOPHY --}}
                            <a
                                href="#philosophy"
                                class="group/item flex items-center gap-3
                                    rounded-xl px-4 py-3
                                    transition
                                    hover:bg-[#f1e2d5]"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center
                                        rounded-full bg-[#ead8ca]
                                        text-xs text-[#9c6341]"
                                >
                                    02
                                </span>

                                <div>

                                    <p
                                        class="text-xs font-semibold text-[#392920]
                                            transition group-hover/item:text-[#9c603c]"
                                    >
                                        Our Philosophy
                                    </p>

                                    <p
                                        class="mt-1 text-[9px] text-[#9a8578]"
                                    >
                                        How we approach coffee
                                    </p>

                                </div>
                            </a>


                            {{-- ROASTER --}}
                            <a
                                href="#roaster"
                                class="group/item flex items-center gap-3
                                    rounded-xl px-4 py-3
                                    transition
                                    hover:bg-[#f1e2d5]"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center
                                        rounded-full bg-[#ead8ca]
                                        text-xs text-[#9c6341]"
                                >
                                    03
                                </span>

                                <div>

                                    <p
                                        class="text-xs font-semibold text-[#392920]
                                            transition group-hover/item:text-[#9c603c]"
                                    >
                                        Meet The Roaster
                                    </p>

                                    <p
                                        class="mt-1 text-[9px] text-[#9a8578]"
                                    >
                                        Behind every batch
                                    </p>

                                </div>
                            </a>

                        </div>

                    </div>

                </div>


                {{-- ROASTERY --}}
                <a
                    href="#roastery"
                    class="nav-link rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#c1845d]
                        hover:text-white
                        hover:shadow-[0_6px_18px_rgba(193,132,93,0.25)]"
                >
                    Roastery
                </a>


                {{-- ESPRESSO BAR --}}
                <a
                    href="#espresso-bar"
                    class="nav-link rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#b87852]
                        hover:text-white"
                >
                    Espresso Bar
                </a>


                {{-- WHOLESALE --}}
                <a
                    href="#wholesale"
                    class="nav-link rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#704731]
                        hover:text-white
                        hover:shadow-[0_6px_18px_rgba(112,71,49,0.25)]"
                >
                    Wholesale
                </a>


                {{-- FAQ --}}
                <a
                    href="#faq"
                    class="nav-link rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#9b735a]
                        hover:text-white"
                >
                    FAQ
                </a>


                {{-- VISIT --}}
                <a
                    href="#visit"
                    class="nav-link rounded-full
                        px-3.5 py-2.5
                        text-[#65564d]
                        transition-all duration-300
                        hover:-translate-y-0.5
                        hover:bg-[#9f6542]
                        hover:text-white"
                >
                    Visit
                </a>

            </nav>

            {{-- RIGHT --}}
            <div class="flex items-center gap-2">

                {{-- Desktop CTA --}}
                <a
                    href="#order-form"
                    class="group hidden items-center gap-2 rounded-full
                        bg-gradient-to-r from-[#30221b] via-[#5d3b2b] to-[#9d623f]
                        px-5 py-3
                        text-xs font-semibold text-white
                        shadow-[0_8px_20px_rgba(67,42,28,0.20)]
                        transition-all duration-300
                        hover:-translate-y-1
                        hover:scale-[1.02]
                        hover:shadow-[0_12px_28px_rgba(157,98,63,0.32)]
                        sm:flex"
                >
                    Order Coffee

                    <span
                        class="transition-transform duration-300
                            group-hover:translate-x-1
                            group-hover:rotate-12"
                    >
                        ↗
                    </span>
                </a>


                {{-- MOBILE BUTTON --}}
                <button
                    id="mobile-menu-button"
                    type="button"
                    aria-label="Open menu"
                    class="flex h-11 w-11 items-center justify-center rounded-full
                           border border-[#e2cdbd]
                           bg-gradient-to-br from-white to-[#f3dfcf]
                           text-[#34261f]
                           shadow-sm
                           transition-all duration-300
                           hover:scale-105
                           hover:border-[#b9774f]
                           hover:bg-[#b9774f]
                           hover:text-white
                           hover:shadow-md
                           lg:hidden"
                >
                    <svg
                        id="menu-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 7h16M4 12h16M4 17h16"
                        />
                    </svg>
                </button>

            </div>

        </div>

    </div>

    {{-- MOBILE MENU --}}
    <div
        id="mobile-menu"
        class="pointer-events-none fixed inset-0 z-[-1] flex translate-y-[-20px] flex-col overflow-y-auto
               bg-gradient-to-b from-[#fff9f2] via-[#f6eadf] to-[#efe0d3]
               px-6 pb-10 pt-32
               opacity-0
               backdrop-blur-xl
               transition-all duration-500
               lg:hidden"
    >

        <nav class="flex flex-col">

            <a
                href="#coffee"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Coffee
                <span class="ml-2 text-sm opacity-0 transition group-hover:opacity-100">
                    →
                </span>
            </a>


            <a
                href="#espresso-bar"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Espresso Bar
            </a>


            <a
                href="#why-rann"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Why Rann
            </a>


            <a
                href="#philosophy"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Our Philosophy
            </a>


            <a
                href="#roastery"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Roastery
            </a>


            <a
                href="#roaster"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Meet The Roaster
            </a>


            <a
                href="#testimonials"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Testimoni
            </a>


            <a
                href="#wholesale"
                class="mobile-nav-link group
                    border-b border-[#decfc1]
                    py-4
                    font-display text-2xl text-[#30221b]
                    transition-all duration-300
                    hover:pl-3 hover:text-[#a66440]"
            >
                Wholesale
            </a>


            <div class="grid grid-cols-2 gap-3 pt-5">

                <a
                    href="#faq"
                    class="mobile-nav-link rounded-full
                        border border-[#dbcabd]
                        px-4 py-3
                        text-center text-xs font-semibold text-[#5c473b]"
                >
                    FAQ
                </a>

                <a
                    href="#visit"
                    class="mobile-nav-link rounded-full
                        border border-[#dbcabd]
                        px-4 py-3
                        text-center text-xs font-semibold text-[#5c473b]"
                >
                    Visit Us
                </a>

            </div>

        </nav>


        <div class="mt-auto">

            <a
                href="https://www.instagram.com/rann.coffeeroasters"
                target="_blank"
                rel="noopener"
                class="my-5 block text-center text-xs tracking-[.22em] text-[#9d8170] transition hover:text-[#a66440]"
            >
                @rann.coffeeroasters • Parepare
            </a>

            <a
                href="https://wa.me/6287856112999"
                target="_blank"
                class="flex w-full items-center justify-between rounded-full
                       bg-gradient-to-r from-[#30221b] via-[#5b3929] to-[#9f6340]
                       px-6 py-4
                       text-sm font-semibold text-white
                       shadow-xl
                       transition-all duration-300
                       hover:scale-[1.02]"
            >
                Order via WhatsApp

                <span>↗</span>
            </a>

        </div>

    </div>

</header>