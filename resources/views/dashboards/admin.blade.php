@extends('layouts.app')

@section('title', 'Admin Dashboard - EventSphere')

@section('content')
<!-- Dashboard Header -->
<section class="dashboard-header py-4 mt-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 mb-1">Admin Dashboard</h1>
                <p class="text-muted mb-0">System overview and management controls.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <button class="btn btn-primary" onclick="generateReport()">
                    <i class="fas fa-chart-bar me-2"></i>Generate Report
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="dashboard-content py-5">
    <div class="container">
        <!-- Analytics Cards -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-users"></i>
                    <h3>{{ $analytics['totalUsers'] }}</h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>{{ $analytics['totalEvents'] }}</h3>
                    <p>Total Events</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-certificate"></i>
                    <h3>{{ $analytics['totalCertificates'] }}</h3>
                    <p>Certificates Issued</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>{{ $analytics['growthRate'] }}%</h3>
                    <p>Growth Rate</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Event Approval Panel -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-clipboard-check me-2"></i>Event Approval Panel
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Organizer</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingEvents as $event)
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
                                        <td>{{ $event['organizer'] }}</td>
                                        <td>{{ $event['date'] }}</td>
                                        <td>
                                            <span class="badge bg-warning">{{ ucfirst($event['status']) }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-success" onclick="approveEvent({{ $event['id'] }})">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" onclick="rejectEvent({{ $event['id'] }})">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <button class="btn btn-outline-info" onclick="viewEventDetails({{ $event['id'] }})">
                                                    <i class="fas fa-eye"></i>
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

                <!-- User Management -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-cog me-2"></i>User Management
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    {{ substr($user['name'], 0, 1) }}
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $user['name'] }}</h6>
                                                    <small class="text-muted">{{ $user['department'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $user['email'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'organizer' ? 'success' : 'primary') }}">
                                                {{ ucfirst($user['role']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $user['status'] == 'active' ? 'success' : 'danger' }}">
                                                {{ ucfirst($user['status']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="editUser({{ $user['id'] }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-warning" onclick="resetPassword({{ $user['id'] }})">
                                                    <i class="fas fa-key"></i>
                                                </button>
                                                <button class="btn btn-outline-{{ $user['status'] == 'active' ? 'danger' : 'success' }}" onclick="toggleUserStatus({{ $user['id'] }})">
                                                    <i class="fas fa-{{ $user['status'] == 'active' ? 'ban' : 'check' }}"></i>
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

                <!-- Content Moderation -->
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-shield-alt me-2"></i>Content Moderation
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="moderation-item p-3 bg-light rounded text-center">
                                    <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                                    <h6>Events</h6>
                                    <p class="text-muted small">{{ $moderation['pendingEvents'] }} pending review</p>
                                    <button class="btn btn-outline-primary btn-sm" onclick="moderateEvents()">Review</button>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="moderation-item p-3 bg-light rounded text-center">
                                    <i class="fas fa-images fa-2x text-info mb-2"></i>
                                    <h6>Media</h6>
                                    <p class="text-muted small">{{ $moderation['pendingMedia'] }} pending review</p>
                                    <button class="btn btn-outline-info btn-sm" onclick="moderateMedia()">Review</button>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="moderation-item p-3 bg-light rounded text-center">
                                    <i class="fas fa-comment-alt fa-2x text-warning mb-2"></i>
                                    <h6>Feedback</h6>
                                    <p class="text-muted small">{{ $moderation['pendingFeedback'] }} pending review</p>
                                    <button class="btn btn-outline-warning btn-sm" onclick="moderateFeedback()">Review</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- System Announcements -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bullhorn me-2"></i>System Announcements
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="announcementForm">
                            <div class="mb-3">
                                <label for="announcementTitle" class="form-label">Title</label>
                                <input type="text" class="form-control" id="announcementTitle" required>
                            </div>
                            <div class="mb-3">
                                <label for="announcementMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="announcementMessage" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="announcementPriority" class="form-label">Priority</label>
                                <select class="form-select" id="announcementPriority">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Post Announcement</button>
                        </form>
                    </div>
                </div>

                <!-- Reports Panel -->
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Reports Panel
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" onclick="generateUserReport()">
                                <i class="fas fa-users me-2"></i>User Report
                            </button>
                            <button class="btn btn-outline-success" onclick="generateEventReport()">
                                <i class="fas fa-calendar-alt me-2"></i>Event Report
                            </button>
                            <button class="btn btn-outline-info" onclick="generateCertificateReport()">
                                <i class="fas fa-certificate me-2"></i>Certificate Report
                            </button>
                            <button class="btn btn-outline-warning" onclick="generateFeedbackReport()">
                                <i class="fas fa-comment-alt me-2"></i>Feedback Report
                            </button>
                        </div>
                        <hr>
                        <div class="text-center">
                            <button class="btn btn-primary" onclick="exportAllReports()">
                                <i class="fas fa-download me-2"></i>Export All Reports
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
    function approveEvent(eventId) {
        if (confirm('Are you sure you want to approve this event?')) {
            alert('Event approved successfully!');
        }
    }
    
    function rejectEvent(eventId) {
        if (confirm('Are you sure you want to reject this event?')) {
            alert('Event rejected!');
        }
    }
    
    function viewEventDetails(eventId) {
        alert('Event details would open here');
    }
    
    function editUser(userId) {
        alert('User edit functionality would open here');
    }
    
    function resetPassword(userId) {
        if (confirm('Are you sure you want to reset this user\'s password?')) {
            alert('Password reset email sent!');
        }
    }
    
    function toggleUserStatus(userId) {
        alert('User status toggled!');
    }
    
    function moderateEvents() {
        alert('Event moderation panel would open here');
    }
    
    function moderateMedia() {
        alert('Media moderation panel would open here');
    }
    
    function moderateFeedback() {
        alert('Feedback moderation panel would open here');
    }
    
    function generateReport() {
        alert('Report generation started!');
    }
    
    function generateUserReport() {
        alert('User report generated!');
    }
    
    function generateEventReport() {
        alert('Event report generated!');
    }
    
    function generateCertificateReport() {
        alert('Certificate report generated!');
    }
    
    function generateFeedbackReport() {
        alert('Feedback report generated!');
    }
    
    function exportAllReports() {
        alert('All reports exported successfully!');
    }
    
    // Announcement form submission
    document.getElementById('announcementForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Announcement posted successfully!');
        this.reset();
    });
</script>
@endpush
