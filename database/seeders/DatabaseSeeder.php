<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeamMember;
use App\Models\Game;
use App\Models\News;
use App\Models\Story;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);

        // Create Team Members
        $kimurin = TeamMember::create([
            'name' => 'Kimurin',
            'username' => 'Mulki',
            'role' => 'Sound Designer',
            'description' => 'Mulki menciptakan atmosfer lewat suara. Menggabung musik, efek suara, dan sound ambience yang memperkuat emosi serta inersi gameplay. Fokus pada detail audio untuk memastikan setiap aksi, dunia, dan momen terasa hidup dan berkesan.',
            'email' => 'kimurin@zerobrain.studio',
            'portfolio_url' => '#',
        ]);

        $coby = TeamMember::create([
            'name' => 'Coby Novaenan',
            'username' => 'Nova',
            'role' => 'Art Director',
            'description' => 'Nova bertanggung jawab atas arah visual dan identitas artistik studio. Dari konsep dunia, desain karakter, hingga konsistensi gaya visual adalah bahasa pertama yang berbicara ke pemain. Percaya bahwa visual adalah bahasa pertama yang berbicara ke pemain.',
            'email' => 'coby@zerobrain.studio',
            'portfolio_url' => '#',
        ]);

        $xeonsm = TeamMember::create([
            'name' => 'Xeonsm',
            'username' => 'Archel',
            'role' => 'Game Developer & Programmer',
            'description' => 'Marcel adalah otak teknis di balik sistem dan gameplay. Mengembangkan mekanik game, mengoptimalkan performa, serta menjembatani ide kreatif menjadi pengalaman bermain yang solid. Terbiasa bekerja fleksibel dalam lingkungan indie dan menyatukan visi tim ke dalam kode.',
            'email' => 'xeonsm@zerobrain.studio',
            'portfolio_url' => '#',
        ]);

        $fajar = TeamMember::create([
            'name' => 'Fynn_Kousei',
            'username' => 'Fajar',
            'role' => 'Marketing & Community Manager',
            'description' => 'Fajar adalah penggerak utama di balik wajah publik studio. Mengelola strategi marketing, membangun komunitas, dan menjaga komunikasi dua arah antara developer dan pemain. Berpengalaman menghadirkan brand indie lewat pendekatan yang dekat, aktif, dan relevan dengan komunitas game.',
            'email' => 'fajar@zerobrain.studio',
            'portfolio_url' => '#',
        ]);

        // Create Games
        Game::create([
            'title' => 'Project Alpha',
            'slug' => 'project-alpha',
            'description' => 'An immersive indie game experience that pushes the boundaries of creativity and storytelling.',
            'status' => 'development',
            'platform' => 'PC, Web',
            'features' => json_encode([
                'Stunning visuals and art direction',
                'Innovative gameplay mechanics',
                'Epic soundtrack and sound design',
                'Engaging story',
            ]),
        ]);

        Game::create([
            'title' => 'Neon Dreams',
            'slug' => 'neon-dreams',
            'description' => 'A cyberpunk adventure in a neon-lit world filled with mystery and danger.',
            'status' => 'development',
            'platform' => 'PC, Mobile',
            'features' => json_encode([
                'Cyberpunk aesthetic',
                'Fast-paced gameplay',
                'Multiple endings',
                'Atmospheric soundtrack',
            ]),
        ]);

        Game::create([
            'title' => 'Pixel Quest',
            'slug' => 'pixel-quest',
            'description' => 'A retro-inspired adventure game with modern twists and challenging puzzles.',
            'status' => 'coming_soon',
            'platform' => 'Web',
            'features' => json_encode([
                'Retro pixel art',
                'Challenging puzzles',
                'Exploration-focused',
            ]),
        ]);

        // Create News
        News::create([
            'title' => 'Zero Brain Studio Officially Launches',
            'slug' => 'zero-brain-studio-officially-launches',
            'content' => 'We are thrilled to announce the official launch of Zero Brain Studio! This marks the beginning of an exciting journey where we bring innovative indie games to life. Our talented team is committed to creating unique and memorable gaming experiences.',
            'author_id' => $fajar->id,
            'published' => true,
            'published_at' => now(),
        ]);

        News::create([
            'title' => 'Behind The Scenes: Game Audio Design',
            'slug' => 'behind-the-scenes-game-audio-design',
            'content' => 'In this exclusive behind-the-scenes look, our Sound Designer shares how audio shapes the gaming experience. From ambient soundscapes to impactful effects, every sound is carefully crafted to enhance immersion.',
            'author_id' => $kimurin->id,
            'published' => true,
            'published_at' => now()->subDays(1),
        ]);

        // Create Stories
        Story::create([
            'title' => 'How We Built Our Art Style',
            'slug' => 'how-we-built-our-art-style',
            'category' => 'Behind the Scenes',
            'content' => 'The visual identity of Zero Brain Studio games is distinctive and memorable. Our Art Director, Nova, shares the creative process behind developing our unique aesthetic that resonates with players across the world.',
            'author_id' => $coby->id,
            'published' => true,
            'published_at' => now()->subDays(2),
        ]);

        Story::create([
            'title' => 'The Journey of Game Development',
            'slug' => 'the-journey-of-game-development',
            'category' => 'Milestone',
            'content' => 'From concept to completion, game development is a rewarding journey. Our team at Zero Brain Studio shares lessons learned, challenges overcome, and the passion that drives us to create amazing games.',
            'author_id' => $xeonsm->id,
            'published' => true,
            'published_at' => now()->subDays(3),
        ]);
    }
}
