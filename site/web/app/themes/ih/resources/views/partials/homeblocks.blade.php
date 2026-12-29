<div class="container mb-8 flex flex-col gap-4 lg:flex-row landscape:flex-row">
    <section id="categorias" aria-label="Categorias em destaque" class="w-full lg:w-3/4 lg:pr-4 landscape:w-3/4 bg-green-300">
        <x-home-destaques id="destaques" class="mb-8 w-full" />
        <x-home-curiosidadeslistas id="curiosidades-listas" class="my-4 w-full pb-4" />
        <x-home-categories-grid />

        <div class="mb-4 flex items-center justify-center">
            <a href="{{ home_url('/categorias/') }}"
                class="vermais button bg-ihcat hover:bg-ihcat inline-block rounded px-4 py-2 text-xl text-white shadow-xl transition duration-300 ease-in-out hover:scale-110">
                Ver mais »
            </a>
        </div>
    </section>

    <aside aria-label="Widgets e tags" class="sidebar w-full lg:w-1/4 landscape:w-1/4 bg-yellow-300">
        @include('sections.sidebar')
    </aside>
</div>
