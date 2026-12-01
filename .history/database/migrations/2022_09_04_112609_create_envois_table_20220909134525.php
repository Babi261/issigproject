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
            $table->string('reference');
            $table->foreignId('id_ClientExp')->constrained('clients');
            $table->foreignId('id_ClientDes')->constrained('clients');
            $table->foreignId('courrier_id')->constrained();
            $table->unsignedBigInteger('id_AgenceExp')->nullable();
            $table->foreignId('id_AgenceExp')->constrained('agences');
            $table->unsignedBigInteger('id_AgenceDes')->nullable();
            $table->foreignId('id_AgenceDes')->constrained('agences')->nullable();
            $table->boolean('status')->default(0);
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
