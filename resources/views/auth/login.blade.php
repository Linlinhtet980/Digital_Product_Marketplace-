@extends('layouts.customer')

@section('title', 'Login')

@section('content')
<div style="min-height: 80vh; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 40px 20px;">
    <div style="background: white; width: 100%; max-width: 400px; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-size: 2rem; color: #1e293b; margin: 0; font-weight: 800;">Welcome Back</h2>
            <p style="color: #64748b; margin-top: 10px;">Login to your account</p>
        </div>

        @if($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;">
                @foreach($errors->all() as $error)
                    <div style="margin-bottom: 5px;">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="you@example.com">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="••••••••">
            </div>

            <div style="margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between;">
                <label style="display: flex; align-items: center; cursor: pointer; color: #64748b; font-size: 14px;">
                    <input type="checkbox" name="remember" style="margin-right: 8px; width: 16px; height: 16px; accent-color: #0e76de;">
                    Remember me
                </label>
                <a href="#" style="color: #0e76de; font-size: 14px; text-decoration: none; font-weight: 600;">Forgot Password?</a>
            </div>

            <button type="submit" style="width: 100%; background: #0e76de; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background 0.2s;">
                Sign In
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; color: #64748b; font-size: 14px;">
            Don't have an account? <a href="{{ url('/register') }}" style="color: #0e76de; font-weight: 700; text-decoration: none;">Create one</a>
        </div>
    </div>
</div>
@endsection
