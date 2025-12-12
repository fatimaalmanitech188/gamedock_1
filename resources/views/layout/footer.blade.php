<footer class="bg-dark text-light pt-5 mt-5">
    <div class="container">
        <div class="row gy-4">

            <!-- Brand Info -->
            <div class="col-md-3">
                <h3 class="text-primary fw-bold">Game Dock</h3>
                <p>Your one-stop shop for the latest CD games and digital cards.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-light fs-5"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-light fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light fs-5"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-light text-decoration-none d-block mb-2">Home</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">Xbox</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">PlayStation</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">Nintendo</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">Gift Cards</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-md-3">
                <h5 class="fw-bold mb-3">Customer Service</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/contact') }}" class="text-light text-decoration-none d-block mb-2">Contact Us</a></li>
<li><a href="{{ url('/customer-feedback') }}" class="text-light text-decoration-none d-block mb-2">Customer Feedback</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">FAQ</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">Order Tracking</a></li>
                    <li><a href="#" class="text-light text-decoration-none d-block mb-2">Return Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3">
                <h5 class="fw-bold mb-3">Contact Info</h5>
                <p class="mb-1"><strong>Email:</strong> support@gamedock.com</p>
                <p><strong>Phone:</strong> +92 314 1234567</p>
            </div>

        </div>

        <hr class="border-secondary my-4">

        <div class="text-center pb-3">
            <p class="mb-0">&copy; {{ date('Y') }} <strong>Game Dock</strong>. All rights reserved.</p>
        </div>
    </div>
</footer>