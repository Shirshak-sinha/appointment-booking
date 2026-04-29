<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with quick counts.
     */
    public function dashboard()
    {
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::today()->count();
        $pendingAppointments = Appointment::pending()->count();
        $approvedAppointments = Appointment::where('status', 'Approved')->count();
        $rejectedAppointments = Appointment::where('status', 'Rejected')->count();
        $rescheduledAppointments = Appointment::where('status', 'Rescheduled')->count();

        $recentAppointments = Appointment::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'todayAppointments',
            'pendingAppointments',
            'approvedAppointments',
            'rejectedAppointments',
            'rescheduledAppointments',
            'recentAppointments'
        ));
    }

    /**
     * Show list of all appointments with filtering, search, and pagination.
     */
    public function index(Request $request)
    {
        $query = Appointment::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by name, email, or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('preferred_datetime', $request->date);
        }

        $appointments = $query->latest()->paginate(15)->withQueryString();

        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Show appointment detail.
     */
    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Update appointment status.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected,Rescheduled',
            'admin_note' => 'nullable|string|max:1000',
            'suggested_datetime' => 'nullable|required_if:status,Rescheduled|date|after:now',
        ]);

        $appointment->update($validated);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment status updated successfully!');
    }

    /**
     * Export appointments to CSV.
     */
    public function export(Request $request)
    {
        $query = Appointment::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->latest()->get();

        $filename = 'appointments_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($appointments) {
            $file = fopen('php://output', 'w');

            // CSV Header
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone',
                'Preferred Date/Time', 'Reason', 'Status',
                'Admin Note', 'Suggested Date/Time', 'Created At'
            ]);

            // CSV Data
            foreach ($appointments as $appointment) {
                fputcsv($file, [
                    $appointment->id,
                    $appointment->name,
                    $appointment->email,
                    $appointment->phone,
                    $appointment->preferred_datetime->format('Y-m-d H:i'),
                    $appointment->reason,
                    $appointment->status,
                    $appointment->admin_note ?? '',
                    $appointment->suggested_datetime ? $appointment->suggested_datetime->format('Y-m-d H:i') : '',
                    $appointment->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
