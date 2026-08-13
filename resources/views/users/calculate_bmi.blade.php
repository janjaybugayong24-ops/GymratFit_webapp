@extends("layouts.layouts")

@section("title","BMI Calculator")

@section("content")

<div class="container py-5">

    <div class="bmi-header text-center mb-5">

        <div class="bmi-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <h2 class="mt-4 text-white">BMI Calculator</h2>

        <p class="text-muted">
            Calculate your Body Mass Index and monitor your overall health.
        </p>

    </div>

    <div class="row g-4">

        <!-- LEFT SIDE -->

        <div class="col-lg-7">

            <div class="bmi-card p-5">

                <div class="card-header">

                    <h3 class="text-white">
                        <i class="fa-solid fa-calculator me-2 "></i>
                        Calculate BMI
                    </h3>

                </div>

                <div class="card-body m-4">

                    <form id="calculate_bmi">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label">
                                Height (cm)
                            </label>

                            <input
                                type="number"
                                class="form-control bmi-input"
                                id="height"
                                name="height"
                                value="{{ $user_information->height }}"
                                placeholder="Enter height">
                        </div>
                         <div class="text-danger error-text small mt-1 fw-medium" id="height_error"></div>

                        <div class="mb-4">

                            <label class="form-label">
                                Weight (kg)
                            </label>

                            <input
                                type="number"
                                class="form-control bmi-input"
                                id="weight"
                                name="weight"
                                value="{{ $user_information->weight }}"
                                placeholder="Enter weight">
                        </div>
                          <div class="text-danger error-text small mt-1 fw-medium" id="weight_error"></div>

                        <button
                            class="btn bmi-btn text-white"
                            type="submit">

                            <i class="fa-solid fa-calculator me-2"></i>

                            Calculate BMI

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="col-lg-5">

            <div class="result-card">

                <small class="result-title">

                    YOUR BMI

                </small>

                <h1 id="bmi_result">

                    --

                </h1>

                <span id="bmi_status" class="status-badge">

                </span>

                <div class="recommendation">

                    <h6>

                        Recommendation

                    </h6>

                    <p id="recommendation_text">

                        Enter your height and weight to calculate your BMI.

                    </p>

                </div>

                <div class="bmi-table text-white">

                    <h5>

                        BMI Classification

                    </h5>

                    <table class="table table-dark table-borderless align-middle mb-0">

                        <thead>

                            <tr>

                                <th>BMI Value</th>

                                <th>Classification</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr id="underweight">

                                <td>Less than 18.5</td>

                                <td>Underweight</td>

                            </tr>

                            <tr id="healthy">

                                <td>18.5 - 24.9</td>

                                <td>Healthy Weight</td>

                            </tr>

                            <tr id="overweight">

                                <td>25.0 - 29.9</td>

                                <td>Overweight</td>

                            </tr>

                            <tr id="obese">

                                <td>Greater than 30.0</td>

                                <td>Obesity</td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection