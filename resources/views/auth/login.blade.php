<x-auth-layout title="Login">
    <div class="row h-100 align-items-center justify-content-center">
        <div class="col-lg-5 col-12">
            <div id="auth-left">
                <div class="auth-logo">
                    <a href="index.html"><img alt="Logo" src="{{asset('assets/compiled/svg/logo.svg')}}"></a>
                </div>
                <h1 class="auth-title">Log in.</h1>
                <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p>

                <form action="{{route('login')}}" method="post" autocomplete="off">
                    @csrf
                    <div class="mb-4">
                        <div class="form-group position-relative has-icon-left">
                            <input name="email" class="form-control form-control-xl" value="{{old('email') ?? ''}}"
                                   placeholder="Email" type="email">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        @error('email')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <div class="form-group position-relative has-icon-left">
                            <input name="password" class="form-control form-control-xl" placeholder="Password"
                                   type="password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        @error('password')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="form-check form-check-lg d-flex align-items-end">
                        <input class="form-check-input me-2" id="flexCheckDefault" type="checkbox" value="">
                        <label class="form-check-label text-gray-600" for="flexCheckDefault">
                            Keep me logged in
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Log in</button>
                </form>
                <div class="text-center mt-5 text-lg fs-4">
                    <p class="text-gray-600">Don't have an account? <a class="font-bold" href="auth-register.html">Sign
                            up</a>.</p>
                    <p><a class="font-bold" href="auth-forgot-password.html">Forgot password?</a>.</p>
                </div>
            </div>
        </div>
    </div>
</x-auth-layout>
