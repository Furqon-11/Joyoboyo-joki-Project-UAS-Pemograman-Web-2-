<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Controller dasar. Helper di bawah ini dimuat untuk semua controller dan view.
 */
abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'fgs'];
}
