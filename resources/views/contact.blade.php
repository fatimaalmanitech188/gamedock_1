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
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" id="name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" id="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" id="subject" class="form-control" placeholder="Regarding your product..." required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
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
                    <p><strong>Address:</strong><br> 123 Gaming Street, New York, NY 10001</p>
                    <p><strong>Email:</strong><br> support@gamedock.com</p>
                    <p><strong>Phone:</strong><br> +1 555 123 4567</p>
                    
                    <div class="mt-4">
                        <h5 class="text-primary mb-3">Follow Us</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-white text-decoration-none"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" class="text-white text-decoration-none"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#" class="text-white text-decoration-none"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" class="text-white text-decoration-none"><i class="fa-brands fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Optional Map -->
                <div class="mt-4">
                    <iframe 
                        src="https://www.google.com/maps?q=New+York&output=embed"
                        width="100%" height="250" 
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
