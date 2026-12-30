<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_transfer_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained()->cascadeOnDelete();

            foreach (['seller', 'buyer'] as $party) {
                $table->string($party.'_full_name', 150);
                $table->string($party.'_father_name', 100);
                $table->string($party.'_national_id', 20);
                $table->string($party.'_phone', 32);
                $table->string($party.'_governorate', 80);
                $table->string($party.'_address', 255)->nullable();
            }

            $table->string('plate_number', 80);
            $table->string('registration_governorate', 80);
            $table->string('vehicle_brand', 100);
            $table->string('vehicle_model', 100);
            $table->unsignedSmallInteger('manufacture_year');
            $table->string('vehicle_color', 50);
            $table->string('chassis_number', 80);
            $table->string('engine_number', 80)->nullable();
            $table->string('registration_number', 80);
            $table->string('vehicle_category', 32);

            $table->string('transfer_method', 24);
            $table->string('transport_directorate', 150);
            $table->date('sale_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('agent_full_name', 150)->nullable();
            $table->string('power_of_attorney_number', 80)->nullable();
            $table->date('power_of_attorney_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_transfer_details');
    }
};
