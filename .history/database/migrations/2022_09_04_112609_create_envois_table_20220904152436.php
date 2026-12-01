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
            $table->string('reference')->nullable();
            $table->foreignId('id_ClientExp')->constrained('clients');
            $table->foreignId('id_ClientDes')->constrained('clients');
            $table->foreignId('courrier_id')->constrained();
            $table->foreignId('id_AgenceExp')->constrained('agences');
            $table->foreignId('id_AgenceDes')->constrained('agences');
            $table->foreignId('localtransit_id')->constrained();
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
