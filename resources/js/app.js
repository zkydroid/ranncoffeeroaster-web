import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {

    const navbarInner = document.getElementById('navbar-inner');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileButton = document.getElementById('mobile-menu-button');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');

    let menuOpen = false;


    // ==========================================
    // NAVBAR SCROLL
    // ==========================================

    const handleNavbarScroll = () => {

        if (!navbarInner) {
            return;
        }

        if (window.scrollY > 30) {

            navbarInner.classList.add(
                'shadow-xl',
                'bg-[#fffaf4]/95'
            );

            navbarInner.classList.remove(
                'bg-[#fffaf4]/80'
            );

        } else {

            navbarInner.classList.remove(
                'shadow-xl',
                'bg-[#fffaf4]/95'
            );

            navbarInner.classList.add(
                'bg-[#fffaf4]/80'
            );

        }

    };


    window.addEventListener('scroll', handleNavbarScroll);

    handleNavbarScroll();

    // ==========================================
    // FAQ ACCORDION
    // ==========================================

    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach((item) => {

        const button = item.querySelector('.faq-button');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');

        button.addEventListener('click', () => {

            const isOpen = item.classList.contains('faq-open');


            // Tutup FAQ lainnya
            faqItems.forEach((otherItem) => {

                const otherContent =
                    otherItem.querySelector('.faq-content');

                const otherIcon =
                    otherItem.querySelector('.faq-icon');


                otherItem.classList.remove('faq-open');

                otherContent.style.maxHeight = null;

                otherIcon.textContent = '+';

                otherIcon.classList.remove(
                    'rotate-45',
                    'bg-[#a66b46]',
                    'text-white'
                );

            });


            // Buka FAQ yang diklik
            if (!isOpen) {

                item.classList.add('faq-open');

                content.style.maxHeight =
                    content.scrollHeight + 'px';

                icon.textContent = '×';

                icon.classList.add(
                    'bg-[#a66b46]',
                    'text-white'
                );

            }

        });

    });


    // ==========================================
    // MOBILE MENU
    // ==========================================

    const toggleMenu = () => {

        menuOpen = !menuOpen;


        if (menuOpen) {

            mobileMenu.classList.remove(
                'pointer-events-none',
                'opacity-0',
                'translate-y-[-20px]'
            );

            mobileMenu.classList.add(
                'opacity-100',
                'translate-y-0'
            );

            document.body.classList.add('overflow-hidden');

        } else {

            mobileMenu.classList.add(
                'pointer-events-none',
                'opacity-0',
                'translate-y-[-20px]'
            );

            mobileMenu.classList.remove(
                'opacity-100',
                'translate-y-0'
            );

            document.body.classList.remove('overflow-hidden');

        }

    };


    if (mobileButton) {

        mobileButton.addEventListener('click', toggleMenu);

    }


    mobileLinks.forEach(link => {

        link.addEventListener('click', () => {

            if (menuOpen) {
                toggleMenu();
            }

        });

    });

    // ==========================================
    // ORDER FORM (WHATSAPP)
    // ==========================================

    const orderForm = document.getElementById('order-form-element');

    if (orderForm) {

        orderForm.addEventListener('submit', (event) => {

            event.preventDefault();

            const name = document.getElementById('order-name').value.trim();
            const product = document.getElementById('order-product').value;
            const size = document.getElementById('order-size').value;
            const qty = document.getElementById('order-qty').value;
            const note = document.getElementById('order-note').value.trim();

            const lines = [
                `Halo Rann Coffee Roasters, saya ${name} ingin memesan:`,
                `- Produk: ${product}`,
                `- Ukuran: ${size}`,
                `- Jumlah: ${qty}`,
            ];

            if (note) {
                lines.push(`- Catatan: ${note}`);
            }

            const url = 'https://wa.me/6287856112999?text='
                + encodeURIComponent(lines.join('\n'));

            window.open(url, '_blank');

        });

    }

});