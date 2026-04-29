@extends('layouts.app')

@section('title', 'All Appointments')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1><i class="fas fa-list-alt" style="color: var(--primary)"></i> All Appointments</h1>
        <p>Manage and review all appointment requests</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('admin.appointments.export', request()->query()) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-file-csv"></i> Export CSV
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-body" style="padding: 1rem 1.5rem;">
        <form method="GET" action="{{ route('admin.appointments.index') }}">
            <div class="filter-bar">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" style="font-size: 0.75rem;">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Name, email, or phone..."
                           value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size: 0.75rem;">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="Rescheduled" {{ request('status') == 'Rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size: 0.75rem;">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="form-group" style="display: flex; gap: 0.5rem; align-self: flex-end;">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Appointments Table -->
<div class="card">
    @if($appointments->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Date & Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td style="font-weight: 600; color: var(--gray-400);">#{{ $appointment->id }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $appointment->name }}</div>
                        </td>
                        <td>
                            <div style="font-size: 0.8rem;">{{ $appointment->email }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $appointment->phone }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $appointment->preferred_datetime->format('M d, Y') }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $appointment->preferred_datetime->format('h:i A') }}</div>
                        </td>
                        <td style="max-width: 200px;">
                            <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.85rem;">
                                {{ Str::limit($appointment->reason, 40) }}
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
                        <td style="font-size: 0.8rem; color: var(--gray-500);">
                            {{ $appointment->created_at->diffForHumans() }}
                        </td>
                        <td>
                            <a href="{{ route('admin.appointments.show', $appointment) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($appointments->hasPages())
            <div style="padding: 1rem 1.5rem;">
                {{ $appointments->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>No Appointments Found</h3>
            <p>Try adjusting your filters or search criteria.</p>
        </div>
    @endif
</div>
@endsection
