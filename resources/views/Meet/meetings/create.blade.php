@extends('layout.wrapper') @section('content')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    {{-- <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">APP</a></li> --}}
                    <li class="breadcrumb-item"><a href="{{ route('meet.meetings.index') }}">MEETINGS</a></li>
                    <li class="breadcrumb-item active">SCHEDULE MEETING</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0">Schedule New Meeting</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('meetings.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="job_position" class="form-label">Job Position</label>
                                <input type="text" class="form-control" id="job_position" name="job_position">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="country_code" class="form-label">Country Code *</label>
                                <input type="text" class="form-control" id="country_code" name="country_code" value="+1" required>
                            </div>
                            <div class="col-md-9 mb-3">
                                <label for="phone_number" class="form-label">Phone Number *</label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="meeting_date" class="form-label">Meeting Date *</label>
                                <input type="date" class="form-control" id="meeting_date" name="meeting_date" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="start_time" class="form-label">Start Time *</label>
                                <input type="time" class="form-control" id="start_time" name="start_time" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="end_time" class="form-label">End Time *</label>
                                <input type="time" class="form-control" id="end_time" name="end_time" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="duration" class="form-label">Duration (minutes) *</label>
                                <input type="number" class="form-control" id="duration" name="duration" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="personnel" class="form-label">Personnel *</label>
                                <input type="text" class="form-control" id="personnel" name="personnel" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="timezone" class="form-label">Timezone *</label>
                                <select class="form-control" id="timezone" name="timezone" required>
                                    <option value="UTC">UTC</option>
                                    <option value="America/New_York">EST</option>
                                    <option value="America/Chicago">CST</option>
                                    <option value="America/Denver">MST</option>
                                    <option value="America/Los_Angeles">PST</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="timezone_display" class="form-label">Timezone Display *</label>
                                <input type="text" class="form-control" id="timezone_display" name="timezone_display" value="EST" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="agenda" class="form-label">Agenda</label>
                            <textarea class="form-control" id="agenda" name="agenda" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('meetings.index') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary">Schedule Meeting</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate duration based on start and end time
        const startTime = document.getElementById('start_time');
        const endTime = document.getElementById('end_time');
        const duration = document.getElementById('duration');

        function calculateDuration() {
            if (startTime.value && endTime.value) {
                const start = new Date(`2000-01-01T${startTime.value}`);
                const end = new Date(`2000-01-01T${endTime.value}`);
                const diff = (end - start) / (1000 * 60); // Convert to minutes
                if (diff > 0) {
                    duration.value = diff;
                }
            }
        }

        startTime.addEventListener('change', calculateDuration);
        endTime.addEventListener('change', calculateDuration);
    });
</script>
@endpush
@endsection