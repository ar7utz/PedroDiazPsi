@extends('Layout')

@section('content')
@php $whats = whatsapp_url(); @endphp

{{-- HERO --}}
<section aria-labelledby="hero" class="wrap grid items-center gap-10 py-12 md:grid-cols-[1.17fr_1fr] md:gap-12 md:py-14 xl:gap-20">
  <div>
    <div class="mb-6 text-mahogany"><x-label>{{ content('hero.label') }}</x-label></div>
    <h1 id="hero" class="heading">{{ content('hero.title_before') }} <em class="font-medium text-mahogany">{{ content('hero.title_highlight') }}</em></h1>
    <p class="copy mt-6 max-w-[460px]">{{ content('hero.text') }}</p>
    <div class="mt-8 flex flex-wrap gap-3">
      <a target="_blank" href="{{ $whats }}" class="btn bg-mahogany text-paper hover:bg-[#38231f]">{{ content('hero.btn_primary') }} <x-icon name="diagonal" /></a>
      <a target="_blank" href="#sobre" class="btn border border-mahogany/40 text-mahogany hover:bg-beige">{{ content('hero.btn_secondary') }} <x-icon /></a>
    </div>
  </div>
  <figure class="relative min-w-0">
    <div class="relative aspect-[4/4.45] overflow-hidden rounded-t-[46%_34%] rounded-b-[4px] bg-beige">
      <img src="{{ content_image('hero.image') }}" alt="{{ content('hero.image_alt') }}" width="1024" height="1280"
           onerror="this.hidden=true;this.nextElementSibling.hidden=false"
           class="h-full w-full object-cover object-[center_42%]">
      <div hidden class="grid h-full place-items-center text-mahogany"><x-mark class="w-28" /></div>
    </div>
    <figcaption class="mt-3 flex items-center justify-between gap-3 border-b border-mahogany/20 pb-3 text-sm text-muted"><span>{{ content('hero.caption') }}</span><span aria-hidden="true">01 / 04</span></figcaption>
  </figure>
</section>

<div class="border-y border-mahogany/15 bg-beige px-6 py-6 text-center font-serif text-2xl italic text-mahogany md:text-3xl">{{ content('banner.text') }}</div>

{{-- SOBRE --}}
<section id="sobre" tabindex="-1" class="wrap reveal grid items-center gap-9 py-16 md:grid-cols-[.8fr_1.2fr] md:gap-16 md:py-24">
  <div class="relative grid min-h-64 place-items-center overflow-hidden bg-beige text-mahogany md:min-h-[390px]">
    <div aria-hidden="true" class="absolute inset-5 rounded-t-[48%] border border-mahogany/25"></div>
    <x-mark class="w-32 md:w-44" />
  </div>
  <div>
    <x-label>{{ content('sobre.label') }}</x-label>
    <h2 class="heading mt-5">{{ content('sobre.title') }}</h2>
    <p class="copy mt-5">{{ content('sobre.text1') }}</p>
    <p class="copy mt-3">{{ content('sobre.text2') }}</p>
    <ul class="mt-6 grid gap-x-5 sm:grid-cols-2">
      @foreach (preg_split('/\r\n|\r|\n/', content('sobre.items')) as $item)
        <li class="flex items-center gap-2 border-t border-mahogany/20 py-3 text-sm font-semibold text-mahogany"><span class="shrink-0"><x-icon name="check" /></span>{{ $item }}</li>
      @endforeach
    </ul>
  </div>
</section>

{{-- ATUAÇÃO --}}
<section id="atuacao" tabindex="-1" class="overflow-hidden bg-paper">
  <div class="wrap reveal grid items-center gap-8 py-16 md:grid-cols-[1.3fr_.7fr] md:py-24">
    <div>
      <x-label>{{ content('atuacao.label') }}</x-label>
      <h2 class="heading mt-5">{{ content('atuacao.title_before') }} <em class="text-mahogany">{{ content('atuacao.title_highlight') }}</em></h2>
      <p class="copy mt-6 max-w-xl">{{ content('atuacao.text1') }}</p>
      <p class="copy mt-3 max-w-xl">{{ content('atuacao.text2') }}</p>
    </div>
    <svg aria-hidden="true" viewBox="0 0 400 320" class="mx-auto w-full max-w-80 text-mahogany/50" fill="none" stroke="currentColor">
      @for ($i = 0; $i < 9; $i++)
        <path transform="rotate({{ $i * 8 }} 200 160)" d="M65 167C65 41 310 30 327 130c17 97-170 191-234 108C43 173 199 76 260 131c63 57-19 107-62 92" />
      @endfor
    </svg>
  </div>
</section>


{{-- ATENDIMENTO --}}
<section id="atendimento" tabindex="-1" class="bg-beige">
  <div class="wrap reveal grid items-center gap-8 py-16 md:grid-cols-[1.15fr_.85fr] md:gap-20 md:py-24">
    <div>
      <x-label>{{ content('atendimento.label') }}</x-label>
      <h2 class="heading mt-5">{{ content('atendimento.title') }}</h2>
      <p class="copy mt-5 max-w-lg">{{ content('atendimento.text') }}</p>
      <a target="_blank" href="{{ $whats }}" class="btn mt-7 bg-mahogany text-paper hover:bg-[#38231f]">{{ content('atendimento.button') }} <x-icon name="diagonal" /></a>
    </div>
    <ul>
      @foreach (preg_split('/\r\n|\r|\n/', content('atendimento.items')) as $i => $item)
        <li class="flex items-center gap-5 border-t border-mahogany/25 py-5 last:border-b"><span class="text-sm text-mahogany">0{{ $i + 1 }}</span><span class="font-serif text-3xl">{{ $item }}</span></li>
      @endforeach
    </ul>
  </div>
</section>

{{-- CONTATO --}}
<section id="contato" tabindex="-1" class="wrap py-12 md:py-20">
  <div class="reveal grid gap-8 rounded-[4px] bg-mahogany px-6 py-10 text-paper md:grid-cols-[1.1fr_.9fr] md:gap-16 md:p-14">
    <div>
      <x-label>{{ content('contato.label') }}</x-label>
      <h2 class="heading mt-5">{{ content('contato.title') }}</h2>
      <p class="mt-5 max-w-lg leading-[1.85]">{{ content('contato.text') }}</p>
      <a target="_blank" href="{{ $whats }}" class="btn mt-6 bg-paper text-mahogany hover:bg-beige"><x-icon name="chat" /> {{ content('contato.button') }}</a>
    </div>
    <div class="self-center">
      @foreach ([
        ['WhatsApp', content('contato.phone'), whatsapp_url()],
        ['E-mail', content('contato.email'), 'mailto:'.content('contato.email')],
        ['Instagram', content('contato.instagram'), 'https://instagram.com/'.ltrim(content('contato.instagram'), '@')],
      ] as [$name, $value, $url])
        <a target="_blank" href="{{ $url }}" class="flex items-center justify-between gap-2 border-t border-paper/30 py-3 text-sm last:border-b hover:underline">
          <span><span class="block font-bold">{{ $name }}</span><span class="break-all">{{ $value }}</span></span>
          <x-icon name="diagonal" />
        </a>
      @endforeach
    </div>
  </div>
</section>
@endsection