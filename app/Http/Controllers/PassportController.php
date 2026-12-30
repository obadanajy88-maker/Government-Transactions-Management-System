<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\PassportDetail;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PassportController extends Controller
{
    // عرض صفحة طلب جواز السفر
    public function create(): View
    {
        $serviceReady = Service::where('name', Service::PASSPORT_NAME)
            ->where('is_active', true)
            ->exists();

        return view('transactions.passport', [
            'serviceReady' => $serviceReady,
        ]);
    }

    // استقبال الطلب وحفظه
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()?->role === 'citizen',
            403
        );

        // التحقق من صحة المعلومات
        $data = $request->validate([
            'applicant_name' => 'required|string|max:150',
            'national_id' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'phone' => 'nullable|string|max:30',

            'kind' => 'required|in:new,renewal',

            'previous_passport_number' =>
                'nullable|required_if:kind,renewal|string|max:50',

            'governorate' => 'required|string|max:80',
            'city' => 'required|string|max:100',
            'pickup_location' => 'required|string|max:180',

            'companions_count' => 'required|integer|min:0|max:10',

            'passport_type' => 'required|in:inside,outside',
            'priority' => 'required|in:regular,urgent',

            'notes' => 'nullable|string|max:2000',

            'attachments' => 'required|array|min:1|max:3',
            'attachments.*' =>
                'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'date_of_birth.required' => 'أدخل تاريخ الميلاد.',
            'date_of_birth.date' => 'أدخل تاريخ ميلاد صحيحاً.',
            'date_of_birth.before' => 'يجب أن يكون تاريخ الميلاد قبل اليوم.',
        ]);

        // البحث عن خدمة جواز السفر
        $service = Service::where('name', Service::PASSPORT_NAME)
            ->where('is_active', true)
            ->first();

        if (!$service) {
            return back()
                ->withInput()
                ->withErrors([
                    'service' => 'خدمة جواز السفر غير مفعلة حالياً.',
                ]);
        }

        $savedPaths = [];
        $transactionCode = '';

        try {
            DB::transaction(function () use (
                $request,
                $data,
                $service,
                &$savedPaths,
                &$transactionCode
            ) {
                // إنشاء المعاملة الأساسية
                $transactionCode = 'TR-' .
                    Str::upper((string) Str::uuid());

                $transaction = Transaction::create([
                    'transaction_code' => $transactionCode,
                    'user_id' => $request->user()->id,
                    'service_id' => $service->id,
                    'status' => 'pending',
                    'notes' => $data['notes'] ?? null,
                ]);

                // حفظ تفاصيل جواز السفر
                PassportDetail::create([
                    'transaction_id' => $transaction->id,

                    'applicant_name' => $data['applicant_name'],
                    'national_id' => $data['national_id'],
                    'date_of_birth' => $data['date_of_birth'],
                    'phone' => $data['phone'] ?? null,

                    'kind' => $data['kind'],

                    'previous_passport_number' =>
                        $data['kind'] === 'renewal'
                            ? ($data['previous_passport_number'] ?? null)
                            : null,

                    'governorate' => $data['governorate'],
                    'city' => $data['city'],
                    'pickup_location' => $data['pickup_location'],

                    'companions_count' => $data['companions_count'],
                    'passport_type' => $data['passport_type'],
                    'priority' => $data['priority'],
                ]);











                // حفظ المرفقات في مساحة تخزين خاصة
                foreach ($request->file('attachments', []) as $file) {

                    $path = $file->store('attachments', 'local');

                    if (!$path) {
                        throw new \RuntimeException(
                            'Unable to save attachment'
                        );
                    }

                    $savedPaths[] = $path;

                    Attachment::create([
                        'transaction_id' => $transaction->id,
                        'file_path' => $path,
                        'file_type' => $file->getMimeType(),
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            });
        } catch (Throwable $e) {

            Storage::disk('local')->delete($savedPaths);

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'attachments' =>
                        'تعذر حفظ الطلب. يرجى المحاولة مرة أخرى.',
                ]);
        }

        // إظهار رسالة نجاح ورقم المعاملة
        return redirect()
            ->route('citizen.transactions.passport')
            ->with(
                'success',
                'تم تقديم طلب جواز السفر بنجاح. رقم المعاملة: ' .
                $transactionCode
            );
    }
}



