<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Inertia\Inertia;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('user')->orderByDesc('created_at')->paginate(20);
        return Inertia::render('Activities/Index', [
            'activities' => $activities
        ]);
    }
}
