@extends("admin_layouts.admin_layouts")

@section("title","View Meals")

@section("content")

<div class="container py-5">

    <div class="text-center mb-5">
          <h2 class="text-center fw-bold mb-5 meal-title">
        🍽️ Your Meals 
    </h2>
       
    </div>

    <div class="row g-4">

        @foreach($meal_data as $meal)

        <div class="col-lg-4 col-md-6">

            <div class="meal-card">

                <div class="meal-header">
                    <h3>{{$meal->meal_name}}</h3>

                    <span class="serving">
                        {{$meal->serving}}
                    </span>
                </div>

                <div class="calorie-box">

                    <span class="cal-number">
                        {{$meal->calories}}
                    </span>

                    <span class="cal-text">
                        Calories
                    </span>

                </div>

                <div class="macro-grid">

                    <div class="macro protein">

                        <h5>{{$meal->protein}}g</h5>
                        <small>Protein</small>

                    </div>

                    <div class="macro carbs">

                        <h5>{{$meal->carbs}}g</h5>
                        <small>Carbs</small>

                    </div>

                    <div class="macro fats">

                        <h5>{{$meal->fats}}g</h5>
                        <small>Fats</small>

                    </div>     
                </div>
                 <div class="text-center mt-4">
                 <a href="{{route('edit.meals', $meal->meal_plan_id)}}" class="btn btn-outline-primary me-3 px-3 "> <i class="fa-solid fa-pen me-2"></i>Edit Meal</a>     
                 </div>      
                       

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection