<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    public static function allDummy()
    {
        return [
            [
                'id' => 1,
                'title' => 'Company Profile Website',
                'slug' => 'company-profile-website',
                'short_description' => 'Website profesional untuk meningkatkan citra dan kredibilitas perusahaan.',
                'description' => 'Project ini bertujuan untuk membangun website company profile yang modern, responsif, dan mudah dikelola.',
                'thumbnail' => 'assets/website.jpeg',
                'images' => [
                    'assets/portofolio/a.webp',
                    'assets/portofolio/a-2.webp',
                    'assets/portofolio/a-3.webp',
                ],
                'tech_stack' => ['HTML','Tailwind CSS','JavaScript'],
                'features' => ['Responsive Design','SEO Friendly','Fast Loading','Contact Form'],
                'client' => 'PT Contoh Sejahtera',
                'year' => 2024,
                'category' => 'Company Website',
                'url' => null,
            ],
        ];
    }

    public static function findBySlug($slug)
    {
        return collect(self::allDummy())->firstWhere('slug', $slug);
    }
}