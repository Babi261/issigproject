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
        Schema::create('acheminements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trajet_id')->constrained();
            $table->foreignId('transit_id')->constrained();
            $table->foreignId('parcour_id')->constrained();
            $table->string('type_courrier');
            $table->dateTime('date_de_depot');
            $table->dateTime('date_arrive')->nullable();
            $table->
            $table->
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
        Schema::dropIfExists('acheminements');
    }
};
