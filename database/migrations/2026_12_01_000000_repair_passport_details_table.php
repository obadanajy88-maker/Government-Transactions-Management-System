<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'transaction_id', 'applicant_name', 'national_id', 'date_of_birth',
            'phone', 'kind', 'previous_passport_number', 'governorate', 'city',
            'pickup_location', 'companions_count', 'passport_type', 'priority',
        ];

        $missing = array_diff($columns, Schema::getColumnListing('passport_details'));

        if ($missing === []) {
            return;
        }

        // Existing placeholder rows have no applicant data or matching transaction.
        $hasLegacyRows = DB::table('passport_details')->exists();

        Schema::table('passport_details', function (Blueprint $table) use ($missing, $hasLegacyRows): void {
            foreach ($missing as $column) {
                match ($column) {
                    'transaction_id' => $table->foreignId($column)->nullable($hasLegacyRows)
                        ->unique()->constrained('transactions')->cascadeOnDelete(),
                    'applicant_name' => $table->string($column, 150)->nullable($hasLegacyRows),
                    'national_id', 'kind', 'passport_type', 'priority' => $table->string($column, 20)->nullable($hasLegacyRows),
                    'date_of_birth' => $table->date($column)->nullable($hasLegacyRows),
                    'phone' => $table->string($column, 30)->nullable(),
                    'previous_passport_number' => $table->string($column, 50)->nullable(),
                    'governorate' => $table->string($column, 80)->nullable($hasLegacyRows),
                    'city' => $table->string($column, 100)->nullable($hasLegacyRows),
                    'pickup_location' => $table->string($column, 180)->nullable($hasLegacyRows),
                    'companions_count' => $table->unsignedTinyInteger($column)->default(0),
                };
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('Rolling back this repair could remove stored passport details.');
    }
};
