@php
  $categories = get_the_category();
  $primaryCategory = $categories[0] ?? null;
  $primaryCategoryUrl = $primaryCategory ? get_category_link($primaryCategory->term_id) : null;
  $categoryList = get_the_category_list(' &bull; ');
  $excerpt = has_excerpt() ? get_the_excerpt() : '';
@endphp

<article @php(post_class('w-full single-post'))>
  <header class="header-post relative">
    <div class="container relative top-10 z-10 mx-auto w-80 rounded-md bg-white px-4 pb-4 text-center md:top-20 md:w-5/6 lg:w-2/5 lg:px-8">
      @if ($primaryCategory && $primaryCategoryUrl)
        <span class="category-post text-ihcat text-2xl font-bold lg:text-4xl">
          <a class="no-underline hover:underline" href="{{ esc_url($primaryCategoryUrl) }}">
            {{ $primaryCategory->name }}
          </a>
        </span>
      @endif

      <h1 class="p-name my-2 text-4xl font-bold lg:text-6xl">
        {!! $title !!}
      </h1>

      @include('partials.criacaomateria')

      @if ($excerpt !== '')
        <p class="excerpt my-3">
          {{ $excerpt }}
        </p>
      @endif

      @if ($categoryList)
        <hr class="my-4 border-neutral-200">
        <div class="categories my-6 lg:text-lg">
          {!! $categoryList !!}
        </div>
      @endif
    </div>

    @if (has_post_thumbnail())
      <div class="featured-singleimg mb-6 w-full overflow-hidden">
        {!! get_the_post_thumbnail(null, 'full', [
          'class' => 'h-auto w-full object-cover shadow-xl lg:h-thumb',
          'fetchpriority' => 'high',
        ]) !!}
      </div>
    @endif
  </header>

  <div class="container mb-12">
    <div class="bg-red-400 e-content flex flex-col justify-center gap-8 lg:flex-row lg:gap-x-12 landscape:flex-row">
      <div class="prose prose-a:no-underline prose-figure:!m-0 xl:prose-lg 2xl:prose-xl w-full landscape:w-3/4 lg:w-3/4">
        @include('partials.readingtime')

        @php(the_content())

        @include('partials.tagspost')
        @include('partials.share')
        @include('partials.author')
        @include('partials.hrelement')

        @if (comments_open() || get_comments_number())
          @php(comments_template())
          @include('partials.hrelement')
        @endif

        @if (shortcode_exists('crp'))
          {!! do_shortcode('[crp limit="4" heading="1" cache="1"]') !!}
        @endif
      </div>

      <aside
        aria-label="{{ __('Barra lateral do artigo', 'sage') }}"
        class="sidebar w-full landscape:w-1/4 lg:w-1/4 lg:sticky lg:top-24 lg:self-start"
      >
        @include('sections.sidebar')
      </aside>
    </div>
  </div>
</article>