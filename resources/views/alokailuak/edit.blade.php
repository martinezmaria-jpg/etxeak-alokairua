@extends('layouts.app')

@section('edukia')
    <h1>Alokailua editatu</h1>

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('alokailuak.update', $alokailua) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Izena<br>
                <input type="text" name="izena" value="{{ old('izena', $alokailua->izena) }}">
            </label>
        </p>
        <p>
            <label>Etxea<br>
                <select name="etxea_id">
                    @foreach($etxeak as $e)
                        <option value="{{ $e->id }}" @selected(old('etxea_id', $alokailua->etxea_id) == $e->id)>
                            {{ $e->helbidea }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>

        <button type="submit">Gorde</button>
        <a href="{{ route('alokailuak.index') }}">Utzi</a>
    </form>
@endsection