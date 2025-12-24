<!-- action buttons -->
@include('pages.leads.components.misc.list-page-actions')
<!-- action buttons -->

<!--status filter widgets-->
@if(auth()->user()->is_team && auth()->user()->pref_view_leads_layout == 'list')
@include('pages.leads.components.misc.status-filter-widgets')
@endif
<!--status filter widgets-->

@if(auth()->user()->pref_view_leads_layout =='list')
<div class="card-embed-fix  kanban-wrapper">
    @include('pages.leads.components.table.wrapper')
</div>
@else
<div class="card-embed-fix  kanban-wrapper">
    @include('pages.leads.components.kanban.wrapper')
</div>
@endif


<!--filter-->
@if(auth()->user()->is_team)
@include('pages.leads.components.misc.filter-leads')
@endif
<!--filter-->