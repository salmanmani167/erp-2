<!--kanban bulk actions-->
@include('pages.leads.components.actions.checkbox-actions')

<!--main table view-->
@include('pages.leads.components.kanban.kanban')

<!--Update Card Poistion-->
<!--export-->
@if(config('visibility.list_page_actions_exporting'))
@include('pages.export.leads.export')
@endif

<script>
$(document).ready(function() {
    // Toggle selection mode when clicking select all button
    $(document).on('click', '.kanban-select-all-btn', function(e) {
        e.stopPropagation();
        var boardId = $(this).data('board-id');
        var $boardCheckboxes = $('#kanban-board-wrapper-' + boardId + ' .kanban-lead-checkbox');
        var checkedInBoard = $boardCheckboxes.filter(':checked').length;
        var totalInBoard = $boardCheckboxes.length;
        
        // Show checkboxes in this board
        $('#kanban-board-wrapper-' + boardId + ' .kanban-card-checkbox-wrapper').removeClass('hidden');
        
        // Toggle: if all are checked, uncheck all; otherwise, check all
        if (checkedInBoard === totalInBoard && totalInBoard > 0) {
            // Uncheck all leads in this board
            $boardCheckboxes.prop('checked', false).trigger('change');
            // Update icon to select mode
            $(this).find('i').removeClass('mdi-checkbox-multiple-blank-outline').addClass('mdi-checkbox-multiple-marked-outline');
            $(this).attr('data-original-title', '{{ cleanLang(__("lang.select_all")) }}');
        } else {
            // Select all leads in this board
            $boardCheckboxes.prop('checked', true).trigger('change');
            // Update icon to deselect mode
            $(this).find('i').removeClass('mdi-checkbox-multiple-marked-outline').addClass('mdi-checkbox-multiple-blank-outline');
            $(this).attr('data-original-title', '{{ cleanLang(__("lang.deselect_all")) }}');
        }
    });
    
    // Handle individual checkbox change
    $(document).on('change', '.kanban-lead-checkbox', function(e) {
        e.stopPropagation();
        var checkedCount = $('.kanban-lead-checkbox:checked').length;
        
        // Update select all button icons based on board state
        $('.kanban-select-all-btn').each(function() {
            var boardId = $(this).data('board-id');
            var $boardCheckboxes = $('#kanban-board-wrapper-' + boardId + ' .kanban-lead-checkbox');
            var checkedInBoard = $boardCheckboxes.filter(':checked').length;
            var totalInBoard = $boardCheckboxes.length;
            
            if (checkedInBoard === totalInBoard && totalInBoard > 0) {
                $(this).find('i').removeClass('mdi-checkbox-multiple-marked-outline').addClass('mdi-checkbox-multiple-blank-outline');
                $(this).attr('data-original-title', '{{ cleanLang(__("lang.deselect_all")) }}');
            } else {
                $(this).find('i').removeClass('mdi-checkbox-multiple-blank-outline').addClass('mdi-checkbox-multiple-marked-outline');
                $(this).attr('data-original-title', '{{ cleanLang(__("lang.select_all")) }}');
            }
        });
        
        if (checkedCount > 0) {
            $('#leads-checkbox-actions-container').removeClass('hidden');
        } else {
            $('#leads-checkbox-actions-container').addClass('hidden');
            // Hide all checkboxes when nothing selected
            $('.kanban-card-checkbox-wrapper').addClass('hidden');
        }
    });
    
    // Prevent card modal from opening when clicking checkbox
    $(document).on('click', '.kanban-card-checkbox-wrapper, .kanban-lead-checkbox', function(e) {
        e.stopPropagation();
    });
    
    // Override bulk action form submission to use kanban checkboxes
    $(document).on('click', '#leads-checkbox-actions-container button', function() {
        // Create hidden form with selected lead IDs for bulk actions
        var formId = $(this).data('form-id');
        if (formId === 'leads-list-table') {
            $(this).data('form-id', 'leads-kanban-form');
        }
    });
    
    // Reload page after actions modal is closed (for kanban view)
    $(document).on('hidden.bs.modal', '#actionsModal', function() {
        if ($('.kanban-lead-checkbox:checked').length > 0) {
            location.reload();
        }
    });
});
</script>

<style>
.kanban-card-checkbox-wrapper {
    position: absolute;
    top: 2px;
    right: 5px;
    z-index: 10;
}
.kanban-card {
    position: relative;
}
.kanban-select-all-btn {
    margin-left: 8px;
}
.kanban-select-all-btn i {
    font-size: 16px;
}
</style>

<!--hidden form for bulk actions-->
<form id="leads-kanban-form" class="hidden"></form>