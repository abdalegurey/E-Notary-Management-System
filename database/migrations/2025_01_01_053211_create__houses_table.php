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
        Schema::create('_houses', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string('BuyerName');
            $table->string('AddressBuyer');
            $table->string('DocumentBuyer');
            $table->string('ImageBuyer')->nullable(); // Optional
            $table->string('PhoneBuyer');
            $table->string('SellerName');
            $table->string('AddressSeller');
            $table->string('DocumentSeller');
            $table->string('ImageSeller')->nullable(); // Optional
            $table->string('PhoneSeller');


            $table->string('AdressGuriga');
            $table->string('laanta')->nullable(); // Optional
            $table->string("Description")->nullable();
            $table->string("Degmada")->nullable();
            $table->decimal('width', 8, 2); // 10 lambar guud, 2 ka dambeeya dhibcaha desimaalka
            $table->decimal('length', 8, 2);
            $table->decimal('Area', 8, 2)->nullable();
            $table->string('QiimahaGuriga'); 
            $table->string("LacagtiiAfsomali");
            
            $table->string('qolalka');
            $table->string('suuliyaasha');
            $table->string('jikooyinka');
            $table->enum("Deyr", ["Yes", "No", ]);
            $table->string("Superlogo")->nullable();


            $table->string("east")->nullable();
            $table->string("north")->nullable();
            $table->string("west")->nullable();
            $table->string("south")->nullable();


            $table->string('QiimahaNootaayada');  
            $table->date("DateNotaayoHouses");


            $table->string('oneWitnessName');
            $table->string('oneWitnessPhone');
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

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_houses');
    }
};
