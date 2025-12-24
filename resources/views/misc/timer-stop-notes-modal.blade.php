<!-- Stop Timer Modal with Notes -->
<div class="modal" role="dialog" aria-labelledby="stopTimerModal" id="stopTimerModal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="stopTimerForm">
                
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti-timer"></i> @lang('lang.stop_timer')
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="timer-modal-close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body" id="stopTimerModalBody">
                    <div class="form-group row">
                        <label class="col-12 col-form-label text-left">
                            @lang('lang.timer_notes')
                            <span class="text-danger">*</span>
                        </label>
                        <div class="col-12">
                            <textarea class="form-control" name="timer_notes" rows="5" 
                                      placeholder="@lang('lang.timer_notes_placeholder')" 
                                      id="timer_notes_input"></textarea>
                            <small class="form-text text-muted">
                                @lang('lang.timer_notes_required_description')
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal" id="timer-cancel-btn">
                        @lang('lang.cancel')
                    </button>
                    <button type="submit" class="btn btn-danger waves-effect waves-light" id="timer-save-btn">
                        <i class="ti-save"></i> @lang('lang.save')
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for modal handling -->
<script>
(function() {
    var currentTaskId = null;
    
    // When stop timer button is clicked, show modal
    $(document).on('click', '.js-timer-stop-with-notes', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        currentTaskId = $(this).data('task-id');
        console.log('Opening timer notes modal for task:', currentTaskId);
        
        $('#stopTimerModal').modal('show');
        setTimeout(function() {
            $('#timer_notes_input').focus();
        }, 500);
    });

    // Cancel button - just close modal, timer keeps running
    $(document).on('click', '#timer-cancel-btn, #timer-modal-close', function() {
        $('#stopTimerModal').modal('hide');
    });

    // Handle form submission
    $(document).on('submit', '#stopTimerForm', function(e) {
        e.preventDefault();
        
        var notes = $('#timer_notes_input').val().trim();
        
        // Validate notes are required (only on submit)
        if (!notes || notes.length === 0) {
            if (typeof NX !== 'undefined' && typeof NX.notification === 'function') {
                NX.notification({
                    message: '@lang("lang.timer_notes_required_error")',
                    type: 'error'
                });
            } else {
                alert('@lang("lang.timer_notes_required_error")');
            }
            $('#timer_notes_input').addClass('is-invalid').focus();
            return false;
        }
        
        // Remove invalid class if present
        $('#timer_notes_input').removeClass('is-invalid');
        
        // Disable submit button and show loading
        var submitBtn = $('#timer-save-btn');
        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
        
        // Build URL
        var url = '/tasks/timer/' + currentTaskId + '/stop-with-notes';
        
        // Submit via AJAX
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                timer_notes: notes,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close modal
                $('#stopTimerModal').modal('hide');
                
                // Show success message
                if (typeof NX !== 'undefined' && typeof NX.notification === 'function') {
                    NX.notification({
                        message: '@lang("lang.timer_stopped_successfully")',
                        type: 'success'
                    });
                }
                
                // Reload page to update timer display
                setTimeout(function() {
                    location.reload();
                }, 500);
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html('<i class="ti-save"></i> @lang("lang.save")');
                
                var errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '@lang("lang.error_request_could_not_be_completed")';
                if (typeof NX !== 'undefined' && typeof NX.notification === 'function') {
                    NX.notification({
                        message: errorMsg,
                        type: 'error'
                    });
                } else {
                    alert(errorMsg);
                }
            }
        });
    });

    // Clear notes and reset when modal is closed
    $(document).on('hidden.bs.modal', '#stopTimerModal', function() {
        $('#timer_notes_input').val('').removeClass('is-invalid');
        $('#timer-save-btn').prop('disabled', false).html('<i class="ti-save"></i> @lang("lang.save")');
        currentTaskId = null;
    });
    
    // Remove invalid class when user starts typing
    $(document).on('input', '#timer_notes_input', function() {
        $(this).removeClass('is-invalid');
    });
})();
</script>
