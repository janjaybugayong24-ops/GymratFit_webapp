@extends("admin_layouts.admin_layouts")

@section("title", "Update-Meal")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">

            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Create your Account</h2>
                <p class="text-muted small">Want to be healthy than ever? now it't time to get better!</p>
            </div>

            <form id="update_meals">
                @csrf 
                 <input type="hidden" name="meal_plan_id" id="meal_plan_id" value="{{$meal_plan->id}}">


                  <div class="mb-4">
                    <label for="meal_name" class="form-label fw-semibold text-secondary small">Meal Name</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="meal_name" id="meal_name" value="{{$meals->meal_name}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="meal_name_error"></div>
                </div>


                <div class="mb-4">
                    <label for="serving" class="form-label fw-semibold text-secondary small">Serving</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="serving" id="serving" value="{{$meals->serving}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="serving_error"></div>
                </div>

                <div class="mb-4">
                    <label for="calories" class="form-label fw-semibold text-secondary small">Calories</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="calories" id="calories" value="{{$meals->calories}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="calories_error"></div>
                </div>

                 <div class="mb-4">
                    <label for="protein" class="form-label fw-semibold text-secondary small">Protein</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="protein" id="protein" value="{{$meals->protein}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="protein_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="fats" class="form-label fw-semibold text-secondary small">Fats</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="fats" id="fats" value="{{$meals->fats}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="fats_error"></div>
                </div>


                 <div class="mb-4">
                    <label for="carbs" class="form-label fw-semibold text-secondary small">Carbs</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="carbs" id="carbs" value="{{$meals->carbs}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="carbs_error"></div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm text-uppercase tracking-wide fs-6">
                        Update Meal
                    </button>
                </div>
            </form>


        </div>
    </div>
</div>
@endsection