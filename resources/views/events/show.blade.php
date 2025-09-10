@extends('layouts.app')

@section('title', $event['title'] . ' - EventSphere')

@section('content')
<!-- Event Header -->
<section class="event-header py-5 mt-5" id="eventHeader">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event['title'] }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Event Details -->
<section class="event-details py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Event Image/Video -->
                <div class="event-media mb-4">
                    <div class="event-image-placeholder bg-{{ $event['color'] }} text-white p-5 text-center rounded">
                        <i class="{{ $event['icon'] }} fa-5x mb-3"></i>
                        <h4>{{ $event['title'] }}</h4>
                        <p class="mb-0">Click to view gallery</p>
                    </div>
                </div>

                <!-- Event Information -->
                <div class="event-info">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h1 class="display-5 fw-bold mb-3">{{ $event['title'] }}</h1>
                            <div class="event-meta mb-3">
                                <span class="badge bg-{{ $event['color'] }} fs-6 me-2">{{ $event['category'] }}</span>
                                <span class="badge bg-success fs-6 me-2">{{ ucfirst($event['status']) }}</span>
                                <span class="badge bg-info fs-6">Public</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="event-actions">
                                <button class="btn btn-outline-primary me-2" onclick="shareEvent()">
                                    <i class="fas fa-share-alt me-1"></i>Share
                                </button>
                                <button class="btn btn-outline-secondary" onclick="bookmarkEvent()">
                                    <i class="fas fa-bookmark me-1"></i>Bookmark
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Event Description -->
                    <div class="event-description mb-5">
                        <h3 class="mb-3">About This Event</h3>
                        <p class="lead">{{ $event['description'] }}</p>
                    </div>

                    <!-- Event Schedule -->
                    <div class="event-schedule mb-5">
                        <h3 class="mb-4">Event Schedule</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="schedule-item p-3 bg-light rounded mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-alt text-primary me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Event Date</h6>
                                            <p class="mb-0 text-muted">{{ $event['date'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="schedule-item p-3 bg-light rounded mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-primary me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Event Time</h6>
                                            <p class="mb-0 text-muted">{{ $event['time'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="schedule-item p-3 bg-light rounded mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-map-marker-alt text-primary me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Venue</h6>
                                            <p class="mb-0 text-muted">{{ $event['venue'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="schedule-item p-3 bg-light rounded mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user text-primary me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Organizer</h6>
                                            <p class="mb-0 text-muted">{{ $event['organizer'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Registration Card -->
                <div class="card registration-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-ticket-alt me-2"></i>Event Registration
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="registration-info mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Available Slots:</span>
                                <strong>{{ $event['maxParticipants'] - $event['currentParticipants'] }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Registered:</span>
                                <strong>{{ $event['currentParticipants'] }}</strong>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar" role="progressbar" style="width: {{ ($event['currentParticipants'] / $event['maxParticipants']) * 100 }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Price:</span>
                                <strong class="text-success">Free</strong>
                            </div>
                        </div>
                        
                        <div class="registration-actions">
                            @auth
                                <button class="btn btn-primary btn-lg w-100 mb-3" onclick="registerForEvent()">
                                    <i class="fas fa-user-plus me-2"></i>Register Now
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="fas fa-user-plus me-2"></i>Login to Register
                                </a>
                            @endauth
                            <button class="btn btn-outline-secondary w-100" onclick="addToCalendar()">
                                <i class="fas fa-calendar-plus me-2"></i>Add to Calendar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function shareEvent() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $event["title"] }}',
                text: '{{ $event["description"] }}',
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Event link copied to clipboard!');
            });
        }
    }
    
    function bookmarkEvent() {
        alert('Event bookmarked successfully!');
    }
    
    function registerForEvent() {
        alert('Registration successful!');
    }
    
    function addToCalendar() {
        alert('Event added to your calendar!');
    }
</script>
@endpush
