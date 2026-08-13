@extends("admin_layouts.admin_layouts")

@section("title", "Update Workout plan")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">

            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Create your Account</h2>
                <p class="text-muted small">Want to be healthy than ever? now it't time to get better!</p>
            </div>

            <form id="update_workout_plan">
                @csrf 
                 <input type="hidden" name="userInfo_id" id="userInfo_id" value="{{$workout_plan->userInfo_id}}">
                    <input type="hidden" name="workout_plan_id" id="workout_plan_id" value="{{$workout_plan->id}}">

                <div class="mb-4">
                    <label for="workout_day" class="form-label fw-semibold text-secondary small">Select Workout Day</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="workout_day" id="workout_day">
                        <option value="{{$workout_plan->workout_day}}">Select Day</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="workout_day_error"></div>
                </div>

                <div class="mb-4">
                    <label for="duration" class="form-label fw-semibold text-secondary small">Duration</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="duration" id="duration" value="{{$workout_plan->duration}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="duration_error"></div>
                </div>

                    <div class="mb-4">
                    <label for="workout_day" class="form-label fw-semibold text-secondary small">Select Plan Name</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="plan_name" id="plan_name">
                        <option value="{{$workout_plan->plan_name}}">Select Plan</option>
                        <option value="lean_Bulking">Lean Bulking</option>
                        <option value="dirty_Bulking">Dirty Bulking</option>
                        <option value="cutting">Cutting</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="plan_name_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="workout_day" class="form-label fw-semibold text-secondary small">Select Diffciulty</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="difficulty" id="difficulty">
                        <option value="{{$workout_plan->difficulty}}">Select Difficulty</option>
                        <option value="Easy">Easy</option>
                        <option value="Medium">Medium</option>
                        <option value="Hard">Hard</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="difficulty_error"></div>
                </div>

                    <div class="mb-4">
                    <label for="workout_day" class="form-label fw-semibold text-secondary small">Select Workout Location</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="workout_location" id="workout_location">
                        <option value="{{$workout_plan->workout_location}}">Select Location</option>
                        <option value="Home">Home</option>
                        <option value="Gym">Gym</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="workout_location_error"></div>
                </div>

                 <div class="mb-4">
                    <label for="tips" class="form-label fw-semibold text-secondary small">Tips</label>
                    <textarea class="form-control py-3 px-3 fs-6 rounded-3 border-light-subtle" name="tips" id="tips" rows="4" placeholder="Tell a bro some tips...">{{$workout_plan->tips}}</textarea>
                    <div class="text-danger error-text small mt-1 fw-medium" id="tips_error"></div>
                </div>


                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm text-uppercase tracking-wide fs-6">
                        Submit & Continue
                    </button>
                </div>
            </form>


        </div>
    </div>
</div>
@endsection