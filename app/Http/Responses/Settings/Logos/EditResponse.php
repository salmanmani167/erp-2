<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [edit] process for the logos settings
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Settings\Logos;

use Illuminate\Contracts\Support\Responsable;

class EditResponse implements Responsable
{

    private $payload;

    public function __construct($payload = array())
    {
        $this->payload = $payload;
    }

    /**
     * render the view
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request)
    {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        // Determine which modal to show
        $type = $this->payload['type'] ?? 'uploadlogo';
        if ($type == 'uploadfavicon') {
            $html = view('pages/settings/sections/logos/modals/update-favicon')->render();
            $postrun_function = 'NXSettingsFavicon';
        } else {
            $html = view('pages/settings/sections/logos/modals/update-logo')->render();
            $postrun_function = 'NXSettingsLogo';
        }

        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html
        );

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => $postrun_function,
        ];

        //ajax response
        return response()->json($jsondata);
    }
}
