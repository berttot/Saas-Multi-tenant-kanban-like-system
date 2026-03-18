@component('mail::message')
# Your workspace is ready

You can now log in to your team workspace.

- URL: {{ $tenantUrl }}
- Admin email: {{ $email }}
- Temporary password: {{ $password }}

@component('mail::button', ['url' => $tenantUrl])
Log in
@endcomponent

Please change your password after logging in.

Thanks,<br>
{{ config('app.name') }}
@endcomponent

