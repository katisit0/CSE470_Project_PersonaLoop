@php
    $links = [
        'dashboard' => ['Dashboard', 'dashboard'],
        'persona.select' => ['Persona', 'persona.*'],
        'journal.create' => ['Journal', 'journal.*'],
    ];

    if (Auth::user()->isAdmin()) {
        $links['admin.dashboard'] = ['Admin', 'admin.*'];
    }
@endphp

<nav x-data="{ open: false }" class="border-b border-aqua/40 bg-navy">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between h-16">
            <div class="flex">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold">
                    <x-application-logo class="h-9 w-9" />
                    {{ config('app.name') }}
                </a>

                <div class="hidden space-x-8 sm:ms-10 sm:flex">
                    @foreach ($links as $route => [$label, $pattern])
                        <x-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-nav-link>
                    @endforeach
                </div>
            </div>

            <!-- Account menu -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48" contentClasses="py-1 bg-navy border border-aqua/40">
                    <x-slot name="trigger">
                        <button class="btn-quiet">
                            {{ Auth::user()->name }}
                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Phone menu button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" :aria-expanded="open" aria-label="Menu" class="rounded-md p-2 hover:text-aqua">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path x-show="! open" stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Phone menu -->
    <div x-show="open" x-cloak class="space-y-1 border-t border-aqua/40 pb-3 pt-2 sm:hidden">
        @foreach ($links as $route => [$label, $pattern])
            <x-responsive-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-responsive-nav-link>
        @endforeach

        <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">Profile</x-responsive-nav-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                Log out
            </x-responsive-nav-link>
        </form>
    </div>
</nav>
