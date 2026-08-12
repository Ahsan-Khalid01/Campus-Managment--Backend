<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function myRegistrations(Request $request)
    {
        $registrations = Registration::with('event')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($registrations);
    }

    public function store(Request $request)
    {
        $request->validate(['event_id' => 'required|exists:events,id']);

        $exists = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $request->event_id)
            ->first();

        if ($exists) {
            return response()->json(['message' => 'Already registered'], 409);
        }

        $registration = Registration::create([
            'user_id' => $request->user()->id,
            'event_id' => $request->event_id,
        ]);

        return response()->json($registration, 201);
    }

    public function destroy(Request $request, $id)
    {
        $registration = Registration::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $registration->delete();
        return response()->json(['message' => 'Registration cancelled']);
    }
}