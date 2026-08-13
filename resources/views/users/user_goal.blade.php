@extends("layouts.layouts")

@section("title", "Goal")

@section("content")
<div class="d-flex justify-content-center align-items-center vh-100">

  <div class="card bg-dark text-white border-secondary shadow-lg p-3" style="max-width: 700px; width: 100%; border-radius: 12px;">
    
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="d-flex align-items-center gap-2">
        <span>💪</span>
        <h6 class="text-uppercase fw-bold text-success m-0" style="font-size: 0.85rem; letter-spacing: 1px;">GymratFit Goals</h6>
      </div>
      <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill" style="font-size: 0.75rem;">Fitness</span>
    </div>

    <div class="my-2">
      <h4 class="fw-bold text-white mb-2">Hey {{$user->firstname}}</h4>
      <p class="text-secondary m-0" style="font-size: 0.95rem; line-height: 1.4;">
       Hello brodie, we would like to know what is your goal to help us customize your ultimate training and nutrition program 💪
      </p>
    </div>

    <div class="d-flex justify-content-end mt-3">
       <a class="btn btn-success" href="{{route('create.goal',Auth::user()->id)}}">Create your Goal</a>
    </div>

  </div>

</div>

@endsection

