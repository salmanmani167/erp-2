@extends('layout.wrapper') @section('content')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    {{-- <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">APP</a></li> --}}
                    <li class="breadcrumb-item"><a href="{{ route('meet.meetings.index') }}">MEETINGS</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('meet.meetings.show', $meeting) }}">{{ $meeting->reference_number }}</a></li>
                    <li class="breadcrumb-item active">EDIT</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0">Edit Meeting - {{ $meeting->reference_number }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('meetings.update', $meeting) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="{{ old('first_name', $meeting->first_name) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="{{ old('last_name', $meeting->last_name) }}" required>
                            </div>
                        </div>

                        <!-- Rest of the form similar to create.blade.php but with values -->
                        <!-- Copy the form fields from create.blade.php and add value attributes -->
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Meeting</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection