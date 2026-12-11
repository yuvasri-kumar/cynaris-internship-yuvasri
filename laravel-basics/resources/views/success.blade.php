@extends('layout')

@section('title', 'Success')

@section('content')
    <h2>Form submitted successfully!</h2>

    <p>Name: {{ $validated['name'] }}</p>
    <p>Email: {{ $validated['email'] }}</p>
    <p>Message: {{ $validated['message'] }}</p>
@endsection