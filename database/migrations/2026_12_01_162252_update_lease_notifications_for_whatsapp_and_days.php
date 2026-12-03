<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lease_notifications', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('whatsapp', 30)->nullable()->after('email');

            $table->boolean('notify_20_days')->default(true)->after('notify_30_days');
            $table->boolean('notify_10_days')->default(true)->after('notify_20_days');

            $table->timestamp('sent_20_days_at')->nullable()->after('sent_30_days_at');
            $table->timestamp('sent_10_days_at')->nullable()->after('sent_20_days_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lease_notifications', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp',
                'notify_20_days',
                'notify_10_days',
                'sent_20_days_at',
                'sent_10_days_at',
            ]);
            $table->string('email')->nullable(false)->change();
        });
    }
};
