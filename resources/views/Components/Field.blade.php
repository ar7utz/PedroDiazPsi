@props(['section', 'field', 'def'])
@php
    $key    = "$section.$field";
    $id     = "$section-$field";
    $isArea = in_array($def['type'], ['textarea', 'lines']);
    $full   = $isArea || ($def['full'] ?? false);
    $value  = old("content.$key", content($key, $def['default'] ?? ''));
    $error  = $errors->first("content.$key");
    $name   = "content[$section][$field]";
@endphp
<div @class(['md:col-span-2' => $full])>
  <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-mahogany">{{ $def['label'] }}</label>
  @if ($isArea)
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $def['type'] === 'lines' ? 5 : 3 }}" class="field resize-y" aria-invalid="{{ $error ? 'true' : 'false' }}">{{ $value }}</textarea>
  @else
    <input
      id="{{ $id }}"
      name="{{ $name }}"
      type="{{ $key === 'contato.phone' ? 'tel' : ($def['type'] === 'email' ? 'email' : 'text') }}"
      value="{{ $value }}"
      class="field"
      aria-invalid="{{ $error ? 'true' : 'false' }}"
      @if ($key === 'contato.phone')
        inputmode="numeric"
        autocomplete="tel"
        data-mask="phone-br"
      @endif
    >
  @endif
  @if ($error)
    <p class="mt-2 text-sm font-medium text-danger">{{ $error }}</p>
  @endif
</div>