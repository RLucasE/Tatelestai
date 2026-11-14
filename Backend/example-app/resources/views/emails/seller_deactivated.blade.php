@extends('emails.layouts.base')

@section('title', 'Cuenta de Vendedor Desactivada - Tatelestai')
@section('card_border', '#F5B8A5')

@section('header_badge')
    <span style="display: inline-block; padding: 5px 12px; border-radius: 9999px; background-color: #FFF1ED; border: 1px solid #F5B8A5; color: #F24F13; font-size: 11px; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;">
        Cuenta suspendida
    </span>
@endsection

@section('content')
    <tr>
        <td style="padding: 28px 28px 20px; background-color: #FFFFFF;">
            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F24F13;">
                ESTADO DE CUENTA &bull; SUSPENSIÓN TEMPORAL
            </p>
            <h1 style="margin: 0 0 10px; font-size: 24px; font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; color: #46334F;">
                Tu cuenta de vendedor fue desactivada
            </h1>
            <p style="margin: 0 0 14px; font-size: 15px; line-height: 1.6; color: #46334F;">
                Hola <strong>{{ $user->name }} {{ $user->last_name }}</strong>,
            </p>
            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #8082A6;">
                Te informamos que tu cuenta de vendedor en Tatelestai ha sido desactivada temporalmente por el equipo de administración. Mientras permanezca en este estado, tu establecimiento y sus ofertas no serán visibles para los clientes.
            </p>
        </td>
    </tr>

    <tr>
        <td style="padding: 0 28px 24px; background-color: #FFFFFF;">
            <!-- Impact Warning Callout -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFF8F3; border: 1px solid #F5B8A5; border-left: 4px solid #F24F13; border-radius: 12px; margin-bottom: 18px;">
                <tr>
                    <td style="padding: 18px 20px;">
                        <p style="margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F24F13;">
                            ¿QUÉ IMPLICA ESTA SUSPENSIÓN?
                        </p>
                        <ul style="margin: 0; padding-left: 18px; font-size: 13px; line-height: 1.6; color: #46334F;">
                            <li style="margin-bottom: 4px;">El acceso al panel operativo de vendedor queda restringido.</li>
                            <li style="margin-bottom: 4px;">Tus ofertas activas fueron pausadas automáticamente.</li>
                            <li>No se podrán recibir ni procesar nuevas compras hasta la reactivación.</li>
                        </ul>
                    </td>
                </tr>
            </table>

            <!-- Common Reasons & Reactivation Info -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #F5EFEA; border: 1px solid #DDD8E5; border-radius: 16px;">
                <tr>
                    <td style="padding: 18px 20px;">
                        <p style="margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #46334F;">
                            SOLICITUD DE REVISIÓN O REACTIVACIÓN
                        </p>
                        <p style="margin: 0; font-size: 13px; line-height: 1.55; color: #46334F;">
                            Las desactivaciones pueden deberse a incumplimiento de políticas, reportes reiterados, inconsistencias de documentación o inactividad prolongada. Si considerás que se trata de un error o querés regularizar tu situación, contactanos para revisar tu caso.
                        </p>
                    </td>
                </tr>
            </table>

            <!-- Support Contact -->
            <p style="margin: 20px 0 0; text-align: center; font-size: 13px; line-height: 1.5; color: #8082A6;">
                Contacto administrativo: <a href="mailto:soporte@tatelestai.com" style="color: #F24F13; font-weight: 700; text-decoration: none;">soporte@tatelestai.com</a>
            </p>
        </td>
    </tr>
@endsection
