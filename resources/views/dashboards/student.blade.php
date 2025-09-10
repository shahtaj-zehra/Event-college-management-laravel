@extends('layouts.app')

@section('title', 'Student Dashboard - EventSphere')

@section('content')
<!-- Dashboard Header -->
<section class="dashboard-header py-4 mt-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 mb-1">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-muted mb-0">Here's what's happening with your events and activities.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="quick-actions">
                    <button class="btn btn-primary me-2" onclick="showQRCode()">
                        <i class="fas fa-qrcode me-1"></i>QR Check-in
                    </button>
                    <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-plus me-1"></i>Browse Events
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="dashboard-content py-5">
    <div class="container">
        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>{{ $stats['registeredEvents'] }}</h3>
                    <p>Registered Events</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-certificate"></i>
                    <h3>{{ $stats['certificates'] }}</h3>
                    <p>Certificates</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-bell"></i>
                    <h3>{{ $stats['unreadNotifications'] }}</h3>
                    <p>New Notifications</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-star"></i>
                    <h3>{{ $stats['feedbackGiven'] }}</h3>
                    <p>Feedback Given</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Upcoming Events -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-alt me-2"></i>Upcoming Events
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(count($upcomingEvents) > 0)
                            @foreach($upcomingEvents as $event)
                            <div class="event-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                                <div class="event-icon bg-{{ $event['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="{{ $event['icon'] }}"></i>
                                </div>
                                <div class="event-details flex-grow-1">
                                    <h6 class="mb-1">{{ $event['title'] }}</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-calendar me-1"></i>{{ $event['date'] }}
                                        <i class="fas fa-clock ms-2 me-1"></i>{{ $event['time'] }}
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $event['venue'] }}
                                    </p>
                                </div>
                                <div class="event-actions">
                                    <a href="{{ route('events.show', $event['id']) }}" class="btn btn-outline-primary btn-sm me-2">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm" onclick="cancelRegistration({{ $event['id'] }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No upcoming events</h6>
                                <p class="text-muted small">Register for events to see them here</p>
                                <a href="{{ route('events.index') }}" class="btn btn-primary btn-sm">Browse Events</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Event History -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Event History
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(count($completedEvents) > 0)
                            @foreach($completedEvents as $event)
                            <div class="event-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                                <div class="event-icon bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="{{ $event['icon'] }}"></i>
                                </div>
                                <div class="event-details flex-grow-1">
                                    <h6 class="mb-1">{{ $event['title'] }}</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-calendar me-1"></i>{{ $event['date'] }}
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $event['venue'] }}
                                    </p>
                                </div>
                                <div class="event-actions">
                                    <button class="btn btn-outline-success btn-sm me-2" onclick="downloadCertificate({{ $event['id'] }})">
                                        <i class="fas fa-certificate"></i>
                                    </button>
                                    <a href="{{ route('events.show', $event['id']) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No event history</h6>
                                <p class="text-muted small">Your completed events will appear here</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Feedback Form -->
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>Submit Feedback
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('feedback.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="event_id" class="form-label">Select Event</label>
                                <select class="form-select" id="event_id" name="event_id" required>
                                    <option value="">Choose an event...</option>
                                    @foreach($completedEvents as $event)
                                        <option value="{{ $event['id'] }}">{{ $event['title'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="star-rating">
                                    <span class="star" data-rating="1">★</span>
                                    <span class="star" data-rating="2">★</span>
                                    <span class="star" data-rating="3">★</span>
                                    <span class="star" data-rating="4">★</span>
                                    <span class="star" data-rating="5">★</span>
                                </div>
                                <input type="hidden" id="rating" name="rating" required>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label">Comments</label>
                                <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Share your experience and suggestions..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Notifications -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bell me-2"></i>Notifications
                            <span class="badge bg-danger ms-2">{{ $stats['unreadNotifications'] }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($notifications as $notification)
                        <div class="notification-item {{ !$notification['read'] ? 'unread' : '' }} mb-3 p-3 rounded">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon bg-{{ $notification['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-{{ $notification['icon'] }}"></i>
                                </div>
                                <div class="notification-content flex-grow-1">
                                    <h6 class="mb-1">{{ $notification['title'] }}</h6>
                                    <p class="text-muted small mb-1">{{ $notification['message'] }}</p>
                                    <small class="text-muted">{{ $notification['date'] }}</small>
                                </div>
                                @if(!$notification['read'])
                                    <div class="notification-dot bg-danger rounded-circle" style="width: 8px; height: 8px;"></div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">View All Notifications</a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-calendar-plus me-2"></i>Browse Events
                            </a>
                            <a href="{{ route('certificate') }}" class="btn btn-outline-success">
                                <i class="fas fa-certificate me-2"></i>View Certificates
                            </a>
                            <a href="{{ route('media') }}" class="btn btn-outline-info">
                                <i class="fas fa-images me-2"></i>View Media Gallery
                            </a>
                            <button class="btn btn-outline-warning" onclick="showQRCode()">
                                <i class="fas fa-qrcode me-2"></i>QR Check-in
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
    function showQRCode() {
        alert('QR code modal would open here');
    }
    
    function cancelRegistration(eventId) {
        if (confirm('Are you sure you want to cancel your registration for this event?')) {
            alert('Registration cancelled successfully!');
        }
    }
    
    function downloadCertificate(eventId) {
        alert('Certificate download started!');
    }
</script>
@endpush
