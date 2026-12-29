<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'order_code',
        'user_id',
        'service_id',
        'game_id',
        'game_server',
        'target_rank',
        'target_detail',
        'quantity',
        'unit_price',
        'total_price',
        'notes',
        'status',
    ];
}
