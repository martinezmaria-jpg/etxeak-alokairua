@extends('layouts.app')

@section('edukia')
    <h1>Etxeak</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Helbidea</th>
            <th>Logela kopurua</th>
            <th>Eraikuntza urtea</th>
            <th></th>
        </tr>
        @foreach($etxeak as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->helbidea }}</td>
                <td>{{ $e->logela_kopurua }}</td>
                <td>{{ $e->eraikuntza_urtea }}</td>
                <td><a href="{{ route('etxeak.edit', $e) }}">Editatu</a></td>
            </tr>
        @endforeach
    </table>
@endsection