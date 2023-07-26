<div class="nav m-b-20 setting-tab" id="nav-tab" role="tablist">
    <a class="nav-item nav-link" id="general-settings"
        href="{{ route('setting-general') }}"
        role="tab">{{ __('general_settings') }}</a>
    <a class="nav-item nav-link" id="contact-settings"
        href="{{ route('setting-company') }}"
        role="tab">{{ __('company_informations') }}</a>
    <a class="nav-item nav-link" id="mail-settings"
        href="{{ route('setting-email') }}" role="tab">{{ __('email_settings') }}</a>
    <a class="nav-item nav-link" id="storage-settings"
        href="{{ route('setting-storage') }}"
        role="tab">{{ __('storage_settings') }}</a>
    <a class="nav-item nav-link" id="seo-settings" href="{{ route('setting-seo') }}"
        role="tab">{{ __('seo_settings') }}</a>
    <a class="nav-item nav-link" id="recaptcha-settings"
        href="{{ route('setting-recaptcha') }}"
        role="tab">{{ __('recaptcha_settings') }}</a>
    {{--
    <a class="nav-item nav-link" id="setting-url" href="{{ route('settings-url') }}"
        role="tab">{{ __('url_settings') }}</a>
    <a class="nav-item nav-link" id="setting-ffmpeg"
        href="{{ route('settings-ffmpeg') }}" role="tab">{{ __('ffmpeg_settings') }}</a>
    <a class="nav-item nav-link" id="setting-custom"
        href="{{ route('setting-custom-header-footer') }}">{{ __('custom_header_footer') }}</a>
    <a class="nav-item nav-link" id="cron-information"
        href="{{ route('cron-information') }}">{{ __('cron_information') }}</a>
    <a class="nav-item nav-link" id="preference-control"
        href="{{ route('preferene-control') }}">{{ __('preference_setting') }}</a>

    <a class="nav-item nav-link" id="setting-config-cache"
        href="{{ route('cache') }}">{{ __('cache') }}</a>
        <a class="nav-item nav-link" id="update-database"
        href="{{ route('update-database') }}">{{ __('update') }}</a>
        --}}
    <a class="nav-item nav-link " id="setting-social-login"
        href="{{ route('setting-social-login') }}">{{ __('social_login_settings') }}</a>

    <a class="nav-item nav-link " id="setting-social-links"
        href="{{ route('setting-social-links') }}">{{ __('social_link_settings') }}</a>

</div>