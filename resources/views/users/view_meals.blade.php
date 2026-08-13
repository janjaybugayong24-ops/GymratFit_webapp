@extends("layouts.layouts")

@section("title","View Meals")

@section("content")

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="meal-title">🍽️ Meal Plan</h1>
        <p class="text-muted">
            Healthy Meals & Nutrition Information
        </p>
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

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection