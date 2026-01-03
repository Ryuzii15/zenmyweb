<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\News;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Categories
        $categories = [
            'Technology',
            'Politics',
            'Sports',
            'Entertainment',
            'Health'
        ];

        $catIds = [];
        foreach ($categories as $cat) {
            $c = Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
            $catIds[] = $c->id;
        }

        // Dummy News
        for ($i = 1; $i <= 10; $i++) {
            News::create([
                'user_id' => $admin->id,
                'category_id' => $catIds[array_rand($catIds)],
                'title' => 'Sample News Headline ' . $i,
                'slug' => 'sample-news-headline-' . $i,
                'content' => '<p>This is a sample news article content. It serves to demonstrate the layout and typography of the news detail page. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p><p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>',
                'status' => 'publish',
                // No image for now, will use placeholder in view
            ]);
        }
    }
}
