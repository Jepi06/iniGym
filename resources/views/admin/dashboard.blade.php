@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<h3 class="fw-bold mb-4">📊 Dashboard Admin</h3>

<div class="row g-4">

    <!-- TOTAL USER -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total User</h6>
                <h3 class="fw-bold">{{ $totalUser }}</h3>
            </div>
        </div>
    </div>

    <!-- MEMBERSHIP AKTIF -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Membership Aktif</h6>
                <h3 class="fw-bold text-success">{{ $membershipAktif }}</h3>
            </div>
        </div>
    </div>

    <!-- MEMBERSHIP EXPIRED -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Membership Expired</h6>
                <h3 class="fw-bold text-danger">{{ $membershipExpired }}</h3>
            </div>
        </div>
    </div>

    <!-- PAKET AKTIF -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Paket Aktif</h6>
                <h3 class="fw-bold">{{ $totalPackage }}</h3>
            </div>
        </div>
    </div>

</div>

<hr class="my-4">

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            👋 Selamat datang, {{ auth()->user()->name }}
        </h5>
        <p class="mb-0 text-muted">
            Gunakan sidebar untuk mengelola data user, membership, dan paket.
        </p>
    </div>
</div>
@endsection
