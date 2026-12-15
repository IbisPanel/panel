<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Base;

use IbisPanel\Http\Controllers\Controller;
use Illuminate\View\View;

class IndexController extends Controller
{
    /**
     * Returns listing of user's servers.
     */
    public function index(): View
    {
        return view('templates/base.core');
    }
}
