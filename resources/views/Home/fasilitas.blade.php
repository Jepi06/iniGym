@extends('layouts.app')


@section('content')
    <!-- FACILITIES -->
    <!-- FACILITIES -->
    <section id="facilities" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Our Facilities</h2>
                <p class="text-secondary">Fasilitas terbaik untuk menunjang performa latihan Anda</p>
            </div>

            <div class="row g-4">
                <!-- Facility 1: Gym Equipment -->
                <div class="col-md-4" data-aos="zoom-in">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?gym,equipment" class="card-img-top"
                            alt="Gym Equipment">
                        <div class="card-body text-center">
                            <h5 class="card-title">Modern Gym Equipment</h5>
                            <p class="card-text">Peralatan fitness terbaru dan terawat untuk semua level latihan.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 2: Cardio Area -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?treadmill,cardio" class="card-img-top"
                            alt="Cardio Area">
                        <div class="card-body text-center">
                            <h5 class="card-title">Cardio Area</h5>
                            <p class="card-text">Treadmill, sepeda statis, dan mesin cardio modern.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 3: Free Weights -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?dumbbell,weights" class="card-img-top"
                            alt="Free Weight">
                        <div class="card-body text-center">
                            <h5 class="card-title">Free Weight Zone</h5>
                            <p class="card-text">Area angkat beban lengkap untuk strength training.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 4: Studio Class -->
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?yoga,fitness-class" class="card-img-top"
                            alt="Studio Class">
                        <div class="card-body text-center">
                            <h5 class="card-title">Studio Class</h5>
                            <p class="card-text">Yoga, Zumba, HIIT, dan kelas kebugaran lainnya.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 5: Locker & Shower -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?locker,shower" class="card-img-top"
                            alt="Locker & Shower">
                        <div class="card-body text-center">
                            <h5 class="card-title">Shower & Locker</h5>
                            <p class="card-text">Loker dan kamar mandi bersih, nyaman, dan aman.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 6: Protein Bar -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card facility-card h-100">
                        <img src="https://source.unsplash.com/600x400/?protein,bar" class="card-img-top" alt="Protein Bar">
                        <div class="card-body text-center">
                            <h5 class="card-title">Protein Bar</h5>
                            <p class="card-text">Protein shake dan minuman sehat untuk recovery.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
