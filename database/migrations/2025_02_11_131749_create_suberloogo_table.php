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
        Schema::create('suberloogo', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string("ownerName");
            $table->string("jinsiyad");
            $table->string("magalaada");
            $table->string("ownerMotherName");
            $table->string("phone");
            $table->string("ownerimage")->nullable();

            $table->string("Bari");
            $table->string("Waqooyi");
            $table->string("koonfur");
            $table->string("Galbeed");

            $table->string("xaafadda");
            $table->string("Zone");

            $table->enum("Type", ["Guri", "Dhul", ]);
            $table->string('qolalka')->nullable();
            $table->string('suuliyaasha')->nullable();
            $table->string('jikooyinka')->nullable();
            $table->enum("Deyr", ["Yes", "No", ])->nullable();


            $table->string("east")->nullable();
            $table->string("north")->nullable();
            $table->string("west")->nullable();
            $table->string("south")->nullable();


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
            $table->date("DateNotaayoSuberloogo");



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suberloogo');
    }
};
