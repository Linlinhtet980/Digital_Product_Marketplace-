@extends('layouts.customer')

@section('title', 'Register')

@section('content')
<div style="min-height: 80vh; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 40px 20px;">
    <div style="background: white; width: 100%; max-width: 400px; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-size: 2rem; color: #1e293b; margin: 0; font-weight: 800;">Create Account</h2>
            <p style="color: #64748b; margin-top: 10px;">Join our marketplace today</p>
        </div>

        @if($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;">
                @foreach($errors->all() as $error)
                    <div style="margin-bottom: 5px;">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="John Doe">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="you@example.com">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="••••••••">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; color: #475569; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Confirm Password</label>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; transition: border-color 0.2s;" placeholder="••••••••">
            </div>

            <button type="submit" style="width: 100%; background: #0e76de; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background 0.2s;">
                Create Account
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; color: #64748b; font-size: 14px;">
            Already have an account? <a href="{{ url('/login') }}" style="color: #0e76de; font-weight: 700; text-decoration: none;">Sign In</a>
        </div>
    </div>
</div>
@endsection
