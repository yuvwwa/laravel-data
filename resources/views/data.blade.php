@extends('layouts.app')

@section('title', 'Данные')

@section('content')
<h2>Данные</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Имя</th>
        <th>Email</th>
        <th>Сообщение</th>
    </tr>

    @foreach ($data as $item)
        <tr>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['email'] }}</td>
            <td>{{ $item['message'] }}</td>
        </tr>
    @endforeach
</table>
@endsection
