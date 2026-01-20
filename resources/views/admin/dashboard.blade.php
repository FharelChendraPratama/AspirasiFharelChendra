@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Dashboard Admin</h1>
    </div>

    <div class="row">
        {{-- TOTAL USERS --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Akun</h4>
                    </div>
                    <div class="card-body">
                        {{ $totalUsers }}
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL SISWA --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-success bg-success">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Data Siswa</h4>
                    </div>
                    <div class="card-body">
                        {{ $totalSiswa }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ROLE AKTIF --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-danger bg-danger">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Role Login</h4>
                    </div>
                    <div class="card-body text-uppercase">
                        {{ $currentRole }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
