@extends('layout.app')

@section('title', 'Contact Us - Game Dock')

@section('content')
<section class="contact-section py-5">
    <div class="container">
        <h2 class="text-center text-primary fw-bold mb-5">Contact Us</h2>

        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card bg-dark text-white border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-4 border-bottom pb-2 text-primary">Send us a message</h4>
                    <form action="{{ url('/contact-submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" id="subject" name="subject" class="form-control" placeholder="Regarding your product..." required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card bg-dark text-white border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-4 border-bottom pb-2 text-primary">Get in Touch</h4>
                    <div class="mb-4">
                        <h6 class="text-primary"><i class="fas fa-map-marker-alt"></i> Address</h6>
                        <p>123 Gaming Street<br>New York, NY 10001</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="text-primary"><i class="fas fa-envelope"></i> Email</h6>
                        <p>support@gamedock.com</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="text-primary"><i class="fas fa-phone"></i> Phone</h6>
                        <p>+1 555 123 4567</p>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="text-primary mb-3">Follow Us</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-white text-decoration-none fs-4">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="text-white text-decoration-none fs-4">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-white text-decoration-none fs-4">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-white text-decoration-none fs-4">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="mt-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.15830894612!2d-74.11976373946229!3d40.69766374859258!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s"
                        width="100%" 
                        height="250" 
                        style="border:0; border-radius:10px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection