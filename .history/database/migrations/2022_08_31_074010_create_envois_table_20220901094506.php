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
        Schema::create('envois', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_ClientExp');
            $table->foreign('id_ClientExp')->references('id')->on('client');

            $table->unsignedBigInteger('id_AgenceExp');
            $table->foreign('id_AngenceExp')->references('id')->on('agence');
            
            $table->foreignId('courrier_id')->constrained();

            $table->unsignedBigInteger('id_ClientDest');
            $table->foreign('id_ClientDest')->references('id')->on('client');

            $table->unsignedBigInteger('id_AgenceDest');
            $table->foreign('id_AgenceDest')->references('id')->on('agence');

            $table->string('Statut');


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
        Schema::dropIfExists('envois');
    }
};
