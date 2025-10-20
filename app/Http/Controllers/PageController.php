<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

final class PageController
{
    //
    public function home(): View|Factory
    {
        return view('page.welcome');
    }
}
