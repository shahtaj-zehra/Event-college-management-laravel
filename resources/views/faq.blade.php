@extends('layouts.app')

@section('title', 'FAQ - EventSphere')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Frequently Asked Questions</h1>
                <p class="lead">Find answers to common questions about EventSphere</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Search Box -->
                <div class="search-box mb-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="faqSearch" placeholder="Search for questions or topics...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Categories -->
                <div class="faq-categories mb-5">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100 category-btn active" data-category="all">
                                <i class="fas fa-th-large me-2"></i>All
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100 category-btn" data-category="general">
                                <i class="fas fa-info-circle me-2"></i>General
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100 category-btn" data-category="events">
                                <i class="fas fa-calendar-alt me-2"></i>Events
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100 category-btn" data-category="account">
                                <i class="fas fa-user me-2"></i>Account
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FAQ Accordion -->
                <div class="accordion" id="faqAccordion">
                    <!-- General Questions -->
                    <div class="accordion-item faq-item" data-category="general">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-question-circle me-3 text-primary"></i>
                                What is EventSphere?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                EventSphere is a comprehensive event management platform designed to connect communities through meaningful events and experiences. We facilitate everything from academic conferences to cultural festivals, sports tournaments to professional development workshops.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-category="general">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-question-circle me-3 text-primary"></i>
                                How do I get started with EventSphere?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Getting started is easy! Simply create an account by clicking the "Login/Register" button, fill out your profile information, and start browsing events. You can participate in events without an account, but registration allows you to register for events, track your participation, and receive certificates.
                            </div>
                        </div>
                    </div>

                    <!-- Event Questions -->
                    <div class="accordion-item faq-item" data-category="events">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-calendar-alt me-3 text-success"></i>
                                How do I register for an event?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                To register for an event, first create an account and log in. Then browse the events page, find an event you're interested in, and click "View Details". On the event detail page, click the "Register Now" button and follow the registration process.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-category="events">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="fas fa-calendar-alt me-3 text-success"></i>
                                Can I cancel my event registration?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, you can cancel your registration for most events. Go to your dashboard, find the event in your "Upcoming Events" section, and click the cancel button. Please note that some events may have cancellation policies, so check the event details for specific terms.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-category="events">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                <i class="fas fa-calendar-alt me-3 text-success"></i>
                                How do I check in to an event?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Event check-in is done using QR codes. When you arrive at the event, organizers will scan your QR code (available in your dashboard) to mark your attendance. This helps track participation and is required for certificate generation.
                            </div>
                        </div>
                    </div>

                    <!-- Account Questions -->
                    <div class="accordion-item faq-item" data-category="account">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                <i class="fas fa-user me-3 text-info"></i>
                                How do I update my profile information?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can update your profile information by logging into your account and going to your dashboard. Click on your profile section to edit your personal details, contact information, and preferences.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-category="account">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                <i class="fas fa-user me-3 text-info"></i>
                                I forgot my password. How do I reset it?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                On the login page, click "Forgot your password?" and enter your email address. We'll send you a password reset link. Follow the instructions in the email to create a new password.
                            </div>
                        </div>
                    </div>

                    <!-- Certificate Questions -->
                    <div class="accordion-item faq-item" data-category="events">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                <i class="fas fa-certificate me-3 text-warning"></i>
                                How do I get my participation certificate?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Certificates are automatically generated for completed events where you've checked in. Go to your dashboard and look for the "Event History" section. Click on a completed event to view and download your certificate.
                            </div>
                        </div>
                    </div>

                    <!-- Technical Questions -->
                    <div class="accordion-item faq-item" data-category="general">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                <i class="fas fa-cog me-3 text-secondary"></i>
                                What browsers are supported?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                EventSphere works best with modern browsers including Chrome, Firefox, Safari, and Edge. We recommend using the latest version of your preferred browser for the best experience.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-category="general">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                <i class="fas fa-cog me-3 text-secondary"></i>
                                Is EventSphere mobile-friendly?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! EventSphere is fully responsive and works great on mobile devices, tablets, and desktops. You can browse events, register, and manage your account from any device.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Support -->
                <div class="support-section mt-5">
                    <div class="card bg-light border-0">
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-3">Still have questions?</h5>
                            <p class="text-muted mb-4">Can't find the answer you're looking for? Our support team is here to help!</p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ route('contact') }}" class="btn btn-primary">
                                    <i class="fas fa-envelope me-2"></i>Contact Support
                                </a>
                                <a href="{{ route('feedback') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-comment-alt me-2"></i>Submit Feedback
                                </a>
                            </div>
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
    // FAQ Search functionality
    document.getElementById('faqSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.accordion-button').textContent.toLowerCase();
            const answer = item.querySelector('.accordion-body').textContent.toLowerCase();
            
            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
    
    // Category filtering
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active button
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter FAQ items
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Clear search when switching categories
            document.getElementById('faqSearch').value = '';
        });
    });
</script>
@endpush
