<?php
/**
 * Debug script to find problematic leads causing kanban view errors
 * Access via browser: http://your-domain.com/application/debug_leads_kanban.php
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('max_execution_time', 300);

echo "<pre style='background:#000;color:#0f0;padding:20px;font-family:monospace;'>";
echo "=== LEADS KANBAN DEBUG SCRIPT ===\n\n";

try {
    // Load Composer autoloader
    require __DIR__.'/vendor/autoload.php';
    
    // Bootstrap Laravel
    $app = require __DIR__.'/bootstrap/app.php';
    $kernel = $app->make('Illuminate\Contracts\Console\Kernel');
    $kernel->bootstrap();
    
    echo "Laravel bootstrapped successfully\n\n";
    
    // Get all lead statuses
    $statuses = \App\Models\LeadStatus::orderBy('leadstatus_position', 'asc')->get();
    
    echo "Found " . $statuses->count() . " lead statuses\n\n";
    
    $error_count = 0;
    $success_count = 0;
    
    foreach ($statuses as $status) {
        echo "<span style='color:#ff0;'>Checking status: {$status->leadstatus_title} (ID: {$status->leadstatus_id})</span>\n";
        
        // Get leads for this status with relationships
        $leads = \App\Models\Lead::where('lead_status', $status->leadstatus_id)
            ->with(['assigned'])
            ->withCount(['attachments', 'comments', 'checklists'])
            ->get();
        
        echo "  - Found " . $leads->count() . " leads\n";
        
        if ($leads->count() > 0) {
            foreach ($leads as $lead) {
                try {
                    // Try to access lead properties
                    $id = $lead->lead_id;
                    $title = $lead->lead_title ?? 'NO TITLE';
                    $firstname = $lead->lead_firstname ?? '';
                    $lastname = $lead->lead_lastname ?? '';
                    
                    // Check assigned users
                    $assigned_count = 0;
                    if ($lead->assigned) {
                        $assigned_count = $lead->assigned->count();
                        foreach ($lead->assigned as $user) {
                            $user_id = $user->id ?? 'NULL';
                            $user_name = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                        }
                    }
                    
                    // Check counts
                    $attachments = $lead->attachments_count ?? 0;
                    $comments = $lead->comments_count ?? 0;
                    $checklist = $lead->checklists_count ?? 0;
                    
                    echo "<span style='color:#0f0;'>    ✓ Lead ID {$id}: {$firstname} {$lastname} - {$title}</span>\n";
                    echo "      Assigned: {$assigned_count}, Attachments: {$attachments}, Comments: {$comments}, Checklist: {$checklist}\n";
                    $success_count++;
                    
                } catch (\Exception $e) {
                    $error_count++;
                    echo "<span style='color:#f00;'>    ✗ ERROR with Lead ID {$lead->lead_id}: " . htmlspecialchars($e->getMessage()) . "</span>\n";
                    echo "      File: " . htmlspecialchars($e->getFile()) . "\n";
                    echo "      Line: " . $e->getLine() . "\n";
                    echo "      ---\n";
                    echo "      Lead data:\n";
                    echo htmlspecialchars(print_r($lead->toArray(), true));
                    echo "      ---\n\n";
                }
            }
        }
        echo "\n";
    }
    
    echo "\n<span style='color:#0ff;'>=== DEBUG COMPLETE ===</span>\n";
    echo "Success: {$success_count} leads\n";
    echo "<span style='color:" . ($error_count > 0 ? '#f00' : '#0f0') . ";'>Errors: {$error_count} leads</span>\n";
    
} catch (\Exception $e) {
    echo "<span style='color:#f00;'>FATAL ERROR: " . htmlspecialchars($e->getMessage()) . "</span>\n";
    echo "File: " . htmlspecialchars($e->getFile()) . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace:\n" . htmlspecialchars($e->getTraceAsString()) . "\n";
}

echo "</pre>";
