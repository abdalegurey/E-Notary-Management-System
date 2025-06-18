<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'BuyerName' => $this->faker->name,
            'AddressBuyer' => $this->faker->address,
            'DocumentBuyer' => $this->faker->randomNumber(8, true),
            'ImageBuyer' => $this->faker->imageUrl(640, 480, 'people', true),
            'PhoneBuyer' => $this->faker->phoneNumber,
            'SellerName' => $this->faker->name,
            'AddressSeller' => $this->faker->address,
            'DocumentSeller' => $this->faker->randomNumber(8, true),
            'ImageSeller' => $this->faker->imageUrl(640, 480, 'people', true),
            'PhoneSeller' => $this->faker->phoneNumber,
            'NoocaGaariga' => $this->faker->word,
            'Midabkiisa' => $this->faker->colorName,
            'SerialNo' => $this->faker->regexify('[A-Z0-9]{10}'),
            'price' => $this->faker->numberBetween(1000, 100000),
            'QiimahaNootaayada' => $this->faker->numberBetween(100, 1000),
            'DateNotaayoCar' => $this->faker->date,
            'FirstWitnessName' => $this->faker->name,
            'FirstWitnessPhone' => $this->faker->phoneNumber,
            'firtsWitnessImage' => $this->faker->imageUrl(640, 480, 'people', true),
            'SecondWitnessName' => $this->faker->name,
            'SecondWitnessPhone' => $this->faker->phoneNumber,
            'secondWitnessImage' => $this->faker->imageUrl(640, 480, 'people', true),
            'ThirdWitnessName' => $this->faker->name,
            'ThirdWitnessPhone' => $this->faker->phoneNumber,
            'thirdWitnessImage' => $this->faker->imageUrl(640, 480, 'people', true),
        ];
    }
}
