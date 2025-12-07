<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Formação Modular') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-slate-100">
        <div class="min-h-screen flex flex-col">

            {{-- TOP BAR / NAVBAR --}}
            <header class="border-b border-slate-800 bg-slate-900/90 backdrop-blur">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        {{-- LOGO + NOME DA PLATAFORMA --}}
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500/10 border border-indigo-500/40">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                                    <path fill="currentColor" d="M4 4h7v7H4zm9 0h7v7h-7zM4 13h7v7H4zm9 7v-7h7v7z"/>
                                </svg>
                            </span>
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold tracking-tight">
                                    {{ config('app.name', 'Formação Modular') }}
                                </span>
                                <span class="text-xs text-slate-400">
                                    Plataforma de gestão de formação
                                </span>
                            </div>
                        </a>

                        {{-- MENU PRINCIPAL (DESKTOP) --}}
                        <nav class="hidden md:flex items-center gap-6 ml-10 text-sm">
                            <a href="{{ route('dashboard') }}"
                               class="pb-1 border-b-2 @if(request()->routeIs('dashboard')) border-indigo-500 text-indigo-400 @else border-transparent text-slate-300 hover:text-white hover:border-slate-500 @endif">
                                Dashboard
                            </a>

                            @if(Route::has('disciplinas.index'))
                                <a href="{{ route('disciplinas.index') }}"
                                   class="pb-1 border-b-2 @if(request()->routeIs('disciplinas.*')) border-indigo-500 text-indigo-400 @else border-transparent text-slate-300 hover:text-white hover:border-slate-500 @endif">
                                    Disciplinas
                                </a>
                            @endif

                            {{-- Exemplo de mais secções futuras --}}
                            {{-- <a href="#" class="pb-1 border-b-2 border-transparent text-slate-300 hover:text-white hover:border-slate-500">
                                Formandos
                            </a> --}}
                        </nav>
                    </div>

                    {{-- ÁREA UTILIZADOR / AUTENTICAÇÃO --}}
                    <div class="flex items-center gap-4">
                        @auth
                            <div class="hidden sm:flex flex-col items-end">
                                <span class="text-sm font-medium">
                                    {{ Auth::user()->name }}
                                </span>
                                <span class="text-xs text-slate-400">
                                    Utilizador autenticado
                                </span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="text-xs sm:text-sm inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-100 transition">
                                    Terminar sessão
                                </button>
                            </form>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="text-xs sm:text-sm inline-flex items-center px-3 py-1.5 rounded-lg border border-indigo-500/60 bg-indigo-600 hover:bg-indigo-500 text-white transition">
                                    Iniciar sessão
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </header>

            {{-- HEADER ESPECÍFICO DE CADA PÁGINA (OPCIONAL) --}}
            @isset($header)
                <div class="border-b border-slate-800 bg-slate-900/60">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            {{-- CONTEÚDO PRINCIPAL --}}
            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {{ $slot }}
                </div>
            </main>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-800 bg-slate-900/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <span>© {{ date('Y') }} {{ config('app.name', 'Formação Modular') }} · Gestão de formação modular</span>
                    <span>Desenvolvido por Gabriel Carvalho</span>
                </div>
            </footer>
        </div>
    </body>
</html>
