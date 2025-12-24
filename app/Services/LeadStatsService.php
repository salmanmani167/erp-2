<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadStatus;
use Illuminate\Support\Facades\DB;

class LeadStatsService
{
    /**
     * Get status filter widgets with counts
     * Returns array of status widgets for filtering leads
     * 
     * @return array
     */
    public function getStatusFilterWidgets()
    {
        try {
            // Get all lead statuses
            $statuses = LeadStatus::orderBy('leadstatus_position', 'asc')->get();
            
            $widgets = [];
            
            foreach ($statuses as $status) {
                // Count leads and sum values for each status
                $count = Lead::where('lead_status', $status->leadstatus_id)->count();
                $total_value = Lead::where('lead_status', $status->leadstatus_id)
                    ->sum('lead_value');
                
                $widgets[] = [
                    'id' => $status->leadstatus_id,
                    'title' => $status->leadstatus_title,
                    'color' => $status->leadstatus_color ?? '#4CAF50',
                    'count' => $count,
                    'value' => $total_value,
                    'url' => url('/leads?filter_lead_status=' . $status->leadstatus_id)
                ];
            }
            
            // Add "All Leads" widget at the beginning
            $total_count = Lead::count();
            $total_value = Lead::sum('lead_value');
            array_unshift($widgets, [
                'id' => 'all',
                'title' => __('lang.all_leads'),
                'color' => '#607D8B',
                'count' => $total_count,
                'value' => $total_value,
                'url' => url('/leads')
            ]);
            
            return $widgets;
            
        } catch (\Exception $e) {
            \Log::error('Error in LeadStatsService::getStatusFilterWidgets', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [];
        }
    }
    
    /**
     * Get status counts grouped by status
     * 
     * @return array
     */
    public function getStatusCounts()
    {
        try {
            $counts = Lead::select('lead_status', DB::raw('count(*) as total'))
                ->groupBy('lead_status')
                ->pluck('total', 'lead_status')
                ->toArray();
            
            return $counts;
            
        } catch (\Exception $e) {
            \Log::error('Error in LeadStatsService::getStatusCounts', [
                'error' => $e->getMessage()
            ]);
            
            return [];
        }
    }
    
    /**
     * Get lead statistics for dashboard
     * 
     * @return array
     */
    public function getDashboardStats()
    {
        try {
            return [
                'total_leads' => Lead::count(),
                'new_leads_today' => Lead::whereDate('lead_created', today())->count(),
                'new_leads_this_week' => Lead::whereBetween('lead_created', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->count(),
                'new_leads_this_month' => Lead::whereMonth('lead_created', now()->month)
                    ->whereYear('lead_created', now()->year)
                    ->count(),
            ];
            
        } catch (\Exception $e) {
            \Log::error('Error in LeadStatsService::getDashboardStats', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'total_leads' => 0,
                'new_leads_today' => 0,
                'new_leads_this_week' => 0,
                'new_leads_this_month' => 0,
            ];
        }
    }
}
