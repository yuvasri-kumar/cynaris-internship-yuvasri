@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1>{{ $message }}</h1>

    <h2>Our Students</h2>

    <ul>
        @foreach ($students as $student)
            <li>{{ $student }}</li>
        @endforeach
    </ul>
@endsection