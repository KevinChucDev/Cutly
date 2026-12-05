<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (! Schema::hasColumn('shops', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            }
            if (! Schema::hasColumn('shops', 'barber_name')) {
                $table->string('barber_name', 120)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('shops', 'name')) {
                $table->string('name', 120)->nullable()->after('barber_name');
            }
            if (! Schema::hasColumn('shops', 'location')) {
                $table->string('location', 150)->nullable()->after('name');
            }
            if (! Schema::hasColumn('shops', 'services')) {
                $table->json('services')->nullable()->after('location');
            }
            if (! Schema::hasColumn('shops', 'active')) {
                $table->boolean('active')->default(true)->after('services');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (Schema::hasColumn('shops', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};