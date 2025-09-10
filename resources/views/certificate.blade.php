@extends('layouts.app')

@section('title', 'Certificate - EventSphere')

@section('content')
<!-- Certificate Section -->
<section class="certificate-section py-5 mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold mb-3">Your Certificate</h1>
                    <p class="lead text-muted">Congratulations on completing the event!</p>
                </div>

                <!-- Certificate Preview -->
                <div class="certificate-preview mb-5">
                    <div class="certificate-card border shadow-lg p-5 bg-white">
                        <div class="certificate-header text-center mb-4">
                            <div class="certificate-logo mb-3">
                                <i class="fas fa-certificate fa-4x text-primary"></i>
                            </div>
                            <h2 class="certificate-title fw-bold text-primary">CERTIFICATE OF PARTICIPATION</h2>
                            <div class="certificate-divider my-3">
                                <hr class="border-primary">
                            </div>
                        </div>

                        <div class="certificate-body text-center">
                            <p class="certificate-text mb-4">
                                This is to certify that
                            </p>
                            <h3 class="participant-name fw-bold text-dark mb-4">
                                {{ Auth::user()->name ?? 'John Doe' }}
                            </h3>
                            <p class="certificate-text mb-4">
                                has successfully participated in
                            </p>
                            <h4 class="event-name fw-bold text-primary mb-4">
                                Tech Conference 2024
                            </h4>
                            <p class="certificate-text mb-4">
                                organized by EventSphere on
                            </p>
                            <p class="event-date fw-bold text-dark mb-4">
                                March 15, 2024
                            </p>
                            <p class="certificate-text">
                                This certificate acknowledges the participant's active engagement and contribution to the event.
                            </p>
                        </div>

                        <div class="certificate-footer mt-5">
                            <div class="row">
                                <div class="col-md-6 text-center">
                                    <div class="signature-section">
                                        <div class="signature-line mb-2"></div>
                                        <p class="signature-label text-muted">Event Organizer</p>
                                        <p class="signature-name fw-bold">Dr. Sarah Johnson</p>
                                    </div>
                                </div>
                                <div class="col-md-6 text-center">
                                    <div class="signature-section">
                                        <div class="signature-line mb-2"></div>
                                        <p class="signature-label text-muted">Date</p>
                                        <p class="signature-name fw-bold">{{ date('F d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="certificate-verification mt-4 text-center">
                            <small class="text-muted">
                                Certificate ID: ES-2024-TC-001234<br>
                                Verify at: <a href="#" class="text-decoration-none">eventsphere.com/verify</a>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Certificate Actions -->
                <div class="certificate-actions text-center">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <button class="btn btn-primary btn-lg w-100" onclick="downloadCertificate()">
                                <i class="fas fa-download me-2"></i>Download PDF
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-primary btn-lg w-100" onclick="shareCertificate()">
                                <i class="fas fa-share-alt me-2"></i>Share Certificate
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-success btn-lg w-100" onclick="printCertificate()">
                                <i class="fas fa-print me-2"></i>Print Certificate
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Certificate Details -->
                <div class="certificate-details mt-5">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Certificate Details
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item mb-3">
                                        <strong>Certificate ID:</strong>
                                        <span class="ms-2">ES-2024-TC-001234</span>
                                    </div>
                                    <div class="detail-item mb-3">
                                        <strong>Event:</strong>
                                        <span class="ms-2">Tech Conference 2024</span>
                                    </div>
                                    <div class="detail-item mb-3">
                                        <strong>Participant:</strong>
                                        <span class="ms-2">{{ Auth::user()->name ?? 'John Doe' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item mb-3">
                                        <strong>Issue Date:</strong>
                                        <span class="ms-2">{{ date('F d, Y') }}</span>
                                    </div>
                                    <div class="detail-item mb-3">
                                        <strong>Event Date:</strong>
                                        <span class="ms-2">March 15, 2024</span>
                                    </div>
                                    <div class="detail-item mb-3">
                                        <strong>Status:</strong>
                                        <span class="badge bg-success ms-2">Verified</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Actions -->
                <div class="related-actions mt-4 text-center">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('events.index') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-calendar-alt me-2"></i>Browse More Events
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('feedback') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-comment-alt me-2"></i>Leave Feedback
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
    .certificate-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 3px solid #007bff;
        border-radius: 15px;
        position: relative;
    }
    
    .certificate-card::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        bottom: 20px;
        border: 2px solid #007bff;
        border-radius: 10px;
        opacity: 0.3;
    }
    
    .certificate-title {
        font-size: 2rem;
        letter-spacing: 2px;
    }
    
    .participant-name {
        font-size: 2.5rem;
        color: #007bff;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .event-name {
        font-size: 1.8rem;
        color: #28a745;
    }
    
    .signature-line {
        border-bottom: 2px solid #333;
        width: 150px;
        margin: 0 auto;
    }
    
    .certificate-text {
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    @media print {
        .certificate-actions,
        .certificate-details,
        .related-actions {
            display: none !important;
        }
        
        .certificate-card {
            border: none;
            box-shadow: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function downloadCertificate() {
        // Create a new window for printing
        const printWindow = window.open('', '_blank');
        const certificateContent = document.querySelector('.certificate-card').outerHTML;
        
        printWindow.document.write(`
            <html>
                <head>
                    <title>Certificate - EventSphere</title>
                    <style>
                        body { margin: 0; padding: 20px; font-family: Arial, sans-serif; }
                        .certificate-card { 
                            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
                            border: 3px solid #007bff;
                            border-radius: 15px;
                            padding: 40px;
                            position: relative;
                        }
                        .certificate-card::before {
                            content: '';
                            position: absolute;
                            top: 20px;
                            left: 20px;
                            right: 20px;
                            bottom: 20px;
                            border: 2px solid #007bff;
                            border-radius: 10px;
                            opacity: 0.3;
                        }
                        .certificate-title { font-size: 2rem; letter-spacing: 2px; color: #007bff; }
                        .participant-name { font-size: 2.5rem; color: #007bff; }
                        .event-name { font-size: 1.8rem; color: #28a745; }
                        .signature-line { border-bottom: 2px solid #333; width: 150px; margin: 0 auto; }
                        @media print { body { margin: 0; } }
                    </style>
                </head>
                <body>
                    ${certificateContent}
                </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.print();
        
        alert('Certificate download started!');
    }
    
    function shareCertificate() {
        if (navigator.share) {
            navigator.share({
                title: 'My EventSphere Certificate',
                text: 'I just received a certificate for participating in Tech Conference 2024!',
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Certificate link copied to clipboard!');
            });
        }
    }
    
    function printCertificate() {
        window.print();
    }
</script>
@endpush
