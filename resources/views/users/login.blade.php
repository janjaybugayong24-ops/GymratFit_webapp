@extends("layouts.layouts")

@section("title", "Login")

@section("content")


  <div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Login your Account</h2>
                <p class="text-muted small">Help us customize your ultimate training and nutrition program.</p>
            </div>

            <form id="login">
                @csrf 

                <div class="mb-4">
                    <label for="goal" class="form-label fw-semibold text-secondary small">Email</label>
                     <input type="email" class="form-control form-control-lg bg-light fs-6" name="email" id="email" value="{{old('email')}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="email_error"></div>
                </div>

                <div class="mb-4">
                    <label for="reason" class="form-label fw-semibold text-secondary small">Password</label>

                     <input type="password" class="form-control form-control-lg bg-light fs-6 mb-2" name="password" id="password">

                     <input type="checkbox" id="show_hide">
                     <label class="form-label fw-semibold text-secondary small">Show Password</label>
                    <div class="text-danger error-text small mt-1 fw-medium" id="password_error"></div>
                </div>

                   <div class="input-group mb-5 d-flex justify-content-between">

                               <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="formCheck">
                                <label for="formCheck" class="form-check-label text-secondary "><small>Remember Me</small></label>

                               </div>

                            <div class="forgot">
                            <small> <a href="{{route('user_forget_password')}}">Forget Password?</a><br></small>
                          </div>

                          </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm text-uppercase tracking-wide fs-6">
                        Login & Continue
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection