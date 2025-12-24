<?php

namespace App\Http\Controllers\Meet;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Display a listing of the meetings.
     */
    public function index()
    {
        $meetings = Meeting::orderBy('meeting_date', 'desc')
                        ->orderBy('start_time', 'desc')
                        ->get(); // Changed from paginate() to get()
        
        return view('meet.meetings.index', compact('meetings'));
    }

    /**
     * Show the form for creating a new meeting.
     */
    public function create()
    {
        return view('meet.meetings.create');
    }

    /**
     * Store a newly created meeting in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country_code' => 'required|string|max:10',
            'phone_number' => 'required|string|max:20',
            'job_position' => 'nullable|string|max:255',
            'meeting_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'duration' => 'required|integer|min:1',
            'personnel' => 'required|string|max:255',
            'timezone' => 'required|string|max:50',
            'timezone_display' => 'required|string|max:50',
            'agenda' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled'
        ]);

        // Generate reference number
        $validated['reference_number'] = 'MTG-' . strtoupper(uniqid());
        $validated['user_id'] = auth()->id() ?? 1; // Default user or use auth

        Meeting::create($validated);

        return redirect()->route('meet.meetings.index')
                         ->with('success', 'Meeting scheduled successfully!');
    }

    /**
     * Display the specified meeting.
     */
    public function show(Meeting $meeting)
    {
        return view('meet.meetings.show', compact('meeting'));
    }

    /**
     * Show the form for editing the specified meeting.
     */
    public function edit(Meeting $meeting)
    {
        return view('meet.meetings.edit', compact('meeting'));
    }

    /**
     * Update the specified meeting in storage.
     */
    public function update(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country_code' => 'required|string|max:10',
            'phone_number' => 'required|string|max:20',
            'job_position' => 'nullable|string|max:255',
            'meeting_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'duration' => 'required|integer|min:1',
            'personnel' => 'required|string|max:255',
            'timezone' => 'required|string|max:50',
            'timezone_display' => 'required|string|max:50',
            'agenda' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled'
        ]);

        $meeting->update($validated);

        return redirect()->route('meet.meetings.index')
                         ->with('success', 'Meeting updated successfully!');
    }

    /**
     * Remove the specified meeting from storage.
     */
    public function destroy(Meeting $meeting)
    {
        $meeting->delete();

        return redirect()->route('meet.meetings.index')
                         ->with('success', 'Meeting deleted successfully!');
    }
}