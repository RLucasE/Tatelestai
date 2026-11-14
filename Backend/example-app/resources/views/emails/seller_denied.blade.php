@extends('emails.layouts.base')

@section('title', 'Solicitud de Vendedor Denegada - Tatelestai')
@section('card_border', '#F5B8A5')

@section('header_badge')
    <span style="display: inline-block; padding: 5px 12px; border-radius: 9999px; background-color: #FFF1ED; border: 1px solid #F5B8A5; color: #F24F13; font-size: 11px; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;">
        Solicitud no aprobada
    </span>
@endsection

@section('content')
    @php
        $statusUrl = rtrim((string) config('app.frontend_url', 'http://localhost:3000'), '/').'/denied-confirmation';
    @endphp

    <tr>
        <td style="padding: 28px 28px 20px; background-color: #FFFFFF;">
            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F24F13;">
                SOLICITUD NO APROBADA &bull; VERIFICACIÓN DE COMERCIO
            </p>
            <h1 style="margin: 0 0 10px; font-size: 24px; font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; color: #46334F;">
                Establecimiento Rechazado
            </h1>
            <p style="margin: 0 0 14px; font-size: 15px; line-height: 1.6; color: #46334F;">
                Hola <strong>{{ $user->name }} {{ $user->last_name }}</strong>,
            </p>
            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #8082A6;">
                Lamentamos informarte que tu solicitud de registro para operar como vendedor no ha sido aprobada tras la revisión administrativa de tu establecimiento.
            </p>
        </td>
    </tr>

    <tr>
        <td style="padding: 0 28px 24px; background-color: #FFFFFF;">
            @if(!empty($reason))
                <!-- Specific Admin Reason Callout matching Figma Denied Screen -->
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFF8F3; border: 1px solid #F5B8A5; border-left: 4px solid #F24F13; border-radius: 12px; margin-bottom: 18px;">
                    <tr>
                        <td style="padding: 18px 20px;">
                            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F24F13;">
                                MOTIVO DE LA OBSERVACIÓN
                            </p>
                            <p style="margin: 0; font-size: 14px; line-height: 1.55; font-weight: 600; color: #46334F;">
                                {{ $reason }}
                            </p>
                        </td>
                    </tr>
                </table>
            @else
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFF8F3; border: 1px solid #F5B8A5; border-left: 4px solid #F24F13; border-radius: 12px; margin-bottom: 18px;">
                    <tr>
                        <td style="padding: 18px 20px;">
                            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F24F13;">
                                ESTADO DE LA SOLICITUD
                            </p>
                            <p style="margin: 0; font-size: 14px; line-height: 1.55; color: #46334F;">
                                La documentación o información ingresada no cumplió con los requisitos de verificación requeridos por la plataforma.
                            </p>
                        </td>
                    </tr>
                </table>
            @endif

            <!-- What to do next -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #F5EFEA; border: 1px solid #DDD8E5; border-radius: 16px;">
                <tr>
                    <td style="padding: 18px 20px;">
                        <p style="margin: 0 0 10px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #46334F;">
                            ¿QUÉ PODÉS HACER AHORA?
                        </p>
                        <ul style="margin: 0; padding-left: 18px; font-size: 13px; line-height: 1.6; color: #46334F;">
                            <li style="margin-bottom: 4px;">Revisar el detalle completo de tu solicitud desde tu cuenta.</li>
                            <li style="margin-bottom: 4px;">Verificar que la documentación del comercio sea legible y esté vigente.</li>
                            <li>Comunicarte con soporte si necesitás aclaraciones antes de volver a aplicar.</li>
                        </ul>
                    </td>
                </tr>
            </table>

            <!-- Primary CTA -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse; margin-top: 24px;">
                <tr>
                    <td align="center">
                        <a href="{{ $statusUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 13px 28px; border-radius: 12px; background-color: #F24F13; color: #FFFFFF; font-size: 14px; font-weight: 700; text-decoration: none;">
                            Ver estado de mi solicitud
                        </a>
                    </td>
                </tr>
            </table>

            <!-- Support Contact -->
            <p style="margin: 20px 0 0; text-align: center; font-size: 13px; line-height: 1.5; color: #8082A6;">
                ¿Tenés dudas sobre esta revisión? Escribinos a <a href="mailto:soporte@tatelestai.com" style="color: #F24F13; font-weight: 700; text-decoration: none;">soporte@tatelestai.com</a>
            </p>
        </td>
    </tr>
@endsection
