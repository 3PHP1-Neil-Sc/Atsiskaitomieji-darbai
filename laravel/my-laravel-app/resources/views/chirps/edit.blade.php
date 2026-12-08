@extends('layouts.app')

@section('title', 'Įrašo redagavimas | '.config('app.name'))

@section('content')
    <section class="panel form-panel">
        <p class="eyebrow">Tavo įrašas</p>
        <h1>Redaguoti įrašą</h1>
        <form method="POST" action="{{ route('chirps.update', $chirp) }}">
            @csrf
            @method('PUT')
            <label for="message">Tekstas</label>
            <textarea id="message" name="message" maxlength="255" required>{{ old('message', $chirp->message) }}</textarea>
            @error('message')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="form-bottom">
                <a class="text-link" href="{{ route('chirps.index') }}">Grįžti į įrašus</a>
                <button class="button" type="submit">Išsaugoti</button>
            </div>
        </form>
    </section>

    <section class="delete-section">
        <div>
            <h2>Ištrinti įrašą</h2>
            <p>Šio veiksmo atšaukti negalėsi.</p>
        </div>
        <form method="POST" action="{{ route('chirps.destroy', $chirp) }}">
            @csrf
            @method('DELETE')
            <button class="button button-danger" type="submit">Ištrinti</button>
        </form>
    </section>
@endsection
