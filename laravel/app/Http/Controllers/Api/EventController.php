<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(Event::orderBy('event_date')->get());
    }

    public function show($id)
    {
        $event = Event::with('registrations')->findOrFail($id);
        return response()->json($event);
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event = Event::create($request->all());
        return response()->json($event, 201);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin($request);

        $event = Event::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event->update($request->all());
        return response()->json($event);
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizeAdmin($request);
        Event::findOrFail($id)->delete();
        return response()->json(['message' => 'Event deleted']);
    }

    private function authorizeAdmin(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            abort(403, 'Admins only');
        }
    }
}