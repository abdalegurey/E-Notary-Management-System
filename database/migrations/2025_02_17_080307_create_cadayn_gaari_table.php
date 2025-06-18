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
        Schema::create('cadayn_gaari', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");

            $table->enum("NumberkaMulkiilayaasha", ["1","2","3","4","5"]);
            $table->enum("NumberkaMarkhaatiyaasha", ["1","2","3","4","5"]);

            $table->string("name1");
            $table->string("phone1");


            $table->string("image1")->nullable();

            $table->string("name2")->nullable();;
            $table->string("phone2")->nullable();;
            $table->string("image2")->nullable();
            $table->string("name3")->nullable();
            $table->string("phone3")->nullable();
            $table->string("image3")->nullable();

            $table->string('name4')->nullable();;
            $table->string("phone4")->nullable();;
            $table->string("image4")->nullable();

            $table->string('name5')->nullable();;
            $table->string("phone5")->nullable();;
            $table->string("image5")->nullable();

            $table->string('NoocaGaariga');
            $table->string('Midabkiisa');
            $table->string('Midabkkiisaafsomali');
            $table->string('Taarikadiisa');
            $table->string('Sanadka');
            $table->string('VinNumber');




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
            $table->date("DateNotaayoCadayn");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadayn_gaari');
    }
};
