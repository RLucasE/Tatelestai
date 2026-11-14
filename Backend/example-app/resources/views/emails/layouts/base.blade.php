<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Tatelestai')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F5EFEA; font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #46334F; -webkit-font-smoothing: antialiased;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #F5EFEA; width: 100%; border-collapse: collapse;">
    <tr>
        <td align="center" style="padding: 32px 16px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width: 600px; width: 100%; border-collapse: separate; background-color: #FFFFFF; border: 1px solid @yield('card_border', '#DDD8E5'); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px -5px rgba(70, 51, 79, 0.08);">
                <!-- Top Brand Bar -->
                <tr>
                    <td style="padding: 20px 28px; border-bottom: 1px solid #DDD8E5; background-color: #FFFFFF;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                            <tr>
                                <td align="left" valign="middle">
                                    @if(isset($message) && file_exists(resource_path('images/tatelestai-logo.png')))
                                        <img src="{{ $message->embed(resource_path('images/tatelestai-logo.png')) }}" alt="Tatelestai" width="126" height="28" style="display: block; border: 0; outline: none; text-decoration: none;" />
                                    @else
                                        <span style="font-size: 20px; font-weight: 800; letter-spacing: -0.03em; color: #46334F;">Tatelesta<span style="color: #F24F13;">i</span></span>
                                    @endif
                                </td>
                                <td align="right" valign="middle">
                                    @yield('header_badge')
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Main Content -->
                @yield('content')

                <!-- Shared Footer -->
                <tr>
                    <td style="padding: 24px 28px; background-color: #FAF7F2; border-top: 1px solid #DDD8E5; text-align: center;">
                        <p style="margin: 0 0 6px; font-size: 12px; font-weight: 600; color: #8082A6;">
                            Este es un mensaje automático generado por Tatelestai.
                        </p>
                        <p style="margin: 0 0 12px; font-size: 12px; color: #9D9EB8;">
                            Por favor, no respondas directamente a este correo electrónico.
                        </p>
                        <p style="margin: 0; font-size: 11px; font-weight: 600; color: #9D9EB8; letter-spacing: 0.02em;">
                            &copy; {{ date('Y') }} {{ config('app.name', 'Tatelestai') }} &middot; Rescate Gastronómico
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
