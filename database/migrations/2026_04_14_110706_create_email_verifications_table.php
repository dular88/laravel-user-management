<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailVerificationsTable extends Migration
{
    public function up()
    {
        Schema::create('email_verifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // hashed token
            $table->string('token', 64)->unique();

            // expiry + lifecycle
            $table->timestamp('expires_at');
            $table->boolean('used')->default(false);

            // security
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            // indexes
            $table->index(['user_id']);
            $table->index(['token']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('email_verifications');
    }
}