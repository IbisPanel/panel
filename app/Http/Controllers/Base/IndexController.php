<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Base;

use Illuminate\View\View;
use IbisPanel\Http\Controllers\Controller;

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
