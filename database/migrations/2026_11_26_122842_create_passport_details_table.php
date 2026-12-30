<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passport_details', function (Blueprint $table) {

            $table->id();

            $table->foreignId('transaction_id')
                ->unique()
                ->constrained('transactions')
                ->cascadeOnDelete();

            $table->string('applicant_name', 150);

            $table->string('national_id', 20);

            $table->date('date_of_birth');

            $table->string('phone', 30)->nullable();

            $table->string('kind', 20);

            $table->string('previous_passport_number', 50)->nullable();

            $table->string('governorate', 80);

            $table->string('city', 100);

            $table->string('pickup_location', 180);

            $table->unsignedTinyInteger('companions_count')->default(0);

            $table->string('passport_type', 20);

            $table->string('priority', 20);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passport_details');
    }
};



