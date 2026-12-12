<header id="site-header" class="sticky top-0 z-30 border-b border-mahogany/15 bg-cream">
  <div class="wrap flex min-h-[90px] items-center justify-between gap-6">
    <x-brand />
    <nav aria-label="Navegação principal" class="hidden items-center gap-5 lg:flex xl:gap-7">
      @foreach (config('site.nav') as [$text, $id])
        <a href="#{{ $id }}" class="inline-flex min-h-11 items-center text-sm font-semibold hover:underline">{{ $text }}</a>
      @endforeach
      <a target="_blank" href="{{ whatsapp_url() }}" class="btn bg-mahogany text-paper hover:bg-[#38231f]">{{ content('brand.header_button') }} <x-icon name="diagonal" /></a>
    </nav>
    <button id="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-mobile" aria-label="Abrir menu" class="grid size-11 place-items-center border border-mahogany/30 text-mahogany lg:hidden">
      <span data-icon="menu"><x-icon name="menu" /></span>
      <span data-icon="close" hidden><x-icon name="close" /></span>
    </button>
  </div>
  <nav id="menu-mobile" aria-label="Navegação móvel" hidden class="wrap max-h-[calc(100dvh-90px)] overflow-auto border-t border-mahogany/15 bg-cream py-3 lg:hidden">
    @foreach (config('site.nav') as [$text, $id])
      <a href="#{{ $id }}" class="flex min-h-11 items-center text-sm font-semibold">{{ $text }}</a>
    @endforeach
    <a target="_blank" href="{{ whatsapp_url() }}" class="btn mt-2 bg-mahogany text-paper">{{ content('brand.header_button') }} <x-icon name="diagonal" /></a>
  </nav>
</header>