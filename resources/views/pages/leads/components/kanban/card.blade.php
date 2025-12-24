@foreach ($board['leads'] as $lead)
    <!--each card-->
    <div class="kanban-card show-modal-button reset-card-modal-form js-ajax-ux-request {{ $lead->pinned_status ?? '' }}"
        data-toggle="modal" data-target="#cardModal" data-url="{{ urlResource('/leads/' . $lead->lead_id) }}"
        data-lead-id="{{ $lead->lead_id }}" data-loading-target="main-top-nav-bar" id="card_lead_{{ $lead->lead_id }}">
        <!--checkbox for bulk selection-->

        <!--cover image-->
        <div id="kanban-card-cover-image-{{ $lead->lead_id }}"
            class="kanban-card-cover-image {{ runtimeKanbanCoverImage($lead->lead_cover_image) }}"
            {!! runtimeCoverImage($lead->lead_cover_image_uniqueid, $lead->lead_cover_image_filename) !!}>

        </div>
        <div class="kanban-card-content-comntainer">
            <div class="x-title wordwrap" id="kanban_lead_title_{{ $lead->lead_id }}" style="position: relative;">
                <button class="flag-icon-button" onclick="toggleFlagDropdown(event, this)"
                    data-lead-id="{{ $lead->lead_id }}" id="flag_button_{{ $lead->lead_id }}">
                    @php
                        $priorityColor = 'gray';
                        if ($lead->lead_priority == 'urgent') {
                            $priorityColor = '#FF3246';
                        } elseif ($lead->lead_priority == 'high') {
                            $priorityColor = '#FFE048';
                        } elseif ($lead->lead_priority == 'normal') {
                            $priorityColor = '#009BFF';
                        }
                    @endphp
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9"
                        fill="none">
                        <path
                            d="M9.34718 3.3652C9.34723 3.44287 9.32308 3.51862 9.27811 3.58194C9.23313 3.64525 9.16956 3.69299 9.09621 3.71853L0.747775 6.62223V8.59962C0.747775 8.69879 0.708383 8.79389 0.638265 8.864C0.568148 8.93412 0.473048 8.97351 0.373887 8.97351C0.274726 8.97351 0.179627 8.93412 0.109509 8.864C0.0393917 8.79389 6.35694e-08 8.69879 6.35694e-08 8.59962V0.374105C-3.47342e-05 0.314426 0.0142171 0.255605 0.0415643 0.20256C0.0689115 0.149514 0.108559 0.103786 0.157194 0.069198C0.205828 0.0346095 0.262036 0.0121657 0.321118 0.00374268C0.3802 -0.00468033 0.44044 0.00116207 0.496803 0.0207818L9.09621 3.01188C9.16956 3.03741 9.23313 3.08515 9.27811 3.14847C9.32308 3.21179 9.34723 3.28754 9.34718 3.3652Z"
                            fill="{{ $priorityColor }}" />
                    </svg>
                </button>
                <div class="flag-dropdown" id="flag_dropdown_{{ $lead->lead_id }}"
                    id="flag_dropdown_{{ $lead->lead_id }}" style="display: none;">
                    <ul>
                        <li class="p-urgent" onclick="updateLeadPriority(event, {{ $lead->lead_id }}, 'urgent')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9"
                                fill="none">
                                <path
                                    d="M9.34718 3.3652C9.34723 3.44287 9.32308 3.51862 9.27811 3.58194C9.23313 3.64525 9.16956 3.69299 9.09621 3.71853L0.747775 6.62223V8.59962C0.747775 8.69879 0.708383 8.79389 0.638265 8.864C0.568148 8.93412 0.473048 8.97351 0.373887 8.97351C0.274726 8.97351 0.179627 8.93412 0.109509 8.864C0.0393917 8.79389 6.35694e-08 8.69879 6.35694e-08 8.59962V0.374105C-3.47342e-05 0.314426 0.0142171 0.255605 0.0415643 0.20256C0.0689115 0.149514 0.108559 0.103786 0.157194 0.069198C0.205828 0.0346095 0.262036 0.0121657 0.321118 0.00374268C0.3802 -0.00468033 0.44044 0.00116207 0.496803 0.0207818L9.09621 3.01188C9.16956 3.03741 9.23313 3.08515 9.27811 3.14847C9.32308 3.21179 9.34723 3.28754 9.34718 3.3652Z"
                                    fill="#FF3246" />
                            </svg>
                            <span>Urgent</span>
                        </li>
                        <li class="p-high" onclick="updateLeadPriority(event, {{ $lead->lead_id }}, 'high')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9"
                                fill="none">
                                <path
                                    d="M9.34718 3.3652C9.34723 3.44287 9.32308 3.51862 9.27811 3.58194C9.23313 3.64525 9.16956 3.69299 9.09621 3.71853L0.747775 6.62223V8.59962C0.747775 8.69879 0.708383 8.79389 0.638265 8.864C0.568148 8.93412 0.473048 8.97351 0.373887 8.97351C0.274726 8.97351 0.179627 8.93412 0.109509 8.864C0.0393917 8.79389 6.35694e-08 8.69879 6.35694e-08 8.59962V0.374105C-3.47342e-05 0.314426 0.0142171 0.255605 0.0415643 0.20256C0.0689115 0.149514 0.108559 0.103786 0.157194 0.069198C0.205828 0.0346095 0.262036 0.0121657 0.321118 0.00374268C0.3802 -0.00468033 0.44044 0.00116207 0.496803 0.0207818L9.09621 3.01188C9.16956 3.03741 9.23313 3.08515 9.27811 3.14847C9.32308 3.21179 9.34723 3.28754 9.34718 3.3652Z"
                                    fill="#FFE048" />
                            </svg>
                            <span>High</span>
                        </li>
                        <li class="p-normal" onclick="updateLeadPriority(event, {{ $lead->lead_id }}, 'normal')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9"
                                fill="none">
                                <path
                                    d="M9.34718 3.3652C9.34723 3.44287 9.32308 3.51862 9.27811 3.58194C9.23313 3.64525 9.16956 3.69299 9.09621 3.71853L0.747775 6.62223V8.59962C0.747775 8.69879 0.708383 8.79389 0.638265 8.864C0.568148 8.93412 0.473048 8.97351 0.373887 8.97351C0.274726 8.97351 0.179627 8.93412 0.109509 8.864C0.0393917 8.79389 6.35694e-08 8.69879 6.35694e-08 8.59962V0.374105C-3.47342e-05 0.314426 0.0142171 0.255605 0.0415643 0.20256C0.0689115 0.149514 0.108559 0.103786 0.157194 0.069198C0.205828 0.0346095 0.262036 0.0121657 0.321118 0.00374268C0.3802 -0.00468033 0.44044 0.00116207 0.496803 0.0207818L9.09621 3.01188C9.16956 3.03741 9.23313 3.08515 9.27811 3.14847C9.32308 3.21179 9.34723 3.28754 9.34718 3.3652Z"
                                    fill="#009BFF" />
                            </svg>
                            <span>Low</span>
                        </li>
                        <li class="p-clear" onclick="updateLeadPriority(event, {{ $lead->lead_id }}, null)"><i
                                class="mdi mdi-close-circle-outline"></i> <span>Clear</span></li>
                    </ul>
                </div>
                {{ $lead->lead_title }}


                <span class="x-action-button" id="card-action-button-{{ $lead->lead_id }}" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-dots-vertical"></i>
                </span>
                <div class="kanban-card-checkbox-wrapper hidden">
                    <input type="checkbox" class="kanban-lead-checkbox filled-in chk-col-light-blue"
                        name="ids[{{ $lead->lead_id }}]" value="{{ $lead->lead_id }}"
                        id="kanban_lead_checkbox_{{ $lead->lead_id }}"
                        data-board-id="{{ $board['id'] ?? ($lead->lead_status ?? '') }}">
                    <label for="kanban_lead_checkbox_{{ $lead->lead_id }}"></label>
                </div>
                <div class="dropdown-menu dropdown-menu-small dropdown-menu-right js-stop-propagation"
                    aria-labelledby="card-action-button-{{ $lead->lead_id }}">
                    @php $count_actions = 0 ; @endphp

                    <!--copy link-->
                    <a class="dropdown-item js-stop-propagation js-copy-to-clipboard" href="javascript:void(0)"
                        data-clipboard-text="{{ url('/leads/v/' . $lead->lead_id . '/' . str_slug($lead->lead_title)) }}">
                        {{ cleanLang(__('lang.copy_link')) }}
                    </a>

                    <!--send email-->
                    <a class="dropdown-item data-toggle-action-tooltip edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        data-toggle="modal" data-target="#commonModal"
                        data-url="{{ url('/appwebmail/compose?view=modal&webmail_template_type=leads&resource_type=lead&resource_id=' . $lead->lead_id) }}"
                        data-loading-target="commonModalBody" data-modal-title="@lang('lang.send_email')"
                        data-action-url="{{ url('/appwebmail/send') }}" data-action-method="POST"
                        data-modal-size="modal-xl" data-action-ajax-loading-target="leads-td-container">
                        @lang('lang.send_email')
                    </a>

                    <!--delete-->
                    @if ($lead->permission_delete_lead)
                        <a class="dropdown-item confirm-action-danger js-stop-propagation"
                            data-confirm-title="{{ cleanLang(__('lang.delete_item')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                            data-url="{{ url('/') }}/leads/{{ $lead->lead_id }}">{{ cleanLang(__('lang.delete')) }}</a>
                        @php $count_actions ++ ; @endphp
                    @endif


                    <!--clone lead (team only)-->
                    @if ($lead->permission_edit_lead)
                        <a class="dropdown-item edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                            data-toggle="modal" data-target="#commonModal" data-modal-title="@lang('lang.clone_lead')"
                            data-url="{{ urlResource('/leads/' . $lead->lead_id . '/clone') }}"
                            data-action-url="{{ urlResource('/leads/' . $lead->lead_id . '/clone') }}"
                            data-modal-size="modal-lg" data-loading-target="commonModalBody" data-action-method="POST"
                            aria-expanded="false">
                            @lang('lang.clone_lead')
                        </a>
                        @php $count_actions ++ ; @endphp
                    @endif

                    <!--archive-->
                    @if ($lead->permission_edit_lead && runtimeArchivingOptions())
                        <a class="dropdown-item confirm-action-info  {{ runtimeActivateOrAchive('archive-button', $lead->lead_active_state) }} card_archive_button_{{ $lead->lead_id }}"
                            id="card_archive_button_{{ $lead->lead_id }}"
                            data-confirm-title="{{ cleanLang(__('lang.archive_lead')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="PUT"
                            data-url="{{ urlResource('/leads/' . $lead->lead_id . '/archive') }}">
                            {{ cleanLang(__('lang.archive')) }}
                        </a>
                        @php $count_actions ++ ; @endphp
                    @endif

                    <!--activate-->
                    @if ($lead->permission_edit_lead && runtimeArchivingOptions())
                        <a class="dropdown-item confirm-action-info {{ runtimeActivateOrAchive('activate-button', $lead->lead_active_state) }} card_restore_button_{{ $lead->lead_id }}"
                            id="card_restore_button_{{ $lead->lead_id }}"
                            data-confirm-title="{{ cleanLang(__('lang.restore_lead')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="PUT"
                            data-url="{{ urlResource('/leads/' . $lead->lead_id . '/activate') }}">
                            {{ cleanLang(__('lang.restore')) }}
                        </a>
                        @php $count_actions ++ ; @endphp
                    @endif

                    <!--no actions-->
                    @if ($count_actions == 0)
                        <a class="dropdown-item js-stop-propagation"
                            href="javascript:void(0);">{{ cleanLang(__('lang.no_actions_available')) }}</a>
                    @endif
                </div>
            </div>
            <div class="x-meta">
                <!--company name-->
                @if (!empty($lead->lead_company_name))
                    <span class="wordwrap"><strong>{{ $lead->lead_company_name }}</strong></span>
                @endif
                <!--name-->
                <label class="wordwrap">{{ $lead->lead_firstname }}
                    {{ $lead->lead_lastname }}</label>
                <!--value-->
                <label class="wordwrap">
                    {{ $lead->lead_job_position ?? '' }}</label>
                <!--value-->
                @if (config('system.settings_leads_kanban_value') == 'show')
                    <div><label
                            class="label label-light-info p-t-3 p-b-3 p-r-8 p-l-8">{{ runtimeMoneyFormat($lead->lead_value) }}</label>
                    </div>
                @endif

                <!--tags-->
                @if (config('system.settings_leads_kanban_tags') == 'show')
                    <div class="wrap-words">
                        @foreach ($lead->tags as $lead_tag)
                            <label
                                class="label label-light-primary p-t-3 p-b-3 p-r-8 p-l-8">{{ $lead_tag->tag_title }}</label>
                        @endforeach
                    </div>
                @endif


                <!--telephone-->
                @if (config('system.settings_leads_kanban_telephone') == 'show')
                    <a href="tel:{{ $lead->lead_phone ?? '---' }}" class="js-phone-link">
                        <span class="wordwrap"><strong>{{ $lead->lead_phone ?? '---' }}</strong>
                        </span>
                    </a>
                @endif
                <!--date created-->
                @if (config('system.settings_leads_kanban_date_created') == 'show')
                    <span><strong>{{ runtimeDate($lead->lead_created) }}</strong> </span>
                @endif
                <!--date contacted-->
                @if (config('system.settings_leads_kanban_date_contacted') == 'show')
                    <span><strong>{{ cleanLang(__('lang.contacted')) }}:</strong>
                        {{ runtimeDate($lead->lead_last_contacted) }}</span>
                @endif
                <!--category-->
                @if (config('system.settings_leads_kanban_category') == 'show')
                    <span><strong>{{ cleanLang(__('lang.category')) }}:</strong>
                        {{ $lead->category_name ?? '---' }}</span>
                @endif
                <!--email-->
                @if (config('system.settings_leads_kanban_email') == 'show')
                    <a href="mailto:{{ $lead->lead_email ?? '---' }}" class="js-mail-link">
                        <span class="wordwrap"><strong>
                                {{ $lead->lead_email ?? '---' }}</strong></span>
                    </a>
                @endif
                <!--source-->
                @if (config('system.settings_leads_kanban_source') == 'show')
                    <span class="wordwrap"><strong>{{ cleanLang(__('lang.source')) }}:</strong>
                        {{ $lead->lead_source ?? '---' }}</span>
                @endif

                <!--show enabled custom fields-->
                @if (isset($lead->fields) && is_iterable($lead->fields))
                    @foreach ($lead->fields as $field)
                        @if ($field->customfields_show_lead_summary == 'yes')
                            <span><strong>{{ $field->customfields_title }}:</strong>:
                                {{ strip_tags(customFieldValue($field->customfields_name, $lead, $field->customfields_datatype)) }}</span>
                        @endif
                    @endforeach
                @endif

                <!--reminder-->
                @if (config('system.settings_leads_kanban_reminder') == 'show')
                    <div class="wrap-words" id="reminder_card_view_container_{{ $lead->lead_id ?? '' }}">
                        @foreach ($lead->reminders as $reminder)
                            <!--only show current users reminders-->
                            @if ($reminder->reminder_userid == auth()->user()->id)
                                @include('pages.reminders.cards.kanban')
                            @endif
                        @endforeach
                    </div>
                @endif

            </div>
            <div class="x-footer row">
                <div class="col-6 x-icons">

                    <!--pin-->
                    <span title="{{ cleanLang(__('lang.pinning')) }}" data-parent="lead_{{ $lead->lead_id }}"
                        data-url="{{ url('/leads/' . $lead->lead_id . '/pinning') }}"
                        class="x-icon display-inline-block vm p-t-2 data-toggle-action-tooltip opacity-4 js-toggle-pinning font-14">
                        <i class="ti-pin2"></i>
                    </span>
                    <!--status on card (next to pin) - clickable to change-->
                    @if (isset($statuses) && is_iterable($statuses))
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                id="lead_status_button_{{ $lead->lead_id }}" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" data-placement="top"
                                title="{{ runtimeLang($lead->leadstatus_title) }}">
                                {{ runtimeLang($lead->leadstatus_title) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right"
                                aria-labelledby="lead_status_button_{{ $lead->lead_id }}">
                                @foreach ($statuses as $statuse)
                                    <a class="dropdown-item lead-status-item js-stop-propagation"
                                        href="javascript:void(0);" data-status-id="{{ $statuse->leadstatus_id }}"
                                        data-status-text="{{ runtimeLang($statuse->leadstatus_title) }}"
                                        onclick="event.stopPropagation(); updateLeadStatus(event, {{ $lead->lead_id }}, this.getAttribute('data-status-id'), this.getAttribute('data-status-text'))">{{ runtimeLang($statuse->leadstatus_title) }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <span class="x-icon" data-toggle="tooltip"
                            title="{{ runtimeLang($lead->leadstatus_title) }}">
                            <label
                                class="label label-light-info p-t-3 p-b-3 p-r-8 p-l-8">{{ runtimeLang($lead->leadstatus_title) }}</label>
                        </span>
                    @endif

                    <!--captured via a webform-->
                    @if ($lead->lead_input_source == 'webform')
                        <span class="x-icon" data-toggle="tooltip" title="@lang('lang.source_webform')"><i
                                class="sl-icon-cloud-upload"></i></span>
                    @endif

                    <!--created by you-->
                    @if ($lead->lead_creatorid == auth()->user()->id)
                        <span class="x-icon text-info" data-toggle="tooltip" title="@lang('lang.you_created_this_lead')"
                            data-placement="top"><i class="mdi mdi-account-circle"></i></span>
                    @endif


                    <!--converted-->
                    @if ($lead->lead_converted == 'yes')
                        <span class="x-icon text-success"><i class="mdi mdi-star" data-toggle="tooltip"
                                title="{{ cleanLang(__('lang.customer')) }}"></i></span>
                    @endif

                    <!--archived-->
                    @if (runtimeArchivingOptions())
                        <span class="x-icon {{ runtimeActivateOrAchive('archived-icon', $lead->lead_active_state) }}"
                            id="archived_icon_{{ $lead->lead_id }}" data-toggle="tooltip"
                            title="@lang('lang.archived')"><i class="ti-archive font-15"></i></span>
                    @endif

                    <!--attachments-->
                    @if ($lead->has_attachments)
                        <span class="x-icon"><i class="mdi mdi-attachment"></i>
                            @if ($lead->count_unread_attachments > 0)
                                <span class="x-notification"
                                    id="card_notification_attachment_{{ $lead->lead_id }}"></span>
                            @endif
                        </span>
                    @endif
                    <!--comments-->
                    @if ($lead->has_comments)
                        <span class="x-icon"><i class="mdi mdi-comment-text-outline"></i>
                            @if ($lead->count_unread_comments > 0)
                                <span class="x-notification"
                                    id="card_notification_comment_{{ $lead->lead_id }}"></span>
                            @endif
                        </span>
                    @endif
                    <!--checklists-->
                    @if ($lead->has_checklist)
                        <span class="x-icon"><i class="mdi mdi-checkbox-marked-outline"></i></span>
                    @endif

                </div>
                <div class="col-6 x-assigned">
                    @foreach ($lead->assigned as $user)
                        <img src="{{ getUsersAvatar($user->avatar_directory, $user->avatar_filename) ?: url('public/images/default_avatar.jpg') }}"
                            data-toggle="tooltip" title="" data-placement="top" alt="{{ $user->first_name }}"
                            class="img-circle avatar-xsmall" data-original-title="{{ $user->first_name }}">
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function toggleFlagDropdown(event, button) {
        event.stopPropagation();
        event.preventDefault();

        // Close all other dropdowns
        document.querySelectorAll('.flag-dropdown').forEach(function(dropdown) {
            dropdown.style.display = 'none';
        });

        const dropdown = button.nextElementSibling;
        if (dropdown.style.display === 'none' || dropdown.style.display === '') {
            dropdown.style.display = 'block';
        } else {
            dropdown.style.display = 'none';
        }
    }

    function updateLeadPriority(event, leadId, priority) {
        event.stopPropagation();
        event.preventDefault();

        // Hide dropdown
        document.getElementById('flag_dropdown_' + leadId).style.display = 'none';

        // Make AJAX request to update priority
        $.ajax({
            url: '/leads/' + leadId + '/priority',
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                priority: priority
            },
            success: function(response) {
                if (response.success) {
                    // Update flag button color
                    const button = document.getElementById('flag_button_' + leadId);
                    const svg = button.querySelector('path');

                    let color = 'gray';
                    if (priority === 'urgent') {
                        color = '#FF3246';
                    } else if (priority === 'high') {
                        color = '#FFE048';
                    } else if (priority === 'normal') {
                        color = '#009BFF';
                    }

                    svg.setAttribute('fill', color);

                    // Show success notification
                    if (typeof NProgress !== 'undefined') {
                        NProgress.done();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating priority:', error);
                alert('Failed to update priority. Please try again.');
            }
        });
    }

    // Close custom flag dropdowns when clicking outside; let Bootstrap handle its dropdowns
    $(document).on('click', function(event) {
        if (!$(event.target).closest('.flag-icon-button, .flag-dropdown, .dropdown').length) {
            $('.flag-dropdown').hide();
            // hide any custom shown dropdowns (bootstrap will handle .dropdown menus)
            $('.dropdown.show').removeClass('show');
        }
    });

    function updateLeadStatus(event, leadId, statusId, statusText) {
        event.stopPropagation();
        event.preventDefault();

        // Close the dropdown
        $('#lead_status_button_' + leadId).dropdown('hide');

        // Create a virtual DOM element for the AJAX request (using the same framework as the modal)
        var virtualDom = $('<div>', {
            attr: {
                'data-url': '/leads/' + leadId + '/update-status',
                'data-ajax-type': 'post',
                'data-progress-bar': 'hidden'
            }
        });

        // Post data matching what the modal sends
        var virtualPostArray = {
            lead_status: statusId,
            current_lead_status_text: statusText
        };

        // Use the same AJAX framework that the modal uses
        if (typeof nxAjaxUxRequest === 'function') {
            nxAjaxUxRequest(virtualDom, virtualPostArray);
        }
    }
    // prevent clicks inside the status dropdown toggle/menu from opening the card modal
    // (but NOT .lead-status-item since those have inline onclick handlers)
    $(document).on('click', '.dropdown-toggle, .dropdown-menu', function(e) {
        e.stopPropagation();
    });
    $(document).on('click', '.js-phone-link', function(e) {
        e.stopPropagation();
        var href = $(this).attr('href');
        if (!href || href.endsWith('---')) {
            console.log(href);
            e.preventDefault();
            // Open your modal here for phone
            $('#cardModal').modal('show');
        }
        console.log(href);
    });
    $(document).on('click', '.js-mail-link', function(e) {
        e.stopPropagation();
        var href = $(this).attr('href');
        if (!href || href.endsWith('---')) {
            e.preventDefault();
            // Open your modal here for mail
            $('#cardModal').modal('show');
        }
        console.log(href);
    });
</script>
