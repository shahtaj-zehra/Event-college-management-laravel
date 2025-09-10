@extends('layouts.app')

@section('title', 'Events - EventSphere')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">All Events</h1>
                <p class="lead">Discover and participate in amazing events happening around you</p>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="filter-section">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <label for="searchInput" class="form-label">Search Events</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by title, organizer...">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="categoryFilter" class="form-label">Category</label>
                            <select class="form-select" id="categoryFilter">
                                <option value="all">All Categories</option>
                                <option value="Technology">Technology</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Cultural">Cultural</option>
                                <option value="Research">Research</option>
                                <option value="Sports">Sports</option>
                                <option value="Academic">Academic</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="statusFilter" class="form-label">Status</label>
                            <select class="form-select" id="statusFilter">
                                <option value="all">All Status</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="dateFilter" class="form-label">Date Range</label>
                            <select class="form-select" id="dateFilter">
                                <option value="all">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                                <option value="upcoming">Upcoming</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="sortBy" class="form-label">Sort By</label>
                            <select class="form-select" id="sortBy">
                                <option value="date">Date</option>
                                <option value="title">Title</option>
                                <option value="popularity">Popularity</option>
                                <option value="newest">Newest</option>
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-6 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="filterEvents()">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Events Grid -->
<section class="events-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Available Events</h2>
                    <div class="view-toggle">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="viewMode" id="gridView" autocomplete="off" checked>
                            <label class="btn btn-outline-primary" for="gridView">
                                <i class="fas fa-th"></i> Grid
                            </label>
                            <input type="radio" class="btn-check" name="viewMode" id="listView" autocomplete="off">
                            <label class="btn btn-outline-primary" for="listView">
                                <i class="fas fa-list"></i> List
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Container -->
        <div class="row" id="eventsContainer">
            @foreach($events as $event)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card event-card h-100">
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

        <!-- Load More Button -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <button class="btn btn-outline-primary btn-lg" onclick="loadMoreEvents()">
                    <i class="fas fa-plus me-2"></i>Load More Events
                </button>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Filter events functionality
    function filterEvents() {
        // Implementation for filtering events
        console.log('Filtering events...');
    }
    
    // Load more events functionality
    function loadMoreEvents() {
        // Implementation for loading more events
        console.log('Loading more events...');
    }
</script>
@endpush
