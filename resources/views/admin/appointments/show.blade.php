@extends('layouts.app')

@section('title', 'Appointment #' . $appointment->id)

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1><i class="fas fa-file-alt" style="color: var(--primary)"></i> Appointment #{{ $appointment->id }}</h1>
        <p>Submitted {{ $appointment->created_at->diffForHumans() }} by {{ $appointment->name }}</p>
    </div>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem;">
    <!-- Appointment Details -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-info-circle" style="color: var(--primary); margin-right: 8px;"></i> Appointment Details</h2>
            @php
                $statusClass = match($appointment->status) {
                    'Pending' => 'badge-pending',
                    'Approved' => 'badge-approved',
                    'Rejected' => 'badge-rejected',
                    'Rescheduled' => 'badge-rescheduled',
                    default => 'badge-pending',
                };
            @endphp
            <span class="badge {{ $statusClass }}" style="font-size: 0.8rem; padding: 6px 14px;">
                {{ $appointment->status }}
            </span>
        </div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <p>{{ $appointment->name }}</p>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <p>{{ $appointment->email }}</p>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-phone"></i> Phone</label>
                    <p>{{ $appointment->phone }}</p>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-calendar-alt"></i> Preferred Date & Time</label>
                    <p>{{ $appointment->preferred_datetime->format('F d, Y \a\t h:i A') }}</p>
                </div>
            </div>

            <div class="detail-item" style="margin-top: 1rem;">
                <label><i class="fas fa-comment-alt"></i> Reason</label>
                <p style="line-height: 1.7;">{{ $appointment->reason }}</p>
            </div>

            @if($appointment->admin_note)
            <div class="detail-item" style="margin-top: 1rem; background: #eef2ff; border: 1px solid #c7d2fe;">
                <label><i class="fas fa-sticky-note"></i> Admin Note</label>
                <p style="line-height: 1.7;">{{ $appointment->admin_note }}</p>
            </div>
            @endif

            @if($appointment->suggested_datetime)
            <div class="detail-item" style="margin-top: 1rem; background: #dbeafe; border: 1px solid #93c5fd;">
                <label><i class="fas fa-clock"></i> Suggested New Date/Time</label>
                <p>{{ $appointment->suggested_datetime->format('F d, Y \a\t h:i A') }}</p>
            </div>
            @endif

            <div style="margin-top: 1rem; display: flex; gap: 0.5rem; font-size: 0.8rem; color: var(--gray-500);">
                <span><i class="fas fa-clock"></i> Created: {{ $appointment->created_at->format('M d, Y h:i A') }}</span>
                <span>·</span>
                <span>Updated: {{ $appointment->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>
    </div>

    <!-- Update Form -->
    <div class="card" style="align-self: start;">
        <div class="card-header">
            <h2><i class="fas fa-edit" style="color: var(--primary); margin-right: 8px;"></i> Update Status</h2>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" id="status-select" onchange="toggleReschedule()">
                        <option value="Pending" {{ $appointment->status == 'Pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="Approved" {{ $appointment->status == 'Approved' ? 'selected' : '' }}>✅ Approved</option>
                        <option value="Rejected" {{ $appointment->status == 'Rejected' ? 'selected' : '' }}>❌ Rejected</option>
                        <option value="Rescheduled" {{ $appointment->status == 'Rescheduled' ? 'selected' : '' }}>📅 Rescheduled</option>
                    </select>
                </div>

                <div class="form-group" id="reschedule-group" style="display: {{ $appointment->status == 'Rescheduled' ? 'block' : 'none' }};">
                    <label class="form-label">Suggest New Date & Time</label>
                    <input type="datetime-local" name="suggested_datetime" class="form-control"
                           value="{{ old('suggested_datetime', $appointment->suggested_datetime?->format('Y-m-d\TH:i')) }}"
                           min="{{ now()->format('Y-m-d\TH:i') }}">
                    <span style="font-size: 0.75rem; color: var(--gray-500); margin-top: 4px; display: block;">
                        Required when rescheduling
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Admin Note</label>
                    <textarea name="admin_note" class="form-control" rows="4"
                              placeholder="Add a note or reason for the status change...">{{ old('admin_note', $appointment->admin_note) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>
</div>

@section('styles')
<style>
    @media (max-width: 900px) {
        div[style*="grid-template-columns: 1fr 380px"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    function toggleReschedule() {
        const status = document.getElementById('status-select').value;
        const rescheduleGroup = document.getElementById('reschedule-group');
        rescheduleGroup.style.display = status === 'Rescheduled' ? 'block' : 'none';
    }
</script>
@endsection
@endsection
