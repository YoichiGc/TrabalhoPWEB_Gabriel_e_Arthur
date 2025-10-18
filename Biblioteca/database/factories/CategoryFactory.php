<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{

    public function definition(): array
    {
        return [
            'name' => $this->faker->word(), // Gera uma palavra aleatória para o nome
            'description' => $this->faker->sentence() // Gera uma frase aleatória para a descrição
        ];
    }
}