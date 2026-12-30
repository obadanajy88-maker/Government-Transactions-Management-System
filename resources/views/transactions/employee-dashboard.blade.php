@extends('layouts.masar')

@php
    $isManager = auth()->user()?->role === 'manager';
    $dashboardTitle = $isManager ? 'لوحة المدير' : 'لوحة الموظف';
    $statusLabels = [
        'pending' => ['قيد الانتظار', 'pending'],
        'in_progress' => ['قيد المعالجة', 'progress'],
        'accepted' => ['مقبولة', 'accepted'],
        'rejected' => ['مرفوضة', 'rejected'],
        'transferred' => ['محوّلة', 'progress'],
        'completed' => ['مكتملة', 'completed'],
    ];
    $statusCounts = $transactions->countBy('status');
    $assignedCount = $transactions->where('current_handler_id', auth()->id())->count();
@endphp

@section('title', $dashboardTitle)

@section('navigation')
    <nav class="masar-actions masar-actions-start" aria-label="الحساب">
        <a class="masar-button masar-button-secondary" href="{{ route('profile.edit') }}">إعدادات الحساب</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="masar-button masar-button-danger">تسجيل الخروج</button>
        </form>
    </nav>
@endsection

@push('styles')
    <style>
        .queue-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .75rem;
        }
        .queue-stats .masar-card { display: grid; gap: .2rem; }
        .queue-stats dt { color: var(--masar-muted); font-size: .83rem; }
        .queue-stats dd { font-size: clamp(1.15rem, 3vw, 1.65rem); font-weight: 800; }
        .queue-card { padding: 0; }
        .queue-card > header { padding: 1.15rem 1.25rem; }
        .queue-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .queue-table :is(th, td) {
            padding: .8rem .85rem;
            text-align: start;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }
        .queue-table thead th { background: var(--masar-bg); font-size: .85rem; }
        .queue-table tbody tr + tr.queue-row { border-block-start: 1px solid var(--masar-border); }
        .queue-table .queue-code { font-size: .84rem; }
        .queue-table .queue-detail > td { background: var(--masar-bg); }
        .queue-detail dl { display: grid; gap: .45rem; }
        .queue-detail dl div { display: grid; grid-template-columns: minmax(5rem, 7rem) minmax(0, 1fr); gap: .65rem; }
        .queue-detail dt { font-weight: 700; }
        .queue-detail dd { overflow-wrap: anywhere; white-space: pre-wrap; }
        .queue-simple-action { display: inline-flex; }
        .queue-decisions .masar-card { display: grid; align-content: start; gap: .7rem; }
        .queue-decisions .masar-button { justify-self: start; }
        .queue-toggle[aria-expanded="true"] { background: var(--masar-blue-light); }
        @media (max-width: 48rem) {
            .queue-card > header { padding: 1rem; }
            .queue-table, .queue-table tbody { display: block; }
            .queue-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
            .queue-table .queue-row { display: grid; gap: .5rem; padding: 1rem; }
            .queue-table .queue-detail, .queue-table .queue-detail > td { display: block; }
            .queue-table .queue-row > td {
                display: grid;
                grid-template-columns: minmax(5rem, 7rem) minmax(0, 1fr);
                gap: .65rem;
                padding: 0;
            }
            .queue-row > td::before { content: attr(data-label); color: var(--masar-muted); font-size: .85rem; }
            .queue-row > td:last-child { display: block; }
            .queue-row > td:last-child::before { content: none; }
            .queue-toggle { width: 100%; }
        }
        @media (max-width: 26rem) {
            .queue-stats .masar-card { padding: .65rem .5rem; }
        }
    </style>
@endpush

