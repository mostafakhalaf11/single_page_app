{{-- resources/views/emails/layout.blade.php --}}
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">

<head>
    <title>{{ $subject ?? config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">

    <style>
        @media only screen and (max-width: 600px) {
            .inner-body {
                width: 100% !important;
            }

            .footer {
                width: 100% !important;
            }
        }

        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>
</head>

<body
    style="box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;
background-color:#ffffff;color:#52525b;height:100%;line-height:1.4;margin:0;padding:0;width:100%!important;">

    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation"
        style="background-color:#fafafa;width:100%;">
        <tr>
            <td align="center">

                <table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    {{-- Header --}}
                    <tr>
                        <td class="header" style="padding:25px 0;text-align:center;">
                            <a href="{{ config('app.url') }}"
                                style="text-decoration:none;display:inline-block;text-align:center;color:#18181b;">

                                <img src="https://laravel.com/img/notification-logo-v2.1.png"
                                    alt="{{ config('app.name') }}"
                                    style="
            display:block;
            margin:0 auto 8px auto;
            height:60px;
            max-width:100%;
            border:0;
            outline:none;
            text-decoration:none;
        ">

                                <span
                                    style="
            display:block;
            font-size:19px;
            font-weight:bold;
            color:#18181b;
            line-height:1.2;
        ">
                                    {{ config('app.name') }}
                                </span>
                            </a>

                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td class="body" style="background-color:#fafafa;">
                            <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0"
                                role="presentation"
                                style="background-color:#ffffff;border-radius:4px;border:1px solid #e4e4e7;
                            box-shadow:0 1px 3px rgba(0,0,0,.1);margin:0 auto;">

                                <tr>
                                    <td class="content-cell" style="padding:32px;">

                                        {{-- Greeting --}}
                                        <h1 style="color:#18181b;font-size:18px;font-weight:bold;margin-top:0;">
                                            {{ $greeting ?? 'Hello!' }}
                                        </h1>
                                        <strong
                                            style="font-size:16px;line-height:1.5em;margin-bottom:20px;display:block;">
                                            {{ $body ?? 'This is a default message.' }}
                                        </strong>

                                        {{-- Message lines --}}
                                        @if (!empty($lines))
                                            @foreach ($lines as $line)
                                                <p style="font-size:14px;line-height:0.5em;">
                                                    <strong>{{ $line['label'] }}:</strong> {{ $line['value'] }}
                                                </p>
                                            @endforeach
                                        @endif

                                        {{-- Action button --}}
                                        @if (!empty($action))
                                            <table class="action" align="center" width="100%" cellpadding="0"
                                                cellspacing="0" role="presentation"
                                                style="margin:30px auto;text-align:center;">
                                                <tr>
                                                    <td align="center">
                                                        <a href="{{ $action['url'] }}" class="button button-primary"
                                                            target="_blank" rel="noopener"
                                                            style="
                                                        border-radius:4px;
                                                        color:#fff;
                                                        display:inline-block;
                                                        text-decoration:none;
                                                        background-color:#18181b;
                                                        border:8px solid #18181b;
                                                        font-size:16px;">
                                                            {{ $action['label'] }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif

                                        {{-- Closing --}}
                                        <p style="font-size:16px;">
                                            {{ $salutation ?? 'Thank you for using our application!' }}
                                        </p>

                                        <p style="font-size:16px;">
                                            {{ $signature ?? 'Regards,' }}<br>
                                            {{ config('app.name') }}
                                        </p>

                                        {{-- Subcopy --}}
                                        @if (!empty($subcopy))
                                            <table class="subcopy" width="100%" cellpadding="0" cellspacing="0"
                                                role="presentation"
                                                style="border-top:1px solid #e4e4e7;margin-top:25px;padding-top:25px;">
                                                <tr>
                                                    <td>
                                                        <p style="font-size:14px;line-height:1.5em;margin:0 0 8px 0;">
                                                            {{ $subcopy }}
                                                        </p>

                                                        @if (!empty($subcopy_link))
                                                            <p style="font-size:14px;line-height:1.5em;margin:0;">
                                                                <a href="{{ $subcopy_link['url'] }}"
                                                                    style="color:#18181b;word-break:break-all;text-decoration:underline;">
                                                                    {{ $subcopy_link['text'] ?? $subcopy_link['url'] }}
                                                                </a>
                                                            </p>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td>
                            <table class="footer" align="center" width="570" cellpadding="0" cellspacing="0"
                                role="presentation" style="text-align:center;">
                                <tr>
                                    <td style="padding:32px;">
                                        <p style="font-size:12px;color:#a1a1aa;">
                                            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
