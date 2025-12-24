<div class="form-group row m-b-50 m-t-20">
    <label class="col-12 text-left control-label col-form-label required">@lang('lang.users')
        <span class="align-middle text-info font-16" data-toggle="tooltip" title="@lang('lang.bulk_assign_info')"
            data-placement="top"><i class="ti-info-alt"></i></span></label>
    <div class="col-12">
        <select name="assigned" id="bulk-assign-users"
            class="form-control form-control-sm select2-hidden-accessible"
            multiple="multiple" tabindex="-1" aria-hidden="true">
            <!--users list sorted A-Z-->
            @php
                $sortedUsers = collect(config('system.team_members'))->sortBy('full_name');
            @endphp
            @foreach($sortedUsers as $user)
            <option value="{{ $user->id }}" 
                data-avatar="{{ getUsersAvatar($user->avatar_directory, $user->avatar_filename) }}">
                {{ $user->full_name }}</option>
            @endforeach
            <!--/#users list-->
        </select>
    </div>
</div>

<script>
$(document).ready(function() {
    // Default avatar URL
    var defaultAvatar = '{{ url("public/images/default_avatar.jpg") }}';
    
    // Format user option with avatar
    function formatUserWithAvatar(state) {
        if (!state.id) {
            return state.text;
        }
        var avatar = $(state.element).data('avatar');
        if (!avatar || avatar === '' || avatar.indexOf('default_avatar') > -1) {
            avatar = defaultAvatar;
        }
        var $state = $(
            '<span class="d-flex align-items-center">' +
            '<img src="' + avatar + '" class="img-circle m-r-10" style="width:28px;height:28px;object-fit:cover;" onerror="this.src=\'' + defaultAvatar + '\'" /> ' +
            '<span>' + state.text + '</span>' +
            '</span>'
        );
        return $state;
    }
    
    // Initialize select2 with avatar template
    $('#bulk-assign-users').select2({
        theme: 'bootstrap',
        multiple: true,
        width: '100%',
        placeholder: '@lang("lang.select")',
        templateResult: formatUserWithAvatar,
        templateSelection: formatUserWithAvatar
    });
});
</script>

<style>
#bulk-assign-users + .select2-container .select2-selection__choice {
    display: flex;
    align-items: center;
}
#bulk-assign-users + .select2-container .select2-selection__choice img {
    width: 20px !important;
    height: 20px !important;
    margin-right: 5px !important;
}
</style>


<!--skip_notifications-->
<div class="modal-selector m-b-0 m-t-30">
    <div class="form-group form-group-checkbox row">
        <div class="col-12 ">
            <input type="checkbox" id="skip_notifications" name="skip_notifications"
                class="filled-in chk-col-light-blue">
            <label class="p-l-30" for="skip_notifications">@lang('lang.skip_user_notification') <span
                    class="align-middle text-info font-16" data-toggle="tooltip"
                    title="@lang('lang.skip_user_notification_info')" data-placement="top"><i
                        class="ti-info-alt"></i></span></label>
        </div>
    </div>
</div>