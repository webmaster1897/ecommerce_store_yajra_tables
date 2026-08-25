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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            //if not verified stre null
            $table->string('password');
            $table->string('role')->default('user');
            $table->rememberToken();
            //remember token so users can stay logged in across multiple sessions
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            //$table->string('email')->primary();
            //creates a tabl when users reset forgotten passwords
            $table->string('email')->primary();
            //$table->string('token')';
            //stores reset token sent 
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
         //   Stores the visitor's IP address. ipv4 14 character ipv6 45 charcaters
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            //browser and operating system
            //browser and operating system
            $table->longText('payload');
            //stores authentication data and session variables
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        //Schema::dopIfExists('úsers');
        //undoes the last btach of migrations by calling don() method
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

//up apply changes
//down delete users table passowrd token sessiosn stabl
//php artisan migrate:rollback
//removes books table
//database schema move up o down 