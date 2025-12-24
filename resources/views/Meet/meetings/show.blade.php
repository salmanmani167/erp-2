@extends('layout.wrapper') @section('content')

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">APP</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('meetings.index') }}">MEETINGS</a></li>
                    <li class="breadcrumb-item active">MEETING DETAILS</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Meeting Details</h5>
                        <span class="badge bg-light-primary text-dark">
                            {{ $meeting->reference_number }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-60px symbol-circle me-4">
                                    <div class="symbol-label bg-light-primary text-primary fw-bold fs-3">
                                        {{ substr($meeting->first_name, 0, 1) }}{{ substr($meeting->last_name, 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <h3 class="mb-1">💬 {{ $meeting->first_name }} {{ $meeting->last_name }}</h3>
                                    <p class="text-muted mb-0">{{ $meeting->job_position ?? 'Not specified' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Email</label>
                            <p class="fs-5">{{ $meeting->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Phone</label>
                            <p class="fs-5">{{ $meeting->country_code }} {{ $meeting->phone_number }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Meeting Date</label>
                            <p class="fs-5">{{ date('F d, Y', strtotime($meeting->meeting_date)) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Time</label>
                            <p class="fs-5">
                                {{ date('h:i A', strtotime($meeting->start_time)) }} - {{ date('h:i A', strtotime($meeting->end_time)) }}
                                <span class="text-muted">({{ $meeting->timezone_display }})</span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Duration</label>
                            <p class="fs-5">{{ $meeting->duration }} minutes</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Personnel</label>
                            <p class="fs-5"><span class="badge bg-light-info text-dark">{{ $meeting->personnel }}</span></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Status</label>
                            <p class="fs-5">
                                @php
                                    $statusColors = [
                                        'scheduled' => 'bg-light-warning text-dark',
                                        'completed' => 'bg-light-success text-dark',
                                        'cancelled' => 'bg-light-danger text-dark'
                                    ];
                                @endphp
                                <span class="badge {{ $statusColors[$meeting->status] ?? 'bg-light-secondary' }}">
                                    {{ ucfirst($meeting->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Timezone</label>
                            <p class="fs-5">{{ $meeting->timezone }} ({{ $meeting->timezone_display }})</p>
                        </div>
                    </div>

                    @if($meeting->agenda)
                        <div class="mb-3">
                            <label class="form-label text-muted">Agenda</label>
                            <div class="border rounded p-3 bg-light">
                                {{ $meeting->agenda }}
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('meetings.index') }}" class="btn btn-light">Back to List</a>
                        <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this meeting?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection