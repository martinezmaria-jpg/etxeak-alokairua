@extends('layouts.app')

@section('edukia')
    <h1>Alokailuak</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Etxea</th>
            <th></th>
        </tr>
        @foreach($alokailuak as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->izena }}</td>
                <td>{{ $a->etxea->helbidea }}</td>
                <td>
                    <a href="{{ route('alokailuak.edit', $a) }}">Editatu</a>
                    <form method="POST" action="{{ route('alokailuak.destroy', $a) }}"
                          style="display:inline"
                          onsubmit="return confirm('Ziur zaude?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Ezabatu</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection