@extends('layouts.app')

@section('main_content')

    <div class="row">

        <div class="col-md-3">
            <ul class="list-group" id="duplicateRecordsErrors"></ul>
        </div>

        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-header">{{ __('Import Companies') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('Use CSV to import company data') }}</h5>

                    <form class="mb-5" id="csvImportForm" action="{{ route('api.company.store') }}" method="POST" enctype="multipart/form-data">
                        <div class="my-4">
                            <label for="csvFile" class="form-label">{{ __('Select CSV File') }}</label>
                            <input class="form-control" name="csvFile" type="file" id="csvFile">
                        </div>

                        <button id="csvImportFormBtn" type="submit" class="btn btn-primary">{{ __('Import Data') }}</button>
                    </form>

                </div>
                <div class="card-footer">
                    <p class="text-success" id="successMessage"></p>
                    <button class="btn btn-secondary btn-sm" onclick="downloadCSVSample()">{{ __('Sample CSV') }}</button>
                </div>
            </div>

        </div>

        <div class="col-md-3">
            <ul class="list-group" id="invalidRecordsErrors"></ul>
        </div>
    </div>

@endsection

@section('footerScript')
    <script>
        // Sample csv data download
        function downloadCSVSample() {
            let csvData = [["Acme LLC", "email@example.com", 1234560]];

            let csv = "company_name,email,phone_number\n";
            csvData.forEach(function (row) {
                csv += row.join(",");
                csv += "\n";
            });

            let anchor = document.createElement("a");
            anchor.href = "data:text/csv;charset=utf-8," + encodeURI(csv);
            anchor.target = "_blank";

            anchor.download = "csvcms.csv";
            anchor.click();
        }
    </script>
@endsection
