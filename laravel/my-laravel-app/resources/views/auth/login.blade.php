@extends('layouts.app')

@section('title', 'Prisijungimas | '.config('app.name'))

@section('content')
    <section class="panel form-panel">
        <p class="eyebrow">Smagu vėl matyti</p>
        <h1>Prisijungti</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">El. paštas</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Slaptažodis</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="remember-row" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                Prisiminti mane
            </label>

            <div class="form-bottom">
                <span class="hint">Dar neturi paskyros? <a class="text-link" href="{{ route('register') }}">Registruokis</a></span>
                <button class="button" type="submit">Prisijungti</button>
            </div>
        </form>
    </section>
@endsection
