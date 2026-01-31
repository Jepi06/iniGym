@extends('layouts.app')

@section('title', 'PowerFit Gym')

@section('content')


    <!-- HERO -->
    <section class="hero text-center">
        <div class="container" data-aos="fade-up">
            <h1 class="display-4 fw-bold">Build Your Perfect Body</h1>
            <p class="lead">Train harder, get stronger, live healthier</p>
            <a href="#pricing" class="btn btn-primary mt-3">Join Now</a>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b" class="img-fluid rounded"
                        alt="Gym">
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <h2 class="section-title">About Us</h2>
                    <p>
                        PowerFit Gym adalah pusat kebugaran modern dengan fasilitas lengkap,
                        pelatih profesional, dan suasana latihan yang nyaman serta eksklusif.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="py-5 bg-dark">
        <div class="container text-center">
            <h2 class="section-title mb-4" data-aos="fade-up">Our Services</h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="zoom-in">
                    <div class="card p-4">
                        <h5>Personal Training</h5>
                        <p>Program latihan sesuai kebutuhan tubuh Anda.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card p-4">
                        <h5>Cardio Zone</h5>
                        <p>Peralatan cardio modern dan lengkap.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card p-4">
                        <h5>Weight Training</h5>
                        <p>Area angkat beban profesional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="pricing" class="py-5">
        <div class="container text-center">
            <h2 class="section-title mb-4" data-aos="fade-up">Membership</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="flip-left">
                    <div class="card pricing p-4">
                        <h4>Basic</h4>
                        <h2>Rp150K</h2>
                        <p>/bulan</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="flip-right">
                    <div class="card pricing p-4">
                        <h4>Premium</h4>
                        <h2>Rp300K</h2>
                        <p>/bulan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-5 bg-dark">
        <div class="container text-center">
            <h2 class="section-title mb-3" data-aos="fade-up">Contact Us</h2>
            <p data-aos="fade-up">📍 Jl. Fitness No.1 | 📞 0812-3456-7890</p>
        </div>
    </section>


@endsection
