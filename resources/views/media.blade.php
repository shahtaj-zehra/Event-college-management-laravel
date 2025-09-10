@extends('layouts.app')

@section('title', 'Media Gallery - EventSphere')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Media Gallery</h1>
                <p class="lead">Explore photos and videos from our amazing events</p>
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
                            <label for="searchMedia" class="form-label">Search Media</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchMedia" placeholder="Search by event, description...">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="eventFilter" class="form-label">Event</label>
                            <select class="form-select" id="eventFilter">
                                <option value="all">All Events</option>
                                <option value="Tech Conference 2024">Tech Conference 2024</option>
                                <option value="Cultural Festival">Cultural Festival</option>
                                <option value="Research Symposium">Research Symposium</option>
                                <option value="Sports Tournament">Sports Tournament</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="departmentFilter" class="form-label">Department</label>
                            <select class="form-select" id="departmentFilter">
                                <option value="all">All Departments</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Information Technology">Information Technology</option>
                                <option value="Electronics & Communication">Electronics & Communication</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="yearFilter" class="form-label">Year</label>
                            <select class="form-select" id="yearFilter">
                                <option value="all">All Years</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="mediaTypeFilter" class="form-label">Media Type</label>
                            <select class="form-select" id="mediaTypeFilter">
                                <option value="all">All Types</option>
                                <option value="image">Images</option>
                                <option value="video">Videos</option>
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-6 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="filterMedia()">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Media Gallery -->
<section class="media-gallery py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Gallery</h2>
                    <div class="view-toggle">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="galleryView" id="gridView" autocomplete="off" checked>
                            <label class="btn btn-outline-primary" for="gridView">
                                <i class="fas fa-th"></i> Grid
                            </label>
                            <input type="radio" class="btn-check" name="galleryView" id="masonryView" autocomplete="off">
                            <label class="btn btn-outline-primary" for="masonryView">
                                <i class="fas fa-th-large"></i> Masonry
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Media Grid -->
        <div class="row g-4" id="mediaGrid">
            @foreach($mediaItems as $item)
            <div class="col-lg-4 col-md-6">
                <div class="media-card">
                    <div class="media-item position-relative">
                        @if($item['type'] == 'image')
                            <img src="{{ $item['thumbnail'] }}" class="img-fluid rounded" alt="{{ $item['title'] }}">
                        @else
                            <div class="video-thumbnail position-relative">
                                <img src="{{ $item['thumbnail'] }}" class="img-fluid rounded" alt="{{ $item['title'] }}">
                                <div class="play-button position-absolute top-50 start-50 translate-middle">
                                    <i class="fas fa-play-circle fa-3x text-white"></i>
                                </div>
                            </div>
                        @endif
                        <div class="media-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                            <div class="media-info p-3 w-100">
                                <h6 class="text-white mb-1">{{ $item['title'] }}</h6>
                                <p class="text-white-50 small mb-2">{{ $item['event'] }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-white-50">{{ $item['date'] }}</small>
                                    <div class="media-actions">
                                        <button class="btn btn-sm btn-outline-light me-1" onclick="viewMedia('{{ $item['id'] }}')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-light me-1" onclick="downloadMedia('{{ $item['id'] }}')">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-light" onclick="favoriteMedia('{{ $item['id'] }}')">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Load More Button -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <button class="btn btn-outline-primary btn-lg" onclick="loadMoreMedia()">
                    <i class="fas fa-plus me-2"></i>Load More Media
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Media Modal -->
<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mediaModalTitle">Media Title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="mediaModalContent">
                    <!-- Media content will be loaded here -->
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary me-2" onclick="downloadCurrentMedia()">
                        <i class="fas fa-download me-2"></i>Download
                    </button>
                    <button class="btn btn-outline-primary me-2" onclick="shareMedia()">
                        <i class="fas fa-share me-2"></i>Share
                    </button>
                    <button class="btn btn-outline-danger" onclick="favoriteCurrentMedia()">
                        <i class="fas fa-heart me-2"></i>Add to Favorites
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterMedia() {
        console.log('Filtering media...');
    }
    
    function loadMoreMedia() {
        console.log('Loading more media...');
    }
    
    function viewMedia(mediaId) {
        document.getElementById('mediaModalTitle').textContent = 'Media ' + mediaId;
        document.getElementById('mediaModalContent').innerHTML = '<img src="https://via.placeholder.com/800x600" class="img-fluid" alt="Media">';
        $('#mediaModal').modal('show');
    }
    
    function downloadMedia(mediaId) {
        alert('Download started for media ' + mediaId);
    }
    
    function favoriteMedia(mediaId) {
        alert('Media ' + mediaId + ' added to favorites!');
    }
    
    function downloadCurrentMedia() {
        alert('Download started!');
    }
    
    function shareMedia() {
        if (navigator.share) {
            navigator.share({
                title: 'EventSphere Media',
                text: 'Check out this amazing media from EventSphere!',
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Media link copied to clipboard!');
            });
        }
    }
    
    function favoriteCurrentMedia() {
        alert('Added to favorites!');
    }
</script>
@endpush
