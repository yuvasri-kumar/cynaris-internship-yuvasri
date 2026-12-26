@extends('layouts.app')

@section('title', 'Success')

@section('content')
    <h1>Thank You!</h1>

    <p>Your contact form was submitted successfully.</p>

    @if(isset($validated))
        <h3>Submitted Details</h3>

        <p>Name: {{ $validated['name'] }}</p>
        <p>Email: {{ $validated['email'] }}</p>
        <p>Message: {{ $validated['message'] }}</p>
    @endif

    <a href="{{ route('home') }}">Back to Home</a>
@endsection