<x-layouts.auth>
    <h4 class="fw-semibold mb-2">Login your account</h4>

    <p class="text-muted mb-4">Enter your email address and password to access admin panel.</p>

    <form action="{{ route('login') }}" method="POST" class="text-start mb-3">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email">
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control"
                placeholder="Enter your password">
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="checkbox-signin">
                <label class="form-check-label" for="checkbox-signin">Remember me</label>
            </div>

            <a href="{{ route('password.request') }}" class="text-muted border-bottom border-dashed">Forget
                Password</a>
        </div>

        <div class="d-grid">
            <button class="btn btn-primary" type="submit">Login</button>
        </div>
    </form>

    <p class="text-danger fs-14 mb-4">Don't have an account?
        <a href="{{ route('register') }}" class="fw-semibold text-dark ms-1">Sign Up !</a>
    </p>
</x-layouts.auth>
