@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    <section class="intro">
        <p class="eyebrow">Tavo minčių erdvė</p>
        <h1>Pasidalink, kuo gyveni.</h1>
        <p>Trumpa mintis gali pradėti gerą pokalbį.</p>
    </section>

    @auth
        <section class="panel composer">
            <h2>Naujas įrašas</h2>
            <form method="POST" action="{{ route('chirps.store') }}">
                @csrf
                <label for="message">Ką norėtum pasakyti?</label>
                <textarea id="message" name="message" maxlength="255" required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form-bottom">
                    <span class="hint">Iki 255 simbolių</span>
                    <button class="button" type="submit">Paskelbti</button>
                </div>
            </form>
        </section>
    @else
        <section class="guest-panel">
            <p>Prisijunk arba susikurk paskyrą, kad galėtum rašyti įrašus.</p>
            <a class="button" href="{{ route('register') }}">Sukurti paskyrą</a>
        </section>
    @endauth

    <section class="feed">
        <div class="section-heading">
            <h2>Naujausi įrašai</h2>
            <span>{{ $chirps->total() }}</span>
        </div>

        @forelse ($chirps as $chirp)
            <article class="panel chirp">
                <div class="chirp-avatar">{{ mb_substr($chirp->user->name, 0, 1) }}</div>
                <div class="chirp-body">
                    <div class="chirp-meta">
                        <strong>{{ $chirp->user->name }}</strong>
                        <time datetime="{{ $chirp->created_at->toIso8601String() }}">{{ $chirp->created_at->diffForHumans() }}</time>
                    </div>
                    <p class="chirp-message">{{ $chirp->message }}</p>
                    @auth
                        @if ($chirp->user_id === auth()->id())
                            <a class="edit-link" href="{{ route('chirps.edit', $chirp) }}">Redaguoti įrašą</a>
                        @endif
                    @endauth
                </div>
            </article>
        @empty
            <div class="empty-state">
                <span class="empty-mark">c</span>
                <h3>Kol kas čia tylu</h3>
                <p>Pirmasis įrašas gali būti tavo.</p>
            </div>
        @endforelse

        <div class="pagination">{{ $chirps->links() }}</div>
    </section>
@endsection
