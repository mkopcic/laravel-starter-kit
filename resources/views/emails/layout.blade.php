<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $title ?? config('app.name') }}</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6fa; color: #1a2231; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .wrapper { width: 100%; background-color: #f4f6fa; padding: 24px 0; }
        .container { max-width: 560px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08); }
        .header { background-color: #206bc4; padding: 24px 32px; }
        .header h1 { margin: 0; color: #ffffff; font-size: 18px; font-weight: 600; }
        .body { padding: 32px; }
        .body h2 { margin: 0 0 16px; font-size: 20px; font-weight: 600; color: #1a2231; }
        .body p { margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #4a5468; }
        .btn { display: inline-block; background-color: #206bc4; color: #ffffff !important; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 15px; font-weight: 500; }
        .panel { background-color: #f4f6fa; border-radius: 8px; padding: 16px 20px; margin: 0 0 16px; }
        .panel-row { font-size: 14px; line-height: 1.8; color: #4a5468; }
        .panel-row strong { color: #1a2231; }
        .footer { padding: 20px 32px; text-align: center; font-size: 12px; color: #8a94a6; }
        .footer a { color: #206bc4; text-decoration: none; }
        .muted { font-size: 13px; color: #8a94a6; word-break: break-all; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>{{ config('app.name') }}</h1>
            </div>
            <div class="body">
                @yield('content')
            </div>
            <div class="footer">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
                <a href="{{ config('app.url') }}">{{ config('app.url') }}</a>
            </div>
        </div>
    </div>
</body>
</html>
