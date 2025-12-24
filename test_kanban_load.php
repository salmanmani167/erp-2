<?php
/**
 * Test script to simulate exact kanban loading process
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('max_execution_time', 300);
ini_set('memory_limit', '512M');

echo "<pre style='background:#000;color:#0f0;padding:20px;font-family:monospace;'>";
echo "=== KANBAN LOAD TEST ===\n\n";

try {
    // Load Composer autoloader
    require __DIR__.'/vendor/autoload.php';
    
    // Bootstrap Laravel
    $app = require __DIR__.'/bootstrap/app.php';
    $kernel = $app->make('Illuminate\Contracts\Console\Kernel');
    $kernel->bootstrap();
    
    echo "Laravel bootstrapped\n";
    echo "Memory usage: " . round(memory_get_usage()/1024/1024, 2) . " MB\n\n";
    
    // Simulate what the kanban controller does
    $statuses = \App\Models\LeadStatus::orderBy('leadstatus_position', 'asc')->get();
    
    echo "Found {$statuses->count()} statuses\n\n";
    
    $boards = [];
    $total_leads = 0;
    
    foreach ($statuses as $status) {
        echo "<span style='color:#ff0;'>Processing: {$status->leadstatus_title}</span>\n";
        
        $start_time = microtime(true);
        $start_memory = memory_get_usage();
        
        // This is what LeadRepository->search() does for kanban
        $leads = \App\Models\Lead::query()
            ->leftJoin('categories', 'categories.category_id', '=', 'leads.lead_categoryid')
            ->leftJoin('users', 'users.id', '=', 'leads.lead_creatorid')
            ->leftJoin('leads_status', 'leads_status.leadstatus_id', '=', 'leads.lead_status')
            ->where('leads.lead_status', $status->leadstatus_id)
            ->select('leads.*')
            ->paginate(20);
        
        $count = $leads->total();
        $total_leads += $count;
        
        $time_taken = round((microtime(true) - $start_time) * 1000, 2);
        $memory_used = round((memory_get_usage() - $start_memory)/1024/1024, 2);
        
        echo "  Leads: {$count}, Time: {$time_taken}ms, Memory: {$memory_used}MB\n";
        
        $boards[$status->leadstatus_id] = [
            'name' => $status->leadstatus_title,
            'count' => $count,
            'leads' => $leads
        ];
    }
    
    echo "\n<span style='color:#0ff;'>Total leads across all boards: {$total_leads}</span>\n";
    echo "Peak memory: " . round(memory_get_peak_usage()/1024/1024, 2) . " MB\n";
    
    // Now try to render like the view would
    echo "\n<span style='color:#ff0;'>Testing board rendering...</span>\n";
    
    foreach ($boards as $board_id => $board) {
        echo "  Board: {$board['name']} - ";
        
        try {
            foreach ($board['leads'] as $lead) {
                // Access properties that view uses
                $id = $lead->lead_id;
                $title = $lead->lead_title;
                $firstname = $lead->lead_firstname;
                $value = $lead->lead_value;
                $status = $lead->lead_status;
            }
            echo "<span style='color:#0f0;'>OK</span>\n";
        } catch (\Exception $e) {
            echo "<span style='color:#f00;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</span>\n";
            echo "  File: " . htmlspecialchars($e->getFile()) . ":" . $e->getLine() . "\n";
        }
    }
    
    echo "\n<span style='color:#0f0;'>=== TEST COMPLETE ===</span>\n";
    
} catch (\Exception $e) {
    echo "<span style='color:#f00;'>FATAL ERROR: " . htmlspecialchars($e->getMessage()) . "</span>\n";
    echo "File: " . htmlspecialchars($e->getFile()) . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . htmlspecialchars($e->getTraceAsString()) . "\n";
}

echo "</pre>";
