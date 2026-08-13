@extends("admin_layouts.admin_layouts")

@section("title", "Meal Plan View")

@section("content")

<div class="container py-5">

    <h2 class="text-center fw-bold mb-5 meal-title">
        🍽️ Meal Plan For {{$user->firstname}} {{$user->lastname}}
    </h2>

    <div class="row g-4">

         @foreach ($meal_plan_data as $meal_plan )

        <div class="col-lg-6">

            <div class="meal-card mid-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="meal-badge bg-warning text-dark">
                        🌞 {{$meal_plan->meal_type}}
                    </span>

                    <span class="calories">
                         {{$meal_plan->calories}} kcal
                    </span>
                </div>

                <div class="row text-center mt-4">

                    <div class="col-4">
                        <div class="nutrition protein">
                            <h5> {{$meal_plan->protein}}g</h5>
                            <small>Protein</small>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="nutrition carbs">
                            <h5> {{$meal_plan->carbs}}g</h5>
                            <small>Carbs</small>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="nutrition fats">
                            <h5> {{$meal_plan->fats}}</h5>
                            <small>Fats</small>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 ">
                    <a href="{{route('create.meals', $meal_plan->id)}}" class="btn btn-outline-primary me-3 px-4">Create Meal</a>
                    
                     <a href="{{route('view.meals', $meal_plan->id)}}" class="btn btn-outline-primary me-3 px-4">View Meal</a>

                      <a href="{{route('edit.meal.plan', $meal_plan->userInfo_id)}}" class="btn btn-outline-primary me-3 px-4 ">Edit Meal Plan</a>
                </div>
                
            </div>
        </div>
        @endforeach

    </div>

</div>


@endsection