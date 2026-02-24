<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // Customer::factory(50)->create();
        // Order::factory(50)->create();
        //  \App\Models\Post::factory(3)
        // ->has(\App\Models\PostTranslation::factory()->count(2))
        // ->create();
        
        // đao tạo 3 bài viết, mỗi bài viết có 2 bản dịch (en và vi)
        \App\Models\Post::factory(3)->create()->each(function ($post) {
        foreach (['en', 'vi'] as $locale)
            {
                $post->translations()->create([
                    'title' => fake()->sentence(),
                    'content' => fake()->paragraph(),
                    'locale' => $locale,
                ]);
            }
        });
    }
}



