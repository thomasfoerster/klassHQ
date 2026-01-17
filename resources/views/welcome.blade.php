<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('homepage.title') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-serif:400|dm-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-display { font-family: 'Instrument Serif', Georgia, serif; }
            .font-body { font-family: 'DM Sans', system-ui, sans-serif; }
            
            .hero-gradient {
                background: linear-gradient(135deg, #fef7ed 0%, #fef3e2 50%, #fce7d6 100%);
            }
            
            .card-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .card-hover:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
            }
            
            .animate-fade-up {
                animation: fadeUp 0.8s ease-out forwards;
                opacity: 0;
            }
            .animate-fade-up-delay-1 { animation-delay: 0.1s; }
            .animate-fade-up-delay-2 { animation-delay: 0.2s; }
            .animate-fade-up-delay-3 { animation-delay: 0.3s; }
            .animate-fade-up-delay-4 { animation-delay: 0.4s; }
            
            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .music-note {
                position: absolute;
                opacity: 0.06;
                font-size: 120px;
                color: #4f46e5;
                pointer-events: none;
            }
        </style>
    </head>
    <body class="antialiased font-body">
        <!-- Promotional Banner -->
        <div class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 text-center text-sm font-semibold tracking-wide">
            <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
                <span class="text-lg">🎉</span>
                {{ __('homepage.banner_free_2026') }}
            </div>
        </div>
        
        <!-- Hero Section -->
        <div class="hero-gradient relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="music-note top-20 left-10 rotate-12">♪</div>
            <div class="music-note top-40 right-20 -rotate-12">♫</div>
            <div class="music-note bottom-40 left-1/4 rotate-6">♪</div>
            
            <!-- Navigation -->
            @if (Route::has('login'))
                <nav class="relative z-10">
                    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <x-application-logo class="h-10 w-auto fill-current text-indigo-700" />
                            </div>
                            <div class="flex items-center gap-3">
                                <livewire:welcome.navigation />
                            </div>
                        </div>
                    </div>
                </nav>
            @endif

            <!-- Hero Content -->
            <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 pt-12 pb-12">
                <div class="text-center max-w-4xl mx-auto">
                    <h1 class="font-display text-5xl md:text-7xl text-gray-900 leading-tight animate-fade-up">
                        {{ __('homepage.main_headline') }}
                    </h1>
                    
                    <p class="mt-8 text-xl md:text-2xl text-gray-600 leading-relaxed max-w-2xl mx-auto animate-fade-up animate-fade-up-delay-1">
                        {{ __('homepage.main_sub') }}
                    </p>
                    
                    <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center animate-fade-up animate-fade-up-delay-2">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-full shadow-lg shadow-indigo-500/30 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:shadow-indigo-500/40">
                            {{ __('homepage.get_started') }}
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-8 py-4 bg-white/80 hover:bg-white text-gray-700 font-semibold rounded-full border border-gray-200 transition-all duration-300">
                            {{ __('homepage.learn_more') }}
                        </a>
                    </div>
                </div>
                
                <!-- Trust Indicator -->
                <div class="mt-10 text-center animate-fade-up animate-fade-up-delay-3">
                    <p class="text-sm text-gray-500 mb-4">{{ __('homepage.perfect_for') }}</p>
                    <div class="flex flex-wrap justify-center gap-6 text-gray-600 font-medium">
                        <span class="flex items-center gap-2 bg-white/60 px-4 py-2 rounded-full">
                            <span class="text-xl">🎹</span> {{ __('homepage.piano_teacher') }}
                        </span>
                        <span class="flex items-center gap-2 bg-white/60 px-4 py-2 rounded-full">
                            <span class="text-xl">🎸</span> {{ __('homepage.guitar_teacher') }}
                        </span>
                        <span class="flex items-center gap-2 bg-white/60 px-4 py-2 rounded-full">
                            <span class="text-xl">🎻</span> {{ __('homepage.violin_teacher') }}
                        </span>
                        <span class="flex items-center gap-2 bg-white/60 px-4 py-2 rounded-full">
                            <span class="text-xl">📚</span> {{ __('homepage.tutor') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section id="features" class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-10">
                    <h2 class="font-display text-4xl md:text-5xl text-gray-900">
                        {{ __('homepage.features_headline') }}
                    </h2>
                    <p class="mt-4 text-xl text-gray-500">
                        {{ __('homepage.features_sub') }}
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Feature 1: Attendance -->
                    <div class="card-hover p-8 bg-gradient-to-br from-amber-50 to-orange-50 rounded-3xl border border-amber-100">
                        <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-amber-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('homepage.attendance_headline') }}</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ __('homepage.attendance_text') }}
                        </p>
                    </div>

                    <!-- Feature 2: Progress -->
                    <div class="card-hover p-8 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl border border-emerald-100">
                        <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-emerald-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('homepage.progress_headline') }}</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ __('homepage.progress_text') }}
                        </p>
                    </div>

                    <!-- Feature 3: Inventory -->
                    <div class="card-hover p-8 bg-gradient-to-br from-violet-50 to-purple-50 rounded-3xl border border-violet-100">
                        <div class="w-14 h-14 bg-violet-100 rounded-2xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-violet-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('homepage.inventory_headline') }}</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ __('homepage.inventory_text') }}
                        </p>
                    </div>

                    <!-- Feature 4: Waiting List -->
                    <div class="card-hover p-8 bg-gradient-to-br from-sky-50 to-blue-50 rounded-3xl border border-sky-100">
                        <div class="w-14 h-14 bg-sky-100 rounded-2xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-sky-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('homepage.waitinglist_headline') }}</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ __('homepage.waitinglist_text') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-12 bg-gradient-to-br from-indigo-600 to-purple-600 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 text-9xl text-white">♪</div>
                <div class="absolute bottom-10 right-10 text-9xl text-white">♫</div>
            </div>
            <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative z-10">
                <h2 class="font-display text-4xl md:text-5xl text-white mb-6">
                    {{ __('homepage.cta_headline') }}
                </h2>
                <p class="text-xl text-indigo-100 mb-10">
                    {{ __('homepage.cta_text') }}
                </p>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-10 py-5 bg-white hover:bg-gray-50 text-indigo-600 font-bold text-lg rounded-full shadow-xl transition-all duration-300 hover:scale-105">
                    {{ __('homepage.get_started') }}
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="h-8 w-auto fill-current text-gray-400" />
                        <span class="text-sm text-gray-500">{{ __('homepage.copyright') }}</span>
                    </div>
                    
                    <div class="flex items-center gap-6 text-sm">
                        <a href="{{ route('pages.imprint') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                            {{ __('homepage.footer_imprint') }}
                        </a>
                        <a href="{{ route('pages.privacy') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                            {{ __('homepage.footer_privacy') }}
                        </a>
                        <a href="{{ route('pages.terms') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                            {{ __('homepage.footer_terms') }}
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
