@extends('layouts.main')
@section('content')
    <div class="row justify-content-center align-items-center vh-100 m-0">
        <div class="col-11 col-md-8 col-lg-6 col-xxl-4">
            <div class="card border-0 shadow-lg my-4" style="border-radius: 20px;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-dark">@yield('auth_title')</h2>
                        <p class="text-muted">@yield('auth_subtitle')</p>
                    </div>
                    @yield('auth_form')
                </div>
            </div>
        </div>
    </div>
@endsection
