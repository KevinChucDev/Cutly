<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->string('service_name', 120);
            $table->decimal('price', 8, 2)->default(0);
            $table->unsignedSmallInteger('duration_minutes')->default(40);
            $table->date('date');
            $table->string('time', 10);
            $table->string('status', 20)->default('pending'); // pending | confirmed | completed | cancelled
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['shop_id', 'date', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};