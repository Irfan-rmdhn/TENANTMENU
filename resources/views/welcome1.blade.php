<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TenantPro - Multi-Tenant Menu Platform</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <style>
            /*! tailwindcss v4.0.14 | MIT License | https://tailwindcss.com */
            @layer theme{:root,:host{--font-sans:ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-stone-50:oklch(.985 .001 106.423);--color-stone-100:oklch(.97 .001 106.423);--color-stone-200:oklch(.923 .003 48.717);--color-stone-300:oklch(.869 .005 56.366);--color-stone-400:oklch(.709 .01 56.259);--color-stone-500:oklch(.556 .015 56.541);--color-stone-600:oklch(.439 .015 56.765);--color-stone-700:oklch(.37 .013 56.126);--color-stone-800:oklch(.268 .007 34.298);--color-stone-900:oklch(.216 .006 56.043);--color-stone-950:oklch(.147 .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-7xl:80rem;--aspect-video:16/9;--default-font-family: 'Instrument Sans', sans-serif;}}
            @layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif,system-ui,sans-serif)}body{line-height:inherit}}
            @layer utilities {
                .container { width: 100%; margin-inline: auto; padding-inline: 1.5rem; }
                @media (width >= 40rem) { .container { max-width: 40rem; } }
                @media (width >= 48rem) { .container { max-width: 48rem; } }
                @media (width >= 64rem) { .container { max-width: 64rem; } }
                @media (width >= 80rem) { .container { max-width: 80rem; } }
                .text-balance { text-wrap: balance; }
            }
        </style>
    </head>
    <body class="antialiased bg-stone-50 dark:bg-stone-950 text-stone-900 dark:text-stone-50 selection:bg-orange-500 selection:text-white">

        <!-- Navigation -->
        <header class="sticky top-0 z-50 w-full bg-stone-50/80 dark:bg-stone-950/80 backdrop-blur-md border-b border-stone-200 dark:border-stone-800">
            <div class="container flex h-16 items-center justify-between">
                <a href="#" class="flex items-center gap-2 font-bold text-xl tracking-tight">
                    <svg class="h-6 w-6 text-orange-600 dark:text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-5.5-2.5l7.51-3.49L17.5 6.5 9.99 9.99 6.5 17.5zm5.5-6.6c.61 0 1.1.49 1.1 1.1s-.49 1.1-1.1 1.1-1.1-.49-1.1-1.1.49-1.1 1.1-1.1z"/></svg>
                    <span>TenantPro</span>
                </a>
                <nav class="hidden md:flex gap-8 text-sm font-medium">
                    <a href="#examples" class="hover:text-orange-600 transition-colors">Examples</a>
                    <a href="#features" class="hover:text-orange-600 transition-colors">Features</a>
                    <a href="#pricing" class="hover:text-orange-600 transition-colors">Pricing</a>
                </nav>
                <div class="flex items-center gap-4">
                     @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-orange-600">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:block text-sm font-medium hover:text-orange-600">Sign In</a>
                            <a href="{{ route('register') }}" class="rounded-full bg-stone-900 dark:bg-white text-white dark:text-stone-900 px-5 py-2 text-sm font-medium hover:bg-orange-600 dark:hover:bg-stone-200 transition-colors">
                                Get Started
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </header>

        <main>
            <!-- Hero -->
            <section class="relative pt-16 pb-20 lg:pt-32 lg:pb-28 overflow-hidden">
                <div class="container">
                    <div class="max-w-3xl mx-auto text-center">
                        <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-6 text-balance">
                            Your Digital Menu, <br class="hidden md:block"/>
                            <span class="text-orange-600 dark:text-orange-500">Perfected.</span>
                        </h1>
                        <p class="text-lg md:text-xl text-stone-600 dark:text-stone-400 mb-10 max-w-2xl mx-auto text-balance">
                            The ultimate platform for cafes, restaurants, and bars to host their menus.
                            Multiple tenants, one seamless experience.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center gap-4">
                            <a href="#examples" class="rounded-full bg-stone-900 dark:bg-white text-white dark:text-stone-900 px-8 py-3.5 font-semibold hover:bg-orange-600 dark:hover:bg-stone-200 transition-colors flex items-center justify-center gap-2">
                                Explore Menus
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </a>
                            <a href="{{ route('register') }}" class="rounded-full border border-stone-300 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 px-8 py-3.5 font-medium transition-colors">
                                Create Your Own
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Hero Image Grid -->
                <div class="container mt-20">
                     <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 opacity-90">
                        <div class="col-span-1 space-y-4 md:space-y-8 mt-12">
                             <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl">
                                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&q=80&w=800" alt="Coffee" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                             </div>
                        </div>
                         <div class="col-span-1 space-y-4 md:space-y-8">
                            <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl">
                                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&q=80&w=800" alt="Cafe interior" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl bg-stone-200 dark:bg-stone-800 flex items-center justify-center p-6">
                                <div class="text-center">
                                    <span class="block text-4xl mb-2">🍰</span>
                                    <h3 class="font-bold text-lg">Pastries</h3>
                                    <p class="text-sm text-stone-500">Daily baked goods</p>
                                </div>
                            </div>
                         </div>
                         <div class="col-span-1 space-y-4 md:space-y-8 mt-8">
                            <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl bg-orange-100 dark:bg-orange-950/30 flex items-center justify-center p-6">
                                <div class="text-center">
                                    <span class="block text-4xl mb-2">☕</span>
                                    <h3 class="font-bold text-lg text-orange-900 dark:text-orange-100">Specialty Coffee</h3>
                                    <p class="text-sm text-orange-700 dark:text-orange-300">Sourced globally</p>
                                </div>
                            </div>
                             <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl">
                                <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&q=80&w=800" alt="Latte art" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                             </div>
                         </div>
                         <div class="col-span-1 space-y-4 md:space-y-8 mt-20">
                             <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl">
                                <img src="https://images.unsplash.com/photo-1595434091143-b375ced5fe5c?auto=format&fit=crop&q=80&w=800" alt="Croissants" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                             </div>
                         </div>
                     </div>
                </div>
            </section>

            <!-- Examples Section (Multi-Tenant Concept) -->
            <section id="examples" class="py-24 bg-white dark:bg-black">
                <div class="container">
                     <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                        <div class="max-w-2xl">
                            <h2 class="text-sm font-semibold text-orange-600 uppercase tracking-widest mb-3">Our Tenants</h2>
                            <h3 class="text-4xl font-bold mb-4">Explore Community Menus</h3>
                            <p class="text-stone-600 dark:text-stone-400">Discover diverse culinary experiences hosted on TenantPro. Each tenant manages their own unique menu.</p>
                        </div>
                        <a href="#" class="font-medium hover:text-orange-600 flex items-center gap-1 transition-colors">
                            View all tenants <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                     </div>

                     <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                         <!-- Tenant Card 1 -->
                         <div class="group cursor-pointer">
                             <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                                 <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?auto=format&fit=crop&q=80&w=800" alt="The Coffee Spot" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                 <div class="absolute top-4 left-4 bg-white/90 dark:bg-black/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Cafe</div>
                             </div>
                             <h4 class="text-xl font-bold mb-1 group-hover:text-orange-600 transition-colors">Morning Brew</h4>
                             <p class="text-sm text-stone-500 dark:text-stone-400 mb-2">Artisan coffee and pastries</p>
                             <div class="flex items-center gap-2 text-xs font-medium text-stone-600 dark:text-stone-300">
                                 <span class="flex items-center gap-1"><svg class="w-3 h-3 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> 4.9 (128 reviews)</span>
                                 <span>•</span>
                                 <span>$$</span>
                             </div>
                         </div>

                         <!-- Tenant Card 2 -->
                         <div class="group cursor-pointer">
                            <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                                <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&q=80&w=800" alt="Green Bowl" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-4 left-4 bg-white/90 dark:bg-black/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Bistro</div>
                            </div>
                            <h4 class="text-xl font-bold mb-1 group-hover:text-orange-600 transition-colors">Green Garden Bowl</h4>
                            <p class="text-sm text-stone-500 dark:text-stone-400 mb-2">Fresh, organic, and locally sourced</p>
                            <div class="flex items-center gap-2 text-xs font-medium text-stone-600 dark:text-stone-300">
                                <span class="flex items-center gap-1"><svg class="w-3 h-3 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> 4.7 (85 reviews)</span>
                                <span>•</span>
                                <span>$$$</span>
                            </div>
                        </div>

                        <!-- Tenant Card 3 -->
                        <div class="group cursor-pointer">
                            <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">
                                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&q=80&w=800" alt="Slice Pizza" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-4 left-4 bg-white/90 dark:bg-black/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Pizzeria</div>
                            </div>
                            <h4 class="text-xl font-bold mb-1 group-hover:text-orange-600 transition-colors">Slice & Dice</h4>
                            <p class="text-sm text-stone-500 dark:text-stone-400 mb-2">Authentic wood-fired pizza</p>
                            <div class="flex items-center gap-2 text-xs font-medium text-stone-600 dark:text-stone-300">
                                <span class="flex items-center gap-1"><svg class="w-3 h-3 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> 4.8 (210 reviews)</span>
                                <span>•</span>
                                <span>$$</span>
                            </div>
                        </div>
                     </div>
                </div>
            </section>

             <!-- Story / Info Section -->
             <section class="py-24 bg-stone-100 dark:bg-stone-900 border-y border-stone-200 dark:border-stone-800">
                <div class="container">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                        <div class="order-2 md:order-1 relative">
                            <div class="aspect-square rounded-2xl overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=800" alt="Dashboard" class="w-full h-full object-cover">
                            </div>
                            <!-- Floating Card -->
                            <div class="absolute -bottom-8 -right-8 bg-white dark:bg-stone-800 p-6 rounded-xl shadow-2xl max-w-xs border border-stone-100 dark:border-stone-700">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-stone-900 dark:text-stone-100">+24% Revenue</div>
                                        <div class="text-xs text-stone-500">Last 30 days</div>
                                    </div>
                                </div>
                                <p class="text-sm text-stone-600 dark:text-stone-400">"TenantPro helped us streamline our orders and reach more customers."</p>
                            </div>
                        </div>
                        <div class="order-1 md:order-2">
                             <h2 class="text-sm font-semibold text-orange-600 uppercase tracking-widest mb-3">For Business Owners</h2>
                             <h3 class="text-4xl font-bold mb-6">Designed for the modern hospitality business</h3>
                             <p class="text-lg text-stone-600 dark:text-stone-400 mb-8 leading-relaxed">
                                 Whether you run a cozy coffee shop, a bustling bistro, or a chain of restaurants,
                                 TenantPro gives you the tools to manage your menus, orders, and customers in one place.
                             </p>
                             <ul class="space-y-4 mb-10">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-stone-700 dark:text-stone-300">Beautiful, mobile-ready digital menus</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-stone-700 dark:text-stone-300">QR code ordering and payments</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-stone-700 dark:text-stone-300">Multi-location support</span>
                                </li>
                             </ul>
                             <a href="{{ route('register') }}" class="inline-flex items-center gap-2 font-semibold text-orange-600 hover:text-orange-700">
                                 Start your free trial <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                             </a>
                        </div>
                    </div>
                </div>
             </section>

             <!-- Newsletter -->
             <section class="py-24 bg-stone-900 text-white relative overflow-hidden">
                 <div class="absolute inset-0 opacity-20">
                     <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&q=80&w=1600" alt="Background" class="w-full h-full object-cover grayscale">
                 </div>
                 <div class="container relative z-10 text-center">
                     <h2 class="text-3xl md:text-5xl font-bold mb-6">Join the Future of Dining</h2>
                     <p class="text-stone-300 max-w-2xl mx-auto mb-10 text-lg">
                         Get started with TenantPro today and transform how your customers experience your menu.
                     </p>
                     <div class="flex flex-col sm:flex-row justify-center gap-4 max-w-md mx-auto">
                         <input type="email" placeholder="Enter your email" class="rounded-full bg-white/10 border border-white/20 text-white placeholder-stone-400 px-6 py-3.5 focus:outline-none focus:ring-2 focus:ring-orange-500 w-full">
                         <button class="rounded-full bg-orange-600 text-white px-8 py-3.5 font-bold hover:bg-orange-700 transition-colors whitespace-nowrap">
                             Get Started
                         </button>
                     </div>
                 </div>
             </section>

        </main>

        <footer class="bg-stone-50 dark:bg-stone-950 border-t border-stone-200 dark:border-stone-800 pt-16 pb-12">
            <div class="container">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
                    <div class="col-span-2 md:col-span-1">
                        <a href="#" class="flex items-center gap-2 font-bold text-xl tracking-tight mb-4">
                            <svg class="h-6 w-6 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-5.5-2.5l7.51-3.49L17.5 6.5 9.99 9.99 6.5 17.5zm5.5-6.6c.61 0 1.1.49 1.1 1.1s-.49 1.1-1.1 1.1-1.1-.49-1.1-1.1.49-1.1 1.1-1.1z"/></svg>
                            <span>TenantPro</span>
                        </a>
                        <p class="text-stone-500 text-sm mb-6">Empowering food businesses with modern digital tools.</p>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Platform</h4>
                        <ul class="space-y-2 text-sm text-stone-600 dark:text-stone-400">
                            <li><a href="#" class="hover:text-orange-600">Menus</a></li>
                            <li><a href="#" class="hover:text-orange-600">Ordering</a></li>
                            <li><a href="#" class="hover:text-orange-600">Analytics</a></li>
                            <li><a href="#" class="hover:text-orange-600">Mobile App</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Company</h4>
                        <ul class="space-y-2 text-sm text-stone-600 dark:text-stone-400">
                            <li><a href="#" class="hover:text-orange-600">About Us</a></li>
                            <li><a href="#" class="hover:text-orange-600">Careers</a></li>
                            <li><a href="#" class="hover:text-orange-600">Blog</a></li>
                            <li><a href="#" class="hover:text-orange-600">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm text-stone-600 dark:text-stone-400">
                            <li><a href="#" class="hover:text-orange-600">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-orange-600">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-stone-200 dark:border-stone-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-stone-500">
                    <p>&copy; {{ date('Y') }} TenantPro. All rights reserved.</p>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-stone-900 dark:hover:text-white">Twitter</a>
                        <a href="#" class="hover:text-stone-900 dark:hover:text-white">Instagram</a>
                        <a href="#" class="hover:text-stone-900 dark:hover:text-white">LinkedIn</a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
