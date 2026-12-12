@extends('Admin.Admin')
@section('title', 'Painel do site')

@section('body')
<div class="min-h-screen">

  <header class="sticky top-0 z-30 border-b border-mahogany/15 bg-cream/95 backdrop-blur-sm">
    <div class="admin-wrap">
      <div class="flex min-h-16 items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
          <x-BrandMark class="h-7 w-7" />
          <h1 class="font-serif text-2xl font-semibold md:text-[28px]">Painel do site</h1>
        </div>
        <nav aria-label="Ações da conta" class="flex items-center gap-1">
          <a href="{{ route('Public.HomePage') }}" target="_blank" rel="noopener" class="admin-link">Ver site</a>
          <form method="POST" action="{{ route('Admin.LogoutLogoutAdmin') }}">
            @csrf
            <button type="submit" class="admin-link">Sair</button>
          </form>
        </nav>
      </div>
      <nav aria-label="Seções do formulário" class="-mx-5 flex gap-2 overflow-x-auto px-5 pb-3 [scrollbar-width:none] md:mx-0 md:px-0">
        @foreach ($sections as $sKey => $section)
          <a href="#{{ $sKey }}" class="flex min-h-11 shrink-0 items-center rounded-[4px] border border-mahogany/20 bg-paper px-4 text-xs font-bold transition-colors hover:bg-beige">{{ $section['title'] }}</a>
        @endforeach
      </nav>
    </div>
  </header>

  <main class="admin-wrap pt-6 pb-8 md:pt-8">
    @if (session('ok') || $errors->any())
      <div class="mb-6 grid gap-3 md:grid-cols-2">
        @if (session('ok'))
          <div role="status" class="rounded-[4px] border border-mahogany/15 bg-beige px-4 py-3.5 text-sm font-bold">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
          <div role="alert" class="rounded-[4px] border border-danger/25 bg-danger-bg px-4 py-3.5 text-sm font-bold text-danger">Corrija os campos destacados.</div>
        @endif
      </div>
    @endif

    <form id="admin-form" method="POST" action="{{ route('Admin.UpdateUpdateAdmin') }}" enctype="multipart/form-data" class="space-y-5 md:space-y-6">
      @csrf
      @method('PUT')

      @foreach ($sections as $sKey => $section)
        <section id="{{ $sKey }}" class="scroll-mt-32 rounded-[4px] border border-mahogany/15 bg-paper p-6 md:scroll-mt-36 md:p-8">
          <div class="mb-6 border-b border-mahogany/15 pb-5">
            <h2 class="font-serif text-[28px] leading-tight font-semibold md:text-[32px]">{{ $section['title'] }}</h2>
            <p class="mt-1.5 text-sm leading-6 text-muted">{{ $section['description'] ?? '' }}</p>
          </div>
          <div class="grid gap-x-5 gap-y-5 md:grid-cols-2">
            @foreach ($section['fields'] as $fKey => $def)
              @if ($def['type'] === 'image')
                <x-image-upload :section="$sKey" :field="$fKey" :def="$def" />
              @else
                <x-Field :section="$sKey" :field="$fKey" :def="$def" />
              @endif
            @endforeach
          </div>
        </section>
      @endforeach
    </form>
  </main>

  <div class="sticky bottom-0 z-20 border-t border-mahogany/15 bg-cream/95 backdrop-blur-sm">
    <div class="admin-wrap flex py-3 md:py-4">
      <button id="save-btn" type="submit" form="admin-form" class="min-h-12 w-full rounded-[4px] bg-mahogany px-6 text-sm font-bold text-paper transition-colors hover:bg-[#5c3b35] disabled:cursor-wait disabled:opacity-60 md:w-auto md:min-w-48">Salvar alterações</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Máscara para celular
  document.querySelectorAll('[data-mask="phone-br"]').forEach((input) => {
    const formatPhone = (value) => {
      const digits = value.replace(/\D/g, '').slice(0, 11);

      if (digits.length <= 2) {
        return digits ? `(${digits}` : '';
      }

      const areaCode = digits.slice(0, 2);
      const subscriber = digits.slice(2);
      const prefixLength = digits.length > 10 ? 5 : 4;
      const prefix = subscriber.slice(0, prefixLength);
      const suffix = subscriber.slice(prefixLength);

      return `(${areaCode}) ${prefix}${suffix ? `-${suffix}` : ''}`;
    };

    input.value = formatPhone(input.value);
    input.addEventListener('input', () => {
      input.value = formatPhone(input.value);
    });
  });

  // Prévia de imagem, "remover / voltar ao padrão" e estado "Salvando..."
  document.querySelectorAll('[data-upload]').forEach((box) => {
    const file = box.querySelector('input[type=file]');
    const remove = box.querySelector('input[type=checkbox]');
    const img = box.querySelector('[data-img]');
    const empty = box.querySelector('[data-empty]');
    const show = (src) => {
      img.hidden = !src;
      empty.hidden = !!src;
      if (src) img.src = src;
    };

    box.querySelector('[data-pick]').addEventListener('click', () => file.click());

    file.addEventListener('change', () => {
      const f = file.files[0];
      if (!f) return;
      const reader = new FileReader();
      reader.onload = () => { show(reader.result); remove.checked = false; };
      reader.readAsDataURL(f);
    });

    remove.addEventListener('change', () => {
      if (remove.checked) { file.value = ''; show(box.dataset.default); }
      else { show(box.dataset.current); }
    });
  });

  document.getElementById('admin-form').addEventListener('submit', () => {
    const btn = document.getElementById('save-btn');
    btn.disabled = true;
    btn.textContent = 'Salvando...';
  });
</script>
@endpush