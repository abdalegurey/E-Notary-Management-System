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
        Schema::create('_hashiis', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string("darafkaKoowaad");
            $table->string("MatalahaDarafkaKowaad");
            $table->string("TitlekaMatalahaDarafkaKowaad")->nullable();
            $table->string("sawirkaTitlekaMatalahaDarafkoowaad")->nullable();

            $table->string("darafkalabaad");
            $table->string("MatalahaDarafkalabaad");
            $table->string("TitlekaMatalahaDarafkalabaad")->nullable();;
            $table->string("sawirkaTitlekaMatalahaDarafkalabaad")->nullable();

            $table->string("NoocaHashiiska");

            $table->enum("numberkaQodobadaHashiiska", ["1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20"]);
            $table->string("QodobkaKowaad");
            $table->string("QodobkaLabaad")->nullable();;
            $table->string("QodobkaSaddexaad")->nullable();
            $table->string("QodobkaAfaraad")->nullable();
            $table->string("QodobkaShanaad")->nullable();;
            $table->string("QodobkaLixaad")->nullable();;
            $table->string("QodobkaTodobaad")->nullable();;
            $table->string("QodobkaSiddeedaad")->nullable();;
            $table->string("QodobkaSagaalaad")->nullable();;
            $table->string("QodobkaTobnaad")->nullable();;
            $table->string("QodobkaKowIyoTobnaad")->nullable();;
            $table->string("QodobkaLaboIyoTobnaad")->nullable();;
            $table->string("QodobkaSaddexIyoTobnaad")->nullable();;
            $table->string("QodobkaAfarIyoTobnaad")->nullable();;
            $table->string("QodobkaShanIyoTobnaad")->nullable();;
            $table->string("QodobkaLixIyoTobnaad")->nullable();;
            $table->string("QodobkaTodobIyoTobnaad")->nullable();;
            $table->string("QodobkaSiddeedIyoTobnaad")->nullable();;
            $table->string("QodobkaSagaaliyoTobnaad")->nullable();;
            $table->string("QodobkaLabaatanaad")->nullable();;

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
            $table->date("DateNotaayoHashiis");
        

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_hashiis');
    }
};
