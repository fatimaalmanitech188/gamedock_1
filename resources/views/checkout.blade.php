@extends('layout.app')

@section('title', 'Checkout - Game Dock')

@section('content')
<section class="checkout-section py-5">
    <div class="container">
        <h2 class="text-center text-primary fw-bold mb-5">Checkout</h2>

        <div class="row g-5">
            <!-- Billing Form -->
            <div class="col-lg-7">
                <div class="card bg-dark text-white border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-4 border-bottom pb-2 text-primary">Billing Information</h4>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" id="firstName" class="form-control" placeholder="John" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" id="lastName" class="form-control" placeholder="Doe" required>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" id="address" class="form-control" placeholder="123 Main Street" required>
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" class="form-control" placeholder="New York" required>
                            </div>
                            <div class="col-md-6">
                                <label for="zip" class="form-label">Zip Code</label>
                                <input type="text" id="zip" class="form-control" placeholder="10001" required>
                            </div>
                        </div>

                        <h4 class="fw-bold mt-5 mb-4 border-bottom pb-2 text-primary">Payment Details</h4>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="cardName" class="form-label">Cardholder Name</label>
                                <input type="text" id="cardName" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-12">
                                <label for="cardNumber" class="form-label">Card Number</label>
                                <input type="text" id="cardNumber" class="form-control" placeholder="1234 5678 9012 3456" required>
                            </div>
                            <div class="col-md-6">
                                <label for="expiry" class="form-label">Expiry Date</label>
                                <input type="text" id="expiry" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" id="cvv" class="form-control" placeholder="123" required>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4">Place Order</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="card bg-dark text-white border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-4 border-bottom pb-2 text-primary">Order Summary</h4>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Playstation 5 Console </span>
                        <span>$625</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Playstation Headphones</span>
                        <span>$100</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                        <span>Subtotal</span>
                        <span>$725</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping</span>
                        <span>$10</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold border-top pt-2 text-success">
                        <span>Total</span>
                        <span>$735</span>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ url('/cart') }}" class="btn btn-outline-light w-100">Back to Cart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
