<x-layouts.app title="Reset password">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 p-4">
                    <div class="card-body">
                        <h2 class="mb-4 fw-bold text-primary text-center">Reset your password</h2>
                        <form action="{{route('password.update')}}" method="POST">
                            @csrf
                            <input type="hidden" name="token" value="{{$request->route('token')}}">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control rounded-pill" id="email" name="email" value="{{old('email', $request->email)}}" required>
                                @error('email')
                                <div class="text-danger mt-1">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">New password</label>
                                <input type="password" class="form-control rounded-pill" id="password" name="password" required autofocus>
                                @error('password')
                                <div class="text-danger mt-1">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm password</label>
                                <input type="password" class="form-control rounded-pill" id="password_confirmation" name="password_confirmation" required>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Reset password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
