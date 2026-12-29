@php
  $permalink = get_permalink();
  $excerpt = has_excerpt() ? wp_strip_all_tags(get_the_excerpt()) : '';
@endphp

<article @php(post_class('border-default overflow-hidden rounded-md bg-white'))>
  @if (has_post_thumbnail())
    <a href="{{ esc_url($permalink) }}" class="block" tabindex="-1" aria-hidden="true">
      <figure class="imgpost overflow-hidden rounded-t-md">
        {!! get_the_post_thumbnail(null, 'medium_large', [
          'class' => 'h-auto w-full rounded-t-md object-cover shadow-xl',
        ]) !!}
      </figure>
    </a>
  @endif

  <header class="p-4">
    <h2 class="mb-2 text-xl font-bold">
      <a class="postslinks hover:underline" href="{{ esc_url($permalink) }}">
        {!! $title !!}
      </a>
    </h2>

    @if ($excerpt !== '')
      <p class="excerpt mb-0 text-sm text-neutral-700">
        {{ $excerpt }}
      </p>
    @endif
  </header>
</article>