<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Company;
use Illuminate\Http\Request;

final class CompanyController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $row_per_page = $request->integer('length') ?? 10;
        $start = $request->integer('start') ?? 10;
        $draw = $request->integer('draw') ?? 1;

        $columnIndex_arr = $request->get('order') ?? [];
        $columnName_arr = $request->get('columns') ?? [];
        $order_arr = $request->get('order') ?? [];
        $search_arr = $request->get('search') ?? [];

        $columnIndex = $columnIndex_arr[0]['column'] ?? 0;
        $columnName = $columnName_arr[$columnIndex]['data'] ?? 0;
        $columnSortOrder = $order_arr[0]['dir'] ?? 'asc';
        $searchValue = ($search_arr['value']);

        $totalRecords = Company::query()->count(['id']);

        $searchQueryResult = Company::query();
        if (! empty($searchValue)) {
            $searchQueryResult = $searchQueryResult->where('company_name', 'like', "%$searchValue%");
            $searchQueryResult = $searchQueryResult->orWhere('email', 'like', "%$searchValue%");
            $searchQueryResult = $searchQueryResult->orWhere('phone_number', 'like', "%$searchValue%");
            $searchQueryResult = $searchQueryResult->orWhere('repeat_count', 'like', "%$searchValue%");
        }
        $totalRecordsWithFilter = $searchQueryResult->count(['id']);

        $searchQueryResult->limit($row_per_page);
        $searchQueryResult->offset($start);

        if ($columnName && $columnSortOrder) {
            $searchQueryResult->orderBy($columnName, $columnSortOrder);
        }

        $searchQueryResult = $searchQueryResult->get();

        $data = [];
        foreach ($searchQueryResult as $company) {
            $data[] = [
                'company_name' => $company->company_name,
                'email' => $company->email,
                'phone_number' => $company->phone_number,
                'repeat_count' => $company->repeat_count,

            ];
        }

        $response = [
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecordsWithFilter,
            'data' => $data,
        ];

        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(): void
    {
        //
    }
}
