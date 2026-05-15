<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|integer',
            'message'    => 'required|string',
        ]);
        $application = Application::create([
            'user_id'    => auth()->id(),
            'project_id' => $request->project_id,
            'message'    => $request->message,
            'status' => 'pending',
        ]);

        return response()->json($application, 201);
    }
    public function accept(Application $application)
    {
        $application->update([
            'status' => 'accepted',
        ]);

        return response()->json($application);
    }
    public function refuse(Application $application)
    {
        $application->update([
            'status' => 'refused',
        ]);

        return response()->json($application);
    }
}
