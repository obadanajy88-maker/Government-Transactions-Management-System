<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitTransactionRequest;
use App\Models\Attachment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class TransactionController extends Controller
{
    public function create(): View
    {
        return view('transactions.create');
    }

    public function store(SubmitTransactionRequest $request): RedirectResponse
    {
        $savedPaths = [];

        try {
            $transaction = DB::transaction(function () use ($request, &$savedPaths) {
                $transaction = Transaction::create([
                    'transaction_code' => 'TR-'.Str::upper(Str::uuid()),
                    'user_id' => $request->user()->id,
                    'service_id' => $request->input('service_id'),
                    'status' => 'pending',
                    'notes' => $request->input('notes'),
                ]);

                foreach ($request->file('attachments', []) as $file) {
                    $storedPath = $file->store('attachments', 'local');
                    if ($storedPath === false) {
                        throw new RuntimeException('Unable to save attachment');
                    }

                    $savedPaths[] = $storedPath;

                    Attachment::create([
                        'transaction_id' => $transaction->id,
                        'file_path' => $storedPath,
                        'file_type' => $file->getMimeType(),
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }

                return $transaction;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($savedPaths);
            report($exception);

            return back()->withInput()->withErrors([
                'attachments' => 'تعذر حفظ المعاملة. يرجى المحاولة مرة أخرى.',
            ]);
        }

        return redirect()->route('citizen.transactions.create')
            ->with('success', 'تم تقديم المعاملة بنجاح. رقم المعاملة: '.$transaction->transaction_code);
    }
}
