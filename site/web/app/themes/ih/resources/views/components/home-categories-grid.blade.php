@props([
    'categories' => [
        'historia-do-brasil',
        'direitos-humanos',
        'batalhas-historicas',
        'crime-organizado',
        'guerras',
        'periodos',
    ],
])

<div {{ $attributes->merge(['class' => 'mt-6 mb-8 grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3']) }}>
    @foreach ($categories as $slug)
        @php $query = postbycategory($slug); @endphp

        <section id="{{ $slug }}">
            <h2 class="category-name mb-4">
                {!! caturl($slug) !!}
            </h2>

            @if ($query->have_posts())
                @php $isFirst = true; @endphp

                @while ($query->have_posts())
                    @php $query->the_post(); @endphp
                    @if ($isFirst)
                        <article class="border-default card mb-6 rounded pb-6">
                            <a href="{{ get_permalink() }}" class="block">
                                <figure class="imgpost">
                                    {!! get_the_post_thumbnail(null, 'mais_extendida', [
                                        'class' => 'w-full rounded-t-md shadow-xl',
                                    ]) !!}
                                </figure>
                            </a>

                            <div class="wrap mt-3">
                                <h3 class="mb-2 text-xl">
                                    <a class="postslinks" href="{{ get_permalink() }}">
                                        {{ get_the_title() }}
                                    </a>
                                </h3>

                                <p class="excerpt mb-3">
                                    <a class="postslinks" href="{{ get_permalink() }}">
                                        {{ get_the_excerpt() }}
                                    </a>
                                </p>

                                @include('partials.readingtime')
                            </div>
                        </article>
                        @php $isFirst = false; @endphp
                    @else
                        <article class="mb-2 rounded bg-gray-50 transition hover:bg-gray-100">
                            <div class="flex flex-row gap-2 p-4 md:flex-col lg:flex-row">
                                <a class="w-1/2 shrink-0 md:w-full lg:w-1/2" href="{{ get_permalink() }}">
                                    <figure class="imgpost">
                                        {!! get_the_post_thumbnail(null, 'curiosidades_small', [
                                            'class' => 'w-full rounded-t-md shadow-xl',
                                        ]) !!}
                                    </figure>
                                </a>

                                <h3 class="w-1/2 text-lg md:w-full md:text-base lg:w-1/2 lg:text-lg">
                                    <a class="postslinks" href="{{ get_permalink() }}">
                                        {{ get_the_title() }}
                                    </a>
                                </h3>
                            </div>
                        </article>
                    @endif
                @endwhile

                @php wp_reset_postdata(); @endphp
            @else
                <div class="alert alert-warning">
                    {{ __('Desculpe, nenhum resultado encontrado.', 'sage') }}
                </div>
            @endif
        </section>
    @endforeach
</div>
