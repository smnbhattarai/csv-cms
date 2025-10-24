<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Jobs\CompanyImportJob;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

final class CompanyController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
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
        $searchValue = $search_arr['value'] ?? '';

        $totalRecords = Company::query()->count(['id']);

        $searchQueryResult = Company::query();

        // Fourth column is repeat count column
        // Lets filter data if there is search on this column
        $columns = $request->get('columns');
        if (isset($columns[3]['search']['value'])) {
            $appliedDuplicateFilter = $columns[3]['search']['value'];
            if ($appliedDuplicateFilter === 'only_duplicate') {
                $searchQueryResult->where('repeat_count', '>', 0);
            }
            if ($appliedDuplicateFilter === 'only_unique') {
                $searchQueryResult->where('repeat_count', '=', 0);
            }
        }

        if (! empty($searchValue)) {
            $searchQueryResult->where(function ($query) use ($searchValue): void {
                $query = $query->where('company_name', 'like', "%$searchValue%");
                $query = $query->orWhere('email', 'like', "%$searchValue%");
                $query->orWhere('phone_number', 'like', "%$searchValue%");
            });
        }

        $totalRecordsWithFilter = $searchQueryResult->count(['id']);

        if ($row_per_page !== -1) {
            $searchQueryResult->limit($row_per_page);
            $searchQueryResult->offset($start);
        }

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
            'columnFilters' => [
                [
                    'column' => 3,
                    'filters' => [
                        ['label' => 'All', 'value' => 'all'],
                        ['label' => 'Only Duplicate', 'value' => 'only_duplicate'],
                        ['label' => 'Only Unique', 'value' => 'only_unique'],
                    ],
                ],
            ],
        ];

        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws UnavailableStream
     * @throws Exception
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'csvFile' => ['required', 'file', 'mimes:csv'],
        ]);

        $file = $request->file('csvFile');
        $filename = Str::random(16).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('csv'), $filename);

        $reader = Reader::from(public_path("csv/$filename"), 'r');
        $reader->setHeaderOffset(0);
        $records = $reader->getRecords();

        $invalidRecords = [];
        $duplicateRecords = [];
        $duplicateRecordIds = [];
        $recordsToCreate = [];
        $newRecords = 0;

        foreach ($records as $offset => $record) {

            // Validate record
            $validator = Validator::make($record, [
                'company_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'phone_number' => ['required', 'max:255'],
            ]);

            if ($validator->fails()) {
                $invalidRecords[] = [
                    'row' => $offset + 1,
                    'data' => $record,
                    'errors' => $validator->errors(),
                ];
            } else {
                // Check duplicates
                $data = $validator->validated();
                $company = Company::query()
                    ->where('company_name', Str::trim($data['company_name']))
                    ->where('email', Str::trim($data['email']))
                    ->where('phone_number', Str::trim($data['phone_number']))
                    ->first(['id']);
                if ($company) {
                    $duplicateRecords[] = [
                        'row' => $offset + 1,
                        'data' => $record,
                        'errors' => ['Another record with same Company Name, Email and Phone already exists'],
                    ];

                    $duplicateRecordIds[] = $company->id;
                } else {
                    // Insert record
                    $recordsToCreate[] = [
                        'company_name' => Str::trim($data['company_name']),
                        'email' => Str::trim($data['email']),
                        'phone_number' => Str::trim($data['phone_number']),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $newRecords++;
                }

            }

        }

        File::delete(public_path("csv/$filename"));

        // Queue job to process update and creation process
        dispatch(new CompanyImportJob($duplicateRecordIds, $recordsToCreate));

        return response()->json([
            'invalidRecords' => $invalidRecords,
            'duplicateRecords' => $duplicateRecords,
            'newRecords' => $newRecords,
        ]);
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
