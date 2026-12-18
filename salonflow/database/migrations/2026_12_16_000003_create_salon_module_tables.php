<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('salons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('timezone')->default('Asia/Shanghai');
            $table->string('currency', 3)->default('USD');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('owner')->after('password');
        });

        Schema::create('salon_user', function (Blueprint $table) {
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('receptionist');
            $table->primary(['salon_id', 'user_id']);
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();
            $table->json('preferences')->nullable();
            $table->timestamp('consent_at')->nullable();
            $table->timestamps();
            $table->unique(['salon_id', 'email']);
        });

        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->string('name');
            $table->unsignedInteger('duration_minutes');
            $table->unsignedInteger('price_cents');
            $table->string('required_station_type');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('label');
            $table->string('zone')->nullable();
            $table->unsignedInteger('capacity')->default(1);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('staff_service', function (Blueprint $table) {
            $table->foreignId('staff_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->primary(['staff_profile_id', 'service_id']);
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('staff_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->string('service_name_snapshot');
            $table->string('service_category_snapshot');
            $table->unsignedInteger('duration_minutes_snapshot');
            $table->unsignedInteger('price_cents_snapshot');
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->string('status')->default('booked');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['salon_id', 'start_at']);
            $table->index(['staff_profile_id', 'start_at', 'end_at']);
            $table->index(['station_id', 'start_at', 'end_at']);
        });

        Schema::create('appointment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event');
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_events');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('staff_service');
        Schema::dropIfExists('stations');
        Schema::dropIfExists('services');
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('salon_user');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
        Schema::dropIfExists('salons');
    }
};
