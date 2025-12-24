{{-- Status Filter Widgets --}}
<div class="row" id="leads-stats-wrapper" style="{{ auth()->user()->pref_view_leads_layout == 'kanban' ? 'display: none;' : 'display: flex;' }}">
    @if(isset($status_widgets) && count($status_widgets) > 0)
    @foreach($status_widgets as $widget)
    <div class="col-sm click-url cursor-pointer" data-url="{{ $widget['url'] }}" style="flex: 1; min-width: 0;">
        <div class="card">
            <div class="card-body p-l-10 p-r-10">
                <div class="d-flex p-5 no-block">
                    <span class="align-slef-center">
                        <h6 class="m-b-0" style="font-size: 20px; font-weight: 700;">{{ $widget['count'] }}</h6>
                        <p class="text-muted m-b-0" style="font-size: 13px; font-weight: 600;">{{ $widget['title'] }}</p>
                        <small class="text-muted" style="font-size: 13px;">
                            <i class="ti-wallet" style="font-size: 13px;"></i> {{ runtimeMoneyFormat($widget['value'] ?? 0) }}
                        </small>
                    </span>
                </div>
            </div>
            <div class="progress">
                <div class="progress-bar w-100 h-px-3" 
                     style="background-color: {{ $widget['color'] }};" 
                     role="progressbar" 
                     aria-valuenow="100" 
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    @endforeach
    @endif
</div>

<script>
// Handle dynamic show/hide of status widgets based on view layout
document.addEventListener('DOMContentLoaded', function() {
    function updateStatsVisibility() {
        const statsWrapper = document.getElementById('leads-stats-wrapper');
        if (statsWrapper) {
            // Check if we're in kanban view by looking for kanban board AND absence of table
            const kanbanBoard = document.querySelector('.js-trigger-leads-kanban-board');
            const leadsTable = document.querySelector('#leads-table-wrapper') || document.querySelector('.table-responsive');
            const isKanbanView = kanbanBoard && !leadsTable;
            
            // Show on list view, hide on kanban view
            if (isKanbanView) {
                statsWrapper.style.display = 'none';
            } else {
                statsWrapper.style.display = 'flex';
            }
        }
    }

    // Initial check
    updateStatsVisibility();

    // Listen for view changes (if there are events or observers)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                updateStatsVisibility();
            }
        });
    });

    // Observe changes to the main content area
    const leadsLayoutWrapper = document.getElementById('leads-layout-wrapper');
    if (leadsLayoutWrapper) {
        observer.observe(leadsLayoutWrapper, {
            childList: true,
            subtree: true
        });
    }

    // Also listen for any AJAX or layout changes
    document.addEventListener('click', function(e) {
        setTimeout(updateStatsVisibility, 200); // Small delay for DOM updates
    });
});
</script>

<style>
<style>
#leads-stats-wrapper .card {
    transition: all 0.2s ease;
    margin-bottom: 0;
}

#leads-stats-wrapper .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

#leads-stats-wrapper .col-sm {
    padding-left: 5px;
    padding-right: 5px;
}

@media (max-width: 768px) {
    #leads-stats-wrapper .col-sm {
        flex: 0 0 50%;
        max-width: 50%;
    }
}
</style>
