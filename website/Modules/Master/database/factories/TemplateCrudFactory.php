<?php
namespace Modules\Master\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TemplateCrudFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Master\Models\TemplateCrud::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'uuid'       => $this->faker->uuid(),
            'title'      => $this->faker->sentence(80),
            'created_by' => 'system',
            'updated_by' => 'system',
        ];
    }
}
