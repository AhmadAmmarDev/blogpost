<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call RoleSeeder
        $this->call(RoleSeeder::class);

        // Create a test user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);
        $admin->assignRole('Admin');

        // Create posts for the test user
        for ($i = 1; $i <= 10; $i++) {
            Post::create([
                'title' => "Blog Post #$i",
                'slug' => "blog-post-$i-" . time(),
                'content' => "This is the content for blog post #$i. It contains some sample text for demonstration purposes.",
                'author_id' => $admin->id,
            ]);
        }

        // Create a regular user
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_USER,
        ]);
        $user->assignRole('Subscriber');
    }
}
