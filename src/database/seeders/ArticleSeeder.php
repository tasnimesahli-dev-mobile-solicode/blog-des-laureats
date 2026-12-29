<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
            'title' => 'Apprendre laravel',
            'slug' => 'apprendre-laravel',
            'excerpt' => 'Introduction à Laravel ',
            'content' => 'Contenu de l article',
            'author_name' => 'Sara',
            'reading_time' => 3,
            'is_published' => true,
            'published_at' => now(),
        ],
        [
                'title' => 'Mon premier brouillon',
                'slug' => 'mon-premier-brouillon',
                'excerpt' => 'Article en préparation',
                'content' => 'Contenu du brouillon',
                'author_name' => 'Sara',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
       
        ]
        ];
        foreach($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
