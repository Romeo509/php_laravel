<?php

// This is an example of what Laravel seeders would look like
// In a real Laravel app, this would be in database/seeders/

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Main database seeder
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Call individual seeders
        $this->call([
            UsersTableSeeder::class,
            PostsTableSeeder::class,
            TagsTableSeeder::class,
            PostTagTableSeeder::class,
        ]);
    }
}

// Users table seeder
class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create regular users using factory
        \App\Models\User::factory(50)->create();

        // Create specific users
        \App\Models\User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]);
    }
}

// Posts table seeder
class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create posts using factory
        \App\Models\Post::factory(100)->create();

        // Create specific posts
        \App\Models\Post::factory()->create([
            'title' => 'Welcome to our Blog',
            'content' => 'This is the first post on our new blog platform.',
            'user_id' => 1,
            'published_at' => now(),
        ]);

        \App\Models\Post::factory()->create([
            'title' => 'How to Use Laravel',
            'content' => 'Laravel is a powerful PHP framework that makes web development easy...',
            'user_id' => 2,
            'published_at' => now(),
        ]);
    }
}

// Tags table seeder
class TagsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tags = [
            'Laravel',
            'PHP',
            'JavaScript',
            'Vue.js',
            'React',
            'Database',
            'Security',
            'API',
            'Testing',
            'Deployment',
        ];

        foreach ($tags as $tag) {
            DB::table('tags')->insert([
                'name' => $tag,
                'slug' => Str::slug($tag),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create additional tags using factory
        \App\Models\Tag::factory(10)->create();
    }
}

// Post-Tag pivot table seeder
class PostTagTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all posts and tags
        $posts = \App\Models\Post::all();
        $tags = \App\Models\Tag::all();

        // Attach random tags to each post
        foreach ($posts as $post) {
            // Attach 1-5 random tags to each post
            $randomTags = $tags->random(rand(1, 5))->pluck('id')->toArray();
            $post->tags()->attach($randomTags);
        }
    }
}

// Roles table seeder
class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrator'],
            ['name' => 'editor', 'description' => 'Content Editor'],
            ['name' => 'author', 'description' => 'Content Author'],
            ['name' => 'subscriber', 'description' => 'Subscriber'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                [
                    'description' => $role['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}