@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-chart-pie" style="color: var(--primary)"></i> Dashboard</h1>
    <p>Overview of all appointment activity</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <h3>{{ $totalAppointments }}</h3>
            <p>Total Appointments</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon today"><i class="fas fa-calendar-day"></i></div>
        <div class="stat-info">
            <h3>{{ $todayAppointments }}</h3>
            <p>Today's Appointments</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon pending"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <h3>{{ $pendingAppointments }}</h3>
            <p>Pending</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon approved"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h3>{{ $approvedAppointments }}</h3>
            <p>Approved</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon rejected"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
            <h3>{{ $rejectedAppointments }}</h3>
            <p>Rejected</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon rescheduled"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-info">
            <h3>{{ $rescheduledAppointments }}</h3>
            <p>Rescheduled</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display: flex; gap: 0.75rem; margin-bottom: 2rem;">
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-primary">
        <i class="fas fa-list"></i> View All Appointments
    </a>
    <a href="{{ route('admin.appointments.index', ['status' => 'Pending']) }}" class="btn btn-warning">
        <i class="fas fa-hourglass-half"></i> Review Pending ({{ $pendingAppointments }})
    </a>
    <a href="{{ route('admin.appointments.export') }}" class="btn btn-secondary">
        <i class="fas fa-file-csv"></i> Export CSV
    </a>
</div>

<!-- Recent Appointments -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-clock" style="color: var(--primary); margin-right: 8px;"></i> Recent Appointments</h2>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-secondary">View All →</a>
    </div>

    @if($recentAppointments->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAppointments as $appointment)
                    <tr>
                        <td style="font-weight: 600; color: var(--gray-400);">#{{ $appointment->id }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $appointment->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $appointment->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $appointment->preferred_datetime->format('M d, Y') }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $appointment->preferred_datetime->format('h:i A') }}</div>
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
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $appointment->status }}</span>
                        </td>
                        <td style="font-size: 0.8rem; color: var(--gray-500);">
                            {{ $appointment->created_at->diffForHumans() }}
                        </td>
                        <td>
                            <a href="{{ route('admin.appointments.show', $appointment) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No Appointments Yet</h3>
            <p>Appointment requests will appear here when customers submit them.</p>
        </div>
    @endif
</div>
@endsection
