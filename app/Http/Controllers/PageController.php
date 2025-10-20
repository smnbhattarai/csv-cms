<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

final class PageController
{
    //
    public function home(): View|Factory
    {
        $companiesCount = Company::query()->count();

        return view('page.welcome', ['companiesCount' => $companiesCount]);
    }

    public function company(): Factory|View
    {
        return view('company.index');
    }

    public function importCompany(): Factory|View
    {
        return view('company.create');
    }
}
