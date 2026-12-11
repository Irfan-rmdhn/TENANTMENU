<section class="py-24 bg-stone-100 dark:bg-stone-900 border-y border-stone-200 dark:border-stone-800 relative">
    <div class="absolute top-0 left-0 w-full h-full bg-bottom bg-no-repeat opacity-50" style="background-image: url('{{ asset('images/bg-footer.webp') }}');"></div>
    <div class="container">
        <div class="grid grid-cols-1 md:grid-cols-3 md:gap-16 items-center">
            <div class="relative">
                <div class="aspect-square rounded-2xl overflow-hidden">
                    {{-- <img src="{{ asset('images/ikn-ornamen.webp') }}" alt="Dashboard" class="w-full h-full object-cover"> --}}
                    <img src="{{ asset('images/logo.webp') }}" alt="Dashboard" class="w-full h-full object-cover">
                </div>

                <div class="hidden md:block absolute -bottom-8 -right-8 bg-white/50 backdrop-blur-sm dark:bg-stone-800 p-6 rounded-xl shadow-2xl max-w-xs border border-stone-100 dark:border-stone-700">
                    <div class="flex flex-col items-center">
                        <p class="text-sm text-stone-800 dark:text-stone-400">"Locally Integrated, Globally Connected"</p>
                        <p class="text-lg uppercase tracking-widest font-semibold text-stone-800 dark:text-stone-400">"Universally Inspired"</p>
                    </div>
                </div>
            </div>
            <div class="col-span-2 space-y-4">
                <h2 class="text-sm font-semibold text-orange-600 uppercase tracking-widest">Badan Usaha Otorita Ibu Kota Nusantara</h2>
                <h3 class="text-4xl font-bold font-aclonica">PT Bina Karya (Persero)</h3>

                <ul class="list-disc list-outside ms-4">
                    <li>Berdasarkan Peraturan Pemerintah no 44 Tahun 2023, PT Bina Karya (Persero) memiliki maksud dan tujuan untuk melaksanakan kegiatan usaha sebagai perusahaan holding, melaksanakan kegiatan usaha untuk mendukung pembangunan dan pengembangan Ibu Kota Nusantara serta Daerah Mitra.</li>
                    <li>Berdasarkan Perpres 63 tahun 2023 dan Kepka OIKN no 001 Tahun 2023 PT Bina Karya (Persero) ditugaskan untuk melakukan Kerjasama investasi dengan badan usaha dalam negeri dan luar negeri apabila badan usaha dalam negeri dan luar negeri tersebut ingin melakukan kerjasama investasi dengan Otorita Ibu Kota Nusantara.</li>
                </ul>

                <div class="flex justify-center">
                    <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo Tim Bina Karya, saya ingin bertanya mengenai kerjasama investasi" class="w-full flex flex-col md:flex-row gap-2 justify-center items-center text-xl font-extralight text-wrap bg-[#25D366]! hover:bg-[#25D366]/80! rounded-lg shadow md:h-10 relative pt-8 md:pt-0">
                        <flux:icon name="whatsapp" icon:variant="outline" class="size-14 absolute -top-1/4 md:relative md:top-1/2 md:-translate-y-1/3"></flux:icon>
                        <span class="px-2 pb-2 text-center">
                            Hubungi Kami untuk informasi lebih lanjut mengenai kerjasama
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
