@extends("admin_layouts.admin_layouts")

@section("title", "Update Meal Plan")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">

            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Create your Account</h2>
                <p class="text-muted small">Want to be healthy than ever? now it't time to get better!</p>
            </div>

            <form id="update_meal_plan">
                @csrf 
                 <input type="hidden" name="userInfo_id" id="userInfo_id" value="{{$user_information->id}}">

                 <div class="mb-4">
                    <label for="meal_type" class="form-label fw-semibold text-secondary small">Select Meal type</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="meal_type" id="meal_type">
                        <option value="{{$meal_plan->meal_type}}">Select Meal Type</option>
                        <option value="Breakfast">Breakfast</option>
                        <option value="Lunch">Lunch</option>
                        <option value="Dinner">Dinner</option>
                        <option value="Snack">Snack</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="meal_type_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="calories" class="form-label fw-semibold text-secondary small">Calories</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="calories" id="calories" value="{{$meal_plan->calories}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="calories_error"></div>
                </div>


                <div class="mb-4">
                    <label for="sets" class="form-label fw-semibold text-secondary small">Protein</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="protein" id="protein" value="{{$meal_plan->protein}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="protein_error"></div>
                </div>

                <div class="mb-4">
                    <label for="reps" class="form-label fw-semibold text-secondary small">Fats</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="fats" id="fats" value="{{$meal_plan->fats}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="fats_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="rest_time" class="form-label fw-semibold text-secondary small">Carbs</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="carbs" id="carbs" value="{{$meal_plan->carbs}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="carbs_error"></div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm text-uppercase tracking-wide fs-6">
                        Update Meal-Plan
                    </button>
                </div>
            </form>


        </div>
    </div>
</div>
@endsection