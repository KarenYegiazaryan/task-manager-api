<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Task;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory(10)->create();

        $categories = Category::factory(5)->create();

        $tags = Tag::factory(10)->create();

        Task::factory(20)->create()->each(function ($task) use ($tags) {
            $task->tags()->attach($tags->random(rand(1,3))->pluck('id'));
        });
    }
}
