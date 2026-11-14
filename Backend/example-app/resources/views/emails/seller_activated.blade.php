@extends('emails.layouts.base')

@section('title', 'Cuenta de Vendedor Activada - Tatelestai')
@section('card_border', '#B7E4D1')

@section('header_badge')
    <span style="display: inline-block; padding: 5px 12px; border-radius: 9999px; background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #1F9D6B; font-size: 11px; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;">
        Comercio habilitado
    </span>
@endsection

@section('content')
    @php
        $panelUrl = rtrim((string) config('app.frontend_url', 'http://localhost:3000'), '/').'/seller/dashboard';
    @endphp

    <tr>
        <td style="padding: 28px 28px 20px; background-color: #FFFFFF;">
            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #1F9D6B;">
                VERIFICACIÓN APROBADA &bull; PANEL DE VENDEDOR
            </p>
            <h1 style="margin: 0 0 10px; font-size: 24px; font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; color: #46334F;">
                ¡Tu cuenta de vendedor fue activada!
            </h1>
            <p style="margin: 0 0 14px; font-size: 15px; line-height: 1.6; color: #46334F;">
                Hola <strong>{{ $user->name }} {{ $user->last_name }}</strong>,
            </p>
            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #8082A6;">
                Nos alegra confirmarte que la solicitud de tu establecimiento fue aprobada. Tu comercio ya está habilitado para crear plantillas de packs sorpresa, publicar stock diario y gestionar retiros desde tu panel operativo.
            </p>
        </td>
    </tr>

    <tr>
        <td style="padding: 0 28px 24px; background-color: #FFFFFF;">
            <!-- Next Steps Box -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #F5EFEA; border: 1px solid #DDD8E5; border-radius: 16px;">
                <tr>
                    <td style="padding: 20px 22px;">
                        <p style="margin: 0 0 14px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #46334F;">
                            PRÓXIMOS PASOS EN TU PANEL
                        </p>

                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                            <tr>
                                <td valign="top" width="28" style="padding-bottom: 10px;">
                                    <span style="display: inline-block; width: 20px; height: 20px; line-height: 20px; text-align: center; border-radius: 9999px; background-color: #F24F13; color: #FFFFFF; font-size: 11px; font-weight: 700;">1</span>
                                </td>
                                <td valign="top" style="padding-bottom: 10px; font-size: 13px; line-height: 1.5; color: #46334F;">
                                    <strong>Creá tus plantillas maestras:</strong> definí tus tipos de packs sorpresa con precio y valor estimado.
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" width="28" style="padding-bottom: 10px;">
                                    <span style="display: inline-block; width: 20px; height: 20px; line-height: 20px; text-align: center; border-radius: 9999px; background-color: #F2921D; color: #FFFFFF; font-size: 11px; font-weight: 700;">2</span>
                                </td>
                                <td valign="top" style="padding-bottom: 10px; font-size: 13px; line-height: 1.5; color: #46334F;">
                                    <strong>Publicá stock al instante:</strong> activá bolsas para el turno de hoy con un solo clic y sin esperas.
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" width="28">
                                    <span style="display: inline-block; width: 20px; height: 20px; line-height: 20px; text-align: center; border-radius: 9999px; background-color: #1F9D6B; color: #FFFFFF; font-size: 11px; font-weight: 700;">3</span>
                                </td>
                                <td valign="top" style="font-size: 13px; line-height: 1.5; color: #46334F;">
                                    <strong>Validá los retiros en mostrador:</strong> escaneá el QR o ingresá el código alfanumérico del cliente.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Primary CTA -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse; margin-top: 24px;">
                <tr>
                    <td align="center">
                        <a href="{{ $panelUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 14px 32px; border-radius: 12px; background-color: #F24F13; color: #FFFFFF; font-size: 14px; font-weight: 700; text-decoration: none;">
                            Acceder a mi Panel
                        </a>
                    </td>
                </tr>
            </table>

            <!-- Support Note -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFF8F3; border: 1px solid #F7D4C6; border-radius: 12px; margin-top: 24px;">
                <tr>
                    <td style="padding: 14px 18px; font-size: 13px; line-height: 1.5; color: #46334F;">
                        <strong>¿Necesitás asistencia para comenzar?</strong> Escribinos a <a href="mailto:soporte@tatelestai.com" style="color: #F24F13; font-weight: 700; text-decoration: none;">soporte@tatelestai.com</a> y nuestro equipo te acompaña en la configuración inicial.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection
