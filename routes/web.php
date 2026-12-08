<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProjectController;
use App\Models\Project;

// Home
Route::get('/', function () {
    return view('welcome');
});

// Halaman umum
Route::get('/profile', function () {
    return view('profile');
});

// Project Mahasiswa dengan Pagination
Route::get('/project', function () {
    $projects = Project::latest()->paginate(6);

    return view('project', compact('projects'));
});

Route::get('/about', function () {
    return view('about');
});

// Login Admin
Route::get('/admin', function () {
    return view('admin');
});

// Proses Login
Route::post('/login', function (Request $request) {
    $email = $request->email;
    $password = $request->password;

    if ($email == 'wann123' && $password == '123wann') {
        session(['admin_login' => true]);
        return redirect('/dashboard');
    }

    return back()->with('error', 'Email atau password salah!');
});

// Dashboard Admin
Route::get('/dashboard', function () {
    if (!session('admin_login')) {
        return redirect('/admin');
    }

    return view('dashboard');
});

// CRUD Project Admin
Route::prefix('admin/projects')
    ->name('admin.projects.')
    ->middleware('web')
    ->group(function () {

        Route::get('/', function () {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return app(ProjectController::class)->index();
        })->name('index');

        Route::get('/create', function () {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return app(ProjectController::class)->create();
        })->name('create');

        Route::post('/', function (Request $request) {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return app(ProjectController::class)->store($request);
        })->name('store');

        // Detail Proyek
        Route::get('/{project}', function (ProjectController $controller, $project) {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return $controller->show(Project::findOrFail($project));
        })->whereNumber('project')->name('show');

        // Edit Proyek
        Route::get('/{project}/edit', function (ProjectController $controller, $project) {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return $controller->edit(Project::findOrFail($project));
        })->name('edit');

        // Update Proyek
        Route::put('/{project}', function (Request $request, ProjectController $controller, $project) {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return $controller->update($request, Project::findOrFail($project));
        })->name('update');

        // Hapus Proyek
        Route::delete('/{project}', function (ProjectController $controller, $project) {
            if (!session('admin_login')) {
                return redirect('/admin');
            }

            return $controller->destroy(Project::findOrFail($project));
        })->name('destroy');
    });

// Logout
Route::post('/logout', function () {
    session()->forget('admin_login');
    return redirect('/admin');
});