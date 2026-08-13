@extends("admin_layouts.admin_layouts")

@section("title", "View-Meal")

@section("content")

<div class="container py-5">

    <div class="row g-4 p-3">
          @foreach($exercise_data as $exercise)
        <div class="col-lg-4 col-md-6">
            <div class="exercise-card">

                <div class="exercise-header">
                    <span class="muscle">{{$exercise->exercise_name}}</span>
                    <span class="weight">{{$exercise->weight}} KG</span>
                </div>

                <strong>Target Muscle: {{$exercise->target_muscle}}</strong>

                <div class="exercise-info mt-3">

                    <div class="info-box">
                        <h5>Sets</h5>
                        <p>{{$exercise->sets}}</p>
                    </div>

                    <div class="info-box">
                        <h5>Reps</h5>
                        <p>{{$exercise->reps}}</p>
                    </div>

                    <div class="info-box">
                        <h5>Rest</h5>
                        <p>{{$exercise->rest_time}}</p>
                    </div>

                </div>

                  <a href="{{route('edit.exercise', $exercise->workout_plan_id)}}"  class="btn btn-lg text-white btn-outline-warning fw-semibold shadow-sm w-100 mt-3"><i class="fa-solid fa-pen"></i> Edit Exercise</a>

            </div>
        </div>
        @endforeach

    </div>

</div>


@endsection