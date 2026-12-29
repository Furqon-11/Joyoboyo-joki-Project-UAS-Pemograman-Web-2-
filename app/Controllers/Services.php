<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index()
    {
        $categories = serviceCategories();

        $rows = (new ServiceModel())
            ->where('is_active', 1)
            ->orderBy("FIELD(category, 'rank', 'winrate', 'classic', 'jobgen')", 'ASC', false)
            ->orderBy('base_price', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        // Kelompokkan layanan berdasarkan kategori
        $grouped = array_fill_keys(array_keys($categories), []);
        foreach ($rows as $row) {
            $grouped[$row['category']][] = $row;
        }

        return view('services', [
            'pageTitle'  => 'Layanan & Harga',
            'categories' => $categories,
            'grouped'    => $grouped,
        ]);
    }
}
