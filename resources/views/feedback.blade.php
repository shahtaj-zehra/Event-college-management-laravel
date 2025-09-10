@extends('layouts.app')

@section('title', 'Feedback - EventSphere')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Feedback</h1>
                <p class="lead">Share your thoughts and help us improve our events</p>
            </div>
        </div>
    </div>
</section>

<!-- Feedback Section -->
<section class="feedback-section py-5">
    <div class="container">
        <div class="row">
            <!-- Feedback Form -->
            <div class="col-lg-6 mb-5">
                <div class="card feedback-form-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>Submit Your Feedback
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="feedbackForm">
                            <div class="mb-4">
                                <label for="eventSelect" class="form-label">Select Event *</label>
                                <select class="form-select" id="eventSelect" required>
                                    <option value="">Choose an event...</option>
                                    <option value="1">Tech Conference 2024</option>
                                    <option value="2">Cultural Festival</option>
                                    <option value="3">Research Symposium</option>
                                    <option value="4">Sports Tournament</option>
                                    <option value="5">Career Development Workshop</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Overall Rating *</label>
                                <div class="star-rating d-flex justify-content-center">
                                    <span class="star" data-rating="1">★</span>
                                    <span class="star" data-rating="2">★</span>
                                    <span class="star" data-rating="3">★</span>
                                    <span class="star" data-rating="4">★</span>
                                    <span class="star" data-rating="5">★</span>
                                </div>
                                <input type="hidden" id="rating" name="rating" required>
                                <div class="text-center mt-2">
                                    <small class="text-muted" id="ratingText">Click to rate</small>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="feedbackComment" class="form-label">Your Comments *</label>
                                <textarea class="form-control" id="feedbackComment" name="comment" rows="5" placeholder="Share your experience, suggestions, or any issues you encountered..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">What did you like most?</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="likeOrganization" name="likes[]" value="organization">
                                            <label class="form-check-label" for="likeOrganization">
                                                Event Organization
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="likeContent" name="likes[]" value="content">
                                            <label class="form-check-label" for="likeContent">
                                                Content Quality
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="likeVenue" name="likes[]" value="venue">
                                            <label class="form-check-label" for="likeVenue">
                                                Venue & Facilities
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="likeNetworking" name="likes[]" value="networking">
                                            <label class="form-check-label" for="likeNetworking">
                                                Networking Opportunities
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">How likely are you to recommend this event to others?</label>
                                <div class="recommendation-scale d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Not likely</span>
                                    <div class="scale-buttons d-flex gap-2">
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="1">1</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="2">2</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="3">3</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="4">4</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="5">5</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="6">6</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="7">7</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="8">8</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="9">9</button>
                                        <button type="button" class="btn btn-outline-secondary scale-btn" data-scale="10">10</button>
                                    </div>
                                    <span class="text-muted">Very likely</span>
                                </div>
                                <input type="hidden" id="recommendation" name="recommendation">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Recent Feedback -->
            <div class="col-lg-6">
                <div class="card feedback-list-card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-comments me-2"></i>Recent Feedback
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @foreach($recentFeedback as $feedback)
                        <div class="feedback-item mb-4 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">{{ $feedback['event'] }}</h6>
                                    <small class="text-muted">{{ $feedback['participant'] }}</small>
                                </div>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star {{ $i <= $feedback['rating'] ? 'active' : '' }}">★</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-2">{{ $feedback['comment'] }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $feedback['date'] }}</small>
                                <div class="feedback-actions">
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="likeFeedback({{ $feedback['id'] }})">
                                        <i class="fas fa-thumbs-up me-1"></i>{{ $feedback['likes'] }}
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="reportFeedback({{ $feedback['id'] }})">
                                        <i class="fas fa-flag"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="text-center mt-4">
                            <button class="btn btn-outline-primary" onclick="loadMoreFeedback()">
                                <i class="fas fa-plus me-2"></i>Load More Feedback
                            </button>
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
    .star-rating {
        font-size: 1.5rem;
        color: #ddd;
    }
    
    .star {
        cursor: pointer;
        transition: color 0.2s;
    }
    
    .star:hover,
    .star.active {
        color: #ffc107;
    }
    
    .scale-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }
    
    .scale-btn.active {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
    
    .recommendation-scale {
        margin: 1rem 0;
    }
</style>
@endpush

@push('scripts')
<script>
    let currentRating = 0;
    let currentRecommendation = 0;
    
    // Star rating functionality
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function() {
            currentRating = parseInt(this.dataset.rating);
            document.getElementById('rating').value = currentRating;
            
            // Update star display
            document.querySelectorAll('.star').forEach((s, index) => {
                s.classList.toggle('active', index < currentRating);
            });
            
            // Update rating text
            const ratingTexts = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
            document.getElementById('ratingText').textContent = ratingTexts[currentRating] || 'Click to rate';
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            document.querySelectorAll('.star').forEach((s, index) => {
                s.style.color = index < rating ? '#ffc107' : '#ddd';
            });
        });
    });
    
    // Reset stars on mouse leave
    document.querySelector('.star-rating').addEventListener('mouseleave', function() {
        document.querySelectorAll('.star').forEach((s, index) => {
            s.style.color = index < currentRating ? '#ffc107' : '#ddd';
        });
    });
    
    // Recommendation scale functionality
    document.querySelectorAll('.scale-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentRecommendation = parseInt(this.dataset.scale);
            document.getElementById('recommendation').value = currentRecommendation;
            
            // Update button styles
            document.querySelectorAll('.scale-btn').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
    
    // Form submission
    document.getElementById('feedbackForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (currentRating === 0) {
            alert('Please select a rating');
            return;
        }
        
        if (currentRecommendation === 0) {
            alert('Please select a recommendation score');
            return;
        }
        
        alert('Thank you for your feedback! Your submission has been recorded.');
        this.reset();
        currentRating = 0;
        currentRecommendation = 0;
        document.querySelectorAll('.star').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.scale-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('ratingText').textContent = 'Click to rate';
    });
    
    function likeFeedback(feedbackId) {
        alert('Feedback liked!');
    }
    
    function reportFeedback(feedbackId) {
        if (confirm('Are you sure you want to report this feedback?')) {
            alert('Feedback reported. Thank you for helping us maintain quality.');
        }
    }
    
    function loadMoreFeedback() {
        alert('Loading more feedback...');
    }
</script>
@endpush
