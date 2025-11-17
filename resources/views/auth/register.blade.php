@extends('layouts.app') 

@section('content')
    <h1>Register</h1>

    @if ($errors->any())
        <div class="alert-danger" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <strong>Whoops! Something went wrong.</strong>
            <ul style="margin-top: 10px; list-style-type: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" placeholder="Your Name" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" placeholder="your@email.com" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Password (min 6 chars)" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm Password" required>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">Register</button>
            <a href="/login" style="margin-left: 15px;">Already have an account?</a>
        </div>
    </form>
@endsection