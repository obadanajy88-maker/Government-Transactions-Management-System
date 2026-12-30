@extends('transactions.selection-layout')

@section('title', $service)

@section('content')
    <section class="masar-card masar-stack masar-empty" aria-labelledby="service-status-title">
        <span class="masar-icon-tile"><x-masar.icon name="clock" /></span>
        <header class="masar-heading">
            <p>{{ $service }}</p>
            <h1 id="service-status-title">هذه الخدمة غير متاحة حالياً</h1>
            <p>نعمل على إتاحة هذه الخدمة قريباً.</p>
        </header>
        <a class="masar-button" href="{{ route('citizen.transactions.create') }}">
            <x-masar.icon name="back" /> العودة إلى اختيار المعاملة
        </a>
    </section>
@endsection
