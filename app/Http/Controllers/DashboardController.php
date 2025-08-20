<?php

// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class DashboardController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $progress = auth()->user()->studentProgress()->with('content')->latest()->get();
        if ($progress->isEmpty()) {
            app(TutorController::class)->suggestLearningPath(auth()->user()->id);
        }
        return view('dashboard', compact('progress'));
    }

    public function toggleTheme(Request $request)
    {
        $user = auth()->user();
        $user->theme_preference = $user->theme_preference === 'light' ? 'dark' : 'light';
        $user->save();

        return response()->json(['success' => true, 'theme' => $user->theme_preference]);
    }
}