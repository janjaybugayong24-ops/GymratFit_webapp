@extends("layouts.layouts")

@section("title", "Send email")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100">

          <div class="row border rounder-5 p-3 bg-white shadow box-area">

               <div class="col-md-10 right-box">
                
                  <div class="row align-items-center">

                         <div class="header-text mb-4">
                          <h2>Hello, Customer</h2>
                          <p>Enter your email</p>
                         </div>
                          <form id="forgetPassword" novalidate>
                          @csrf 
                         <div class="input-group mb-3">
                               <input type="email" name="email"  id="email"  class="form-control form-control-lg bg-light fs-6" required value="{{old('email')}}" placeholder="Email">
                         </div>
                               
                           <div class="input-group mb-3">
                             <button class="btn btn-lg btn-primary w-100 fs-6" >Submit</button>
                           </div>

                          <strong class="text-danger error-text email_error" id="email_error"></strong>
                           
                          </form>
                   </div >
               </div>
          </div>
     </div>
@endsection
