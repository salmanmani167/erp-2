/**
 * Timer Stop Modal Handler
 * Handles the display and submission of timer stop notes
 */

//global timer stop URL
var TIMER_STOP_URL = '';
var TIMER_STOP_FORM_ID = '';
var TIMER_STOP_SOURCE = '';

//show timer stop modal
$(document).on('click', '.js-timer-stop-button', function(e) {
    e.preventDefault();
    e.stopImmediatePropagation(); // Stop other handlers from executing
    
    console.log('Stop timer button clicked'); // Debug log
    
    //get the URL and form ID
    TIMER_STOP_URL = $(this).attr('data-url');
    TIMER_STOP_FORM_ID = $(this).attr('data-form-id');
    TIMER_STOP_SOURCE = $(this).attr('data-source') || 'card';
    
    console.log('Timer Stop URL:', TIMER_STOP_URL); // Debug log
    console.log('Timer Stop Form ID:', TIMER_STOP_FORM_ID); // Debug log
    
    //clear previous notes
    $('#timer_notes').val('');
    
    //show the modal
    $('#timerStopModal').modal('show');
    
    console.log('Modal should be visible now'); // Debug log
});

//handle form submission
$(document).on('submit', '#timerStopForm', function(e) {
    e.preventDefault();
    
    var notes = $('#timer_notes').val().trim();
    
    //disable submit button
    $('#timerStopSubmitButton').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> ' + NXLANG.processing);
    
    //prepare data
    var formData = {
        timer_notes: notes,
        source: TIMER_STOP_SOURCE
    };
    
    //make AJAX request
    $.ajax({
        url: TIMER_STOP_URL,
        type: 'POST',
        data: formData,
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            //close modal
            $('#timerStopModal').modal('hide');
            
            //show success message
            if (data.notification) {
                showNotification(data.notification[0], data.notification[1]);
            }
            
            //reload or update the page
            if (TIMER_STOP_FORM_ID) {
                nxAjaxUxRequest(TIMER_STOP_FORM_ID);
            } else {
                location.reload();
            }
        },
        error: function(xhr) {
            //re-enable submit button
            $('#timerStopSubmitButton').prop('disabled', false).html('<i class="mdi mdi-stop-circle"></i> ' + NXLANG.stop_timer);
            
            //show error message
            var errorMessage = 'An error occurred';
            if (xhr.responseJSON && xhr.responseJSON.notification) {
                errorMessage = xhr.responseJSON.notification[1];
            } else if (xhr.responseText) {
                errorMessage = xhr.responseText;
            }
            showNotification('error', errorMessage);
        }
    });
});

//reset form when modal is closed
$('#timerStopModal').on('hidden.bs.modal', function() {
    $('#timer_notes').val('');
    $('#timerStopSubmitButton').prop('disabled', false).html('<i class="mdi mdi-stop-circle"></i> ' + NXLANG.stop_timer);
});
