<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefreshTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('refresh_tokens', function (Blueprint $table) {
        $table->id();

        // 🔥 Polymorphic relation (Admin/User)
        $table->morphs('tokenable'); // tokenable_id + tokenable_type

        // Token (hashed)
        $table->string('token', 64)->unique();

        // Security
        $table->string('ip_address')->nullable();
        $table->text('user_agent')->nullable();

        // Lifecycle
        $table->timestamp('expires_at');
        $table->boolean('revoked')->default(false);

        $table->timestamps();

        // Indexes
        $table->index(['token']);
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('refresh_tokens');
    }
}
