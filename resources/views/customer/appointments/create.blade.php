@extends('layouts.app')

@section('title', 'Book Appointment')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-calendar-plus" style="color: var(--primary)"></i> Book an Appointment</h1>
    <p>Fill in the details below to request your appointment</p>
</div>

<div style="max-width: 680px;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-clipboard-list" style="color: var(--primary); margin-right: 8px;"></i> Appointment Details</h2>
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

            <form method="POST" action="{{ route('customer.appointments.store') }}">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user" style="color: var(--primary); margin-right: 4px;"></i> Full Name
                        </label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', auth()->user()->name) }}" placeholder="Enter your full name" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope" style="color: var(--primary); margin-right: 4px;"></i> Email
                        </label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', auth()->user()->email) }}" placeholder="your@email.com" required>
                        @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone" style="color: var(--primary); margin-right: 4px;"></i> Phone Number
                        </label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" placeholder="+91 98765 43210" required>
                        @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-alt" style="color: var(--primary); margin-right: 4px;"></i> Preferred Date & Time
                        </label>
                        <input type="datetime-local" name="preferred_datetime" class="form-control @error('preferred_datetime') is-invalid @enderror"
                               value="{{ old('preferred_datetime') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                        @error('preferred_datetime') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-comment-alt" style="color: var(--primary); margin-right: 4px;"></i> Reason for Appointment
                    </label>
                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror"
                              placeholder="Please describe the reason for your appointment..." required>{{ old('reason') }}</textarea>
                    @error('reason') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex: 1;">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>
                    <a href="{{ route('customer.appointments.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-list"></i> My Appointments
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@section('styles')
<style>
    @media (max-width: 640px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
@endsection
