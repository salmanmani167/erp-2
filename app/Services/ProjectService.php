<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Project Service
 * Handles all business logic for project operations
 * Keeps controller thin and logic separated from existing code
 */
class ProjectService
{
    /**
     * Toggle a project as internal
     * Only one project can be marked as internal at a time
     * When marking a project as internal, all other projects are set to not internal
     * 
     * @param int $projectId The project ID to toggle
     * @return array ['success' => bool, 'project' => Project|null, 'message' => string, 'is_internal' => bool]
     */
    public function toggleInternal(int $projectId): array
    {
        try {
            // Find the project
            $project = Project::find($projectId);

            if (!$project) {
                Log::error('Project Service: Project not found', [
                    'process' => '[ProjectService]',
                    'function' => __FUNCTION__,
                    'file' => basename(__FILE__),
                    'line' => __LINE__,
                    'project_id' => $projectId
                ]);

                return [
                    'success' => false,
                    'project' => null,
                    'message' => 'Project not found',
                    'is_internal' => false
                ];
            }

            // Use transaction to ensure data consistency
            DB::beginTransaction();

            try {
                // If project is currently internal, just unmark it
                if ($project->project_is_internal == 1) {
                    $project->project_is_internal = 0;
                    $project->save();

                    DB::commit();

                    Log::info('Project Service: Project unmarked as internal', [
                        'process' => '[ProjectService]',
                        'function' => __FUNCTION__,
                        'project_id' => $projectId
                    ]);

                    return [
                        'success' => true,
                        'project' => $project,
                        'message' => 'Project has been unmarked as internal',
                        'is_internal' => false
                    ];
                }

                // First, unmark all other projects as internal
                Project::where('project_is_internal', 1)
                    ->where('project_id', '!=', $projectId)
                    ->update(['project_is_internal' => 0]);

                // Mark the selected project as internal
                $project->project_is_internal = 1;
                $project->save();

                DB::commit();

                Log::info('Project Service: Project marked as internal', [
                    'process' => '[ProjectService]',
                    'function' => __FUNCTION__,
                    'project_id' => $projectId
                ]);

                return [
                    'success' => true,
                    'project' => $project,
                    'message' => 'Project has been marked as internal',
                    'is_internal' => true
                ];

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Project Service: Failed to toggle internal status', [
                'process' => '[ProjectService]',
                'function' => __FUNCTION__,
                'file' => basename(__FILE__),
                'line' => __LINE__,
                'project_id' => $projectId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'project' => null,
                'message' => 'Failed to update project internal status',
                'is_internal' => false
            ];
        }
    }

    /**
     * Get the current internal project
     * 
     * @return Project|null
     */
    public function getInternalProject(): ?Project
    {
        return Project::where('project_is_internal', 1)->first();
    }

    /**
     * Check if a project is internal
     * 
     * @param int $projectId
     * @return bool
     */
    public function isInternal(int $projectId): bool
    {
        $project = Project::find($projectId);
        return $project ? (bool) $project->project_is_internal : false;
    }
}
