@props([
  'title',
  'query',
  'leadImageSize' => 'slideshow',
  'secondaryImageSize' => 'curiosidades_small',
  'showReadingTimeOnLead' => true,
])

@php
  $posts = $query->posts ?? [];
  $leadPost = $posts[0] ?? null;
  $secondaryPosts = array_slice($posts, 1);
@endphp

<section {{ $attributes }}>
  <h2 class="category-name mb-4">{!! $title !!}</h2>

  @if ($leadPost)
    @php
      global $post;
      $post = $leadPost;
      setup_postdata($post);
    @endphp

    <div class="flex flex-col">
      <article class="card mb-4 flex flex-col lg:flex-row">
        <div class="left h-full w-full lg:w-2/3">
          <a href="{{ get_permalink() }}" class="block h-full">
            <figure class="imgpost h-full">
              {!! get_the_post_thumbnail(null, $leadImageSize, [
                'class' => 'h-full w-full rounded-t-md object-cover xl:rounded-tl-md xl:rounded-tr-none',
              ]) !!}
            </figure>
          </a>
        </div>

        <div class="right w-full p-4 lg:w-1/3">
          <h3 class="mb-2 text-2xl md:text-3xl lg:text-2xl">
            <a class="postslinks" href="{{ get_permalink() }}">
              {{ get_the_title() }}
            </a>
          </h3>

          <p class="excerpt mb-3">
            <a class="postslinks" href="{{ get_permalink() }}">
              {{ get_the_excerpt() }}
            </a>
          </p>

          @if ($showReadingTimeOnLead)
            @include('partials.readingtime')
          @endif
        </div>
      </article>

      @if (! empty($secondaryPosts))
        <div class="segundoloop mt-4 grid grid-cols-1 gap-6 lg:grid-cols-2">
          @foreach ($secondaryPosts as $item)
            @php
              $post = $item;
              setup_postdata($post);
            @endphp

            <article class="rounded bg-gray-50 p-4 transition hover:bg-gray-100">
              <div class="flex flex-row items-start gap-4">
                <a class="w-1/2 shrink-0" href="{{ get_permalink() }}">
                  <figure class="imgpost">
                    {!! get_the_post_thumbnail(null, $secondaryImageSize, [
                      'class' => 'w-full rounded-t-md shadow-xl',
                    ]) !!}
                  </figure>
                </a>

                <div class="w-1/2">
                  <h3 class="mb-2 text-base md:text-lg">
                    <a class="postslinks" href="{{ get_permalink() }}">
                      {{ get_the_title() }}
                    </a>
                  </h3>

                  {{-- <p class="excerpt mb-3 hidden md:block">
                    <a class="postslinks" href="{{ get_permalink() }}">
                      {{ get_the_excerpt() }}
                    </a>
                  </p> --}}
                </div>
              </div>

              {{-- <p class="excerpt mt-2 md:hidden">
                <a class="postslinks" href="{{ get_permalink() }}">
                  {{ get_the_excerpt() }}
                </a>
              </p> --}}
            </article>
          @endforeach
        </div>
      @endif
    </div>

    @php wp_reset_postdata(); @endphp
  @endif
</section>  