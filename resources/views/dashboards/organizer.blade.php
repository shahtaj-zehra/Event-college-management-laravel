@extends('layouts.app')

@section('title', 'Organizer Dashboard - EventSphere')

@section('content')
<!-- Dashboard Header -->
<section class="dashboard-header py-4 mt-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 mb-1">Organizer Dashboard</h1>
                <p class="text-muted mb-0">Manage your events and track participant engagement.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                    <i class="fas fa-plus me-2"></i>Create New Event
                </button>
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
                    <i class="fas fa-calendar-alt"></i>
                    <h3>{{ $stats['totalEvents'] }}</h3>
                    <p>Total Events</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-users"></i>
                    <h3>{{ $stats['totalParticipants'] }}</h3>
                    <p>Total Participants</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-clock"></i>
                    <h3>{{ $stats['upcomingEvents'] }}</h3>
                    <p>Upcoming Events</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-star"></i>
                    <h3>{{ $stats['averageRating'] }}</h3>
                    <p>Average Rating</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Event Management -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check me-2"></i>Event Management
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Participants</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($events as $event)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="event-icon bg-{{ $event['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="{{ $event['icon'] }}"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $event['title'] }}</h6>
                                                    <small class="text-muted">{{ $event['venue'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <div>{{ $event['date'] }}</div>
                                                <small class="text-muted">{{ $event['time'] }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="progress" style="width: 60px;">
                                                <div class="progress-bar" role="progressbar" style="width: {{ ($event['currentParticipants'] / $event['maxParticipants']) * 100 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $event['currentParticipants'] }}/{{ $event['maxParticipants'] }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $event['status'] == 'upcoming' ? 'primary' : ($event['status'] == 'ongoing' ? 'warning' : 'success') }}">
                                                {{ ucfirst($event['status']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="editEvent({{ $event['id'] }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-warning" onclick="rescheduleEvent({{ $event['id'] }})">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" onclick="cancelEvent({{ $event['id'] }})">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Registration Management -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-check me-2"></i>Registration Management
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Participant</th>
                                        <th>Event</th>
                                        <th>Registration Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registrations as $registration)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="participant-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    {{ substr($registration['name'], 0, 1) }}
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $registration['name'] }}</h6>
                                                    <small class="text-muted">{{ $registration['email'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $registration['event'] }}</td>
                                        <td>{{ $registration['registrationDate'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $registration['status'] == 'approved' ? 'success' : ($registration['status'] == 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($registration['status']) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($registration['status'] == 'pending')
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-success" onclick="approveRegistration({{ $registration['id'] }})">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="rejectRegistration({{ $registration['id'] }})">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            @else
                                                <button class="btn btn-outline-info btn-sm" onclick="viewParticipant({{ $registration['id'] }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                                <i class="fas fa-plus me-2"></i>Create Event
                            </button>
                            <button class="btn btn-outline-success" onclick="markAttendance()">
                                <i class="fas fa-qrcode me-2"></i>Mark Attendance
                            </button>
                            <button class="btn btn-outline-info" onclick="uploadMedia()">
                                <i class="fas fa-upload me-2"></i>Upload Media
                            </button>
                            <button class="btn btn-outline-warning" onclick="postAnnouncement()">
                                <i class="fas fa-bullhorn me-2"></i>Post Announcement
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Feedback -->
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>Recent Feedback
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($recentFeedback as $feedback)
                        <div class="feedback-item mb-3 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">{{ $feedback['event'] }}</h6>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star {{ $i <= $feedback['rating'] ? 'active' : '' }}">★</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-muted small mb-2">{{ $feedback['comment'] }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $feedback['participant'] }}</small>
                                <small class="text-muted">{{ $feedback['date'] }}</small>
                            </div>
                        </div>
                        @endforeach
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">View All Feedback</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Create Event Modal -->
<div class="modal fade" id="createEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createEventForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="eventTitle" class="form-label">Event Title *</label>
                            <input type="text" class="form-control" id="eventTitle" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="eventCategory" class="form-label">Category *</label>
                            <select class="form-select" id="eventCategory" required>
                                <option value="">Select Category</option>
                                <option value="Technology">Technology</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Cultural">Cultural</option>
                                <option value="Research">Research</option>
                                <option value="Sports">Sports</option>
                                <option value="Academic">Academic</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="eventDate" class="form-label">Event Date *</label>
                            <input type="date" class="form-control" id="eventDate" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="eventTime" class="form-label">Event Time *</label>
                            <input type="time" class="form-control" id="eventTime" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="eventVenue" class="form-label">Venue *</label>
                        <input type="text" class="form-control" id="eventVenue" required>
                    </div>
                    <div class="mb-3">
                        <label for="eventDescription" class="form-label">Description *</label>
                        <textarea class="form-control" id="eventDescription" rows="4" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="maxParticipants" class="form-label">Max Participants *</label>
                            <input type="number" class="form-control" id="maxParticipants" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="eventPrice" class="form-label">Price</label>
                            <input type="number" class="form-control" id="eventPrice" min="0" step="0.01" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="eventMedia" class="form-label">Event Media</label>
                        <input type="file" class="form-control" id="eventMedia" multiple accept="image/*,video/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createEvent()">Create Event</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function createEvent() {
        alert('Event created successfully!');
        $('#createEventModal').modal('hide');
    }
    
    function editEvent(eventId) {
        alert('Edit event functionality would open here');
    }
    
    function rescheduleEvent(eventId) {
        alert('Reschedule event functionality would open here');
    }
    
    function cancelEvent(eventId) {
        if (confirm('Are you sure you want to cancel this event?')) {
            alert('Event cancelled successfully!');
        }
    }
    
    function approveRegistration(registrationId) {
        alert('Registration approved!');
    }
    
    function rejectRegistration(registrationId) {
        if (confirm('Are you sure you want to reject this registration?')) {
            alert('Registration rejected!');
        }
    }
    
    function viewParticipant(participantId) {
        alert('Participant details would open here');
    }
    
    function markAttendance() {
        alert('QR code scanner would open here');
    }
    
    function uploadMedia() {
        alert('Media upload functionality would open here');
    }
    
    function postAnnouncement() {
        alert('Announcement posting functionality would open here');
    }
</script>
@endpush
