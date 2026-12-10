@extends('layouts.gradient')

@section('content')
<div style="max-width: 520px; margin: 0 auto;">
    <div class="banner">
        <div>
            <span class="brand-pill">New Account</span>
            <h2 style="margin: 6px 0 2px; font-size: 1.35rem;">Create Account</h2>
            <p style="margin: 0; font-size: 0.85rem; color: #cbd5e1;">Group 6 | Lost &amp; Found System</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div style="margin-bottom: 12px;">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Account Role</label>
                <select name="role" style="width: 100%;">
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 18px;">
                <div>
                    <label>Password</label>
                    <input type="password" name="password" required style="width: 100%;">
                </div>
                <div>
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required style="width: 100%;">
                </div>
            </div>

            <button type="submit" class="btn-grad" style="width: 100%; padding: 11px 18px; margin-bottom: 12px;">Register</button>
        </form>

        <div style="text-align: center; font-size: 0.85rem; color: #64748b;">
            Already have an account? <a href="{{ route('login') }}" style="color: #0284c7; font-weight: 700; text-decoration: none;">Sign in</a>
        </div>
    </div>
</div>
@endsection