<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // Tabel payments hanya punya created_at
    protected $useTimestamps = false;

    protected $allowedFields = [
        'order_id',
        'method',
        'amount',
        'payment_status',
        'paid_at',
        'note',
    ];
}
