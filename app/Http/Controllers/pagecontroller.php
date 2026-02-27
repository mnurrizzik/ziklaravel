<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portofolio;

class PageController extends Controller
{
    // Halaman utama
    public function index()
    {
        // Data hero section
        $hero = [
            'title' => 'Selamat datang di website kami',
            'subtitle' => 'Website perusahaan yang menyediakan berbagai layanan',
        ];

        // Data about section
        $about = [
            'intro' => [
                'Kami adalah perusahaan digital yang bergerak di bidang pengembangan website dan aplikasi berbasis web dengan fokus pada kualitas, performa, dan tampilan modern.',
                'Dengan pengalaman dalam membangun berbagai jenis website, mulai dari company profile, landing page, hingga web application, kami berkomitmen untuk memberikan solusi digital yang efektif dan efisien.',
                'Kami percaya bahwa desain yang rapi, user experience yang baik, dan teknologi yang tepat dapat membantu bisnis berkembang lebih cepat di era digital.',
            ],
            'visi' => [
                'Menjadi partner digital terpercaya bagi bisnis dan individu dalam membangun kehadiran online yang kuat.',
                'Kami terus mengikuti perkembangan teknologi untuk memastikan setiap solusi yang kami berikan selalu relevan, aman, dan mudah digunakan.',
            ],
            'values' => [
                '✔ Desain modern & responsif',
                '✔ Kode bersih dan terstruktur',
                '✔ Fokus pada user experience',
                '✔ Mudah dikembangkan di masa depan',
            ],
        ];

        // Data services & portfolios
        $services = Service::allDummy();
        $portofolios = Portofolio::allDummy(); // pastikan variabel sesuai Blade

        // Kirim ke view
        return view('index', compact('hero', 'about', 'services', 'portofolios'));
    }

    // Halaman detail project
    public function project_show($slug)
    {
        $project = collect(Portofolio::allDummy())->firstWhere('slug', $slug);
        abort_if(!$project, 404);

        return view('project_show', compact('project'));
    }

    // Halaman login
    public function login()
    {
        return view('login');
    }

    // Halaman data (opsional)
    public function data()
    {
        return view('data');
    }
}