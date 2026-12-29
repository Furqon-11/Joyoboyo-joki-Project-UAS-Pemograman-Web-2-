<?php

namespace App\Controllers;

use App\Models\GalleryModel;

class Gallery extends BaseController
{
    public function index()
    {
        $categories = galleryCategories();
        $filterCat  = (string) $this->request->getGet('category');

        if (! array_key_exists($filterCat, $categories)) {
            $filterCat = '';
        }

        // Hanya gambar yang aktif yang ditampilkan
        $model = (new GalleryModel())->where('is_active', 1);
        if ($filterCat !== '') {
            $model->where('category', $filterCat);
        }
        $items = $model->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        // Item tanpa file tetap tampil sebagai placeholder
        foreach ($items as $i => $item) {
            $items[$i]['url'] = galleryImageUrl((string) $item['image']);
        }

        return view('gallery', [
            'pageTitle'  => 'Gallery',
            'categories' => $categories,
            'filterCat'  => $filterCat,
            'items'      => $items,
        ]);
    }
}
