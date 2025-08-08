@component('mail::message')
# Hello {{ $user->name ?? 'User' }}

Your OTP code is: **{{ $otp }}**

@component('mail::button', ['url' => 'https://codearif.com'])
Login Now
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
