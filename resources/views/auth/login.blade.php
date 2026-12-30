@extends('layouts.masar')

@section('title', 'تسجيل الدخول')
@section('main-class', 'masar-width-auth masar-center-page')

@section('content')
    <section class="masar-card masar-stack" aria-labelledby="login-title">
        <header class="masar-heading">
            <h1 id="login-title">تسجيل الدخول</h1>
            <p>مرحباً بك في نظام المعاملات</p>
        </header>

        @if (session('status'))
            <div class="masar-alert masar-alert-success" role="status">{{ session('status') }}</div>
        @endif
        <x-masar.messages />

        <form class="masar-form masar-stack" method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf
            <div class="masar-field">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" dir="ltr" placeholder="name@example.com"
                       required autocomplete="username" value="{{ old('email') }}"
                       @if ($errors->has('email')) aria-invalid="true" aria-describedby="login-email-error" @endif>
                @error('email')
                    <p id="login-email-error" class="masar-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="masar-field">
                <label for="password">كلمة المرور</label>
                <input type="password" name="password" id="password" dir="ltr" required autocomplete="current-password"
                       @if ($errors->has('password')) aria-invalid="true" aria-describedby="login-password-error" @endif>
                @error('password')
                    <p id="login-password-error" class="masar-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="masar-button masar-action-full">دخول <x-masar.icon name="next" /></button>
        </form>

        <p class="masar-auth-links">ليس لديك حساب؟ <a href="{{ route('register') }}">أنشئ حساباً جديداً</a></p>
    </section>
@endsection
