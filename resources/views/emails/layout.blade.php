<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('store.name') }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;color:#111">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f4f4;padding:24px 0">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#000">
                    <tr>
                        <td style="padding:20px 28px;color:#B2A12E;font-size:18px;letter-spacing:2px;text-transform:uppercase">
                            {{ config('store.name') }}
                        </td>
                    </tr>
                </table>
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#fff">
                    <tr>
                        <td style="padding:28px">
                            @yield('content')
                        </td>
                    </tr>
                </table>
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%">
                    <tr>
                        <td style="padding:16px 8px;color:#777;font-size:12px;text-align:center">
                            {{ config('store.name') }} · {{ config('store.email') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
