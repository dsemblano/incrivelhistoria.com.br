@if (is_category() || is_page('categorias') || is_tag())
  @php
    $term = (is_category() || is_tag()) ? get_queried_object() : null;
    $termId = $term->term_id ?? null;
    $termName = $term->name ?? '';

    $description = match (true) {
      is_category() => category_description($termId),
      is_tag() => tag_description($termId),
      default => '',
    };

    $fallbackBg = Vite::asset('resources/images/bg/periodos-bg1920.webp');
    $taxonomyBg = $termId ? get_taxonomy_image($termId) : '';
    $bgImage = (is_page('categorias') || is_tag() || empty($taxonomyBg))
      ? $fallbackBg
      : $taxonomyBg;
  @endphp

  <header class="page-header relative mb-6">
    <div class="heading-category container relative top-10 z-10 w-80 rounded-md bg-white px-4 pb-4 text-center md:w-1/3 lg:top-16">
      <h1 class="text-ihcat text-4xl font-bold lg:text-6xl">
        {!! $title !!}
      </h1>

      @if (! empty(trim(wp_strip_all_tags($description))))
        <p class="category-description my-4 lg:text-xl">
          {!! $description !!}
        </p>
      @endif
    </div>

    @if (! empty($bgImage))
      <img
        src="{{ esc_url($bgImage) }}"
        alt="{{ $termName !== '' ? __('Imagem de fundo de :name', 'sage') : __('Imagem de fundo da página de categorias', 'sage') }}"
        @if ($termName !== '')
          alt="{{ sprintf(__('Imagem de fundo de %s', 'sage'), $termName) }}"
        @else
          alt=""
          aria-hidden="true"
        @endif
        class="imagecatbg wp-post-image w-full rounded-t-md object-cover object-top shadow-xl"
        fetchpriority="high"
      >
    @endif
  </header>
@endif