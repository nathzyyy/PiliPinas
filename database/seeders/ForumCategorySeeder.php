<?php

namespace Database\Seeders;

use App\Models\ForumCategory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ForumCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $categories = [
            [
                'name' => 'Presidential Candidates',
                'slug' => 'presidential-candidates',
                'description' => 'Discuss presidential candidates, their platforms, and qualifications',
                'color' => 'blue',
                'order' => 1,
            ],
            [
                'name' => 'Vice Presidential Candidates',
                'slug' => 'vice-presidential-candidates',
                'description' => 'Talk about vice presidential hopefuls and their credentials',
                'color' => 'red',
                'order' => 2,
            ],
            [
                'name' => 'Senate Candidates',
                'slug' => 'senate-candidates',
                'description' => 'Discussion about senatorial candidates and their track records',
                'color' => 'green',
                'order' => 3,
            ],
            [
                'name' => 'Policy Debates',
                'slug' => 'policy-debates',
                'description' => 'Debate policies, platforms, and political issues',
                'color' => 'purple',
                'order' => 4,
            ],
            [
                'name' => 'Election News',
                'slug' => 'election-news',
                'description' => 'Share and discuss latest election news and updates',
                'color' => 'yellow',
                'order' => 5,
            ],
            [
                'name' => 'General Discussion',
                'slug' => 'general-discussion',
                'description' => 'General political discussions and civic engagement',
                'color' => 'gray',
                'order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            ForumCategory::create($category);
        }
    }
}