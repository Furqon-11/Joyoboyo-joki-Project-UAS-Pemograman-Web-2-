<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;

class Filters extends BaseFilters
{
    /**
     * Alias filter yang dipakai di Routes.php.
     */
    public array $aliases = [
        'csrf'       => CSRF::class,
        'auth'       => \App\Filters\AuthFilter::class,
        'admin'      => \App\Filters\AdminFilter::class,
        'customer'   => \App\Filters\CustomerFilter::class,
        'superadmin' => \App\Filters\SuperAdminFilter::class,
    ];

    /**
     * Filter wajib bawaan CI4 (forcehttps, pagecache, performance, toolbar)
     * dikosongkan karena tidak dipakai di project ini.
     */
    public array $required = [
        'before' => [],
        'after'  => [],
    ];

    /**
     * Filter yang berlaku untuk semua request.
     * CSRF melindungi semua form POST.
     */
    public array $globals = [
        'before' => [
            'csrf',
        ],
        'after' => [],
    ];

    public array $methods = [];
    public array $filters = [];
}
