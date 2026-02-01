@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- STATUS MEMBERSHIP -->
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">👤 {{ $user->name }}</h5>

                    @if ($membership)
                        <p class="mb-1">
                            Membership berakhir:
                            <strong>{{ \Carbon\Carbon::parse($membership->end_date)->format('d M Y') }}</strong>
                        </p>

                        @if ($sisaHari > 0)
                            <p class="text-success mb-0">
                                Aktif — sisa {{ $sisaHari }} hari
                            </p>
                        @else
                            <p class="text-danger mb-0">
                                Membership sudah habis
                            </p>
                        @endif
                    @else
                        <p class="text-danger mb-0">
                            Kamu belum memiliki membership aktif
                        </p>
                    @endif

                </div>
            </div>

            <!-- PERPANJANGAN -->
            @if ($membership && $hampirHabis)
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">🔁 Perpanjang Membership</h5>

                        <form method="POST" action="/membership/extend">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tipe Member</label>
                                    <select name="type" class="form-select">
                                        <option value="pelajar">Pelajar</option>
                                        <option value="reguler">Reguler</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Durasi</label>
                                    <select name="duration" class="form-select">
                                        <option value="1">1 Bulan</option>
                                        <option value="3">3 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">1 Tahun</option>
                                    </select>
                                </div>
                            </div>

                            <button class="btn btn-dark w-100 mt-4">
                                Lanjutkan Perpanjangan
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
