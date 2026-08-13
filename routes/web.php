<?php

use App\Http\Controllers\admins\AdminsController;
use App\Http\Controllers\exercise\ExerciseController;
use App\Http\Controllers\meal_plan\MealPlanController;
use App\Http\Controllers\meals\MealsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\users\FitnessGaolController;
use App\Http\Controllers\users\UserInfoController;
use App\Http\Controllers\Users\UsersController;
use App\Http\Controllers\workoutPlan\WorkoutPlanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


Route::get('/', function () {
    return view('welcome');
});

Route::controller(UsersController::class)->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/Homepage', 'Homepage');
        Route::get('fetch/{id}', 'fetch');
    });
});

Route::controller(UserInfoController::class)->group(function () {
  Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/create-information/{user_id}', 'create_info')->name('create.info');
    Route::post('/user/store/information', 'store_info')->name('store.info');
    Route::get('/get-started', 'get_started')->name('get.started');
    Route::get('/goal', 'goal')->name('get.started');
    Route::get('user/view-information/{user_id}', 'view_information_user')->name('Userview.info');

    Route::get('/update/user-information/{id}', 'edit_user_information')->name('update.info');

    Route::get('/user/bmi/{userInfo_id}', 'show_bmi')->name('show.bmi');
  });

});

Route::controller(FitnessGaolController::class)->group(function () {

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/goal', 'message_goal')->name('message');
        Route::get('/user/create-goal/{user_id}', 'create_goal')->name('create.goal');
        Route::post('/store-goal', 'store_goal')->name('store.goal');

        Route::get('/user/edit/goal/{userInfo_id}', 'edit_goal')->name('edit.goal');
        
        Route::put('/user/update/user_goal', 'update_goal')->name('update.goal');
    });
});

Route::controller(AdminsController::class)->group(function () {
    Route::middleware('auth:admins')->group(function () {
        Route::get('/admin/dashbord', 'admin_dashbord')->name('admin.dashbord');
        Route::get('/admin/view_user_information/{user_id}', 'view_user_information')->name('redirect_information');
        Route::delete('/admin/delete/user/{id}', 'deleteUser')->name('delete.user');
        Route::get('admin/fetch/user', 'fetch')->name('fetch.user');
    });
});

Route::controller(WorkoutPlanController::class)->group(function () {
    Route::middleware('auth:admins')->group(function () {
        Route::get('/admin/create/workout-plan/{userInfo_id}', 'create_workout_plan')->name('create.workout_plan');
        Route::post('/admin/store/workout-plan', 'store_workout_plan');
        Route::get('/admin/view/workout-plan/{userInfo_id}', 'view_workout_plan')->name('view.plan');

        Route::get('/admin/edit/workout-plan/{userInfo_id}', 'edit_workoutPlan')->name('edit.workout.plan');
        
        Route::put('/admin/update/workout-plan', 'update_workout_plan')->name('update.workout.plan');
    });

  Route::middleware('auth:sanctum')->group(function () {
      Route::get('user/view-workout-plan/{id}', 'user_workout_plan')->name('user.workout.plan');
  });


});



Route::controller(ExerciseController::class)->group(function () {
    Route::middleware('auth:admins')->group(function () {
        Route::get('/admin/create/exercise/{workout_plan_id}', 'create_exercise')->name('create.exercise');
        Route::post('/admin/store/exercise', 'store_exercise')->name('store.exercise');
        Route::get('/admin/view/exercise/{workout_plan_id}', 'view_exercise')->name('view.exercise');

        Route::get('/admin/edit/exercise/{workout_plan_id}', 'edit_exercise')->name('edit.exercise');
        Route::put('/admin/update/exercise', 'update_exercise')->name('update.exercise');


    });


     Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user/view/exercise/{workout_plan_id}', 'user_view_exercise')->name('user.view.exercise');
    });
});


Route::controller(MealPlanController::class)->group(function () {
    Route::middleware('auth:admins')->group(function () {
        Route::get('/admin/create/meal-plan/{userInfo_id}', 'create_meal_plan')->name('create.meal_plan');
        Route::post('/admin/store/meal-plan', 'store_meal_plan')->name('store.meal_plan');
        Route::get('/admin/view/meal-plan/{userInfo_id}', 'view_meal_plan')->name('view.meal_plan');

        Route::get('/admin/edit/meal-plan/{userInfo_id}', 'edit_meal_plan')->name('edit.meal.plan');
        Route::put('/admin/update/meal-plan', 'update_meal_plan')->name('update.meal.plan');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user/view/meal-plan/{userInfo_id}', 'user_view_meal_plan')->name('users.view.meal.plan');
    });
});


Route::controller(MealsController::class)->group(function () {
    Route::middleware('auth:admins')->group(function () {
        Route::get('/admin/create/meals/{meal_plan_id}', 'create_meals')->name('create.meals');
        Route::post('/admin/store/meals', 'store_meals')->name('store.meals');
        Route::get('/admin/view/meals/{meal_plan_id}', 'view_meals')->name('view.meals');

        Route::get('/admin/edit/meals/{meal_plan_id}', 'edit_meals')->name('edit.meals');
        Route::put('/admin/update/meals', 'update_meals')->name('update.meals');
    });

      Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user/view/meals/{meal_plan_id}', 'user_view_meals')->name('user.view.meals');
    });
});
