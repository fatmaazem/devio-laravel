<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'site_name'        => "divo",
            'facebook'         => "https://facebook.com",
            'youtube'          => "https://youtube.com",
            'linkedin'         => "https://linkedin.com",
            'instgrame'        => "https://instgrame.com",
            'about_us_content' => $this->faker->paragraphs(5, true),
        ];
    }
}
