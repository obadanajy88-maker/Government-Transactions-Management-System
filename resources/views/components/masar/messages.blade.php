@props(['showSuccess' => true, 'showErrors' => true])

@if ($showSuccess && session('success'))
    <div class="masar-alert masar-alert-success" role="status">{{ session('success') }}</div>
@endif

@if ($showErrors && $errors->any())
    <div class="masar-alert masar-alert-danger" role="alert">
        <strong>يرجى مراجعة البيانات</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
