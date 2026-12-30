@extends('transactions.selection-layout')

@section('title', 'اختيار نوع المعاملة')

@push('styles')
    <style>
        .transaction-types {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-auto-rows: 1fr;
            gap: 1rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .masar-ui .transaction-option {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: .75rem;
            height: 100%;
            min-height: 7rem;
            padding: 1rem;
            border: 1px solid var(--masar-border);
            border-radius: var(--masar-radius);
            background: var(--masar-card);
            color: var(--masar-text);
            box-shadow: var(--masar-shadow);
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 160ms ease, border-color 160ms ease, color 160ms ease, box-shadow 160ms ease;
        }
        .option-arrow { flex: none; }
        @media (hover: hover) {
            .masar-ui .transaction-option:hover {
                background: var(--masar-primary);
                border-color: var(--masar-primary);
                color: #fff;
                box-shadow: 0 6px 16px rgb(37 99 235 / 22%);
            }
            .transaction-option:hover .masar-icon-tile { background: rgb(255 255 255 / 18%); color: #fff; }
        }
        @media (max-width: 46rem) {
            .transaction-types { grid-template-columns: minmax(0, 1fr); gap: .75rem; }
            .masar-ui .transaction-option { min-height: 4.5rem; }
        }
    </style>
@endpush

@section('content')
    <section class="masar-stack" aria-labelledby="transaction-types-title">
        <header class="masar-heading">
            <h1 id="transaction-types-title">اختيار نوع المعاملة</h1>
            <p>اختر الخدمة التي تريد تقديم طلب بشأنها.</p>
        </header>

        <x-masar.messages />

        @php
            $options = [
                ['label' => 'تقديم جواز السفر', 'route' => 'citizen.transactions.passport', 'icon' => 'passport'],
                ['label' => 'فراغ السيارات', 'route' => 'citizen.transactions.vehicle-transfer', 'icon' => 'car'],
                ['label' => 'معاملة الوحيد', 'route' => 'citizen.transactions.only-child', 'icon' => 'person'],
            ];
        @endphp

        <ul class="transaction-types" role="list">
            @foreach ($options as $option)
                <li>
                    <a class="transaction-option" href="{{ route($option['route']) }}">
                        <span class="masar-icon-tile"><x-masar.icon :name="$option['icon']" /></span>
                        <span>{{ $option['label'] }}</span>
                        <x-masar.icon name="next" :size="17" class="option-arrow" />
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
