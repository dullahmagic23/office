<?php

namespace App\Http\Controllers;

use App\Models\DashboardLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardLayoutController extends Controller
{
    public function show()
    {
        $layout = DashboardLayout::where('user_id', Auth::id())->first();
        return response()->json($layout);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'layout' => 'required|array',
            'name' => 'nullable|string|max:255',
        ]);
        $layout = DashboardLayout::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'layout' => $data['layout'],
                'name' => $data['name'] ?? 'Default',
            ]
        );
        return response()->json($layout);
    }
}
