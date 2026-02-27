<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center pt-32 md:pt-36 pb-20 overflow-hidden bg-grid">
    <div class="section-container relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 order-2 lg:order-1">
                <div class="inline-flex items-center gap-3 mb-6 md:mb-8">
                    <span class="h-px w-8 bg-brand-600"></span>
                    <span class="text-xs md:text-sm font-bold tracking-widest uppercase text-brand-600">India: A MICE
                        Destination Par Excellence</span>
                </div>

                <h1
                    class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-display font-medium leading-[1.1] mb-6 md:mb-8 text-brand-dark">
                    We Don't Just Manage Conferences, <br class="hidden md:block">
                    <span class="italic font-light">We Engineer Them.</span>
                </h1>

                <p class="text-lg md:text-xl text-slate-600 max-w-2xl leading-relaxed mb-8 md:mb-12">
                    CWTPI is your technology-driven partner for impactful conferences. With 30+ years of leadership,
                    we deliver turnkey solutions for global congresses and exhibitions.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#about"
                        class="bg-brand-dark text-white px-10 py-5 font-semibold text-sm uppercase tracking-widest hover:bg-brand-600 transition-all">
                        BROCHURE DOWNLOAD
                    </a>
                    <a href="#works"
                        class="border border-brand-dark/10 bg-white px-10 py-5 font-semibold text-sm uppercase tracking-widest hover:border-brand-dark transition-all">
                        REQUEST FOR PROPOSAL
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative order-1 lg:order-2 mb-12 lg:mb-0">
                <div
                    class="hero-slider relative aspect-[4/5] sm:aspect-[16/9] lg:aspect-[4/5] overflow-hidden bg-slate-100 rounded-sm shadow-2xl skew-y-1">
                    <!-- Slider Images -->
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100 slider-image"
                        data-index="0">
                        <img src="/assets/hero/1.jpg" alt="Convention Center"
                            class="w-full h-full object-cover zoom-effect">
                    </div>
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slider-image"
                        data-index="1">
                        <img src="/assets/hero/2.jpg" alt="Stage Lighting"
                            class="w-full h-full object-cover zoom-effect">
                    </div>
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slider-image"
                        data-index="2">
                        <img src="/assets/hero/3.jpg" alt="Audience" class="w-full h-full object-cover zoom-effect">
                    </div>
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slider-image"
                        data-index="3">
                        <img src="/assets/hero/4.jpg" alt="Networking" class="w-full h-full object-cover zoom-effect">
                    </div>
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slider-image"
                        data-index="4">
                        <img src="/assets/hero/5.jpg" alt="Discussion" class="w-full h-full object-cover zoom-effect">
                    </div>

                    <!-- Gradient Overlay for Premium Look -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none">
                    </div>
                </div>

                <!-- Floating Stat -->
                <div
                    class="absolute -bottom-6 -left-4 md:-bottom-8 md:-left-8 bg-white p-6 md:p-8 shadow-xl border border-gray-100 max-w-[200px] md:max-w-[240px] z-20">
                    <div class="text-3xl md:text-4xl font-display font-bold mb-1">15,000+</div>
                    <div class="text-[10px] md:text-xs font-bold uppercase tracking-wider text-slate-400">Total
                        Delegates Managed
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .zoom-effect {
        animation: kenBurns 10s linear infinite alternate;
    }

    @keyframes kenBurns {
        from {
            transform: scale(1);
        }

        to {
            transform: scale(1.15);
        }
    }
</style>

<script>
    (function () {
        let currentIndex = 0;
        const images = document.querySelectorAll('.slider-image');
        const totalImages = images.length;

        function nextImage() {
            images[currentIndex].classList.remove('opacity-100');
            images[currentIndex].classList.add('opacity-0');

            currentIndex = (currentIndex + 1) % totalImages;

            images[currentIndex].classList.remove('opacity-0');
            images[currentIndex].classList.add('opacity-100');
        }

        setInterval(nextImage, 4000); // Change image every 4 seconds
    })();
</script>