<?php

namespace App\Services;

use App\Models\Timer;
use App\Repositories\TimerRepository;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Timer Service
 * Handles all business logic for timer operations
 * Keeps controller thin and logic separated from existing code
 */
class TimerService
{
    protected $timerRepository;

    public function __construct(TimerRepository $timerRepository)
    {
        $this->timerRepository = $timerRepository;
    }

    /**
     * Stop timer with notes
     * This method extends the existing stopRunningTimers functionality
     * 
     * @param array $data
     *   - timer_creatorid: user id (required)
     *   - timer_notes: notes text (optional)
     *   - timer_taskid: task id (optional)
     *   - timer_projectid: project id (optional)
     * @return array ['success' => bool, 'timers' => collection, 'message' => string]
     */
    public function stopTimerWithNotes(array $data): array
    {
        try {
            // Validation
            if (!isset($data['timer_creatorid']) || !is_numeric($data['timer_creatorid'])) {
                Log::error('Timer Service: Missing or invalid timer_creatorid', [
                    'process' => '[TimerService]',
                    'function' => __FUNCTION__,
                    'file' => basename(__FILE__),
                    'line' => __LINE__,
                    'data' => $data
                ]);
                
                return [
                    'success' => false,
                    'timers' => collect(),
                    'message' => 'Invalid user ID provided'
                ];
            }

            // Validate notes are required
            if (!isset($data['timer_notes']) || empty(trim($data['timer_notes']))) {
                Log::warning('Timer Service: Timer notes are required', [
                    'process' => '[TimerService]',
                    'function' => __FUNCTION__,
                    'user_id' => $data['timer_creatorid']
                ]);
                
                return [
                    'success' => false,
                    'timers' => collect(),
                    'message' => 'Timer notes are required'
                ];
            }

            // Get running timers query
            $query = Timer::where('timer_status', 'running')
                ->where('timer_creatorid', $data['timer_creatorid']);

            // Optional: Filter by task
            if (isset($data['timer_taskid']) && is_numeric($data['timer_taskid'])) {
                $query->where('timer_taskid', $data['timer_taskid']);
            }

            // Optional: Filter by project
            if (isset($data['timer_projectid']) && is_numeric($data['timer_projectid'])) {
                $query->where('timer_projectid', $data['timer_projectid']);
            }

            // Get all matching timers
            $timers = $query->get();

            if ($timers->isEmpty()) {
                return [
                    'success' => true,
                    'timers' => $timers,
                    'message' => 'No running timers found'
                ];
            }

            // Stop each timer and add notes
            $now = Carbon::now()->timestamp;
            $stoppedCount = 0;

            foreach ($timers as $timer) {
                // Calculate elapsed time
                $timer->timer_stopped = $now;
                $timer->timer_time = $now - $timer->timer_started;
                $timer->timer_status = 'stopped';
                
                // Add notes (now required)
                $timer->timer_notes = trim($data['timer_notes']);
                
                // Log timer stop for debugging
                \Log::info('Timer stopped via TimerService', [
                    'reason' => 'manual_stop_with_notes',
                    'timer_id' => $timer->timer_id,
                    'user_id' => $timer->timer_creatorid,
                    'task_id' => $timer->timer_taskid,
                    'project_id' => $timer->timer_projectid ?? null,
                    'elapsed_seconds' => $timer->timer_time,
                    'timer_notes' => $timer->timer_notes,
                    'stopped_by' => auth()->id(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'timestamp' => now()->toDateTimeString()
                ]);
                
                $timer->save();
                $stoppedCount++;
            }

            Log::info('Timer Service: Successfully stopped timers with notes', [
                'process' => '[TimerService]',
                'function' => __FUNCTION__,
                'stopped_count' => $stoppedCount,
                'user_id' => $data['timer_creatorid']
            ]);

            return [
                'success' => true,
                'timers' => $timers,
                'message' => "Successfully stopped {$stoppedCount} timer(s)"
            ];

        } catch (\Exception $e) {
            Log::error('Timer Service: Exception while stopping timer', [
                'process' => '[TimerService]',
                'function' => __FUNCTION__,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'timers' => collect(),
                'message' => 'An error occurred while stopping the timer'
            ];
        }
    }

    /**
     * Get running timer details for a user
     * 
     * @param int $userId
     * @return Timer|null
     */
    public function getRunningTimer(int $userId): ?Timer
    {
        return Timer::where('timer_creatorid', $userId)
            ->where('timer_status', 'running')
            ->with(['task', 'creator'])
            ->first();
    }

    /**
     * Validate timer ownership
     * 
     * @param int $timerId
     * @param int $userId
     * @return bool
     */
    public function validateTimerOwnership(int $timerId, int $userId): bool
    {
        return Timer::where('timer_id', $timerId)
            ->where('timer_creatorid', $userId)
            ->exists();
    }

    /**
     * Get timer statistics for a user
     * 
     * @param int $userId
     * @param array $filters (optional)
     * @return array
     */
    public function getUserTimerStats(int $userId, array $filters = []): array
    {
        $query = Timer::where('timer_creatorid', $userId)
            ->where('timer_status', 'stopped');

        // Apply date filters if provided
        if (isset($filters['date_from'])) {
            $query->whereDate('timer_created', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('timer_created', '<=', $filters['date_to']);
        }

        $totalSeconds = $query->sum('timer_time');
        $totalCount = $query->count();

        return [
            'total_seconds' => $totalSeconds,
            'total_hours' => round($totalSeconds / 3600, 2),
            'total_count' => $totalCount,
            'average_seconds' => $totalCount > 0 ? round($totalSeconds / $totalCount) : 0
        ];
    }

    /**
     * Export timesheets to Excel with applied filters
     * 
     * @param array $filters
     *   - filter_timer_creatorid: array of user IDs
     *   - filter_timer_projectid: project ID
     *   - filter_grouping: grouping type (none, task, user)
     *   - filter_date_created_start: start date (Y-m-d)
     *   - filter_date_created_end: end date (Y-m-d)
     *   - filter_timer_billing_status: billing status (invoiced, not_invoiced)
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportToExcel(array $filters = []): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        try {
            // Store original request data
            $originalRequest = request()->all();
            
            // Apply filters to the search
            $this->applyFiltersToSearch($filters);

            // Add required filter for stopped timers (timesheets only show stopped timers)
            request()->merge(['filter_timer_status' => 'stopped']);

            // Create export instance with filtered data
            $export = new \App\Exports\TimesheetsExport($this->timerRepository, app(\App\Repositories\CustomFieldsRepository::class));

            // Generate filename with current date and filters info
            $filename = $this->generateExportFilename($filters);

            Log::info('Timer Service: Starting timesheets export', [
                'process' => '[TimerService]',
                'function' => __FUNCTION__,
                'file' => basename(__FILE__),
                'line' => __LINE__,
                'filters' => $filters,
                'request_data' => request()->all(),
                'filename' => $filename
            ]);

            // Download the Excel file
            $result = \Maatwebsite\Excel\Facades\Excel::download($export, $filename);

            // Restore original request data
            request()->replace($originalRequest);

            return $result;

        } catch (\Exception $e) {
            Log::error('Timer Service: Export failed', [
                'process' => '[TimerService]',
                'function' => __FUNCTION__,
                'file' => basename(__FILE__),
                'line' => __LINE__,
                'error' => $e->getMessage(),
                'filters' => $filters,
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Apply filters to the repository search
     * 
     * @param array $filters
     * @return void
     */
    protected function applyFiltersToSearch(array $filters): void
    {
        // Set filters in the request for the repository to pick up
        $requestData = [];

        // Handle user IDs (can be array from multi-select)
        if (isset($filters['filter_timer_creatorid']) && !empty($filters['filter_timer_creatorid'])) {
            if (is_string($filters['filter_timer_creatorid'])) {
                // Convert comma-separated string to array if needed
                $requestData['filter_timer_creatorid'] = explode(',', $filters['filter_timer_creatorid']);
            } else {
                $requestData['filter_timer_creatorid'] = $filters['filter_timer_creatorid'];
            }
        }

        if (isset($filters['filter_timer_projectid']) && !empty($filters['filter_timer_projectid'])) {
            $requestData['filter_timer_projectid'] = $filters['filter_timer_projectid'];
        }

        if (isset($filters['filter_grouping']) && !empty($filters['filter_grouping']) && $filters['filter_grouping'] !== 'none') {
            $requestData['filter_grouping'] = $filters['filter_grouping'];
        }

        if (isset($filters['filter_date_created_start']) && !empty($filters['filter_date_created_start'])) {
            $requestData['filter_date_created_start'] = $filters['filter_date_created_start'];
        }

        if (isset($filters['filter_date_created_end']) && !empty($filters['filter_date_created_end'])) {
            $requestData['filter_date_created_end'] = $filters['filter_date_created_end'];
        }

        if (isset($filters['filter_timer_billing_status']) && !empty($filters['filter_timer_billing_status'])) {
            $requestData['filter_timer_billing_status'] = $filters['filter_timer_billing_status'];
        }

        // Add all standard field selections that the export expects
        if (isset($filters['standard_field'])) {
            foreach ($filters['standard_field'] as $field => $value) {
                $requestData['standard_field'][$field] = $value;
            }
        } else {
            // Default standard fields if not provided
            $requestData['standard_field'] = [
                'timesheet_user' => 'on',
                'timesheet_task' => 'on',
                'timesheet_client' => 'on',
                'timesheet_project' => 'on',
                'timesheet_date' => 'on',
                'timesheet_time' => 'on'
            ];
        }

        // Merge with current request
        request()->merge($requestData);

        Log::info('Timer Service: Applied filters to search', [
            'process' => '[TimerService]',
            'function' => __FUNCTION__,
            'original_filters' => $filters,
            'applied_request_data' => $requestData
        ]);
    }

    /**
     * Generate export filename based on filters and current date
     * 
     * @param array $filters
     * @return string
     */
    protected function generateExportFilename(array $filters): string
    {
        $filename = 'timesheets_export_' . date('Y-m-d_H-i-s');

        // Add filter info to filename
        $filterInfo = [];

        if (isset($filters['filter_date_created_start']) && isset($filters['filter_date_created_end'])) {
            $filterInfo[] = 'from_' . $filters['filter_date_created_start'] . '_to_' . $filters['filter_date_created_end'];
        }

        if (isset($filters['filter_timer_billing_status'])) {
            $filterInfo[] = $filters['filter_timer_billing_status'];
        }

        if (isset($filters['filter_grouping']) && $filters['filter_grouping'] !== 'none') {
            $filterInfo[] = 'grouped_by_' . $filters['filter_grouping'];
        }

        if (!empty($filterInfo)) {
            $filename .= '_' . implode('_', $filterInfo);
        }

        return $filename . '.xlsx';
    }

    /**
     * Validate export filters
     * 
     * @param array $filters
     * @return array ['valid' => bool, 'errors' => array]
     */
    public function validateExportFilters(array $filters): array
    {
        $errors = [];

        // Validate date format and range
        if (isset($filters['filter_date_created_start'])) {
            $startDate = \Carbon\Carbon::createFromFormat('Y-m-d', $filters['filter_date_created_start']);
            if (!$startDate) {
                $errors[] = 'Invalid start date format. Use Y-m-d format.';
            }
        }

        if (isset($filters['filter_date_created_end'])) {
            $endDate = \Carbon\Carbon::createFromFormat('Y-m-d', $filters['filter_date_created_end']);
            if (!$endDate) {
                $errors[] = 'Invalid end date format. Use Y-m-d format.';
            }
        }

        // Validate date range
        if (isset($startDate) && isset($endDate) && $startDate && $endDate) {
            if ($startDate->gt($endDate)) {
                $errors[] = 'Start date cannot be later than end date.';
            }

            // Check if date range is not too large (optional business rule)
            if ($startDate->diffInDays($endDate) > 365) {
                $errors[] = 'Date range cannot exceed 365 days.';
            }
        }

        // Validate grouping option
        if (isset($filters['filter_grouping'])) {
            $validGroupings = ['none', 'task', 'user'];
            if (!in_array($filters['filter_grouping'], $validGroupings)) {
                $errors[] = 'Invalid grouping option. Must be: none, task, or user.';
            }
        }

        // Validate billing status
        if (isset($filters['filter_timer_billing_status'])) {
            $validStatuses = ['invoiced', 'not_invoiced'];
            if (!in_array($filters['filter_timer_billing_status'], $validStatuses)) {
                $errors[] = 'Invalid billing status. Must be: invoiced or not_invoiced.';
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}
