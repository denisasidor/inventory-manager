<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.invitation_title') }}</title>
</head>
<body>
<h1>{{ __('messages.invitation_header') }}</h1>
<p>{{ __('messages.invitation_text') }}</p>
<p>
    <a href="{{ $invitationLink }}" style="padding: 10px 20px; background: dodgerblue; color: white; text-decoration: none;">
        {{ __('messages.accept_invitation') }}
    </a>
</p>
<p>{{ __('messages.invitation_expiry') }}</p>
</body>
</html>
