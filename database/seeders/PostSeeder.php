<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'digital-marketing-online-training-admissions-open',
                'category' => 'admission',
                'title' => 'Admissions Open: Online Digital Marketing Training',
                'excerpt' => 'A 40-day online programme with live classes, recorded video lectures, assignments and a certificate on completion.',
                'body' => "Asian Himalaya I.T. Village is now enrolling for its online Digital Marketing training.\n\n- 40 days of training\n- 40+ hours of live classes\n- 40+ hours of video lectures\n- Practice tests, assignments and weekly doubt-clearing sessions\n- Certificate on completion\n\nContact our training team to reserve your seat.",
                'is_featured' => true,
                'days_ago' => 3,
            ],
            [
                'slug' => 'artificial-intelligence-online-training-admissions-open',
                'category' => 'admission',
                'title' => 'Admissions Open: Artificial Intelligence (AI) Training',
                'excerpt' => 'Learn practical AI skills online over 40 days with live sessions, video lectures and hands-on assignments.',
                'body' => "Our online Artificial Intelligence (AI) training is open for registration.\n\n- 40 days of training\n- 40+ hours of live classes\n- 40+ hours of video lectures\n- Q&A support and weekly doubt-clearing sessions\n- Certificate on completion\n\nContact our training team to register.",
                'is_featured' => false,
                'days_ago' => 5,
            ],
            [
                'slug' => 'lumbini-province-road-and-bridge-documentary',
                'category' => 'project',
                'title' => 'Documentary on Lumbini Province Road and Bridge Projects',
                'excerpt' => 'AH-Digi documented construction-stage and completed provincial roads and bridges for the Transport Infrastructure Directorate, Butwal.',
                'body' => "Asian Himalaya Digi prepared a documentary on construction-stage and completed road and bridge projects, including provincial roads, motorable bridges and trail bridges inside Lumbini Province.\n\nThe work was carried out for the Transport Infrastructure Directorate (TID), Butwal.",
                'is_featured' => false,
                'days_ago' => 12,
            ],
            [
                'slug' => 'local-government-training-portfolio',
                'category' => 'training',
                'title' => '12 Capacity Development and Technical Trainings for Local Governments',
                'excerpt' => 'Our local government portfolio covers 5 capacity development and 7 technical training programmes.',
                'body' => "AHITV offers 12 training programmes designed for local governments.\n\nCapacity development trainings:\n- Capacity Development Training for Women\n- Capacity Development Training for Elected Representatives\n- Legal Mediation Training for LG Staff and Representatives\n- Public Procurement Training\n- Public Finance Management Training\n\nTechnical trainings:\n- Road Design\n- Motorable Bridge Design\n- Trail Bridge Design\n- Total Station Surveying\n- DGPS & RTK Surveying\n- Quality Control (QC) & Supervision\n- Non-Destructive Testing (NDT) Survey & Quality Control",
                'is_featured' => false,
                'days_ago' => 20,
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(['slug' => $post['slug']], [
                'category' => $post['category'],
                'title' => ['en' => $post['title']],
                'excerpt' => ['en' => $post['excerpt']],
                'body' => ['en' => $post['body']],
                'is_featured' => $post['is_featured'],
                'status' => PublishStatus::Published,
                'published_at' => now()->subDays($post['days_ago']),
            ]);
        }
    }
}
