@php
    $isHome = is_home() || is_front_page();
    $logoTag = $isHome ? 'h1' : 'div';
    $menuName = wp_get_nav_menu_name('primary_navigation') ?: __('Menu principal', 'sage');
@endphp

<header
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    class="banner sticky top-0 z-40 border-b border-neutral-200 bg-white/95 backdrop-blur"
>
    <div class="container">
        <div class="grid min-h-24 grid-cols-[auto_minmax(0,1fr)] items-center gap-x-8 justify-items-end">

            {{-- Logo --}}
            <div class="flex shrink-0 items-center justify-self-start">
                @include('partials.logo', ['logoTag' => $logoTag])
            </div>

            @if (!empty($primary_navigation))
                {{-- Menu desktop --}}
                <nav class="nav-primary hidden min-w-0 xl:flex xl:items-center" aria-label="{{ $menuName }}">
                    <ul class="nav flex w-full flex-nowrap items-center justify-end gap-x-1">
                        @foreach ($primary_navigation as $item)
                            @php
                                $hasChildren = !empty($item->children);
                                $isActive = $item->active || $item->activeAncestor;
                            @endphp

                            @if ($hasChildren)
                                <li
                                    x-data="{ open: false }"
                                    @click.outside="open = false"
                                    @keydown.escape.stop="open = false"
                                    class="relative shrink-0 {{ $item->classes ?? '' }}"
                                >
                                    <div class="menu-item-box relative flex items-center overflow-hidden rounded-md transition {{ $isActive ? 'is-active bg-neutral-100 text-neutral-950' : 'text-neutral-700 hover:bg-neutral-50 hover:text-neutral-950' }}">
                                        <a
                                            href="{{ $item->url }}"
                                            @if ($item->active) aria-current="page" @endif
                                            class="inline-flex items-center whitespace-nowrap py-2 pr-1.5 pl-3.5 text-sm font-medium transition {{ $isActive ? 'text-neutral-950' : '' }}"
                                        >
                                            {{ $item->label }}
                                        </a>

                                        <button
                                            type="button"
                                            @click="open = !open"
                                            :aria-expanded="open.toString()"
                                            aria-label="Abrir submenu de {{ $item->label }}"
                                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-r-md text-neutral-600 transition hover:bg-neutral-200/70 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-900"
                                        >
                                            <svg
                                                class="h-4 w-4 transition-transform duration-150"
                                                :class="open ? 'rotate-180' : ''"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </button>
                                    </div>

                                    <ul
                                        x-show="open"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100 translate-y-0"
                                        x-transition:leave-end="opacity-0 -translate-y-1"
                                        class="sub-menu absolute left-0 z-50 mt-1.5 w-60 rounded-lg border border-neutral-200 bg-white p-1.5 shadow-lg"
                                    >
                                        @foreach ($item->children as $child)
                                            <li class="{{ $child->classes ?? '' }}">
                                                <a
                                                    href="{{ $child->url }}"
                                                    @if ($child->active) aria-current="page" @endif
                                                    class="block whitespace-nowrap rounded-md px-3 py-2 text-sm transition {{ $child->active ? 'bg-neutral-100 font-semibold text-neutral-950' : 'text-neutral-700 hover:bg-neutral-50 hover:text-neutral-950' }}"
                                                >
                                                    {{ $child->label }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="shrink-0 {{ $item->classes ?? '' }}">
                                    <div class="menu-item-box relative flex items-center overflow-hidden rounded-md transition {{ $isActive ? 'is-active bg-neutral-100 text-neutral-950' : 'text-neutral-700 hover:bg-neutral-50 hover:text-neutral-950' }}">
                                        <a
                                            href="{{ $item->url }}"
                                            @if ($item->active) aria-current="page" @endif
                                            class="inline-flex items-center whitespace-nowrap py-2 pr-3 pl-3.5 text-sm font-medium transition {{ $isActive ? 'text-neutral-950' : '' }}"
                                        >
                                            {{ $item->label }}
                                        </a>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </nav>

                {{-- Botão mobile --}}
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-primary-menu"
                    aria-label="Alternar menu principal"
                    class="inline-flex shrink-0 items-center justify-center rounded-md p-2 text-neutral-700 transition hover:bg-neutral-100 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-900 xl:hidden"
                >
                    <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        {{-- Segundo menu e busca desktop --}}
        <div id="menupages" class="hidden py-2 xl:block">
            <div class="flex flex-row items-center justify-end gap-6">
                {!! wp_nav_menu([
                    'theme_location' => 'second_navigation',
                    'container' => 'ul',
                    'menu_class' => 'pagemenudesktop relative flex w-full flex-row justify-evenly py-2 text-base text-ihcor',
                ]) !!}

                <div class="relative shrink-0">
                    @include('partials/inputsearch')
                </div>
            </div>
        </div>
    </div>

    {{-- Drawer mobile --}}
    @if (!empty($primary_navigation))
        <div
            id="mobile-primary-menu"
            x-show="mobileOpen"
            x-trap.inert.noscroll="mobileOpen"
            x-cloak
            class="border-t border-neutral-200 bg-white xl:hidden"
        >
            <div class="container py-3">
                <div class="relative mb-3">
                    @include('partials/inputsearch')
                </div>

                {!! wp_nav_menu([
                    'theme_location' => 'second_navigation',
                    'container' => 'ul',
                    'menu_class' => 'pagemenumobile flex flex-col border-b border-solid border-gray-200 py-4 text-base leading-loose text-ihcor',
                ]) !!}

                <nav class="py-3" aria-label="{{ $menuName }}">
                    <ul class="space-y-1">
                        @foreach ($primary_navigation as $item)
                            @php
                                $hasChildren = !empty($item->children);
                                $isActive = $item->active || $item->activeAncestor;
                            @endphp

                            <li x-data="{ subOpen: {{ $isActive ? 'true' : 'false' }} }" class="{{ $item->classes ?? '' }}">
                                <div class="flex items-center justify-between rounded-md {{ $isActive ? 'bg-neutral-100' : '' }}">
                                    <a
                                        href="{{ $item->url }}"
                                        @click="mobileOpen = false"
                                        @if ($item->active) aria-current="page" @endif
                                        class="flex-1 whitespace-nowrap px-3 py-2.5 text-sm font-medium {{ $isActive ? 'text-neutral-950' : 'text-neutral-800' }}"
                                    >
                                        {{ $item->label }}
                                    </a>

                                    @if ($hasChildren)
                                        <button
                                            type="button"
                                            @click="subOpen = !subOpen"
                                            :aria-expanded="subOpen.toString()"
                                            aria-label="Expandir subitens de {{ $item->label }}"
                                            class="p-2.5 text-neutral-600 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-900"
                                        >
                                            <svg class="h-4 w-4 transition-transform duration-150" :class="subOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                @if ($hasChildren)
                                    <ul x-show="subOpen" x-cloak class="mt-1 space-y-1 border-l border-neutral-200 pl-4">
                                        @foreach ($item->children as $child)
                                            <li class="{{ $child->classes ?? '' }}">
                                                <a
                                                    href="{{ $child->url }}"
                                                    @click="mobileOpen = false"
                                                    @if ($child->active) aria-current="page" @endif
                                                    class="block whitespace-nowrap rounded-md px-3 py-2 text-sm {{ $child->active ? 'bg-neutral-100 font-semibold text-neutral-950' : 'text-neutral-700 hover:bg-neutral-50 hover:text-neutral-950' }}"
                                                >
                                                    {{ $child->label }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="social-icons mt-6 border-t border-solid border-gray-200 pt-4">
                    @include('partials/socialsiga')
                </div>
            </div>
        </div>
    @endif
</header>