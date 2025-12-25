@extends('layouts.app')

@section('title', 'Форма')

@section('content')
<h2>Форма</h2>

@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('form.submit') }}">
    @csrf

    <div>
        <label>Имя:</label>
        <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <div>
        <label>Email:</label>
        <input type="text" name="email" value="{{ old('email') }}">
    </div>

    <div>
        <label>Сообщение:</label>
        <textarea name="message">{{ old('message') }}</textarea>
    </div>

    <button type="submit">Отправить</button>
</form>
@endsection
