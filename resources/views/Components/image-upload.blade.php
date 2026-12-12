@props(['section', 'field', 'def'])
@php
    $key     = "$section.$field";
    $default = ($def['default'] ?? null) ? asset($def['default']) : '';
    $current = content_image($key);
    $fit     = ($def['fit'] ?? 'cover') === 'contain' ? 'object-contain p-3' : 'object-cover';
    $error   = $errors->first("files.$key");
@endphp
<fieldset class="md:col-span-2" data-upload data-current="{{ $current }}" data-default="{{ $default }}">
  <legend class="mb-2 text-sm font-semibold text-mahogany">{{ $def['label'] }}</legend>
  <div class="grid gap-4 rounded-[4px] border border-mahogany/20 bg-cream/60 p-4 sm:grid-cols-[180px_1fr] sm:items-center">
    <div class="flex h-36 max-h-40 items-center justify-center overflow-hidden rounded-[4px] border border-mahogany/20 bg-paper text-mahogany">
      <img data-img src="{{ $current }}" alt="Prévia de {{ mb_strtolower($def['label']) }}" class="h-full w-full {{ $fit }}" @if (! $current) hidden @endif>
      <div data-empty class="flex flex-col items-center gap-2 text-center" @if ($current) hidden @endif>
        <x-BrandMark class="h-12 w-12" />
        <span class="px-3 text-xs font-medium text-muted">Nenhuma imagem enviada</span>
      </div>
    </div>
    <div class="space-y-3">
      <input type="file" name="files[{{ $section }}][{{ $field }}]" accept="image/*" class="sr-only" tabindex="-1">
      <button type="button" data-pick class="min-h-11 w-full rounded-[4px] border border-mahogany/30 bg-paper px-4 text-sm font-bold text-mahogany transition-colors hover:bg-beige sm:w-auto">Escolher arquivo</button>
      <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm font-medium text-muted">
        <input type="checkbox" name="remove[{{ $section }}][{{ $field }}]" value="1" class="h-5 w-5 accent-mahogany">
        Remover / voltar ao padrão
      </label>
      <p class="text-xs leading-5 text-muted">JPG ou PNG. Recomendado: até 2 MB.</p>
      @if ($error)
        <p class="text-sm font-medium text-danger">{{ $error }}</p>
      @endif
    </div>
  </div>
</fieldset>