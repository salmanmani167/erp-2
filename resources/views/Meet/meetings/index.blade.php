@extends('layout.wrapper') @section('content')

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">APP</a></li>
                    <li class="breadcrumb-item"><a href="#">CLIENTS</a></li>
                    <li class="breadcrumb-item active" aria-current="page">MEETINGS</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Meetings</h2>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive list-table-wrapper">
                @if(count($meetings) > 0)
                <table id="meetings-list-table" class="table m-t-0 m-b-0 table-hover no-wrap" data-page-size="10">
                    <thead>
                        <tr>
                            <th class="meetings_col_name">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_name" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=first_name&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.name')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                            <th class="meetings_col_personnel">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_personnel" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=personnel&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.personnel')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                            <th class="meetings_col_email">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_email" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=email&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.email')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                            <th class="meetings_col_phone">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_phone" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=phone_number&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.phone')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                            <th class="meetings_col_meeting_date">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_meeting_date" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=meeting_date&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.meeting_date')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                            <th class="meetings_col_status">
                                <a class="js-ajax-ux-request js-list-sorting" id="sort_status" href="javascript:void(0)"
                                   data-url="{{ url('/meetings?action=sort&orderby=status&sortorder=asc') }}">
                                    {{ cleanLang(__('lang.status')) }}
                                    <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="meetings-td-container">
                        @foreach($meetings as $meeting)
                        <!--each row-->
                        <tr id="meeting_{{ $meeting->id }}">
                            <!-- Name Column -->
                            <td class="meetings_col_name" id="meetings_col_name_{{ $meeting->id }}">
                                <!--user avatar-->
                                <span class="user-avatar-container">
                                    <div class="symbol symbol-40px symbol-circle">
                                        <div class="symbol-label bg-light-primary text-primary fw-bold">
                                            {{ substr($meeting->first_name, 0, 1) }}{{ substr($meeting->last_name, 0, 1) }}
                                        </div>
                                    </div>
                                </span>
                                <!--name with link to view details-->
                                <a href="javascript:void(0);"
                                   class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form user_profile_name_{{ $meeting->id }}"
                                   data-toggle="modal" data-target="#commonModal"
                                   data-url="{{ url('meetings/'.$meeting->id) }}"
                                   data-loading-target="commonModalBody" data-modal-title=""
                                   data-modal-size="modal-md" data-header-close-icon="hidden"
                                   data-header-extra-close-icon="visible" data-footer-visibility="hidden"
                                   data-action-ajax-loading-target="commonModalBody">
                                    {{ $meeting->first_name }} {{ $meeting->last_name }}
                                </a>
                                <!--reference number-->
                                <div class="text-muted small mt-1">Ref: {{ $meeting->reference_number }}</div>
                            </td>
                            
                            <!-- Personnel Column -->
                            <td class="meetings_col_personnel" id="meetings_col_personnel_{{ $meeting->id }}">
                                {{ $meeting->personnel }}
                            </td>
                            
                            <!-- Email Column -->
                            <td class="meetings_col_email" id="meetings_col_email_{{ $meeting->id }}">
                                {{ $meeting->email }}
                            </td>
                            
                            <!-- Phone Column -->
                            <td class="meetings_col_phone" id="meetings_col_phone_{{ $meeting->id }}">
                                @if($meeting->phone_number)
                                    {{ $meeting->country_code }} {{ $meeting->phone_number }}
                                @else
                                    <span class="text-muted">---</span>
                                @endif
                            </td>
                            
                            <!-- Meeting Date Column -->
                            <td class="meetings_col_meeting_date" id="meetings_col_meeting_date_{{ $meeting->id }}">
                                <div class="fw-medium">{{ date('M d, Y', strtotime($meeting->meeting_date)) }}</div>
                                <div class="text-muted small mt-1">
                                    {{ date('h:i A', strtotime($meeting->start_time)) }} - {{ date('h:i A', strtotime($meeting->end_time)) }}
                                </div>
                                <div class="text-muted small">({{ $meeting->timezone_display }})</div>
                            </td>
                            
                            <!-- Status Column -->
                            <td class="meetings_col_status" id="meetings_col_status_{{ $meeting->id }}">
                                @php
                                    $statusText = [
                                        'scheduled' => 'Pending',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled'
                                    ];
                                    $statusColors = [
                                        'scheduled' => 'badge-warning',
                                        'completed' => 'badge-success',
                                        'cancelled' => 'badge-danger'
                                    ];
                                @endphp
                                <span class="badge {{ $statusColors[$meeting->status] ?? 'badge-secondary' }}">
                                    {{ $statusText[$meeting->status] ?? ucfirst($meeting->status) }}
                                </span>
                            </td>
                        </tr>
                        <!--each row-->
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <!--pagination would go here if needed-->
                            </td>
                        </tr>
                    </tfoot>
                </table>
                @endif
                
                @if(count($meetings) == 0)
                <!--nothing found-->
                <div class="text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-calendar-times fa-2x mb-3"></i>
                        <p class="h5">No meetings found</p>
                    </div>
                </div>
                <!--nothing found-->
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        background-color: #ffffff;
        border-radius: 8px;
    }
    .table {
        margin-bottom: 0;
        background-color: transparent;
    }
    .table th {
        font-weight: 600;
        font-size: 0.875rem;
        color: #495057;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        text-transform: none;
        letter-spacing: normal;
        padding: 16px 20px;
    }
    .table td {
        vertical-align: middle;
        padding: 16px 20px;
        border-bottom: 1px solid #e9ecef;
        font-size: 0.95rem;
    }
    .table tr:last-child td {
        border-bottom: none;
    }
    .table tr:hover {
        background-color: #f8f9fa;
    }
    .text-muted {
        color: #6c757d !important;
    }
    .small {
        font-size: 0.8125rem;
    }
    .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 1.5rem;
    }
    .breadcrumb-item {
        font-size: 0.875rem;
    }
    .breadcrumb-item a {
        color: #6c757d;
        text-decoration: none;
    }
    .breadcrumb-item.active {
        color: #495057;
        font-weight: 500;
    }
    h2 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #343a40;
    }
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35em 0.65em;
        border-radius: 4px;
    }
    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-success {
        background-color: #198754;
        color: #ffffff;
    }
    .badge-danger {
        background-color: #dc3545;
        color: #ffffff;
    }
    .badge-secondary {
        background-color: #6c757d;
        color: #ffffff;
    }
    .user-avatar-container {
        display: inline-block;
        vertical-align: middle;
        margin-right: 10px;
    }
    .symbol {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .symbol-40px {
        width: 40px;
        height: 40px;
    }
    .symbol-circle {
        border-radius: 50%;
    }
    .symbol-label {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    a {
        color: #3B7DDD;
        text-decoration: none;
    }
    a:hover {
        color: #2a5caa;
        text-decoration: underline;
    }
</style>
@endpush
@endsection