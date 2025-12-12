@extends('layout.app')

@section('title', 'Customer Feedback - Game Dock')

@section('content')

<!-- Feedback Hero Section -->
<section class="feedback-hero text-center py-5">
    <div class="container">
        <h1 class="fw-bold text-primary mb-3">We Value Your Feedback</h1>
        <p class="text-muted lead">Help us improve your gaming experience at Game Dock</p>
    </div>
</section>

<!-- Feedback Form Section -->
<section class="feedback-form py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ url('/submit-feedback') }}" method="POST">
                            @csrf
                            
                            <!-- Personal Information -->
                            <div class="mb-4">
                                <h4 class="fw-bold mb-3">Your Information</h4>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Information -->
                            <div class="mb-4">
                                <h4 class="fw-bold mb-3">Order Details (Optional)</h4>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="order_number" class="form-label">Order Number</label>
                                        <input type="text" class="form-control" id="order_number" name="order_number" placeholder="e.g., ORD-12345">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="product_name" class="form-label">Product Name</label>
                                        <input type="text" class="form-control" id="product_name" name="product_name" placeholder="e.g., FIFA 26">
                                    </div>
                                </div>
                            </div>

                            <!-- Rating Section -->
                            <div class="mb-4">
                                <h4 class="fw-bold mb-3">Rate Your Experience</h4>
                                
                                <div class="mb-3">
                                    <label class="form-label">Overall Experience <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="overall_rating" id="rating5" value="5" required>
                                            <label class="form-check-label" for="rating5">
                                                ⭐⭐⭐⭐⭐ Excellent
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="overall_rating" id="rating4" value="4">
                                            <label class="form-check-label" for="rating4">
                                                ⭐⭐⭐⭐ Good
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="overall_rating" id="rating3" value="3">
                                            <label class="form-check-label" for="rating3">
                                                ⭐⭐⭐ Average
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="overall_rating" id="rating2" value="2">
                                            <label class="form-check-label" for="rating2">
                                                ⭐⭐ Below Average
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="overall_rating" id="rating1" value="1">
                                            <label class="form-check-label" for="rating1">
                                                ⭐ Poor
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Feedback Category <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="" selected disabled>Select a category</option>
                                        <option value="product_quality">Product Quality</option>
                                        <option value="delivery">Delivery & Shipping</option>
                                        <option value="customer_service">Customer Service</option>
                                        <option value="website">Website Experience</option>
                                        <option value="pricing">Pricing</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Feedback Message -->
                            <div class="mb-4">
                                <h4 class="fw-bold mb-3">Your Feedback</h4>
                                <div class="mb-3">
                                    <label for="feedback" class="form-label">Tell us about your experience <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="feedback" name="feedback" rows="6" required placeholder="Share your thoughts, suggestions, or concerns..."></textarea>
                                </div>
                            </div>

                            <!-- Would Recommend -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Would you recommend Game Dock to others? <span class="text-danger">*</span></label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="recommend" id="recommend_yes" value="yes" required>
                                    <label class="form-check-label" for="recommend_yes">
                                        Yes, definitely!
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="recommend" id="recommend_maybe" value="maybe">
                                    <label class="form-check-label" for="recommend_maybe">
                                        Maybe
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="recommend" id="recommend_no" value="no">
                                    <label class="form-check-label" for="recommend_no">
                                        No
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Submit Feedback</button>
                                <a href="{{ url('/') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Feedback Matters Section -->
<section class="why-feedback py-5 bg-light">
    <div class="container">
        <h3 class="text-center fw-bold mb-5">Why Your Feedback Matters</h3>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-lightbulb text-primary mb-3" viewBox="0 0 16 16">
                        <path d="M2 6a6 6 0 1 1 10.174 4.31c-.203.196-.359.4-.453.619l-.762 1.769A.5.5 0 0 1 10.5 13a.5.5 0 0 1 0 1 .5.5 0 0 1 0 1l-.224.447a1 1 0 0 1-.894.553H6.618a1 1 0 0 1-.894-.553L5.5 15a.5.5 0 0 1 0-1 .5.5 0 0 1 0-1 .5.5 0 0 1-.46-.302l-.761-1.77a1.964 1.964 0 0 0-.453-.618A5.984 5.984 0 0 1 2 6zm6-5a5 5 0 0 0-3.479 8.592c.263.254.514.564.676.941L5.83 12h4.342l.632-1.467c.162-.377.413-.687.676-.941A5 5 0 0 0 8 1z"/>
                    </svg>
                    <h5 class="fw-bold">Improve Our Services</h5>
                    <p class="text-muted">Your insights help us enhance our products and services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-people text-primary mb-3" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                    <h5 class="fw-bold">Build Community</h5>
                    <p class="text-muted">Join thousands of gamers helping shape Game Dock's future.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-gift text-primary mb-3" viewBox="0 0 16 16">
                        <path d="M3 2.5a2.5 2.5 0 0 1 5 0 2.5 2.5 0 0 1 5 0v.006c0 .07 0 .27-.038.494H15a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 14.5V7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h2.038A2.968 2.968 0 0 1 3 2.506V2.5zm1.068.5H7v-.5a1.5 1.5 0 1 0-3 0c0 .085.002.274.045.43a.522.522 0 0 0 .023.07zM9 3h2.932a.56.56 0 0 0 .023-.07c.043-.156.045-.345.045-.43a1.5 1.5 0 0 0-3 0V3zM1 4v2h6V4H1zm8 0v2h6V4H9zm5 3H9v8h4.5a.5.5 0 0 0 .5-.5V7zm-7 8V7H2v7.5a.5.5 0 0 0 .5.5H7z"/>
                    </svg>
                    <h5 class="fw-bold">Earn Rewards</h5>
                    <p class="text-muted">Get exclusive discounts for sharing your valuable feedback.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection