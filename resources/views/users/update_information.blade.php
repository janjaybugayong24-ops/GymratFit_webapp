@extends("layouts.layouts")

@section("title", "Update Information")

@section("content")

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 600px;">
        
        <div class="bg-primary" style="height: 6px;"></div>

        <div class="card-body p-4 p-sm-5 bg-white">

            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-2">Hello, Kindly Create your Account</h2>
                <p class="text-muted small">Want to be healthy than ever? now it't time to get better!</p>
            </div>

            <form id="update_user_information"  enctype="multipart/form-data">
                @csrf 

                 <input type="hidden" name="user_id" id="user_id" value="{{Auth::user()->id}}">

                 <div class="mb-4">
                    <label for="firstname" class="form-label fw-semibold text-secondary small">Firstname</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="firstname" id="firstname" value="{{$user_information->firstname}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="firstname_error"></div>
                </div>

                <div class="mb-4">
                    <label for="lastname" class="form-label fw-semibold text-secondary small">Lastname</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="lastname" id="lastname" value="{{$user_information->lastname}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="lastname_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="age" class="form-label fw-semibold text-secondary small">Age</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="age" id="age" value="{{$user_information->age}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="age_error"></div>
                </div>


                  <div class="mb-4">
                    <label for="height" class="form-label fw-semibold text-secondary small">Height</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="height" id="height"  value="{{$user_information->height}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="height_error"></div>
                </div>

                <div class="mb-4">
                    <label for="weight" class="form-label fw-semibold text-secondary small">Weight</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="weight" id="weight"  value="{{$user_information->weight}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="weight_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="body_fat" class="form-label fw-semibold text-secondary small">Body-Fat %</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="body_fat" id="body_fat"  value="{{$user_information->body_fat}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="body_fat_error"></div>
                </div>

                 <div class="mb-4">
                    <label for="phone_number" class="form-label fw-semibold text-secondary small">Phone#</label>
                       <input type="text" class="form-control form-control-lg bg-light fs-6" name="phone_number" id="phone_number"  value="{{$user_information->phone_number}}">
                    <div class="text-danger error-text small mt-1 fw-medium" id="phone_number_error"></div>
                </div>


                 <div class="mb-4">
                    <label for="goal" class="form-label fw-semibold text-secondary small">Select your Gender</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="gender" id="gender">
                        <option value="{{$user_information->gender}}">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="gender_error"></div>
                </div>

                 <div class="mb-4">
                    <label for="goal" class="form-label fw-semibold text-secondary small">Select your Body Type</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="body_type" id="body_type">
                       <option value="{{$user_information->body_type}}">Select Body Type</option>
                       <option value="Skinny">Skinny-Type</option>
                       <option value="skinny_fat">Skinny-Fat-Type</option>
                       <option value="bulky">Bulky-Type</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="body_type_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="experience_type" class="form-label fw-semibold text-secondary small">Select your Experience Type</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="experience_type" id="experience_type">
                      <option value="{{$user_information->experience_type}}">Select Experience Type</option>
                        <option value="Beginner">Begginer</option>
                        <option value="Intermidiate">Intermidiate</option>
                        <option value="Advanced" >Advanced</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="experience_type_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="activity_type" class="form-label fw-semibold text-secondary small">Select your Activity Type</label>
                    <select class="form-select form-select-lg py-3 fs-6 rounded-3 border-light-subtle" name="activity_type" id="activity_type">
                      <option value="{{$user_information->activity_type}}">Select Experience Type</option>
                       <option value="Beginner">Begginer</option>
                        <option value="Intermidiate">Intermidiate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                    <div class="text-danger error-text small mt-1 fw-medium" id="activity_type_error"></div>
                </div>

                <div class="mb-4">
                    <label for="profile_photo" class="form-label fw-semibold text-secondary small">Upload profile-photo</label>
                   <input type="file" id="profile_photo" class="form-control form-control-lg bg-light fs-6" name="profile_photo" value="{{$user_information->profile_photo}}" accept="image/jpeg, image/png, image/jpg, image/webp">

                   <div class="d-flex justify-content-center mt-4 mb-3">
                   <img src="/images/homepage/{{$user_information->profile_photo}}" class="image" id="profile">
                   </div>

                    <div class="text-danger error-text small mt-1 fw-medium" id="profile_photo_error"></div>
                </div>

                  <div class="mb-4">
                    <label for="physique_photo" class="form-label fw-semibold text-secondary small">upload physique-photo</label>
                   <input type="file" id="physique_photo" class="form-control form-control-lg bg-light fs-6" name="physique_photo" accept="image/jpeg, image/png, image/jpg, image/webp">

                   <div class="d-flex justify-content-center mt-4 mb-3">
                   <img src="/images/homepage/{{$user_information->physique_photo}}" class="image" id="physique">
                   </div>

                    <div class="text-danger error-text small mt-1 fw-medium" id="physique_photo_error"></div>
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