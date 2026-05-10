<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;
use App\Models\Skill;
use App\Http\Controllers\SkillController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/skills', [SkillController::class, 'publicSkills']);

Route::get('/learning', function () {
    return view('pages.learning');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

/*
|--------------------------------------------------------------------------
| PUBLIC PROJECTS
|--------------------------------------------------------------------------
| Halaman yang bisa dilihat semua orang
*/

Route::get('/projects', [ProjectController::class, 'publicProjects']);
/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $totalProjects = Project::count();
    $totalSkills = Skill::count();

    return view('dashboard', compact('totalProjects', 'totalSkills'));

    

})->middleware('admin');

/*
|--------------------------------------------------------------------------
| ADMIN PROJECT CRUD
|--------------------------------------------------------------------------
| Hanya admin yang bisa akses
*/

Route::middleware('admin')->group(function () {

    Route::get('/admin/projects', [ProjectController::class, 'index']);
    Route::get('/admin/projects/create', [ProjectController::class, 'create']);

// STORE (INI YANG BENAR)
    Route::post('/admin/projects', [ProjectController::class, 'store']);

    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy']);


    Route::get('/admin/skills', [SkillController::class, 'index']);

    Route::get('/admin/skills/create', [SkillController::class, 'create']);

    Route::post('/admin/skills/store', [SkillController::class, 'store']);

    Route::get('/admin/skills/{skill}/edit', [SkillController::class, 'edit']);

    Route::put('/admin/skills/{skill}', [SkillController::class, 'update']);

    Route::delete('/admin/skills/{skill}', [SkillController::class, 'destroy']);
});

Route::get('/certificate', function () {
    return view('pages.certificate');
});