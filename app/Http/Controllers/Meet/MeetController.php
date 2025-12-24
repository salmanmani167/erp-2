<?php

namespace App\Http\Controllers\Meet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meeting;
use Illuminate\Support\Str; // ADD THIS - You're missing Str import

class MeetController extends Controller
{
    public function meet(Request $request)
    {
        return view('Meet.meet');
    }

    public function store(Request $request)
    {
        // REMOVE dd($request) - It stops execution!
        // dd($request); // ← REMOVE THIS LINE
        
        // Validate
        $validated = $request->validate([
            'duration' => 'required',
            'personnel' => 'required',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'timezone' => 'required',
            'timezone_display' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'country_code' => 'required',
            'phone_number' => 'required',
            'job_position' => 'required',
            'agenda' => 'nullable'
        ]);

        // Generate reference
        $ref = strtoupper(Str::random(8));
        
        try {
            // Create meeting
            $meeting = Meeting::create([
                'user_id' => auth()->id() ?? null, // Make nullable
                'reference_number' => $ref,
                'duration' => $validated['duration'],
                'personnel' => $validated['personnel'],
                'meeting_date' => $validated['meeting_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'timezone' => $validated['timezone'],
                'timezone_display' => $validated['timezone_display'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'country_code' => $validated['country_code'],
                'phone_number' => $validated['phone_number'],
                'job_position' => $validated['job_position'],
                'agenda' => $validated['agenda'] ?? 'No agenda provided',
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Meeting booked!',
                'ref' => $ref,
                'data' => $meeting
            ]);

        } catch (\Exception $e) {
            \Log::error('Meeting creation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save meeting. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getMeeting($ref)
    {
        $meeting = Meeting::where('reference_number', $ref)->first();
        
        if(!$meeting) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'meeting' => $meeting
        ]);
    }

        public function View_meet(Request $request)
    {
        return view('Meet.meetings');
    }
}