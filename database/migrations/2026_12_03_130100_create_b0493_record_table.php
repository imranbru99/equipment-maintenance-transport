<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0493_record', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code');
            $table->string('fault_title');
            $table->unsignedInteger('downtime_hr')->default(0);
            $table->unsignedInteger('odometer_km')->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0493_record');
    }
};
