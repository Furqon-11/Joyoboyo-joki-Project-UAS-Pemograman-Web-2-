<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Home extends BaseController
{
    public function index()
    {
        $serviceModel = new ServiceModel();

        // Harga termurah tiap kategori (hanya layanan aktif)
        $minRows = $serviceModel->select('category, MIN(base_price) AS min_price')
            ->where('is_active', 1)
            ->groupBy('category')
            ->findAll();
        $minPrices = array_column($minRows, 'min_price', 'category');

        $totalServices = $serviceModel->where('is_active', 1)->countAllResults();

        $categories = [
            'rank' => [
                'label' => 'Joki Rank MLBB',
                'icon'  => 'bi-trophy-fill',
                'desc'  => 'Naik rank dari Epic hingga Mythic Glory oleh joki berpengalaman.',
            ],
            'winrate' => [
                'label' => 'Joki Winrate',
                'icon'  => 'bi-graph-up-arrow',
                'desc'  => 'Tingkatkan winrate pada hero pilihan Anda secara konsisten.',
            ],
            'classic' => [
                'label' => 'Joki Classic',
                'icon'  => 'bi-controller',
                'desc'  => 'Joki akun mode Classic hingga rank Mythic dan Mythic Glory.',
            ],
            'jobgen' => [
                'label' => 'Layanan Jobgen',
                'icon'  => 'bi-briefcase-fill',
                'desc'  => 'Pengerjaan jobgen harian maupun mingguan dengan laporan progres.',
            ],
        ];

        return view('home', [
            'pageTitle'     => 'Home',
            'categories'    => $categories,
            'minPrices'     => $minPrices,
            'totalServices' => $totalServices,
        ]);
    }
}
