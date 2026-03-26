<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Site Settings</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
<input class="w-full" name="company_name" value="{{ $setting->company_name }}" placeholder="Company Name">
<input class="w-full" name="company_email" value="{{ $setting->company_email }}" placeholder="Company Email">
<input class="w-full" name="company_phone" value="{{ $setting->company_phone }}" placeholder="Company Phone">
<input class="w-full" name="default_locale" value="{{ $setting->default_locale }}" placeholder="Default Locale">
<input class="w-full" name="admin_notification_email" value="{{ $setting->admin_notification_email }}" placeholder="Admin Notification Email">
<input class="w-full" name="seo_meta_title" value="{{ $setting->seo_meta_title }}" placeholder="SEO Title">
<textarea class="w-full" name="seo_meta_description">{{ $setting->seo_meta_description }}</textarea>
<button>Save Settings</button>
</form></x-app-layout>
