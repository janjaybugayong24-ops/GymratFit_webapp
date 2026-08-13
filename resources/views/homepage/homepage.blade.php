@extends("layouts.layouts")

@section("title", "Homepage")

@section("content")

<section class="hero-section">

    <div class="hero-overlay">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1>
                    BE HEALTHY.<br>
                    <span>BE READY.</span>
                </h1>

                <p>
                    Build muscle, lose weight and stay motivated with
                    GymratFit.
                </p>

                <div class="mt-4">

                    <a  class="btn btn-outline-warning btn-lg me-3">
                        Start workout
                    </a>

                    <a href="{{route('Userview.info', Auth::user()->id)}}" class="btn btn-outline-light btn-lg">
                        View-Information
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<div class="container mt-5">

<div class="row g-4">

<div class="col-lg-3">

<div class="dashboard-card">

<h2>25</h2>

<p>Completed Workouts</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card">

<h2>1850</h2>

<p>Calories Today</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card">

<h2>72 kg</h2>

<p>Current Weight</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card">

<h2>82%</h2>

<p>Goal Progress</p>

</div>

</div>

</div>

</div>

<div class="row mt-5 g-4">

 
<div class="row mt-5 g-4">

    <!-- Workout -->
    <div class="col-md-3">
        <a href="{{route('user.workout.plan',  $user_information->id)}}" class="text-decoration-none text-dark">
            <div class="action-card">
                <i class="fa-solid fa-dumbbell"></i>
                <h4>Workout Plan</h4>
            </div>
        </a>
    </div>

    <!-- Meal Plan -->
    <div class="col-md-3">
        <a href="{{route('users.view.meal.plan',$user_information->id )}}" class="text-decoration-none text-dark">
            <div class="action-card">
                <i class="fa-solid fa-utensils"></i>
                <h4>Meal Plan</h4>
            </div>
        </a>
    </div>

    <!-- Progress -->
    <div class="col-md-3">
        <a href="" class="text-decoration-none text-dark">
            <div class="action-card">
                <i class="fa-solid fa-chart-line"></i>
                <h4>Progress</h4>
            </div>
        </a>
    </div>

    <!-- BMI -->
    <div class="col-md-3">
        <a href="{{route('show.bmi',$user_information->id)}}" class="text-decoration-none text-dark">
            <div class="action-card">
                <i class="fa-solid fa-heart-pulse"></i>
                <h4>BMI</h4>
            </div>
        </a>
    </div>

</div>

</div>
</div>


@endsection