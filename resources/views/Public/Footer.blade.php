<footer class="border-t border-mahogany/15 bg-beige">
  <div class="wrap py-8">
    <div class="flex flex-wrap items-center justify-between gap-5">
      <x-brand />
      <p class="max-w-sm font-serif text-2xl italic">{{ content('brand.footer_text') }}</p>
      <div class="flex flex-wrap gap-4">
        @foreach ([
          ['WhatsApp', whatsapp_url()],
          ['E-mail', 'mailto:'.content('contato.email')],
          ['Instagram', 'https://instagram.com/'.ltrim(content('contato.instagram'), '@')],
        ] as [$name, $url])
          <a target="_blank" href="{{ $url }}" class="inline-flex min-h-11 items-center text-sm font-semibold hover:underline">{{ $name }}</a>
        @endforeach
      </div>
    </div>
    <p class="mt-6 border-t border-mahogany/20 pt-5 text-sm text-muted">© {{ date('Y') }} <a href="{{ route('Admin.LoginLoginAdmin') }}" class="hover:underline">{{ content('brand.name') }}.</a> Todos os direitos reservados.</p>
  </div>
</footer>
<a target="_blank" href="{{ config('site.whats') }}" aria-label="Conversar pelo WhatsApp" class="fixed right-4 bottom-4 z-20 grid size-13 place-items-center rounded-full border border-paper/55 bg-mahogany text-paper shadow-lg transition-colors hover:bg-[#38231f] md:right-7 md:bottom-7"><x-icon name="chat" :size="25" /></a>