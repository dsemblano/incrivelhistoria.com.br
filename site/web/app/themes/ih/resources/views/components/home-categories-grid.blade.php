
@props([
    'categories' => [
        'historia-do-brasil',
        'direitos-humanos',
        'batalhas-historicas',
        'crime-organizado',
        'guerras',
        'periodos',
    ],
    'postsPerCategory' => 5,
])

<div {{ $attributes->merge([
    'class' => 'mt-6 mb-8 grid grid-cols-1 gap-x-8 gap-y-10 md:grid-cols-2 xl:grid-cols-3'
]) }}>

    @foreach ($categories as $slug)

        @php
            $category = get_category_by_slug($slug);

            $posts = $category ? new \WP_Query([
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'category_name'       => $slug,
                'posts_per_page'      => max(1, (int) $postsPerCategory),
                'orderby'             => 'date',
                'order'               => 'DESC',
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
            ]) : null;
        @endphp

        @if ($category)

            <section
                id="{{ $slug }}"
                aria-labelledby="category-heading-{{ $slug }}"
            >

                <h2
                    id="category-heading-{{ $slug }}"
                    class="category-name mb-4"
                >
                    <a href="{{ get_category_link($category->term_id) }}">
                        {{ $category->name }}
                    </a>
                </h2>

                @if ($posts && $posts->have_posts())

                    @php $postIndex = 0; @endphp

                    @while ($posts->have_posts())

                        @php
                            $posts->the_post();
                            $isFeatured = $postIndex === 0;
                        @endphp

                        @if ($isFeatured)

                            {{-- Post em destaque --}}
                            <article class="card border-default mb-6 overflow-hidden rounded pb-6">

                                <a href="{{ get_permalink() }}" class="group block">
                                    {!! get_the_post_thumbnail(get_the_ID(), 'mais_extendida', [
                                        'class' => 'block w-full rounded-t-md shadow-xl',
                                    ]) !!}
                                </a>

                                <div class="wrap mt-3">

                                    <h3 class="mb-2 text-lg font-semibold leading-tight">
                                        <a class="postslinks" href="{{ get_permalink() }}">
                                            {{ get_the_title() }}
                                        </a>
                                    </h3>

                                    <p class="excerpt mb-3">
                                        {{ get_the_excerpt() }}
                                    </p>

                                    @include('partials.readingtime')

                                </div>

                            </article>

                        @else

                            {{-- Posts secundários --}}
                            <article class="mb-3 rounded transition-colors hover:bg-gray-50">

                                <div class="flex items-start gap-2">

                                    <a
                                        href="{{ get_permalink() }}"
                                        class="w-20 shrink-0"
                                        aria-hidden="true"
                                        tabindex="-1"
                                        >
                                        {!! get_the_post_thumbnail(get_the_ID(), 'curiosidades_small', [
                                            'class' => 'block aspect-video w-full rounded object-cover shadow-sm',
                                        ]) !!}
                                    </a>

                                    <h3 class="min-w-0 flex-1 text-sm font-medium leading-snug">
                                        <a class="postslinks" href="{{ get_permalink() }}">
                                            {{ get_the_title() }}
                                        </a>
                                    </h3>

                                </div>

                            </article>

                        @endif

                        @php $postIndex++; @endphp

                    @endwhile

                @else

                    <p class="text-sm text-neutral-500">
                        {{ __('Desculpe, nenhum resultado encontrado.', 'sage') }}
                    </p>

                @endif

            </section>

        @endif

        @php wp_reset_postdata(); @endphp

    @endforeach

</div>
