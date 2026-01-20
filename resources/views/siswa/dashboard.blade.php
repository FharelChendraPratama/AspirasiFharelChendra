@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Dashboard Siswa</h1>
    </div>

    <div class="row">

        {{-- TOTAL ASPIRASI --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Aspirasi Dikirim</h4>
                    </div>
                    <div class="card-body">
                        7
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS MENUNGGU --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Menunggu</h4>
                    </div>
                    <div class="card-body">
                        3
                    </div>
                </div>
            </div>
        </div>

        {{-- SELESAI --}}
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-check"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Selesai</h4>
                    </div>
                    <div class="card-body">
                        4
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
