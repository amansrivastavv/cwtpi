<?php
// Minimal Professional Header with Fixed Aesthetic Mobile Menu
?>
<header id="site-header"
    class="fixed w-full top-0 z-[100] transition-all duration-300 bg-white border-b border-gray-100">
    <div class="section-container flex items-center justify-between py-5">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-4 relative z-[110]">
            <div class="p-2 ">
                <img src="/assets/Logo Orange_2.png" alt="CWTPI" class="h-20 w-auto">
            </div>

        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-10">
            <a href="/"
                class="text-[11px] font-bold text-gray-400 hover:text-brand-dark transition-colors uppercase tracking-[0.2em]">Home</a>
            <a href="#about"
                class="text-[11px] font-bold text-gray-400 hover:text-brand-dark transition-colors uppercase tracking-[0.2em]">Why
                Us?</a>
            <a href="#technology"
                class="text-[11px] font-bold text-gray-400 hover:text-brand-dark transition-colors uppercase tracking-[0.2em]">Our
                Service</a>
            <a href="mailto:info@cwtpi.com"
                class="px-7 py-3 bg-brand-dark text-white text-[11px] font-bold uppercase tracking-[0.2em] transition-all hover:bg-brand-600">
                CONTACT US
            </a>
        </nav>

        <!-- Mobile Menu Trigger -->
        <button id="mobile-toggle"
            class="md:hidden flex items-center p-2 text-brand-dark focus:outline-none relative z-[110]">
            <div class="w-6 h-5 relative flex flex-col justify-between">
                <span id="line-1" class="w-full h-0.5 bg-current transition-all duration-300"></span>
                <span id="line-2" class="w-full h-0.5 bg-current transition-all duration-300"></span>
                <span id="line-3" class="w-full h-0.5 bg-current transition-all duration-300"></span>
            </div>
        </button>
    </div>

    <!-- Aesthetic Mobile Menu Overlay -->
    <div id="mobile-menu"
        class="fixed inset-0 bg-white z-[105] translate-x-full transition-transform duration-500 ease-in-out md:hidden flex flex-col pt-32 px-10">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-grid"></div>

        <nav class="flex flex-col gap-8 relative z-10">
            <div class="flex flex-col">
                <span class="text-[10px] font-bold text-brand-600 tracking-[0.4em] uppercase mb-2">Navigation</span>
                <a href="/" class="mobile-link text-4xl font-display font-medium text-brand-dark py-2">Home</a>
                <a href="#about" class="mobile-link text-4xl font-display font-medium text-brand-dark py-2">Why Us?</a>
                <a href="#technology" class="mobile-link text-4xl font-display font-medium text-brand-dark py-2">Our
                    Service</a>
            </div>

            <div class="h-px w-full bg-gray-100 my-4"></div>

            <div class="flex flex-col gap-4">
                <span class="text-[10px] font-bold text-gray-400 tracking-[0.4em] uppercase">Get In Touch</span>
                <a href="mailto:info@cwtpi.com" class="mobile-link text-xl font-bold text-brand-dark">info@cwtpi.com</a>
                <a href="mailto:info@cwtpi.com"
                    class="inline-block mt-2 px-8 py-4 bg-brand-dark text-white text-xs font-bold uppercase tracking-widest text-center shadow-lg">CONTACT
                    US</a>
            </div>
        </nav>

        <div class="mt-auto pb-12">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">
                Conference Works & Travel <br>Planners India (CWTPI)
            </p>
        </div>
    </div>
</header>

<script>
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');
    const line1 = document.getElementById('line-1');
    const line2 = document.getElementById('line-2');
    const line3 = document.getElementById('line-3');

    let isMenuOpen = false;

    function toggleMenu() {
        isMenuOpen = !isMenuOpen;

        if (isMenuOpen) {
            mobileMenu.classList.remove('translate-x-full');
            // Animate lines to X
            line1.style.transform = 'translateY(9px) rotate(45deg)';
            line2.style.opacity = '0';
            line2.style.transform = 'translateX(20px)';
            line3.style.transform = 'translateY(-9px) rotate(-45deg)';
            document.body.style.overflow = 'hidden';
        } else {
            mobileMenu.classList.add('translate-x-full');
            // Back to burger
            line1.style.transform = 'none';
            line2.style.opacity = '1';
            line2.style.transform = 'none';
            line3.style.transform = 'none';
            document.body.style.overflow = '';
        }
    }

    mobileToggle.addEventListener('click', toggleMenu);

    // Close menu when a link is clicked
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (isMenuOpen) toggleMenu();
        });
    });

    // Scroll effect for header
    window.addEventListener('scroll', () => {
        const header = document.getElementById('site-header');
        if (window.scrollY > 50) {
            header.classList.add('shadow-sm');
        } else {
            header.classList.remove('shadow-sm');
        }
    });
</script>