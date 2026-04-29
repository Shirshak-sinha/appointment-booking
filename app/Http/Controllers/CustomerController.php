<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Show the appointment request form.
     */
    public function create()
    {
        return view('customer.appointments.create');
    }

    /**
     * Store a new appointment request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'preferred_datetime' => 'required|date|after:now',
            'reason' => 'required|string|max:1000',
        ]);

        $validated['user_id'] = auth()->id();

        Appointment::create($validated);

        return redirect()->route('customer.appointments.index')
            ->with('success', 'Appointment request submitted successfully!');
    }

    /**
     * Show the list of customer's appointments.
     */
    public function index()
    {
        $appointments = auth()->user()->appointments()->latest()->paginate(10);

        return view('customer.appointments.index', compact('appointments'));
    }
}
