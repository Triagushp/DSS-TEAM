@extends('layout.body')

@section('content')
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <hr>

    <a href="{{ route('admin.training.index') }}">Data Training</a><br>
    <a href="{{ route('admin.testing.index') }}">Data Testing</a><br>
@endsection