<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5><i class="fas fa-calendar-alt me-2"></i>EventSphere</h5>
                <p class="text-white">Connecting communities through meaningful events and experiences.</p>
                <div class="social-links">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="text-white">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('events.index') }}" class="text-white text-decoration-none">Events</a></li>
                    <li><a href="{{ route('media') }}" class="text-white text-decoration-none">Media</a></li>
                    <li><a href="{{ route('feedback') }}" class="text-white text-decoration-none">Feedback</a></li>
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none">About</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="text-white">Support</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                    <li><a href="{{ route('faq') }}" class="text-white text-decoration-none">FAQ</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Help</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Privacy</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4">
                <h6 class="text-white">Newsletter</h6>
                <p class="text-white">Subscribe to get updates about upcoming events.</p>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-primary" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="my-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0 text-white">&copy; {{ date('Y') }} EventSphere. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-white">Made with <i class="fas fa-heart text-danger"></i> for the community</p>
            </div>
        </div>
    </div>
</footer>
