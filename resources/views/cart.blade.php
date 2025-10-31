@extends('layout.app')

@section('title', 'Your Cart - Game Dock')

@section('content')
<section class="cart-section py-5">
    <div class="container">
        <h2 class="text-center text-primary fw-bold mb-5">Your Shopping Cart</h2>

        <!-- Cart Table -->
        <div class="table-responsive">
            <table class="table align-middle table-dark table-striped table-hover">
                <thead class="table-primary text-center">
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <tr>
                        <td class="text-start d-flex align-items-center">
                            <img src="{{ asset('images/PS5.jpg') }}" alt="Playstation 5" class="me-3 rounded" width="70">
                            <div>
                                <h6 class="mb-0 text-white">Playstation 5 Console</h6>
                                <small class="text-secondary">Next-Gen Gaming Console</small>
                            </div>
                        </td>
                        <td>$625</td>
                        <td>
                            <input type="number" class="form-control w-50 mx-auto" value="1" min="1">
                        </td>
                        <td>$625</td>
                        <td>
                            <button class="btn btn-outline-danger btn-sm">Remove</button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start d-flex align-items-center">
                            <img src="{{ asset('images/PS_Headphoen.jpg') }}" alt="Playstation Headphones" class="me-3 rounded" width="70">
                            <div>
                                <h6 class="mb-0 text-white">Playstation Headphones</h6>
                                <small class="text-secondary">Crystal Clear Sound</small>
                            </div>
                        </td>
                        <td>$100</td>
                        <td>
                            <input type="number" class="form-control w-50 mx-auto" value="2" min="1">
                        </td>
                        <td>$200</td>
        <td>
                            <button class="btn btn-outline-danger btn-sm">Remove</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Summary Section -->
        <div class="row justify-content-end mt-4">
            <div class="col-md-5">
                <div class="card bg-dark text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4 border-bottom pb-2 text-primary">Order Summary</h4>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$825</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>$10</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2 fw-bold">
                            <span>Total:</span>
                            <span class="text-success">$835</span>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ url('/products') }}" class="btn btn-outline-light">Continue Shopping</a>
                            <a href="{{ url('/checkout') }}" class="btn btn-primary">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
