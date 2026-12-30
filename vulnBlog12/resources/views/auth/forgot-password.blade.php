<x-layouts.app title="Forgot password">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 p-4">
                    <div class="card-body">
                        <h2 class="mb-4 fw-bold text-primary text-center">Forgot your password?</h2>
                        @if(session('status'))
                        <div class="alert alert-success" role="alert">{{session('status')}}</div>
                        @endif
                        <form action="{{route('password.email')}}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control rounded-pill" id="email" placeholder="Enter your email" name="email" value="{{old('email')}}" required autofocus>
                                @error('email')
                                <div class="text-danger mt-1">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Send reset link</button>
                                <a href="{{route('login')}}" class="text-primary fw-semibold">Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
