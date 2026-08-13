@extends("layouts.layouts")

@section("title", "Get started")

@section("content")
<div class="d-flex justify-content-center align-items-center vh-100">

  <div class="card bg-dark text-white border-secondary shadow-lg p-3" style="max-width: 700px; width: 100%; border-radius: 12px;">
    
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="d-flex align-items-center gap-2">
        <span>💪</span>
        <h6 class="text-uppercase fw-bold text-success m-0" style="font-size: 0.85rem; letter-spacing: 1px;">GymratFit Message</h6>
      </div>
      <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill" style="font-size: 0.75rem;">Fitness</span>
    </div>

    <div class="my-2">
      <h4 class="fw-bold text-white mb-2">We are ready to help you!</h4>
      <p class="text-secondary m-0" style="font-size: 0.95rem; line-height: 1.4;">
        Welcome to your GymratFit workspace. Your current training split is performing 12% higher than last week. Please update your PR tracking stats, but first i want you to create your personal information so i basically i will get your personal information and base to that.
      </p>
    </div>

    <div class="d-flex justify-content-end mt-3">
       <a class="btn btn-success" href="{{url('/user/create-information/'.Auth::user()->id)}}">Create Information</a>
    </div>

  </div>

</div>

@endsection