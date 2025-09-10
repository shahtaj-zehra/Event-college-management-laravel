@extends('layouts.app')

@section('title', 'EventSphere - Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Welcome to EventSphere</h1>
                <p class="lead mb-4">Discover, participate, and celebrate amazing events in your community. From workshops to conferences, we bring you closer to meaningful experiences.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-calendar me-2"></i>Browse Events
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Join Now
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="hero-image text-center">
                    <i class="fas fa-calendar-check display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Announcements Banner -->
<section class="announcements py-3 bg-warning">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-1">
                <i class="fas fa-bullhorn text-dark fs-4"></i>
            </div>
            <div class="col-md-11">
                <div class="announcement-text">
                    <strong>🎉 New Feature Alert!</strong> 
                    <span class="ms-2">Certificate generation is now available for all completed events. Check your dashboard to download your certificates!</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Events Section -->
<section class="events-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">Upcoming Events</h2>
            </div>
        </div>
        <div class="row g-4">
            @foreach($upcomingEvents as $event)
            <div class="col-lg-4 col-md-6">
                <div class="card event-card h-100 shadow-sm">
                    <div class="card-img-top bg-{{ $event['color'] }} text-white p-4 text-center">
                        <i class="{{ $event['icon'] }} fs-1"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $event['title'] }}</h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-calendar me-2"></i>{{ $event['date'] }}<br>
                            <i class="fas fa-clock me-2"></i>{{ $event['time'] }}<br>
                            <i class="fas fa-map-marker-alt me-2"></i>{{ $event['venue'] }}
                        </p>
                        <p class="card-text">{{ $event['description'] }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-{{ $event['color'] }}">{{ $event['category'] }}</span>
                            <a href="{{ route('events.show', $event['id']) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Ongoing Events -->
        <div class="row mt-5">
            <div class="col-12">
                <h2 class="text-center mb-5">Ongoing Events</h2>
            </div>
        </div>
        <div class="row g-4">
            @foreach($ongoingEvents as $event)
            <div class="col-lg-6">
                <div class="card event-card h-100 shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-play-circle me-2"></i>Currently Running
                        </h5>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $event['title'] }}</h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-calendar me-2"></i>{{ $event['date'] }}<br>
                            <i class="fas fa-clock me-2"></i>{{ $event['time'] }}<br>
                            <i class="fas fa-map-marker-alt me-2"></i>{{ $event['venue'] }}
                        </p>
                        <p class="card-text">{{ $event['description'] }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-warning text-dark">{{ $event['category'] }}</span>
                            <a href="{{ route('events.show', $event['id']) }}" class="btn btn-warning btn-sm">Join Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- View All Events Button -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-alt me-2"></i>View All Events
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
