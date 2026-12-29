<div class="space-y-6">
  <div class="lg:hidden" aria-hidden="true">
    @include('partials.hrelement')
  </div>

  @include('partials.popularposts')

  <div aria-hidden="true">
    @include('partials.hrelement')
  </div>

  @include('partials.lastposts')

  @if (is_active_sidebar('sidebar-primary'))
    <div aria-hidden="true">
      @include('partials.hrelement')
    </div>

    <div class="sidebar-widgets">
      @php(dynamic_sidebar('sidebar-primary'))
    </div>
  @endif
</div>