@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <h1>Contact Us</h1>

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Message:</label>
        <textarea name="message">{{ old('message') }}</textarea>
        @error('message')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Submit</button>
    </form>
@endsection