@extends("layouts.layouts")

@section("title", "Reset-Password")

@section("content")


<div class="container d-flex justify-content-center align-items-center min-vh-100">

          <div class="row border rounder-5 p-3 bg-white shadow box-area">

               <div class="col-md-10 right-box">

                  <div class="row align-items-center">

                         <div class="header-text mb-4">
                          <h2>Hello, Customer</h2>
                          <p>Create new Password</p>
                         </div>
                          <form id="resetPassword" novalidate>
                          @csrf 

                         <div class="input-group mb-3">
                               <input type="password" name="password"  id="password" class="form-control form-control-lg bg-light fs-6" required placeholder="Password">
                         </div>

                         <div class="input-group mb-3">
                               <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-lg bg-light fs-6" required placeholder="Confirm Password">
                         </div>

                         <input type="hidden" id="email" name="email" value="{{$email}}">
                         <input type="hidden" id="token" name="token" value="{{$token}}">

                          <strong class="text-danger error-text password_error" id="password_error"></strong>
                          <strong class="text-danger error-text password_confirmation_error" id="confirm_password_error"></strong>

                               
                           <div class="input-group mb-3">
                             <button class="btn btn-lg btn-primary w-100 fs-6" formnovalidate>Reset</button>
                           </div>

                           <div class="mb-3">
                              <span class="text-danger error-text reser_password_error"></span>
                           </div>
                          </form>
                   </div >
               </div>
          </div>
     </div>
@endsection
