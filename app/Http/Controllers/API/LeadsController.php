<?php

/** --------------------------------------------------------------------------------
 * This controller manages API endpoints for leads
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Repositories\LeadRepository;
use App\Repositories\LeadAssignedRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class LeadsController extends Controller {

    protected $leadrepo;

    public function __construct(LeadRepository $leadrepo) {
        $this->leadrepo = $leadrepo;
    }

    /**
     * Store a new lead from external API
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request) {
        
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'phonenumber' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|integer',
            'description' => 'nullable|string',
            'status' => 'required|integer|exists:leads_status,leadstatus_id',
            'hash' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify the hash for security
        $expectedHash = config('settings.api_leads_hash', env('API_LEADS_HASH', 'your-secret-hash'));
        
        if ($request->hash !== $expectedHash) {
            Log::warning('API Leads - Invalid hash attempt', [
                'ip' => $request->ip(),
                'provided_hash' => $request->hash
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Invalid hash'
            ], 401);
        }

        try {
            // Split name into firstname and lastname
            $nameParts = explode(' ', $request->name, 2);
            $firstname = $nameParts[0] ?? '';
            $lastname = $nameParts[1] ?? '';

            // Get the last row (order by position - desc)
            if ($last = Lead::orderBy('lead_position', 'desc')->first()) {
                $position = $last->lead_position + config('settings.db_position_increment', 10);
            } else {
                $position = config('settings.db_position_increment', 10);
            }

            // Get default category
            $defaultCategory = \App\Models\Category::where('category_type', 'lead')
                ->where('category_system_default', 'yes')
                ->first();
            
            if (!$defaultCategory) {
                $defaultCategory = \App\Models\Category::where('category_type', 'lead')->first();
            }

            // Create the lead
            $lead = new Lead();
            $lead->lead_creatorid = 0; // System created
            $lead->lead_uniqueid = str_unique();
            $lead->lead_title = $request->title;
            $lead->lead_firstname = $firstname;
            $lead->lead_lastname = $lastname;
            $lead->lead_email = $request->email;
            $lead->lead_phone = $request->phonenumber;
            $lead->lead_company_name = $request->company;
            $lead->lead_city = $request->city;
            $lead->lead_state = $request->state;
            $lead->lead_country = $request->country;
            $lead->lead_description = $request->description;
            $lead->lead_status = $request->status;
            $lead->lead_position = $position;
            $lead->lead_categoryid = $defaultCategory ? $defaultCategory->category_id : 1;
            $lead->lead_input_source = 'api';
            $lead->lead_input_ip_address = $request->ip();
            $lead->lead_value = 0;
            $lead->lead_job_position = '';
            $lead->lead_website = '';
            $lead->lead_street = '';
            $lead->lead_zip = '';
            $lead->lead_source = 'External API';
            $lead->lead_last_contacted = null;
            $lead->save();

            Log::info('API Leads - Lead created successfully', [
                'lead_id' => $lead->lead_id,
                'lead_title' => $lead->lead_title,
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lead created successfully',
                'data' => [
                    'lead_id' => $lead->lead_id,
                    'lead_uniqueid' => $lead->lead_uniqueid,
                    'lead_title' => $lead->lead_title,
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('API Leads - Failed to create lead', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
