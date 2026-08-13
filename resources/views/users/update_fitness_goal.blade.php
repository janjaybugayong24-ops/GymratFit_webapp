@extends("layouts.layouts")

@section("title", "Update Goal")

@section("content")
<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Tell us what is your goal?</h2>
                <p class="text-muted small">Help us customize your ultimate training and nutrition program.</p>
            </div>

            <form id="update_fitness_goal">
                @csrf 

                <input type="hidden" name="userInfo_id" id="userInfo_id" value="{{$fitness_goal->userInfo_Id}}">

                  <input type="hidden" name="user_id" id="user_id" value="{{Auth::user()->id}}">

                <div class="mb-4">
                    <label for="goal" class="form-label fw-semibold text-secondary small">Select your path</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="goal" id="goal">
                        <option value="{{$fitness_goal->goal}}">What is your Goal?</option>
                        <option value="lose_weight">Lose weight</option>
                        <option value="gain_weight">Gain weight</option>
                         <option value="gain_muscle">Gain muscle</option>
                        <option value="maintain_weight">Maintain weight</option>
                        <option value="strength">Strength</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="goal_error"></div>
                </div>

                <div class="mb-4">
                    <label for="reason" class="form-label fw-semibold text-secondary small">Why is this your goal</label>
                    <textarea class="form-control py-3 px-3 fs-6 rounded-3 border-light-subtle" name="reason" id="reason" rows="4" placeholder="Tell us a little about your motivation...">{{$fitness_goal->reason}}</textarea>
                    <div class="text-danger error-text small mt-1 fw-medium" id="reason_error"></div>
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



