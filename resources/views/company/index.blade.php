@extends('layouts.app')

@section('main_content')

    <div class="row">
        <div class="col-md-12">
            <div class="card text-center mb-5">
                <div class="card-header">{{ __('Company List') }}</div>
                <div class="card-body">
                    <table id="companyTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>{{ __('Company') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Repeat Count') }}</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>{{ __('Company') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Repeat Count') }}</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
