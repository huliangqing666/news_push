<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wecom_messages', function (Blueprint $table) {
            $table->string('batch_key', 64)->nullable()->index()->after('id');
            $table->unsignedSmallInteger('batch_seq')->nullable()->after('batch_key');
            $table->unsignedSmallInteger('batch_total')->nullable()->after('batch_seq');
            $table->unsignedInteger('repeat_interval_seconds')->nullable()->after('batch_total');
        });
    }

    public function down(): void
    {
        Schema::table('wecom_messages', function (Blueprint $table) {
            $table->dropColumn([
                'batch_key',
                'batch_seq',
                'batch_total',
                'repeat_interval_seconds',
            ]);
        });
    }
};

