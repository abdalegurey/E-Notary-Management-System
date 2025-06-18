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
        Schema::create('damaanad_shaqaales', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string("MagacaDamiinka");
            $table->string("PhoneDaminka");
           

            $table->string("sawirkaDamiin")->nullable();
            $table->string("MagacaShaqaalaha");
            $table->string("SawirkaShaqaalaha")->nullable();
            $table->string("MagacaShaqaalahaHooyadiis");


            $table->string('CompanyName');
            $table->string('MagacaMatalahaShirkadda');
            $table->string('sawirkaMatalahaShirkadda')->nullable();
            $table->string('TitlekaMatalahaShirkadda')->nullable();



            $table->string('oneWitnessName');
            $table->string('oneWitnessPhone')->nullable();
            $table->string("oneWitnessImage")->nullable(); // Optional
            $table->string("oneWitnessAddress")->nullable(); // Optional
            $table->string('oneWitnessDocument')->nullable(); // Optional


            $table->string('twoWitnessName')->nullable(); // Optional
            $table->string('twoWitnessPhone')->nullable(); // Optional
            $table->string("twoWitnessImage")->nullable(); // Optional
            $table->string('twoWitnessAddress')->nullable(); // Optional
            $table->string('twoWitnessDocument')->nullable(); // Optional




            $table->string('threeWitnessName')->nullable(); // Optional
            $table->string('threeWitnessPhone')->nullable(); // Optional
            $table->string("threeWitnessImage")->nullable(); // Optional
            $table->string('threeWitnessAddress')->nullable(); // Optional
            $table->string('threeWitnessDocument')->nullable(); // Optional

            $table->string('fourWitnessName')->nullable(); // Optional
            $table->string('fourWitnessPhone')->nullable(); // Optional
            $table->string("fourWitnessImage")->nullable(); // Optional
            $table->string('fourWitnessAddress')->nullable(); // Optional
            $table->string('fourWitnessDocument')->nullable(); // Optional

            $table->string('fiveWitnessName')->nullable(); // Optional
            $table->string('fiveWitnessPhone')->nullable(); // Optional
            $table->string("fiveWitnessImage")->nullable(); // Optional
            $table->string('fiveWitnessAddress')->nullable(); // Optional
            $table->string('fiveWitnessDocument')->nullable(); // Optional

            $table->string('QiimahaNootaayada');  
            $table->date("DateNotaayoDamaanad");


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damaanad_shaqaales');
    }
};
