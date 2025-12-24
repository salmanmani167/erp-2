<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeadService
{
    /**
     * Update lead priority
     *
     * @param int $leadId
     * @param string|null $priority
     * @return array
     */
    public function updatePriority($leadId, $priority)
    {
        try {
            // Validate priority value
            $validPriorities = ['urgent', 'high', 'normal', null];
            
            if ($priority !== null && !in_array($priority, $validPriorities)) {
                return [
                    'success' => false,
                    'message' => 'Invalid priority value'
                ];
            }
            
            // Find the lead
            $lead = Lead::find($leadId);
            
            if (!$lead) {
                return [
                    'success' => false,
                    'message' => 'Lead not found'
                ];
            }
            
            // Update the priority
            $lead->lead_priority = $priority;
            $lead->save();
            
            // Log the activity
            Log::info('Lead priority updated', [
                'lead_id' => $leadId,
                'priority' => $priority,
                'user_id' => auth()->id()
            ]);
            
            return [
                'success' => true,
                'message' => 'Priority updated successfully',
                'data' => [
                    'lead_id' => $leadId,
                    'priority' => $priority
                ]
            ];
            
        } catch (\Exception $e) {
            Log::error('Error updating lead priority', [
                'lead_id' => $leadId,
                'priority' => $priority,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'An error occurred while updating priority'
            ];
        }
    }
}
