@extends('layouts.app')

@section('edukia')
    <h1>Etxea editatu</h1>

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('etxeak.update', $etxea) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Helbidea<br>
                <input type="text" name="helbidea" value="{{ old('helbidea', $etxea->helbidea) }}">
            </label>
        </p>
        <p>
            <label>Logela kopurua<br>
                <input type="number" name="logela_kopurua" value="{{ old('logela_kopurua', $etxea->logela_kopurua) }}">
            </label>
        </p>
        <p>
            <label>Eraikuntza urtea<br>
                <input type="number" name="eraikuntza_urtea" value="{{ old('eraikuntza_urtea', $etxea->eraikuntza_urtea) }}">
            </label>
        </p>

        <button type="submit">Gorde</button>
        <a href="{{ route('etxeak.index') }}">Utzi</a>
    </form>
@endsection