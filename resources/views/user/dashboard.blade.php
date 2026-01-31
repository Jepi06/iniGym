@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- STATUS MEMBERSHIP -->
                <div class="card border-0 shadow-lg mb-4" data-aos="fade-up">
                    <div class="card-body p-4" id="membershipCard">
                        <div class="text-center text-muted">
                            Memuat status membership...
                        </div>
                    </div>
                </div>

                <!-- PERPANJANGAN -->
                <div class="card border-0 shadow d-none" id="extendCard" data-aos="fade-up" data-aos-delay="150">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">🔁 Perpanjang Membership</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tipe Member</label>
                                <select class="form-select">
                                    <option>Pelajar</option>
                                    <option>Reguler</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Durasi</label>
                                <select class="form-select">
                                    <option>1 Bulan</option>
                                    <option>3 Bulan</option>
                                    <option>6 Bulan</option>
                                    <option>1 Tahun</option>
                                </select>
                            </div>
                        </div>

                        <button class="btn btn-dark w-100 mt-4">
                            Lanjutkan Perpanjangan
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush