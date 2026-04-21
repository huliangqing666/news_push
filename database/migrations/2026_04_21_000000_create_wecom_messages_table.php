<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wecom_messages', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->string('queue')->default('wecom')->index();
            $table->string('status')->default('queued')->index();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->longText('last_response')->nullable();
            $table->longText('last_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wecom_messages');
    }
};

