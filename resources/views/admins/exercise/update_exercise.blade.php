@extends("admin_layouts.admin_layouts")

@section("title", "Update Exercise")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">

            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Create your Account</h2>
                <p class="text-muted small">Want to be healthy than ever? now it't time to get better!</p>
            </div>

            <form id="update_exercises">
                @csrf 
                 <input type="hidden" name="workout_plan_id" id="workout_plan_id" value="{{$workout_plan->id}}">

                 <div class="mb-4">
                    <label for="exercise_name" class="form-label fw-semibold text-secondary small">Exercise Name</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="exercise_name" id="exercise_name" value="{{$exercise_data->exercise_name}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="exercise_name_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="target_muscle" class="form-label fw-semibold text-secondary small">Target Muscle</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="target_muscle" id="target_muscle" value="{{$exercise_data->target_muscle}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="target_muscle_error"></div>
                </div>


                <div class="mb-4">
                    <label for="basic_muscles" class="form-label fw-semibold text-secondary small">Select Muscles Area</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="basic_muscles" id="basic_muscles">
                        <option value="{{$exercise_data->basic_muscles}}">Select Muscle</option>
                        <option value="Chest">Chest</option>
                        <option value="Back">Back</option>
                        <option value="Shoulder">Shoulder</option>
                        <option value="Bicep">Bicep</option>
                        <option value="Traps">Traps</option>
                        <option value="Forearm">Forearm</option>
                        <option value="Abs">Abs</option>
                        <option value="Leg">Leg</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="basic_muscles_error"></div>
                </div>

                <div class="mb-4">
                    <label for="sets" class="form-label fw-semibold text-secondary small">Sets</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="sets" id="sets" value="{{$exercise_data->sets}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="sets_error"></div>
                </div>

                <div class="mb-4">
                    <label for="reps" class="form-label fw-semibold text-secondary small">Reps</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="reps" id="reps" value="{{$exercise_data->reps}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="reps_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="rest_time" class="form-label fw-semibold text-secondary small">Rest Time</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="rest_time" id="rest_time" value="{{$exercise_data->rest_time}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="rest_time_error"></div>
                </div>

                <div class="mb-4">
                    <label for="weight" class="form-label fw-semibold text-secondary small">Weight</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="weight" id="weight" value="{{$exercise_data->weight}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="weight_error"></div>
                </div>


                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm text-uppercase tracking-wide fs-6">
                        Update Exercise
                    </button>
                </div>
            </form>


        </div>
    </div>
</div>
@endsection