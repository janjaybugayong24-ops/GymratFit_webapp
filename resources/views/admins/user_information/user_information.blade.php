@extends("admin_layouts.admin_layouts")

@section("title", "User Information")

@section("content")

<div class="container py-5">

    <div class="card border-0 shadow-lg rounded-4">

        <div class="card-body p-5">


            <div class="row">
                <!-- LEFT -->
                <div class="col-lg-4 text-center border-end">

                    <img src="{{asset('images/homepage/'.$user_information->profile_photo)}}"
                         class="rounded-circle shadow"
                         style="width:180px;height:180px;object-fit:cover;">

                    <h2 class="fw-bold mt-4">
                        {{$user_information->firstname}} {{$user_information->lastname}}
                    </h2>

                    <p>
                        GymRatFit Member
                    </p>

                    <span class="badge bg-success px-3 py-2">
                         {{$user_information->experience_type}}
                    </span>

                    <span class="badge bg-primary px-3 py-2">
                          {{$user_information->body_type}}
                    </span>

                </div>

                <!-- RIGHT -->
                <div class="col-lg-8">

                    <!-- Contact -->

                    <h4 class="fw-bold border-bottom pb-2">
                        📱 Contact Information
                    </h4>

                    <div class="row mt-4">

                         <div class="col-md-4 mb-3">
                            <strong>Phone Number</strong>
                            <p> {{$user_information->phone_number}}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <strong>Age</strong>
                            <p>{{$user_information->age}}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <strong>Gender</strong>
                            <p>{{$user_information->gender}}</p>
                        </div>

                    </div>

                    <!-- Metrics -->

                    <h4 class="fw-bold border-bottom pb-2 mt-4">
                        📊 Body Metrics
                    </h4>

                    <div class="row mt-4">

                        <div class="col-md-4">

                            <div class="card shadow-sm rounded-4 text-center">

                                <div class="card-body">

                                    <h6>📏 Height</h6>

                                    <h2 class="text-primary fw-bold">
                                        {{$user_information->height}}
                                    </h2>

                                    <small>cm</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card shadow-sm rounded-4 text-center">

                                <div class="card-body">

                                    <h6>⚖ Weight</h6>

                                    <h2 class="text-success fw-bold">
                                         {{$user_information->weight}}
                                    </h2>

                                    <small>kg</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card shadow-sm rounded-4 text-center">

                                <div class="card-body">

                                    <h6>🔥 Body Fat</h6>

                                    <h2 class="text-danger fw-bold">
                                         {{$user_information->body_fat}}
                                    </h2>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Fitness -->

                    <h4 class="fw-bold border-bottom pb-2 mt-5">
                        🏋 Fitness Profile
                    </h4>

                    <div class="row mt-4">

                        <div class="col-md-4">

                            <div class="card bg-light border-0 rounded-4">

                                <div class="card-body">

                                    <small class="global_small">
                                        Body Type
                                    </small>

                                    <h5 class="fw-bold">
                                           {{$user_information->body_type}}
                                    </h5>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card bg-light border-0 rounded-4">

                                <div class="card-body">

                                    <small  class="global_small">
                                        Experience
                                    </small>

                                    <h5 class="fw-bold">
                                          {{$user_information->experience_type}}
                                    </h5>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card bg-light border-0 rounded-4">

                                <div class="card-body">

                                    <small  class="global_small">
                                        Activity
                                    </small>

                                    <h5 class="fw-bold">
                                          {{$user_information->activity_type}}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                    <h4 class="fw-bold border-bottom pb-2 mt-5">
                        📷 Current Physique
                    </h4>

                    <div class="text-center mt-4">

                        <img src="{{asset('images/homepage/'.$user_information->physique_photo)}}"
                             class="img-fluid rounded-4 shadow">

                    </div>

                    <h4 class="fw-bold border-bottom pb-2 mt-5">
    🎯 Fitness Goal
</h4>

<div class="card shadow border-0 rounded-4 mt-4">

    <div class="card-body p-4">

        <div class="d-flex align-items-center mb-4">

            <div class="display-4 me-3">
                🎯
            </div>

            <div>

                <h5 class="fw-bold mb-1">
                    {{ ucwords(str_replace('_',' ',$user_information->fitness_goal->goal)) }}
                </h5>

                <small>
                    Your current fitness objective
                </small>

            </div>

        </div>

        <hr>

        <h6 class="fw-bold">
           Your Reason
        </h6>
        
        <p class="fs-6">
           <strong> {{ $user_information->fitness_goal->reason }}</strong>
        </p>

    </div>

</div>


                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-5">

                        <a href="{{url('/admin/view/workout-plan/'.$user_information->id)}}" class="btn btn-outline-primary me-3 px-4">
                            View Workout-Plan
                        </a>

                        <a href="{{route('view.meal_plan', $user_information->id)}}" class="btn btn-outline-success me-3 px-4">View Meal-Plan</a>

                        <a class="btn btn-outline-success me-3 px-4" href="{{url('admin/create/workout-plan/'.$user_information->id)}}">
                            Create Workout Plan
                        </a>

                         <a href="{{route('create.meal_plan', $user_information->id)}}" class="btn btn-outline-primary me-3 px-4">Create Meal-Plan</a>



                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection