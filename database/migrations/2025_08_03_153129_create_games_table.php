<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->decimal('stake_amount', 10, 2);
            $table->integer('max_players')->default(10);
            $table->integer('current_players')->default(0);
            $table->enum('status', ['waiting', 'full', 'spinning', 'completed'])->default('waiting');
            $table->string('game_reference')->unique();
            $table->decimal('total_pool', 15, 2)->default(0.00);
            $table->decimal('house_cut', 15, 2)->default(0.00);
            $table->json('spin_result')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['stake_amount', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games');
    }
};