@section('content')
    <div class="masar-stack">
        <header class="masar-card masar-hero masar-title-row">
            <div class="masar-heading">
                <h1>{{ $dashboardTitle }}</h1>
                <p>راجع المعاملات الواردة وتابع إجراءات المعالجة.</p>
            </div>
            <span class="masar-icon-tile"><x-masar.icon name="inbox" /></span>
        </header>

        <x-masar.messages />

        <dl class="queue-stats" aria-label="ملخّص المعاملات المعروضة">
            <div class="masar-card"><dt>المعاملات المعروضة</dt><dd>{{ $transactions->count() }}</dd></div>
            <div class="masar-card"><dt>قيد الانتظار</dt><dd>{{ $statusCounts->get('pending', 0) }}</dd></div>
            <div class="masar-card"><dt>المسندة إليّ</dt><dd>{{ $assignedCount }}</dd></div>
        </dl>

        <section class="masar-card queue-card" aria-labelledby="queue-title">
            <header><h2 id="queue-title">المعاملات الواردة</h2></header>

            @if ($transactions->isEmpty())
                <div class="masar-stack masar-empty">
                    <span class="masar-icon-tile"><x-masar.icon name="inbox" /></span>
                    <p class="masar-muted">لا توجد معاملات للعرض حالياً.</p>
                </div>
            @else
                <table class="queue-table" role="table" aria-labelledby="queue-title">
                    <thead role="rowgroup">
                        <tr role="row">
                            <th scope="col" role="columnheader">رمز المعاملة</th>
                            <th scope="col" role="columnheader">الخدمة</th>
                            <th scope="col" role="columnheader">المواطن</th>
                            <th scope="col" role="columnheader">تاريخ الإنشاء</th>
                            <th scope="col" role="columnheader">الحالة</th>
                            <th scope="col" role="columnheader">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody role="rowgroup">
                        @foreach ($transactions as $transaction)
                            @php
                                [$statusLabel, $statusColor] = $statusLabels[$transaction->status] ?? [$transaction->status, ''];
                                $detailId = 'transaction-details-'.$transaction->getKey();
                                $handler = $transaction->currentHandler;
                            @endphp
                            <tr class="queue-row" role="row">
                                <td role="cell" data-label="رمز المعاملة"><bdi class="queue-code">{{ $transaction->transaction_code }}</bdi></td>
                                <td role="cell" data-label="الخدمة">{{ $transaction->service?->name ?? '—' }}</td>
                                <td role="cell" data-label="المواطن">{{ $transaction->user?->full_name ?? $transaction->user?->name ?? '—' }}</td>
                                <td role="cell" data-label="تاريخ الإنشاء">
                                    @if ($transaction->created_at)
                                        <time datetime="{{ $transaction->created_at->toAtomString() }}"><bdi>{{ $transaction->created_at->format('Y-m-d') }}</bdi></time>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td role="cell" data-label="الحالة"><span class="masar-status masar-status-{{ $statusColor }}">{{ $statusLabel }}</span></td>
                                <td role="cell" data-label="الإجراءات">
                                    <button type="button" class="masar-button masar-button-secondary queue-toggle"
                                            aria-controls="{{ $detailId }}" aria-expanded="false" hidden>
                                        متابعة المعاملة
                                    </button>
                                </td>
                            </tr>
                            <tr class="queue-detail" id="{{ $detailId }}" role="row">
                                <td colspan="6" role="cell">
                                    <section class="masar-stack" aria-labelledby="{{ $detailId }}-title">
                                        <h3 id="{{ $detailId }}-title">تفاصيل المعاملة وإجراءاتها</h3>

                                        @if ($handler || $transaction->notes)
                                            <dl>
                                                @if ($handler)
                                                    <div><dt>المسندة إلى</dt><dd>{{ $handler->full_name ?? $handler->name }}</dd></div>
                                                @endif
                                                @if ($transaction->notes)
                                                    <div><dt>الملاحظات</dt><dd>{{ $transaction->notes }}</dd></div>
                                                @endif
                                            </dl>
                                        @endif

                                        <div class="masar-actions masar-actions-start">
                                            @foreach (['claim' => ['استلام', ''], 'accept' => ['قبول', 'masar-button-success'], 'complete' => ['إنهاء', 'masar-button-secondary']] as $action => [$label, $buttonClass])
                                                <form class="queue-simple-action" method="POST" action="{{ route('employee.transactions.process', $transaction) }}">
                                                    @csrf
                                                    <input type="hidden" name="action" value="{{ $action }}">
                                                    <button type="submit" class="masar-button {{ $buttonClass }}">{{ $label }}</button>
                                                </form>
                                            @endforeach
                                        </div>

                                        <div class="masar-grid queue-decisions">
                                            <form class="masar-card masar-form" method="POST" action="{{ route('employee.transactions.process', $transaction) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <div class="masar-field">
                                                    <label for="{{ $detailId }}-reject">سبب الرفض</label>
                                                    <textarea id="{{ $detailId }}-reject" name="reason" placeholder="اكتب سبب الرفض" required></textarea>
                                                </div>
                                                <button type="submit" class="masar-button masar-button-danger">رفض</button>
                                            </form>

                                            <form class="masar-card masar-form" method="POST" action="{{ route('employee.transactions.process', $transaction) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="transfer">
                                                <div class="masar-field">
                                                    <label for="{{ $detailId }}-transfer">سبب التحويل</label>
                                                    <textarea id="{{ $detailId }}-transfer" name="reason" placeholder="اكتب سبب التحويل" required></textarea>
                                                </div>
                                                <div class="masar-field">
                                                    <label for="{{ $detailId }}-handler">معرّف الموظف المستلِم</label>
                                                    <input id="{{ $detailId }}-handler" type="text" name="transfer_to_user_id" dir="ltr">
                                                </div>
                                                <button type="submit" class="masar-button masar-button-secondary">تحويل</button>
                                            </form>
                                        </div>
                                    </section>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        for (const toggle of document.querySelectorAll('.queue-toggle')) {
            const detail = document.getElementById(toggle.getAttribute('aria-controls'));
            detail.hidden = {{ $errors->any() ? 'false' : 'true' }};
            toggle.setAttribute('aria-expanded', String(!detail.hidden));
            toggle.hidden = false;
            toggle.addEventListener('click', () => {
                detail.hidden = !detail.hidden;
                toggle.setAttribute('aria-expanded', String(!detail.hidden));
            });
        }
    </script>
@endpush
