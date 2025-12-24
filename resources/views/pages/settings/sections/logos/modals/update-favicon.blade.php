<div class="splash-image" id="updateFaviconSplash">
    <img src="{{ url('/') }}/public/images/upload-logo.png" alt="update favicon" />
</div>
<div class="splash-text">
    {{ cleanLang(__('lang.update_favicon')) }}
</div>


<!--fileupload-->
<div class="form-group row">
    <div class="col-12">
        <div class="dropzone dz-clickable text-center file-upload-box" id="fileupload_favicon">
            <div class="dz-default dz-message">
                <div>
                    <h4>{{ cleanLang(__('lang.drag_drop_file')) }}</h4>
                </div>
                <div class="p-t-10"><small>{{ cleanLang(__('lang.allowed_file_types')) }}: (.ico | .png | .svg)</small></div>
                <div class=""><small>{{ cleanLang(__('lang.best_image_dimensions')) }}: (48px X 48px)</small>
                </div>
            </div>
        </div>
    </div>
</div>


<!--section js resource-->
<span class="hidden" id="js-settings-favicon-modal">placeholder</span>
