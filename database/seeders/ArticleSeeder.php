<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'judul' => 'Latest AI Technology in Education',
            'isi' => 'Artificial Intelligence (AI) has transformed the way we learn and teach. This article discusses how AI technology can improve the quality of education. From adaptive learning systems to educational chatbots, AI opens new opportunities for personalized learning.',
            'tanggal' => '2024-11-10',
            'id_user' => 1,
            'id_kategori' => 1,
            'foto' => 'blog-post-3.webp',
            'status' => 'publish'
        ]);

        Article::create([
            'judul' => 'Cybersecurity Tips for Students',
            'isi' => 'Cybersecurity is becoming increasingly important in the digital era. This article provides practical guidance for protecting personal data and devices from cyber threats. From strong passwords to VPN usage, learn how to maintain your digital security.',
            'tanggal' => '2024-11-09',
            'id_user' => 1,
            'id_kategori' => 2,
            'foto' => 'blog-post-portrait-1.webp',
            'status' => 'publish'
        ]);

        Article::create([
            'judul' => 'Career in Technology: Opportunities and Challenges',
            'isi' => 'The technology industry continues to grow rapidly, opening various exciting career opportunities. From software developers to data scientists, this article discusses various career paths in technology along with the skills needed to succeed in the digital era.',
            'tanggal' => '2024-11-08',
            'id_user' => 1,
            'id_kategori' => 3,
            'foto' => 'blog-post-9.webp',
            'status' => 'publish'
        ]);

        Article::create([
            'judul' => 'Cloud Computing: The Future of IT Infrastructure',
            'isi' => 'Cloud computing has revolutionized the way companies manage IT infrastructure. This article explains the basic concepts of cloud computing, the benefits of migrating to the cloud, and various cloud services available such as AWS, Google Cloud, and Microsoft Azure.',
            'tanggal' => '2024-11-07',
            'id_user' => 1,
            'id_kategori' => 4,
            'foto' => 'blog-post-7.webp',
            'status' => 'publish'
        ]);

        Article::create([
            'judul' => 'Learning Programming: Programming Languages for Beginners',
            'isi' => 'Starting a programming journey can feel overwhelming. This article provides a complete guide for beginners who want to learn programming, from choosing the first programming language to recommended learning resources.',
            'tanggal' => '2024-11-06',
            'id_user' => 1,
            'id_kategori' => 1,
            'foto' => 'blog-post-6.webp',
            'status' => 'publish'
        ]);
    }
}