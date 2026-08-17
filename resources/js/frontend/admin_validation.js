class admin_validation {
    constructor() {
        this.workout_day_error = document.getElementById("workout_day_error");
        this.duration_error = document.getElementById("duration_error");
        this.plan_name_error = document.getElementById("plan_name_error");
        this.difficulty_error = document.getElementById("difficulty_error");
        this.workout_location_error = document.getElementById(
            "workout_location_error",
        );
        this.tips_error = document.getElementById("tips_error");

        this.exercise_name_error = document.getElementById(
            "exercise_name_error",
        );
        this.target_muscle_error = document.getElementById(
            "target_muscle_error",
        );
        this.basic_muscles_error = document.getElementById(
            "basic_muscles_error",
        );
        this.sets_error = document.getElementById("sets_error");
        this.reps_error = document.getElementById("reps_error");
        this.rest_time_error = document.getElementById("rest_time_error");
        this.weight_error = document.getElementById("weight_error");

        this.meal_type_error = document.getElementById("meal_type_error");
        this.calories_error = document.getElementById("calories_error");
        this.protein_error = document.getElementById("protein_error");
        this.fats_error = document.getElementById("fats_error");
        this.carbs_error = document.getElementById("carbs_error");

        this.meal_name_error = document.getElementById("meal_name_error");
        this.serving_error = document.getElementById("serving_error");
    }

    update_workout_plan(workout_day_error, plan_name) {}

    error_reset() {
        setTimeout(() => {
            if (this.workout_day_error) {
                this.workout_day_error.textContent = "";
            }
            if (this.duration_error) {
                this.duration_error.textContent = "";
            }
            if (this.plan_name_error) {
                this.plan_name_error.textContent = "";
            }
            if (this.difficulty_error) {
                this.difficulty_error.textContent = "";
            }

            if (this.workout_day_error) {
                this.workout_location_error.textContent = "";
            }
            if (this.tips_error) {
                this.tips_error.textContent = "";
            }
        }, 5000);
    }

    exercise_error_reset() {
        setTimeout(() => {
            if (this.exercise_name_error) {
                this.exercise_name_error.textContent = "";
            }
            if (this.target_muscle_error) {
                this.target_muscle_error.textContent = "";
            }
            if (this.basic_muscles_error) {
                this.basic_muscles_error.textContent = "";
            }
            if (this.sets_error) {
                this.sets_error.textContent = "";
            }

            if (this.reps_error) {
                this.reps_error.textContent = "";
            }
            if (this.rest_time_error) {
                this.rest_time_error.textContent = "";
            }

            if (this.weight_error) {
                this.weight_error.textContent = "";
            }
        }, 5000);
    }

    meal_plan_error_reset() {
        setTimeout(() => {
            if (this.meal_type_error) {
                this.meal_type_error.textContent = "";
            }
            if (this.calories_error) {
                this.calories_error.textContent = "";
            }
            if (this.protein_error) {
                this.protein_error.textContent = "";
            }
            if (this.fats_error) {
                this.fats_error.textContent = "";
            }

            if (this.carbs_error) {
                this.carbs_error.textContent = "";
            }
        }, 5000);
    }

    meal_error_reset() {
        setTimeout(() => {
            if (this.meal_name_error) {
                this.meal_name_error.textContent = "";
            }

            if (this.serving_error) {
                this.serving_error.textContent = "";
            }
            if (this.calories_error) {
                this.calories_error.textContent = "";
            }
            if (this.protein_error) {
                this.protein_error.textContent = "";
            }
            if (this.fats_error) {
                this.fats_error.textContent = "";
            }

            if (this.carbs_error) {
                this.carbs_error.textContent = "";
            }
        }, 5000);
    }

    workout_plan_error(
        workout_day,
        duration,
        plan_name,
        difficulty,
        workout_location,
        tips,
    ) {
        let isValid = true;

        if (!workout_day) {
            this.workout_day_error.textContent =
                "Workout Day field is required";
            isValid = false;
        }

        if (!duration) {
            this.duration_error.textContent = "Duration field is required";
            isValid = false;
        } else if (isNaN(duration)) {
            this.duration_error.textContent =
                "Duration Field Must be a Numbers.";
            isValid = false;
        }
        if (!plan_name) {
            this.plan_name_error.textContent = "Plan Name field is required";
            isValid = false;
        }

        if (!difficulty) {
            this.difficulty_error.textContent = "Difficulty field is required";
            isValid = false;
        }

        if (!workout_location) {
            this.workout_location_error.textContent =
                "Workout Location field is required";
            isValid = false;
        }

        if (!tips) {
            this.tips_error.textContent = "Tips field is required";
            isValid = false;
        }

        return isValid;
    }

    exercises_error(
        exercise_name,
        target_muscle,
        basic_muscles,
        sets,
        reps,
        rest_time,
        weight,
    ) {
        let isValid = true;

        if (!exercise_name) {
            this.exercise_name_error.textContent =
                "Exercise Name field is required";
            isValid = false;
        }

        if (!target_muscle) {
            this.target_muscle_error.textContent =
                "Target Muscle field is required";
            isValid = false;
        }

        if (!basic_muscles) {
            this.basic_muscles_error.textContent =
                "Muscles Area field is required";
            isValid = false;
        }

        if (!sets) {
            this.sets_error.textContent = "Sets field is required";
            isValid = false;
        } else if (isNaN(sets)) {
            this.sets_error.textContent = "Sets field must be Numbers";
            isValid = false;
        }

        if (!reps) {
            this.reps_error.textContent = "Reps field is required";
            isValid = false;
        } else if (isNaN(reps)) {
            this.reps_error.textContent = "Reps field must be Numbers";
            isValid = false;
        }

        if (!rest_time) {
            this.rest_time_error.textContent = "Rest Time field is required";
            isValid = false;
        } else if (isNaN(rest_time)) {
            this.rest_time_error.textContent =
                "Rest Time field must be Numbers";
            isValid = false;
        }

        if (!weight) {
            this.weight_error.textContent = "Weight field is required";
            isValid = false;
        } else if (isNaN(weight)) {
            this.weight_error.textContent = "Weight field must be Numbers";
            isValid = false;
        }

        return isValid;
    }

    meal_plan_error(meal_type, calories, protein, fats, carbs) {
        let isValid = true;

        if (!meal_type) {
            this.meal_type_error.textContent = "Meal type field is required";
            isValid = false;
        }

        if (!calories) {
            this.calories_error.textContent = "Calories field is required";
            isValid = false;
        } else if (isNaN(calories)) {
            this.calories_error.textContent = "Calories field must be Numbers";
            isValid = false;
        }

        if (!protein) {
            this.protein_error.textContent = "protein field is required";
            isValid = false;
        } else if (isNaN(protein)) {
            this.protein_error.textContent = "Protein field must be Numbers";
            isValid = false;
        }

        if (!fats) {
            this.fats_error.textContent = "Fats field is required";
            isValid = false;
        } else if (isNaN(fats)) {
            this.fats_error.textContent = "Fats field must be Numbers";
            isValid = false;
        }

        if (!carbs) {
            this.carbs_error.textContent = "Carbs field is required";
            isValid = false;
        } else if (isNaN(carbs)) {
            this.carbs_error.textContent = "Carbs field must be Numbers";
            isValid = false;
        }
    }

    meal_error(meal_name, serving, calories, protein, fats, carbs) {
        let isValid = true;

        if (!meal_name) {
            this.meal_name_error.textContent = "Meal Name  field is required";
            isValid = false;
        }

        if (!serving) {
            this.serving_error.textContent = "Serving field is required";
            isValid = false;
        } else if (isNaN(serving)) {
            this.serving_error.textContent = "Serving field must be Numbers";
            isValid = false;
        }

        if (!calories) {
            this.calories_error.textContent = "Calories field is required";
            isValid = false;
        } else if (isNaN(calories)) {
            this.calories_error.textContent = "Calories field must be Numbers";
            isValid = false;
        }

        if (!protein) {
            this.protein_error.textContent = "protein field is required";
            isValid = false;
        } else if (isNaN(protein)) {
            this.protein_error.textContent = "Protein field must be Numbers";
            isValid = false;
        }

        if (!fats) {
            this.fats_error.textContent = "Fats field is required";
            isValid = false;
        } else if (isNaN(fats)) {
            this.fats_error.textContent = "Fats field must be Numbers";
            isValid = false;
        }

        if (!carbs) {
            this.carbs_error.textContent = "Carbs field is required";
            isValid = false;
        } else if (isNaN(carbs)) {
            this.carbs_error.textContent = "Carbs field must be Numbers";
            isValid = false;
        }
    }
}

export default admin_validation;