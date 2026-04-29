@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1><i class="fas fa-clock" style="color: var(--primary)"></i> My Appointments</h1>
        <p>Track the status of your appointment requests</p>
    </div>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Appointment
    </a>
</div>

<div class="card">
    @if($appointments->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date & Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Admin Note</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td style="font-weight: 600; color: var(--gray-400);">#{{ $appointment->id }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $appointment->preferred_datetime->format('M d, Y') }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $appointment->preferred_datetime->format('h:i A') }}</div>
                        </td>
                        <td style="max-width: 250px;">
                            <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $appointment->reason }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match($appointment->status) {
                                    'Pending' => 'badge-pending',
                                    'Approved' => 'badge-approved',
                                    'Rejected' => 'badge-rejected',
                                    'Rescheduled' => 'badge-rescheduled',
                                    default => 'badge-pending',
                                };
                                $statusIcon = match($appointment->status) {
                                    'Pending' => 'fa-hourglass-half',
                                    'Approved' => 'fa-check-circle',
                                    'Rejected' => 'fa-times-circle',
                                    'Rescheduled' => 'fa-calendar-alt',
                                    default => 'fa-hourglass-half',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">
                                <i class="fas {{ $statusIcon }}"></i> {{ $appointment->status }}
                            </span>
                        </td>
                        <td>
                            @if($appointment->admin_note)
                                <div style="max-width: 200px; font-size: 0.8rem; color: var(--dark-600);">
                                    {{ Str::limit($appointment->admin_note, 50) }}
                                </div>
                            @else
                                <span style="color: var(--gray-400); font-size: 0.8rem;">—</span>
                            @endif
                            @if($appointment->status === 'Rescheduled' && $appointment->suggested_datetime)
                                <div style="font-size: 0.75rem; color: var(--info); margin-top: 4px;">
                                    <i class="fas fa-arrow-right"></i> New: {{ $appointment->suggested_datetime->format('M d, Y h:i A') }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 0.8rem; color: var(--gray-500);">
                            {{ $appointment->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($appointments->hasPages())
            <div style="padding: 0 1.5rem 1rem;">
                {{ $appointments->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3>No Appointments Yet</h3>
            <p>You haven't submitted any appointment requests. Click the button above to book one!</p>
        </div>
    @endif
</div>
@endsection
