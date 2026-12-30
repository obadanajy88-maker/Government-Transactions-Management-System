@extends('layouts.masar')

@section('title', 'إنشاء حساب جديد')
@section('main-class', 'masar-width-register masar-center-page')

@section('content')
    <section class="masar-card masar-stack" aria-labelledby="register-title">
        <header class="masar-heading">
            <h1 id="register-title">إنشاء حساب جديد</h1>
            <p>أدخل بياناتك لاستخدام خدمات MASAR.</p>
        </header>

        <x-masar.messages />

        <form class="masar-form masar-stack" method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf
            <fieldset class="masar-fieldset">
                <legend>البيانات الشخصية</legend>
                <div class="masar-grid">
                    <div class="masar-field masar-span-all">
                        <label for="full_name">الاسم الكامل</label>
                        <input type="text" name="full_name" id="full_name" required autocomplete="name"
                               value="{{ old('full_name') }}" @error('full_name') aria-invalid="true" @enderror>
                    </div>
                    <div class="masar-field">
                        <label for="national_id">الرقم الوطني</label>
                        <input type="text" name="national_id" id="national_id" required autocomplete="off" dir="ltr"
                               inputmode="numeric" value="{{ old('national_id') }}" @error('national_id') aria-invalid="true" @enderror>
                    </div>
                    <div class="masar-field">
                        <label for="phone_number">رقم الهاتف</label>
                        <input type="text" name="phone_number" id="phone_number" required autocomplete="tel" dir="ltr"
                               inputmode="tel" value="{{ old('phone_number') }}" @error('phone_number') aria-invalid="true" @enderror>
                    </div>
                </div>
            </fieldset>

            <fieldset class="masar-fieldset">
                <legend>بيانات الحساب</legend>
                <div class="masar-grid">
                    <div class="masar-field">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" required autocomplete="email" dir="ltr"
                               value="{{ old('email') }}" placeholder="name@example.com" @error('email') aria-invalid="true" @enderror>
                    </div>
                    <div class="masar-field">
                        <label for="role">الدور</label>
                        <select name="role" id="role" required @error('role') aria-invalid="true" @enderror>
                            <option value="" @selected(!old('role')) disabled hidden>اختر دورك</option>
                            <option value="citizen" @selected(old('role') === 'citizen')>مواطن</option>
                            <option value="employee" @selected(old('role') === 'employee')>موظف</option>
                            <option value="manager" @selected(old('role') === 'manager')>مدير</option>
                        </select>
                    </div>
                    <div class="masar-field">
                        <label for="password">كلمة المرور</label>
                        <input type="password" name="password" id="password" required autocomplete="new-password" dir="ltr"
                               aria-describedby="password-hint" @error('password') aria-invalid="true" @enderror>
                        <p class="masar-hint" id="password-hint">ثمانية محارف على الأقل، تتضمن حروفاً وأرقاماً ورموزاً.</p>
                    </div>
                    <div class="masar-field">
                        <label for="password_confirmation">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               required autocomplete="new-password" dir="ltr">
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="masar-button masar-action-full">إنشاء الحساب <x-masar.icon name="next" /></button>
        </form>

        <p class="masar-auth-links">لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
    </section>
@endsection
