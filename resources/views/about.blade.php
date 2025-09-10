@extends('layouts.app')

@section('title', 'About Us - EventSphere')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">About EventSphere</h1>
                <p class="lead">Connecting communities through meaningful events and experiences</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-5">
    <div class="container">
        <!-- Mission & Vision -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-bullseye fa-3x text-primary mb-3"></i>
                            <h3 class="fw-bold">Our Mission</h3>
                        </div>
                        <p class="text-muted text-center">
                            To create a vibrant platform that brings together students, professionals, and communities through engaging events, fostering learning, networking, and personal growth opportunities.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-eye fa-3x text-success mb-3"></i>
                            <h3 class="fw-bold">Our Vision</h3>
                        </div>
                        <p class="text-muted text-center">
                            To become the leading event management platform that empowers individuals and organizations to create, discover, and participate in transformative experiences that shape the future.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Story -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold mb-3">Our Story</h2>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <p class="lead text-muted mb-4">
                                    EventSphere was born from a simple idea: to make event discovery and participation seamless, engaging, and accessible to everyone. Founded in 2024, we recognized the need for a comprehensive platform that could bridge the gap between event organizers and participants.
                                </p>
                                <p class="text-muted">
                                    What started as a small initiative to help students find relevant workshops and conferences has evolved into a full-featured event management ecosystem. Today, EventSphere serves thousands of users across multiple institutions, facilitating everything from academic conferences to cultural festivals, sports tournaments to professional development workshops.
                                </p>
                                <p class="text-muted">
                                    Our platform combines cutting-edge technology with user-centric design to create an experience that's both powerful and intuitive. We believe that every event has the potential to inspire, educate, and connect people in meaningful ways.
                                </p>
                            </div>
                            <div class="col-lg-4 text-center">
                                <div class="stats-highlight">
                                    <div class="stat-item mb-4">
                                        <h2 class="display-4 fw-bold text-primary">1000+</h2>
                                        <p class="text-muted">Events Hosted</p>
                                    </div>
                                    <div class="stat-item mb-4">
                                        <h2 class="display-4 fw-bold text-success">5000+</h2>
                                        <p class="text-muted">Active Users</p>
                                    </div>
                                    <div class="stat-item">
                                        <h2 class="display-4 fw-bold text-info">50+</h2>
                                        <p class="text-muted">Partner Organizations</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Values -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Our Core Values</h2>
                    <p class="text-muted">The principles that guide everything we do</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Community First</h5>
                    <p class="text-muted">We prioritize the needs and experiences of our community members, ensuring every feature serves a real purpose.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon mb-3">
                        <i class="fas fa-lightbulb fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Innovation</h5>
                    <p class="text-muted">We continuously evolve our platform with cutting-edge technology and creative solutions to enhance user experience.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Trust & Security</h5>
                    <p class="text-muted">We maintain the highest standards of data protection and user privacy, building trust through transparency.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card text-center p-4">
                    <div class="value-icon mb-3">
                        <i class="fas fa-heart fa-3x text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Passion</h5>
                    <p class="text-muted">We're passionate about creating meaningful connections and experiences that make a positive impact on people's lives.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Meet Our Team</h2>
                    <p class="text-muted">The passionate individuals behind EventSphere</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center">
                    <div class="team-avatar mb-3">
                        <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">Dr. Sarah Johnson</h5>
                    <p class="text-primary mb-2">Founder & CEO</p>
                    <p class="text-muted small">Visionary leader with 10+ years in educational technology and event management.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center">
                    <div class="team-avatar mb-3">
                        <div class="avatar-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">Michael Chen</h5>
                    <p class="text-success mb-2">CTO</p>
                    <p class="text-muted small">Full-stack developer and technology architect passionate about scalable solutions.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center">
                    <div class="team-avatar mb-3">
                        <div class="avatar-circle bg-info text-white d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">Emily Rodriguez</h5>
                    <p class="text-info mb-2">Head of Design</p>
                    <p class="text-muted small">Creative designer focused on user experience and visual storytelling.</p>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white border-0">
                    <div class="card-body p-5 text-center">
                        <h3 class="fw-bold mb-3">Ready to Get Started?</h3>
                        <p class="lead mb-4">Join our community and start discovering amazing events today!</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-calendar-alt me-2"></i>Browse Events
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-envelope me-2"></i>Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .value-card {
        background: #f8f9fa;
        border-radius: 15px;
        transition: transform 0.3s ease;
    }
    
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
    }
    
    .team-card {
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
    }
    
    .stats-highlight {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        padding: 2rem;
    }
</style>
@endpush
