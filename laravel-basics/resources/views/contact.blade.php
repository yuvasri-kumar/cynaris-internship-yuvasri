@extends('layout')

@section('title', 'Contact')

@section('content')
    <h2>Contact Us</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ url('/contact') }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>Message:</label>
        <textarea name="message">{{ old('message') }}</textarea>
        <br><br>

        <button type="submit">Submit</button>
    </form>
@endsection