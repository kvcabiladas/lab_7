@extends('layouts.app') {{-- Assumes you created the layout --}}

@section('content')
    <h1>Login</h1>

    {{-- Success Message (from registration) --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert-danger" style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin-top: 10px; list-style-type: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Password" required>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">Login</button>
            <a href="/register" style="margin-left: 15px;">Register New Account.</a>
        </div>
    </form>
@endsection