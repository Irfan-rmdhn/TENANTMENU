@props([
    'duration' => 5000,
    'stopOnHover' => true,
    'aspect' => 'aspect-video',
    'thumbs' => false,
    'thumbAspect' => 'aspect-square'
])

<div
    x-data="{
        activeSlide: 0,
        slideCount: 0,
        interval: null,
        duration: Number({{ $duration }}),
        stopOnHover: {{ $stopOnHover ? 'true' : 'false' }},
        thumbnails: [],

        init() {
            const slides = this.$el.querySelectorAll('[data-slide]');
            this.slideCount = slides.length;

            if ({{ $thumbs ? 'true' : 'false' }}) {
                slides.forEach(slide => {
                    const img = slide.querySelector('img');
                    const video = slide.querySelector('video');
                    this.thumbnails.push(img ? img.src : (video ? video.getAttribute('poster') : ''));
                });
            }

            this.$nextTick(() => {
                this.checkVideo(); // Cek video di slide pertama saat load
                this.start();
            });

            this.$watch('activeSlide', index => {
                // 1. Auto-scroll thumbnail
                if (this.thumbnails.length) {
                    const container = this.$refs.thumbContainer;
                    const activeThumb = container.children[index];
                    if (activeThumb) {
                        container.scrollTo({
                            left: activeThumb.offsetLeft - (container.offsetWidth / 2) + (activeThumb.offsetWidth / 2),
                            behavior: 'smooth'
                        });
                    }
                }

                // 2. Cek Video & Resume Logic
                this.checkVideo();
            });
        },

        checkVideo() {
            this.stop(); // Hentikan interval setiap kali slide berubah

            const currentSlide = this.$el.querySelectorAll('[data-slide]')[this.activeSlide];
            const video = currentSlide ? currentSlide.querySelector('video') : null;

            if (video) {
                // Jika ada video, pastikan video diputar dari awal (opsional)
                video.currentTime = 0;
                video.play().catch(() => console.log('Autoplay video diblokir browser, butuh interaksi user.'));

                // Listener: Saat video selesai, pindah ke slide berikutnya
                video.onended = () => {
                    this.next();
                    this.start(); // Jalankan lagi autoplay setelah pindah dari video
                };
            } else {
                // Jika bukan video, jalankan interval normal
                this.start();
            }
        },

        start() {
            if (this.duration === 0 || this.slideCount <= 1) return;

            // Cek ulang apakah slide aktif saat ini video (jangan start interval jika ya)
            const currentSlide = this.$el.querySelectorAll('[data-slide]')[this.activeSlide];
            if (currentSlide && currentSlide.querySelector('video')) return;

            this.stop();
            this.interval = setInterval(() => this.next(), this.duration);
        },

        stop() {
            clearInterval(this.interval);
        },

        next() {
            this.activeSlide = (this.activeSlide + 1) % this.slideCount;
        },

        prev() {
            this.activeSlide = (this.activeSlide - 1 + this.slideCount) % this.slideCount;
        },

        goTo(index) {
            this.activeSlide = index;
        }
    }"
    @mouseenter="stopOnHover && stop()"
    @mouseleave="stopOnHover && start()"
    {{ $attributes->merge(['class'=>'relative w-full overflow-hidden group']) }}
>
    <div class="relative w-full {{ $aspect }} overflow-hidden bg-black">
        <div class="relative w-full h-full">
            {{ $slot }}
        </div>

        <div class="absolute inset-0 flex items-center justify-between p-4 pointer-events-none" x-show="slideCount > 1">
            <button @click="prev()" class="pointer-events-auto p-2 rounded-full bg-black/50 hover:bg-black/75 text-white transition-opacity opacity-10 group-hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            </button>
            <button @click="next()" class="pointer-events-auto p-2 rounded-full bg-black/50 hover:bg-black/75 text-white transition-opacity opacity-10 group-hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </button>
        </div>
    </div>

    @if($thumbs)
    <div
        x-ref="thumbContainer"
        class="flex gap-2 mt-2 overflow-x-auto pb-2 scroll-smooth"
        x-show="slideCount > 1"
        style="scrollbar-width: none; -ms-overflow-style: none;"
    >
        <style> [x-ref="thumbContainer"]::-webkit-scrollbar { display: none; } </style>
        <template x-for="(src, index) in thumbnails" :key="index">
            <button
                @click="goTo(index)"
                class="relative flex-shrink-0 border-2 transition-all duration-300 {{ $thumbAspect }} h-20 bg-gray-900 overflow-hidden rounded-sm"
                :class="activeSlide === index ? 'border-blue-500 opacity-100 scale-105' : 'border-transparent opacity-40'"
            >
                <template x-if="src">
                    <img :src="src" class="w-full h-full bg-cover bg-top">
                </template>
                <template x-if="!src">
                    <div class="w-full h-full flex items-center justify-center bg-gray-800">
                        <svg class="size-6 text-white/30" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </template>
            </button>
        </template>
    </div>
    @endif
</div>
