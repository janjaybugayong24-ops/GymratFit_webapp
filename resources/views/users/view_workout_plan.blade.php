@extends("layouts.layouts")

@section("title", "Your-Workout-Plan")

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

                  <a href="{{route('user.view.exercise', $plan->id)}}" class="btn btn-outline-primary w-100 mt-2">View Exercises</a>

            </div>
        </div>
        @endforeach


            </div>
        </div>

@endsection