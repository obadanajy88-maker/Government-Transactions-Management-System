<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('vehicle_transfer_details')) {
            return;
        }

        if (DB::table('vehicle_transfer_details')->exists()) {
            throw new RuntimeException('Cannot drop vehicle_transfer_details while it contains records.');
        }

        Schema::drop('vehicle_transfer_details');
    }

    public function down(): void
    {
        if (Schema::hasTable('vehicle_transfer_details')) {
            return;
        }

        $creationMigration = require __DIR__.'/2026_12_03_000000_create_vehicle_transfer_details_table.php';
        $creationMigration->up();
    }
};
