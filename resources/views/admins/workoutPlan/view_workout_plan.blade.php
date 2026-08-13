@extends("admin_layouts.admin_layouts")

@section("title", "View Workout plan")

@section("content")

<div class="container py-5">

    <div class="row g-4">

        @foreach($user_workout_plan as $plan)
        <div class="col-lg-4 col-md-6">
            <div class="workout-card">

                <div class="card-top">
                   <span class="plan-badge">{{ ucwords(str_replace('_',' ',$plan->plan_name)) }}</span>
                    <span class="day-badge">{{$plan->workout_day}}</span>
                </div>

                <div class="duration-box">
                    <div class="duration-number">{{$plan->duration}}</div>
                    <div class="duration-text">Minutes</div>
                </div>

                <div class="details">
                    <div class="detail-item">
                        <span>💪 Difficulty</span>
                        <strong>{{$plan->difficulty}}</strong>
                    </div>

                    <div class="detail-item">
                        <span>📍 Location</span>
                        <strong>{{$plan->workout_location}}</strong>
                    </div>
                </div>

                <div class="tips-box">
                    💡 {{$plan->tips}}
                </div>

                  <a href="{{route('create.exercise', $plan->id)}}" class="btn  btn-lg btn-outline-primary fw-semibold shadow-sm w-100">  <i class="fa-solid fa-plus"></i> Create Exercises</a>

                  <a href="{{route('view.exercise', $plan->id)}}" class="btn btn-lg btn-outline-success  fw-semibold shadow-sm w-100 mt-2"> <i class="fa-solid fa-eye"></i>  View Exercises</a>

                   <a href="{{route('edit.workout.plan', $plan->id)}}" class="btn btn-lg  btn-outline-warning fw-semibold shadow-sm w-100 mt-2"> <i class="fa-solid fa-pen"></i> Edit Workout Plan</a>

            </div>
        </div>
        @endforeach


            </div>
        </div>

@endsection