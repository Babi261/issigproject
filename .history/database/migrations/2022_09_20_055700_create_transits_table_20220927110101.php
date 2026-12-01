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
        Schema::create('transits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_agencedep')->constrained('agences');
            $table->foreignId('id_agencedes')->constrained('agences');
            $table->string('lieutransit1')->nullable();
            $table->string('moyendep')->nullable();
            $table->string('moyen1')->nullable();
            $table->string('lieutransit2')->nullable();
            $table->string('moyen2')->nullable();
            $table->string('lieutransit3')->nullable();
            $table->string('moyen3')->nullable();
            $table->string('lieutransit4')->nullable();
            $table->string('moyen4')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transits');
    }
};
