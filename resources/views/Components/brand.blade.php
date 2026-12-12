<a href="#inicio" class="inline-flex min-h-11 items-center gap-3">
  @if (content_image('brand.logo'))
    <img src="{{ content_image('brand.logo') }}" alt="" class="h-10 w-10 object-contain">
  @else
    <x-mark class="w-10 text-mahogany" />
  @endif
  <span>
    <span class="block font-serif text-[29px] leading-none font-semibold">{{ content('brand.name') }}</span>
    <span class="mt-1 block text-sm text-muted">{{ content('brand.role') }}</span>
    <span class="block text-sm text-muted">CRP: {{ content('brand.crp', config('site.crp')) }}</span>
  </span>
</a>

  