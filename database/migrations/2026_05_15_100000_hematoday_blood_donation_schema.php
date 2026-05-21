<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('donor')->after('password');
            $table->string('phone', 32)->nullable()->after('role');
            $table->string('blood_type', 8)->nullable()->after('phone');
            $table->string('gender', 16)->nullable()->after('blood_type');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('address')->nullable()->after('birth_date');
            $table->string('id_type', 64)->nullable()->after('address');
            $table->string('id_number', 128)->nullable()->after('id_type');
            $table->json('medical_history')->nullable()->after('id_number');
        });

        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('email')->nullable();
            $table->text('operating_hours')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospital_id')->constrained()->cascadeOnDelete();
            $table->string('blood_type', 8);
            $table->unsignedSmallInteger('units_needed')->default(1);
            $table->unsignedSmallInteger('units_fulfilled')->default(0);
            $table->string('status', 24)->default('pending');
            $table->string('urgency', 16)->default('normal');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hospital_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('blood_request_id')->nullable()->constrained()->nullOnDelete();
            $table->date('donation_date')->nullable();
            $table->unsignedSmallInteger('volume_ml')->default(450);
            $table->string('status', 24)->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('blood_requests');
        Schema::dropIfExists('hospitals');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'blood_type',
                'gender',
                'birth_date',
                'address',
                'id_type',
                'id_number',
                'medical_history',
            ]);
        });
    }
};
