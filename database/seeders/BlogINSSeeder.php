<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogINSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 10 usuarios
        $users = User::factory(10)->create();

        // Crear 50 posts distribuidos entre los usuarios
        $posts = Post::factory(50)
            ->recycle($users)
            ->create();

        // Crear 200 comentarios distribuidos entre los posts
        Comment::factory(200)
            ->recycle($posts, $users)
            ->create();
    }
}
