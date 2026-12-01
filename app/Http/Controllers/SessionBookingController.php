<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSessionBookingRequest;
use App\Models\SessionBooking;
use Illuminate\Http\JsonResponse;

class SessionBookingController extends Controller
{
    public function store(StoreSessionBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $booking = SessionBooking::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'],
            'program' => trim($validated['program']),
            'preferred_date' => $validated['preferred_date'],
            'timing' => trim($validated['timing']),
            'consultation_mode' => trim($validated['consultation_mode']),
            'message' => trim($validated['message']),
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Your appointment request has been submitted successfully. Our team will connect with you shortly.',
            'booking_id' => $booking->id,
        ], 201);
    }
}
