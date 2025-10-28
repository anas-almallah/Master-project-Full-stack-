@extends('layouts.adminlte')

@section('css')
<style>
    /* Card shadow and sharp edges */
    .card {
        border-radius: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Card header */
    .card-header {
        background-color: #007bff; /* نفس لون bg-primary */
        color: #fff;
        border-radius: 0;
    }

    /* Alert styling */
    .alert-success {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff;
        border-radius: 0;
        padding: 12px;
        margin-bottom: 20px;
    }
    .alert-success .close {
        color: #fff;
        opacity: 0.8;
    }
    .alert-success .close:hover {
        opacity: 1;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">{{ __('Dashboard Admin') }}</h3>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('You are logged in as Admin!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection