<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('processing_sent_at')->nullable()->after('confirmation_sent_at');
            $table->timestamp('shipped_sent_at')->nullable()->after('processing_sent_at');
            $table->string('tracking_number', 100)->nullable()->after('shipped_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['processing_sent_at', 'shipped_sent_at', 'tracking_number']);
        });
    }
};
