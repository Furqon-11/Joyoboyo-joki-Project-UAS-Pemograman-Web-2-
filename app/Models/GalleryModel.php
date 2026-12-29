<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table         = 'gallery';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // Tabel gallery hanya punya created_at
    protected $useTimestamps = false;

    protected $allowedFields = [
        'title',
        'description',
        'image',
        'category',
        'uploaded_by',
        'is_active',
    ];
}
