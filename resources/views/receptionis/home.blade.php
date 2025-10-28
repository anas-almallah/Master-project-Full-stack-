@extends('layouts.app')

@section('content')
<style>
    body {
        background-image: url("{{ asset('images/tipekamar/bg2.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        font-family: 'Source Sans Pro', sans-serif;
        color: #fff;
    }

    .container {
        margin-top: 30px;
    }

    .card {
        background: rgba(0, 0, 0, 0.65);
        border-radius: 15px;
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        margin-bottom: 2rem;
    }

    .card-header {
        background: rgba(0, 123, 255, 0.15);
        border: none;
        border-radius: 15px 15px 0 0;
        font-size: 1.3rem;
        font-weight: 600;
        text-align: center;
        color: #fff;
        padding: 0.8rem 1rem;
    }

    .card-body {
        padding: 1.5rem;
        color: #fff;
        text-align: center;
        font-size: 1.1rem;
    }

    .alert {
        border-radius: 10px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Receptionist Dashboard</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    You are logged in as <strong>Receptionist</strong>!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
