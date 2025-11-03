<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable()->unique(); // Nullable and unique
            $table->string('verification_code')->nullable(); // For email/mobile verification
            $table->string('phone_number', 10)->unique()->nullable(); // Unique mobile number (supports international format)
            $table->string('date_of_birth')->nullable(); // Store date of birth
            $table->string('password')->nullable(); // User password
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->string('profile_image')->nullable()->default('default_profile.jpg');
            $table->timestamp('email_verified_at')->nullable(); // For email verification
            $table->timestamp('mobile_verified_at')->nullable(); // For mobile verification
            $table->timestamp('last_login')->useCurrent();
            $table->rememberToken(); // "Remember me" functionality
            $table->timestamps();
            $table->softDeletes(); // Soft deletes enabled
        });

        // Create password reset tokens table
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Create sessions table for Sanctum authentication (stores session info)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // Foreign key to users table
            $table->string('ip_address', 45)->nullable(); // Store IP address (supports IPv6)
            $table->text('user_agent')->nullable(); // Store user agent (browser info)
            $table->longText('payload'); // Payload for storing additional session info
            $table->integer('last_activity')->index(); // Last activity timestamp (for session expiry)
        });

        // Additional tables like roles, products, orders, etc., can be added here.
    }

    public function down(): void
    {
        // Drop all the related tables
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
