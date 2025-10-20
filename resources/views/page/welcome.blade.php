@php use Illuminate\Support\Number;use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('main_content')

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header">{{ Str::plural('Company', $companiesCount) }}</div>
                <div class="card-body">
                    <h5 class="card-title"
                        title="{{ Number::forHumans($companiesCount) }}">{{ Number::format($companiesCount) }}</h5>
                    <p class="card-text"></p>
                </div>
            </div>
        </div>
    </div>

@endsection
