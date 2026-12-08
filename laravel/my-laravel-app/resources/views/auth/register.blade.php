@extends('layouts.app')

@section('title', 'Registracija | '.config('app.name'))

@section('content')
    <section class="panel form-panel">
        <p class="eyebrow">Prisijunk prie pokalbio</p>
        <h1>Sukurti paskyrą</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Vardas</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="email">El. paštas</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Slaptažodis</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Pakartok slaptažodį</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>

            <div class="form-bottom">
                <span class="hint">Jau turi paskyrą? <a class="text-link" href="{{ route('login') }}">Prisijunk</a></span>
                <button class="button" type="submit">Registruotis</button>
            </div>
        </form>
    </section>
@endsection
