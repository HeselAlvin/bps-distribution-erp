@extends('layouts.tabler')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Operasional')
@section('page-subtitle', 'Ringkasan aktivitas gudang, piutang pelanggan, dan utang pabrik.')

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Omset Hari Ini</div>
                <div class="h1 mb-0 mt-2">Rp 0</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Piutang Pelanggan Aktif</div>
                <div class="h1 mb-0 mt-2 text-warning">Rp 0</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Utang Pabrik Aktif</div>
                <div class="h1 mb-0 mt-2 text-danger">Rp 0</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Komisi Cair Bulan Ini</div>
                <div class="h1 mb-0 mt-2 text-success">Rp 0</div>
            </div>
        </div>
    </div>
</div>
@endsection