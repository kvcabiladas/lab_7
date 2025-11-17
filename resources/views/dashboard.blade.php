@extends('layouts.app') 

@section('content')
    @if (auth()->check())
        <h1>Welcome, {{ auth()->user()->name }}!</h1>
        <p>You are logged in as {{ auth()->user()->email }}</p>

        <form method="POST" action="/logout" style="margin-top: 20px;">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    @else
        <h1>Error</h1>
        <p>You are not logged in.</p>
        <a href="/login" class="btn">Go to Login</a>
    @endif
@endsection