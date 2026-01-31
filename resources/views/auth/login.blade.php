@extends('layouts.app')

@section('title', 'Login | PowerFit Gym')

@section('content')

    <section class="login-section d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5" data-aos="zoom-in">
                    <div class="card login-card p-4">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold">Welcome Back 💪</h3>
                            <p class="text-muted">Login to continue your training</p>
                        </div>

                        <form id="loginForm">
                            @csrf

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" id="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" id="password" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-gradient w-100">Login</button>
                        </form>

                        <div class="text-center mt-3">
                            <small>Don't have an account?
                                <a href="#" class="text-danger fw-semibold">Register</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

