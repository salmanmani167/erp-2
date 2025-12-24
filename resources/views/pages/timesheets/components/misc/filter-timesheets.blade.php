<!-- right-sidebar -->
<div class="right-sidebar" id="sidepanel-filter-timesheets">
    <form>
        <div class="slimscrollright">
            <!--title-->
            <div class="rpanel-title">
                <i class="icon-Filter-2"></i>{{ cleanLang(__('lang.filter_timesheets')) }}
                <span>
                    <i class="ti-close js-close-side-panels" data-target="sidepanel-filter-timesheets"></i>
                </span>
            </div>
            <!--body-->
            <div class="r-panel-body">


                <!-- team member -->
                <div class="filter-block">
                    <div class="title">
                        {{ cleanLang(__('lang.team_members')) }}
                    </div>
                    <div class="fields">
                        <div class="row">
                            <div class="col-md-12">
                                <select name="filter_timer_creatorid" id="filter_timer_creatorid"
                                    class="form-control form-control-sm select2-basic select2-multiple select2-tags select2-hidden-accessible"
                                    multiple="multiple" tabindex="-1" aria-hidden="true">
                                    @foreach(config('system.team_members') as $user)
                                    <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!--project-->
                <div class="filter-block">
                    <div class="title">
                        {{ cleanLang(__('lang.project')) }}
                    </div>
                    <div class="fields">
                        <div class="row">
                            <div class="col-md-12">
                                <select name="filter_timer_projectid" id="filter_timer_projectid"
                                    class="form-control form-control-sm js-select2-basic-search select2-hidden-accessible"
                                    data-ajax--url="{{ url('/') }}/feed/projects?ref=general"></select>
                            </div>
                        </div>
                    </div>
                </div>

                <!--grouping-->
                <div class="filter-block">
                    <div class="title">
                        {{ cleanLang(__('lang.grouping')) }}
                    </div>
                    <div class="fields">
                        <div class="row">
                            <div class="col-md-12">
                                <select class="select2-basic form-control form-control-sm" id="filter_grouping"
                                    name="filter_grouping">
                                    <option value="none">{{ cleanLang(__('lang.no_grouping')) }}</option>
                                    <option value="task">{{ cleanLang(__('lang.group_by_task')) }}</option>
                                    <option value="user">{{ cleanLang(__('lang.group_by_user')) }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!--date range-->
                <div class="filter-block">
                    <div class="title">
                        {{ cleanLang(__('lang.date')) }}
                    </div>
                    <div class="fields">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="filter_date_created_start"
                                    class="form-control form-control-sm pickadate-timesheets" autocomplete="off"
                                    placeholder="Start" value="{{ request('filter_date_created_start', date('Y-m-d')) }}">
                                <input class="mysql-date" type="hidden" name="filter_date_created_start"
                                    id="filter_date_created_start" value="{{ request('filter_date_created_start', date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="filter_date_created_end"
                                    class="form-control form-control-sm pickadate-timesheets" autocomplete="off" placeholder="End" value="{{ request('filter_date_created_end', date('Y-m-d')) }}">
                                <input class="mysql-date" type="hidden" name="filter_date_created_end"
                                    id="filter_date_created_end" value="{{ request('filter_date_created_end', date('Y-m-d')) }}">
                            </div>
                        </div>
                        <script>
                        $(document).ready(function() {
                            // Configure date picker for timesheets with proper constraints
                            $('.pickadate-timesheets').datepicker({
                                format: NX.date_picker_format,
                                language: "lang",
                                autoclose: true,
                                todayHighlight: true,
                                startDate: new Date('2024-01-01'),  // Start from 2024
                                endDate: new Date(),                 // End at today (no future dates)
                                defaultViewDate: {
                                    year: new Date().getFullYear(),
                                    month: new Date().getMonth(),
                                    day: new Date().getDate()
                                }
                            }).on('changeDate', function(e) {
                                // Update the hidden field when date changes
                                var hiddenField = $(this).siblings('.mysql-date');
                                if (hiddenField.length) {
                                    var selectedDate = e.date;
                                    var formattedDate = selectedDate.getFullYear() + '-' + 
                                        String(selectedDate.getMonth() + 1).padStart(2, '0') + '-' + 
                                        String(selectedDate.getDate()).padStart(2, '0');
                                    hiddenField.val(formattedDate);
                                }
                            });
                            
                            // Set initial dates properly
                            $('.pickadate-timesheets').each(function() {
                                var dateValue = $(this).val();
                                if (dateValue && dateValue !== '') {
                                    try {
                                        var dateObj = new Date(dateValue);
                                        if (!isNaN(dateObj.getTime())) {
                                            $(this).datepicker('setDate', dateObj);
                                        } else {
                                            // If invalid date, set to today
                                            $(this).datepicker('setDate', new Date());
                                        }
                                    } catch(e) {
                                        $(this).datepicker('setDate', new Date());
                                    }
                                } else {
                                    $(this).datepicker('setDate', new Date());
                                }
                            });
                        });
                        </script>
                    </div>
                </div>

                <!--status-->
                {{-- <div class="filter-block">
                    <div class="title">
                        {{ cleanLang(__('lang.status')) }}
                    </div>
                    <div class="fields">
                        <div class="row">
                            <div class="col-md-12">
                                <select class="select2-basic form-control form-control-sm select2-preselected"
                                data-allow-clear="true" id="filter_timer_billing_status" name="filter_timer_billing_status">
                                <option></option>
                                <option value="invoiced">@lang('lang.invoice')</option>
                                <option value="not_invoiced">@lang('lang.not_invoiced')</option>
                            </select>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!--buttons-->
                <div class="buttons-block">
                    <button type="button" name="foo1"
                        class="btn btn-rounded-x btn-secondary js-reset-filter-side-panel">{{ cleanLang(__('lang.reset')) }}</button>
                    <input type="hidden" name="action" value="search">
                    <input type="hidden" name="source" value="{{ $page['source_for_filter_panels'] ?? '' }}">
                    <button type="button" class="btn btn-rounded-x btn-danger js-ajax-ux-request apply-filter-button"
                        data-url="{{ urlResource('/timesheets/search?') }}" data-type="form"
                        data-ajax-type="GET">{{ cleanLang(__('lang.apply_filter')) }}</button>
                    
                    <!-- Export Button -->
                    <button type="button" class="btn btn-rounded-x btn-danger export-timesheets-btn" 
                        id="export-timesheets-excel" 
                        data-toggle="tooltip" 
                        title="{{ cleanLang(__('lang.export')) }}">
                        <i class="ti-download"></i> {{ cleanLang(__('lang.export')) }}
                    </button>
                </div>

                <!-- Export JavaScript -->
                <script>
                $(document).ready(function() {
                    // Export to Excel functionality
                    $('#export-timesheets-excel').on('click', function(e) {
                        e.preventDefault();
                        
                        // Get all form data
                        var formData = {
                            'filter_timer_creatorid': $('#filter_timer_creatorid').val(),
                            'filter_timer_projectid': $('#filter_timer_projectid').val(),
                            'filter_grouping': $('#filter_grouping').val(),
                            'filter_date_created_start': $('#filter_date_created_start').val(),
                            'filter_date_created_end': $('#filter_date_created_end').val(),
                            'filter_timer_billing_status': $('#filter_timer_billing_status').val(),
                            'action': 'export',
                            'export_type': 'excel',
                            // Add standard fields that TimesheetsExport expects
                            'standard_field[timesheet_user]': 'on',
                            'standard_field[timesheet_task]': 'on',
                            'standard_field[timesheet_client]': 'on',
                            'standard_field[timesheet_project]': 'on',
                            'standard_field[timesheet_date]': 'on',
                            'standard_field[timesheet_time]': 'on'
                        };
                        
                        // Remove empty values
                        Object.keys(formData).forEach(key => {
                            if (formData[key] === null || formData[key] === '' || 
                                (Array.isArray(formData[key]) && formData[key].length === 0)) {
                                delete formData[key];
                            }
                        });
                        
                        // Build query string
                        var queryString = $.param(formData);
                        
                        // Create export URL
                        var exportUrl = "{{ urlResource('/timesheets/export') }}" + '?' + queryString;
                        
                        // Show loading state
                        var originalText = $(this).html();
                        $(this).html('<i class="ti-reload rotation"></i> {{ cleanLang(__('lang.exporting')) }}...');
                        $(this).prop('disabled', true);
                        
                        // Create temporary link and trigger download
                        var tempLink = document.createElement('a');
                        tempLink.href = exportUrl;
                        tempLink.download = 'timesheets_export_' + new Date().toISOString().slice(0,10) + '.xlsx';
                        document.body.appendChild(tempLink);
                        tempLink.click();
                        document.body.removeChild(tempLink);
                        
                        // Reset button after delay
                        setTimeout(function() {
                            $('#export-timesheets-excel').html(originalText);
                            $('#export-timesheets-excel').prop('disabled', false);
                        }, 2000);
                        
                        // Show success message
                        setTimeout(function() {
                            NX.growlNotify('{{ cleanLang(__('lang.export_started')) }}', 'success');
                        }, 500);
                    });
                    
                    // Reset filter functionality fix
                    $('.js-reset-filter-side-panel').on('click', function() {
                        // Reset all select2 elements
                        $('#filter_timer_creatorid').val(null).trigger('change');
                        $('#filter_timer_projectid').val(null).trigger('change');
                        $('#filter_grouping').val('none').trigger('change');
                        $('#filter_timer_billing_status').val(null).trigger('change');
                        
                        // Reset date fields to today
                        var today = new Date();
                        var todayString = today.getFullYear() + '-' + 
                            String(today.getMonth() + 1).padStart(2, '0') + '-' + 
                            String(today.getDate()).padStart(2, '0');
                            
                        $('.pickadate-timesheets').each(function() {
                            $(this).datepicker('setDate', today);
                            $(this).val(todayString);
                        });
                        
                        $('#filter_date_created_start').val(todayString);
                        $('#filter_date_created_end').val(todayString);
                        
                        // Trigger change events
                        $('.pickadate-timesheets').trigger('change');
                    });
                });
                </script>
            </div>
            <!--body-->
        </div>
    </form>
</div>
<!--sidebar-->