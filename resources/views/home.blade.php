@extends('layouts.master')

@section('content')

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 text-center" data-aos="fade-right">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Profile" style="width: 250px;" class="img-fluid mb-4">
            </div>
            
            <div class="col-md-7" data-aos="fade-left">
                <h3 class="text-primary fw-bold">Hello, I'm</h3>
                <h1 class="display-3 fw-bold">Sabuj Kumar Das</h1>
                <p class="lead text-muted">Web Developer | Laravel Enthusiast</p>
                
                <div class="d-flex gap-3 mt-4">
                    <a href="#contact" class="btn btn-primary px-4 py-2"><i class="fas fa-paper-plane me-2"></i> Hire Me</a>
                    <a href="#projects" class="btn btn-outline-dark px-4 py-2"><i class="fas fa-laptop-code me-2"></i> Projects</a>
                </div>

                <div class="mt-4 fs-4">
                    <a href="#" class="text-dark me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-dark me-3"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-dark"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="education" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" data-aos="fade-up">My Education</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mb-3 border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-graduation-cap fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">B.Sc in CSE</h5>
                            <p class="mb-0 text-muted">Daffodil International University (Running)</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-3 border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle p-3 me-3">
                            <i class="fas fa-school fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">HSC (Science)</h5>
                            <p class="mb-0 text-muted">Nazipur Government College</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-3 border-0 shadow-sm" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning text-white rounded-circle p-3 me-3">
                            <i class="fas fa-book-reader fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">SSC (Science)</h5>
                            <p class="mb-0 text-muted">Patnitala High School | 2019-2021</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="experience" class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" data-aos="zoom-in">Experience</h2>
        <div class="row">
            <div class="col-md-6 mb-4" data-aos="flip-left">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-code fa-3x text-primary mb-3"></i>
                        <h4 class="fw-bold">Web Developer</h4>
                        <p class="text-muted">Freelance</p>
                        <p>Building dynamic websites with Laravel, fixing bugs, and designing databases.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="flip-right">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-laptop fa-3x text-success mb-3"></i>
                        <h4 class="fw-bold">Frontend Design</h4>
                        <p class="text-muted">Personal Projects</p>
                        <p>Creating responsive UI with HTML5, CSS3, Bootstrap 5, and JavaScript.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection