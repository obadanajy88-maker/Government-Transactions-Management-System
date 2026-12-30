@extends('layouts.masar')

@section('title', 'طلب جواز سفر')
@section('main-class', 'masar-width-service')
@section('footer', 'هذا النموذج لأغراض تعليمية.')

@section('navigation')
    <nav aria-label="خدمات المواطنين">
        <a class="masar-button masar-button-secondary" href="{{ route('citizen.transactions.create') }}">
            <x-masar.icon name="back" /> العودة للخدمات
        </a>
    </nav>
@endsection

@push('styles')
    <style>
        .passport-hero { display: grid; grid-template-columns: minmax(0, 1fr) auto; }
        .passport-hero-mark { width: 58px; height: 58px; }
        .passport-hero-mark svg { width: 29px; height: 29px; }
        .passport-steps {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .75rem;
            padding: 0;
            margin: 0;
            list-style: none;
        }
        .passport-step {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .65rem .8rem;
            border: 1px solid var(--masar-border);
            border-radius: 12px;
            background: var(--masar-card);
            color: var(--masar-muted);
            font-size: .9rem;
            font-weight: 700;
            line-height: 1.4;
        }
        .passport-step span:first-child {
            display: grid;
            place-items: center;
            flex: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--masar-bg);
        }
        .passport-step[aria-current="step"] {
            border-color: var(--masar-primary);
            color: var(--masar-primary-dark);
            background: #eff6ff;
        }
        .passport-step[aria-current="step"] span:first-child { background: var(--masar-primary); color: #fff; }
        .birth-date { border: 0; padding: 0; margin: 0; min-width: 0; }
        .birth-date legend { margin-bottom: .35rem; padding: 0; }
        .birth-date-parts { display: grid; grid-template-columns: 1fr 1.45fr 1fr; gap: .55rem; }
        .birth-date-parts label { display: grid; gap: .3rem; min-width: 0; }
        .birth-date-parts :is(input, select) { padding-inline: .35rem; }
        .passport-docs { margin: 0; padding-inline-start: 1.25rem; }
        .passport-upload { border: 1px dashed #88a6cf; border-radius: 12px; padding: .9rem; background: var(--masar-bg); }
        [data-state="error"] { color: #b91c1c; }
        @media (max-width: 35rem) {
            .passport-hero-mark { width: 44px; height: 44px; }
            .passport-hero-mark svg { width: 24px; height: 24px; }
            .passport-actions .masar-button { flex: 1 1 100%; }
        }
        @media (max-width: 24rem) {
            .passport-step { padding-inline: .45rem; gap: .35rem; font-size: .8rem; }
            .passport-step span:first-child { width: 25px; height: 25px; }
            .birth-date-parts { grid-template-columns: 1fr 1.5fr; }
            .birth-date-parts label:last-child { grid-column: 1 / -1; }
        }
    </style>
@endpush

@section('content')
    <div class="masar-stack">
        <header class="masar-card masar-hero masar-title-row passport-hero">
            <div class="masar-heading">
                <h1>طلب جواز سفر</h1>
                <p>قدّم طلبك بخطوتين وأرفق المستندات المطلوبة.</p>
            </div>
            <span class="masar-icon-tile passport-hero-mark"><x-masar.icon name="passport" /></span>
        </header>

        @if (session('success'))
            <div class="masar-alert masar-alert-success" role="status">
                <strong>{{ session('success') }}</strong>
                @if (\Illuminate\Support\Facades\Route::has('citizen.transactions.index'))
                    <p><a href="{{ route('citizen.transactions.index') }}">عرض معاملاتي ومتابعة حالة الطلب</a></p>
                @endif
            </div>
        @endif

        <x-masar.messages :show-success="false" />

        @if (!\Illuminate\Support\Facades\Route::has('citizen.transactions.passport.store'))
            <div class="masar-alert masar-alert-warning" role="status">إرسال الطلب غير متاح في وضع المعاينة.</div>
        @elseif (!($serviceReady ?? false))
            <div class="masar-alert masar-alert-warning" role="status">خدمة منح جواز السفر لم تُفعّل بعد.</div>
        @endif

        <ol class="passport-steps" aria-label="خطوات تقديم طلب جواز السفر" role="list">
            <li class="passport-step" id="progress-1" @unless ($errors->any()) aria-current="step" @endunless>
                <span>١</span><span>اختيار الخدمة</span>
            </li>
            <li class="passport-step" id="progress-2" @if ($errors->any()) aria-current="step" @endif>
                <span>٢</span><span>بيانات الطلب والتسليم</span>
            </li>
        </ol>

        <form id="passport-form" class="masar-form"
              data-start-step="{{ $errors->any() ? 2 : 1 }}"
              method="POST"
              enctype="multipart/form-data"
              action="{{ \Illuminate\Support\Facades\Route::has('citizen.transactions.passport.store') ? route('citizen.transactions.passport.store') : '#' }}">

            @csrf

            <!-- المرحلة الأولى -->

            <div id="step-1" class="masar-stack" @if ($errors->any()) hidden @endif>

                <section class="masar-card masar-stack">

                    <h2 id="step-1-title" tabindex="-1">اختيار الجهة والخدمة</h2>

                    <p class="masar-muted">
                        اختر الجهة الحكومية ونوع الخدمة المطلوبة.
                    </p>

                    <div class="masar-grid">

                        <div class="masar-field">
                            <label for="provider">
                                مزود الخدمة
                            </label>

                            <select id="provider">
                                <option value="interior">
                                    وزارة الداخلية
                                </option>
                            </select>
                        </div>

                        <div class="masar-field">
                            <label for="service">
                                اسم الخدمة
                            </label>

                            <select id="service">
                                <option value="passport">
                                    منح جواز السفر
                                </option>
                            </select>
                        </div>
                    </div>

                </section>

                <div class="masar-actions masar-actions-end passport-actions">
                    <button type="button" class="masar-button" id="next-btn">
                        المتابعة إلى بيانات الطلب <x-masar.icon name="next" />
                    </button>
                </div>
            </div>

            <!-- المرحلة الثانية -->

            <div id="step-2" class="masar-stack" @unless ($errors->any()) hidden @endunless>

                <section class="masar-card masar-stack">

                    <h2 id="step-2-title" tabindex="-1">معلومات مقدم الطلب</h2>

                    <div class="masar-grid">

                        <div class="masar-field">
                            <label for="applicant_name">
                                الاسم الكامل *
                            </label>

                            <input type="text"
                                   id="applicant_name"
                                   name="applicant_name" @error('applicant_name') aria-invalid="true" @enderror
                                   value="{{ old('applicant_name', auth()->user()?->name ?? '') }}"
                                   maxlength="150"
                                   required>
                        </div>

                        <div class="masar-field">
                            <label for="national_id">
                                الرقم الوطني *
                            </label>

                            <input type="text"
                                   id="national_id" dir="ltr" inputmode="numeric"
                                   name="national_id" @error('national_id') aria-invalid="true" @enderror
                                   value="{{ old('national_id') }}"
                                   maxlength="20"
                                   required>
                        </div>

                        <fieldset class="masar-field masar-span-all birth-date">
                            <legend>تاريخ الميلاد *</legend>
                            <input type="date"
                                   id="date_of_birth"
                                   name="date_of_birth" @error('date_of_birth') aria-invalid="true" @enderror
                                   aria-label="تاريخ الميلاد"
                                   value="{{ old('date_of_birth') }}"
                                   max="{{ now()->subDay()->toDateString() }}"
                                   required>
                            <div id="birth-date-parts" class="birth-date-parts" hidden>
                                <label>
                                    اليوم
                                    <select id="birth-day" disabled>
                                        <option value="">اليوم</option>
                                        @for ($day = 1; $day <= 31; $day++)
                                            <option value="{{ $day }}">{{ $day }}</option>
                                        @endfor
                                    </select>
                                </label>
                                <label>
                                    الشهر
                                    <select id="birth-month" disabled>
                                        <option value="">الشهر</option>
                                        @foreach (['كانون الثاني', 'شباط', 'آذار', 'نيسان', 'أيار', 'حزيران', 'تموز', 'آب', 'أيلول', 'تشرين الأول', 'تشرين الثاني', 'كانون الأول'] as $index => $month)
                                            <option value="{{ $index + 1 }}">{{ $month }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>
                                    السنة
                                    <input id="birth-year" type="number" inputmode="numeric"
                                           dir="ltr" min="1000" max="{{ now()->year }}"
                                           placeholder="2000" disabled>
                                </label>
                            </div>
                            <p id="birth-date-hint" class="masar-hint" aria-live="polite">اختر اليوم والشهر وأدخل سنة الميلاد.</p>
                        </fieldset>

                        <div class="masar-field">
                            <label for="phone">
                                رقم الهاتف
                            </label>

                            <input type="tel"
                                   id="phone" dir="ltr" autocomplete="tel"
                                   name="phone" @error('phone') aria-invalid="true" @enderror
                                   value="{{ old('phone') }}"
                                   maxlength="30">
                        </div>

                        <div class="masar-field">
                            <label for="kind">
                                نوع الطلب *
                            </label>

                            <select id="kind"
                                    name="kind" @error('kind') aria-invalid="true" @enderror
                                    required>

                                <option value="">
                                    اختر نوع الطلب
                                </option>

                                <option value="new" @selected(old('kind') === 'new')>
                                    إصدار جواز سفر لأول مرة
                                </option>

                                <option value="renewal" @selected(old('kind') === 'renewal')>
                                    تجديد جواز سفر
                                </option>
                            </select>
                        </div>

                        <div class="masar-field"
                             id="old-passport-field"
                             hidden>

                            <label for="previous_passport_number">
                                رقم الجواز السابق *
                            </label>

                            <input type="text"
                                   id="previous_passport_number"
                                   name="previous_passport_number" @error('previous_passport_number') aria-invalid="true" @enderror
                                   value="{{ old('previous_passport_number') }}"
                                   maxlength="50">
                        </div>
                    </div>

                </section>

                <section class="masar-card masar-stack">

                    <h2>بيانات التسليم</h2>

                    <div class="masar-grid">

                        <div class="masar-field">

                            <label for="governorate">
                                المحافظة *
                            </label>

                            <select id="governorate"
                                    name="governorate" @error('governorate') aria-invalid="true" @enderror
                                    required>

                                <option value="">
                                    اختر المحافظة
                                </option>

                                @foreach (['دمشق','ريف دمشق','حلب','حمص','حماة','اللاذقية','طرطوس','إدلب','درعا','السويداء','القنيطرة','دير الزور','الحسكة','الرقة'] as $g)
                                    <option value="{{ $g }}" @selected(old('governorate') === $g)>
                                        {{ $g }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="masar-field">

                            <label for="city">
                                المدينة *
                            </label>

                            <input type="text"
                                   id="city"
                                   name="city" @error('city') aria-invalid="true" @enderror
                                   value="{{ old('city') }}"
                                   placeholder="مثال: دمشق"
                                   required>
                        </div>

                        <div class="masar-field masar-span-all">

                            <label for="pickup_location">
                                مكان استلام الخدمة *
                            </label>

                            <select id="pickup_location" name="pickup_location" @error('pickup_location') aria-invalid="true" @enderror required>
                                <option value="">اختر مركز الاستلام</option>
                                <option value="مركز يلبغا" @selected(old('pickup_location') === 'مركز يلبغا')>
                                    مركز يلبغا
                                </option>
                                <option value="مركز البرامكة" @selected(old('pickup_location') === 'مركز البرامكة')>
                                    مركز البرامكة
                                </option>
                            </select>

                            <p class="masar-hint">
                                اختيار المركز هنا تجريبي ولا يعتبر حجزاً رسمياً.
                            </p>
                        </div>

                        <div class="masar-field">

                            <label for="companions_count">
                                عدد المرافقين *
                            </label>

                            <input type="number"
                                   id="companions_count"
                                   name="companions_count" @error('companions_count') aria-invalid="true" @enderror
                                   min="0"
                                   max="10"
                                   value="{{ old('companions_count', 0) }}"
                                   required>

                            <p class="masar-hint">
                                مثال تعليمي: الأبناء المرافقون دون 18 عاماً.
                            </p>
                        </div>

                        <div class="masar-field">

                            <label for="passport_type">
                                نوع جواز السفر *
                            </label>

                            <select id="passport_type"
                                    name="passport_type" @error('passport_type') aria-invalid="true" @enderror
                                    required>

                                <option value="">
                                    اختر النوع
                                </option>

                                <option value="inside" @selected(old('passport_type') === 'inside')>
                                    داخلي - للمقيمين داخل القطر
                                </option>

                                <option value="outside" @selected(old('passport_type') === 'outside')>
                                    خارجي - للمقيمين خارج القطر
                                </option>
                            </select>
                        </div>

                        <div class="masar-field">

                            <label for="priority">
                                أولوية الطلب *
                            </label>

                            <select id="priority"
                                    name="priority" @error('priority') aria-invalid="true" @enderror
                                    required>

                                <option value="">
                                    اختر الأولوية
                                </option>

                                <option value="regular" @selected(old('priority') === 'regular')>
                                    عادي
                                </option>

                                <option value="urgent" @selected(old('priority') === 'urgent')>
                                    فوري - خيار تجريبي
                                </option>
                            </select>
                        </div>
                    </div>

                </section>

                <section class="masar-card masar-stack">

                    <h2>المستندات والمرفقات</h2>

                    <div class="masar-alert">
                        المستندات التالية أمثلة. قد تختلف المتطلبات حسب حالة الطلب.
                    </div>

                    <ul class="passport-docs">
                        <li>استمارة طلب جواز السفر.</li>
                        <li>إثبات الشخصية.</li>
                        <li>الصورة الشخصية المطلوبة.</li>
                        <li>الجواز السابق عند التجديد.</li>
                        <li>أي مستند إضافي تطلبه الجهة المختصة.</li>
                    </ul>

                    <div class="masar-field passport-upload">

                        <label for="attachments">
                            إرفاق المستندات *
                        </label>

                        <input type="file"
                               id="attachments" aria-describedby="file-info"
                               name="attachments[]"
                               accept=".pdf,.jpg,.jpeg,.png"
                               multiple
                               required>

                        <p class="masar-hint" id="file-info" aria-live="polite">
                            من 1 إلى 3 ملفات، بحد أقصى 2 ميغابايت لكل ملف.
                        </p>
                    </div>

                    <div class="masar-field">

                        <label for="notes">
                            ملاحظات إضافية
                        </label>

                        <textarea id="notes"
                                  name="notes" @error('notes') aria-invalid="true" @enderror
                                  maxlength="2000"
                                  placeholder="أدخل أي ملاحظات">{{ old('notes') }}</textarea>
                    </div>

                </section>

                <div class="masar-actions passport-actions">
                    <button type="button" class="masar-button masar-button-secondary" id="back-btn">
                        <x-masar.icon name="back" /> العودة للخطوة الأولى
                    </button>

                    <button type="submit"
                            class="masar-button"
                            @disabled(!($serviceReady ?? false) || !\Illuminate\Support\Facades\Route::has('citizen.transactions.passport.store'))>
                        إرسال طلب جواز السفر
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/masar-passport.js') }}" defer></script>
@endpush
