<x-layouts.auth>
    <h4 class="fw-semibold mb-2">Welcome to Boron Admin</h4>

    <p class="text-muted mb-4">Enter your name , email address and password to access account.</p>

    <form action="index.html" class="text-start mb-3">
        <div class="mb-3">
            <label class="form-label" for="example-name">Your Name</label>
            <input type="text" id="example-name" name="example-name" class="form-control" placeholder="Enter your name">
        </div>

        <div class="mb-3">
            <label class="form-label" for="example-email">Email</label>
            <input type="email" id="example-email" name="example-email" class="form-control"
                placeholder="Enter your email">
        </div>

        <div class="mb-3">
            <label class="form-label" for="example-password">Password</label>
            <input type="password" id="example-password" class="form-control" placeholder="Enter your password">
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="checkbox-signin">
                <label class="form-check-label" for="checkbox-signin">I agree to all <a href="#!"
                        class="link-dark text-decoration-underline">Terms & Condition</a> </label>
            </div>
        </div>

        <div class="d-grid">
            <button class="btn btn-primary" type="submit">Sign Up</button>
        </div>
    </form>

    <p class="text-danger fs-14 mb-4">Already have an account?
        <a href="{{ route('login') }}" class="fw-semibold text-dark ms-1">Login !</a>
    </p>
</x-layouts.auth>
