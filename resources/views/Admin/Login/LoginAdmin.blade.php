@extends('Admin.Admin')
@section('title', 'Entrar | Painel')

@section('body')
<main class="flex min-h-screen items-center justify-center px-5 py-12">
  <div class="w-full max-w-sm rounded-[4px] border border-mahogany/20 bg-paper p-6 md:p-8">
    <div class="mb-7 flex items-center gap-3">
      <x-BrandMark class="h-7 w-7" />
      <h1 class="font-serif text-4xl font-semibold">Painel</h1>
    </div>

    @if ($errors->any())
      <div role="alert" class="mb-5 rounded-[4px] border border-danger/25 bg-danger-bg px-4 py-3 text-sm font-medium text-danger">
        {{ $errors->first() }}
      </div>
    @endif
      
    <form method="POST" action="{{ route('Admin.LoginLoginAdmin') }}" class="space-y-5">
      @csrf
      <div>
        <label for="email" class="mb-2 block text-sm font-semibold">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field">
      </div>
      <div>
        <label for="password" class="mb-2 block text-sm font-semibold">Senha</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="field">
      </div>
      <button type="submit" class="min-h-12 w-full rounded-[4px] bg-mahogany px-5 text-sm font-bold text-paper transition-colors hover:bg-[#5c3b35] disabled:cursor-not-allowed disabled:opacity-60">Entrar</button>
    </form>

    <p class="mt-6 text-center text-xs leading-5 text-muted">Acesso exclusivo para administração do site.</p>
  </div>
</main>
@endsection