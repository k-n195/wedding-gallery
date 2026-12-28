@extends('layout')

@section('title', 'My account')

@section('content')
    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>Your bookings and galleries will appear here.</p>
@endsection
