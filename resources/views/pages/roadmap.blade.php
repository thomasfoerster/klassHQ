<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('roadmap.title') }}</title>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" href="/favicon.ico" sizes="any">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-display { font-family: 'DM Sans', system-ui, sans-serif; font-weight: 800; letter-spacing: -0.025em; }
            .font-body { font-family: 'DM Sans', system-ui, sans-serif; }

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
            .animate-fade-up-delay-5 { animation-delay: 0.5s; }
            .animate-fade-up-delay-6 { animation-delay: 0.6s; }

            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="antialiased font-body">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            @if (Route::has('login'))
                <nav class="relative z-50 bg-white border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <a href="/">
                                    <x-application-logo class="h-10 w-auto fill-current text-indigo-700" />
                                </a>
                            </div>
                            <div class="flex items-center gap-3">
                                <livewire:welcome.navigation />
                            </div>
                        </div>
                    </div>
                </nav>
            @endif

            <!-- Header -->
            <section class="bg-gradient-to-br from-indigo-50 via-slate-50 to-white py-16 sm:py-24">
                <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                    <h1 class="font-display text-4xl md:text-5xl text-gray-900 animate-fade-up">
                        {{ __('roadmap.headline') }}
                    </h1>
                    <p class="mt-6 text-lg md:text-xl text-gray-500 max-w-2xl mx-auto animate-fade-up animate-fade-up-delay-1">
                        {{ __('roadmap.sub') }}
                    </p>
                </div>
            </section>

            <!-- Roadmap Items -->
            <section class="flex-1 py-12 sm:py-16 bg-white">
                <div class="max-w-4xl mx-auto px-6 lg:px-8">
                    <h2 class="font-display text-2xl text-gray-900 mb-6 animate-fade-up">{{ __('roadmap.planned_headline') }}</h2>
                    <div class="grid grid-cols-1 gap-6">

                        <!-- Parent Reports -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-1">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.parent_reports_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.parent_reports_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Waiting List Notifications -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-2">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.waitinglist_notifications_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.waitinglist_notifications_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Student Absence -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-3">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.student_absence_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.student_absence_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Statistics -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-4">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.attendance_stats_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.attendance_stats_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Data Export -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-5">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.csv_export_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.csv_export_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Waiting List Confirmation Email -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-6">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.waitinglist_confirmation_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 whitespace-nowrap">
                                            {{ __('roadmap.status_planned') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.waitinglist_confirmation_description') }}</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h2 class="font-display text-2xl text-gray-900 mt-16 mb-6 animate-fade-up animate-fade-up-delay-6">{{ __('roadmap.done_headline') }}</h2>
                    <div class="grid grid-cols-1 gap-6">

                        <!-- Configurable Offerings -->
                        <div class="card-hover p-8 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-up animate-fade-up-delay-6">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-green-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ __('roadmap.waitinglist_offerings_title') }}</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 whitespace-nowrap">
                                            {{ __('roadmap.status_done') }} &middot; {{ __('roadmap.waitinglist_offerings_done_date') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">{{ __('roadmap.waitinglist_offerings_description') }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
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
                            <a href="{{ route('pages.roadmap') }}" class="text-gray-500 hover:text-gray-700 transition-colors font-medium text-indigo-600">
                                {{ __('homepage.footer_roadmap') }}
                            </a>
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
        </div>
    </body>
</html>
