@extends('layout')

@section('title', 'Home')

@section('content')
    <h2>Welcome, {{ $name }}!</h2>
    <p>Course: {{ $course }}</p>
@endsection