@extends('emails.layouts.base')

@section('title', 'Confirmación de Compra - Tatelestai')
@section('card_border', '#B7E4D1')

@section('header_badge')
    <span style="display: inline-block; padding: 5px 12px; border-radius: 9999px; background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #1F9D6B; font-size: 11px; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;">
        Listo para retirar
    </span>
@endsection

@section('content')
    @php
        $pickupStart = method_exists($sell, 'getPickupStartDatetime') ? $sell->getPickupStartDatetime() : null;
        $pickupEnd = $sell->max_pickup_datetime ?? null;
        $tz = config('app.timezone', 'America/Argentina/Buenos_Aires');
        $purchasesUrl = rtrim((string) config('app.frontend_url', 'http://localhost:3000'), '/').'/customer/purchases';
    @endphp

    <!-- Hero Header -->
    <tr>
        <td style="padding: 28px 28px 22px; background-color: #FFFFFF;">
            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #1F9D6B;">
                PAGO APROBADO &bull; RESERVA #{{ $sell->id }}
            </p>
            <h1 style="margin: 0 0 8px; font-size: 24px; font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; color: #46334F;">
                ¡Tu pack sorpresa ya está reservado!
            </h1>
            <p style="margin: 0; font-size: 14px; line-height: 1.55; color: #8082A6;">
                Hola <strong style="color: #46334F;">{{ $sell->customer->name }}</strong>, acreditamos tu pago con éxito. Tu ticket digital de retiro inmediato ya está activo.
            </p>
        </td>
    </tr>

    <!-- Perforated Ticket Divider -->
    <tr>
        <td style="padding: 0; background-color: #FFFFFF;">
            <div style="border-top: 2px dashed #DDD8E5; height: 1px; line-height: 1px; font-size: 1px;">&nbsp;</div>
        </td>
    </tr>

    <!-- Sunken Ticket Surface (#F2ECE4) matching Figma PaymentReturn -->
    <tr>
        <td style="padding: 24px 28px; background-color: #F2ECE4;">
            <!-- Inner White Ticket Card -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFFFFF; border: 1px solid #DDD8E5; border-radius: 16px;">
                <tr>
                    <td align="center" style="padding: 24px 20px;">
                        @if(!empty($qrBinary) && isset($message))
                            <div style="display: inline-block; padding: 12px; background-color: #FFFFFF; border: 1px solid #DDD8E5; border-radius: 14px; margin-bottom: 18px;">
                                <img src="{{ $message->embedData($qrBinary, 'pickup-qr.png', 'image/png') }}" alt="Código QR de retiro" width="164" height="164" style="display: block; border: 0;" />
                            </div>
                        @endif

                        <p style="margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #8082A6;">
                            CÓDIGO ALFANUMÉRICO DE RETIRO
                        </p>

                        <div style="display: inline-block; padding: 12px 24px; background-color: #F5EFEA; border: 1px solid #DDD8E5; border-radius: 12px; margin-bottom: 12px;">
                            <span style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 26px; font-weight: 800; letter-spacing: 0.14em; color: #46334F;">
                                {{ $sell->pickup_code }}
                            </span>
                        </div>

                        <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #8082A6;">
                            Mostrá el QR en el mostrador o dictá este código al personal del local para retirar tu pedido.
                        </p>
                    </td>
                </tr>
            </table>

            <!-- Establishment & Pickup Window Metadata -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFFFFF; border: 1px solid #DDD8E5; border-radius: 16px; margin-top: 16px;">
                <tr>
                    <td style="padding: 18px 20px;">
                        <p style="margin: 0 0 4px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #8082A6;">
                            ESTABLECIMIENTO DE RETIRO
                        </p>
                        <p style="margin: 0 0 4px; font-size: 16px; font-weight: 700; color: #46334F;">
                            {{ $sell->foodEstablishment->name }}
                        </p>
                        <p style="margin: 0; font-size: 13px; color: #8082A6;">
                            {{ $sell->foodEstablishment->address }}
                        </p>

                        @if($pickupStart || $pickupEnd)
                            <div style="border-top: 1px solid #DDD8E5; margin: 14px 0;"></div>
                            <p style="margin: 0 0 4px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #F2921D;">
                                VENTANA HORARIA ESTRICTA
                            </p>
                            <p style="margin: 0; font-size: 14px; font-weight: 700; color: #46334F;">
                                @if($pickupStart && $pickupEnd)
                                    {{ $pickupStart->copy()->timezone($tz)->format('d/m/Y') }} de {{ $pickupStart->copy()->timezone($tz)->format('H:i') }} a {{ $pickupEnd->copy()->timezone($tz)->format('H:i') }} hs
                                @elseif($pickupEnd)
                                    Hasta {{ $pickupEnd->copy()->timezone($tz)->format('d/m/Y H:i') }} hs
                                @endif
                            </p>
                            <p style="margin: 4px 0 0; font-size: 12px; color: #8082A6;">
                                Recordá presentarte antes del horario de cierre.
                            </p>
                        @endif
                    </td>
                </tr>
            </table>

            <!-- Items & Total -->
            @if($sell->sellDetails && $sell->sellDetails->isNotEmpty())
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: separate; background-color: #FFFFFF; border: 1px solid #DDD8E5; border-radius: 16px; margin-top: 16px;">
                    <tr>
                        <td style="padding: 18px 20px;">
                            <p style="margin: 0 0 12px; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #8082A6;">
                                DETALLE DE TU RESCATE
                            </p>

                            @foreach($sell->sellDetails as $detail)
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #F2ECE4;">
                                    <tr>
                                        <td valign="top" style="padding: 6px 0;">
                                            <span style="display: inline-block; padding: 2px 8px; border-radius: 6px; background-color: #FFF8F3; border: 1px solid #F7D4C6; color: #F24F13; font-size: 12px; font-weight: 700; margin-right: 6px;">
                                                {{ $detail->offer_quantity }}x
                                            </span>
                                            <span style="font-size: 14px; font-weight: 700; color: #46334F;">
                                                {{ $detail->pack_name }}
                                            </span>
                                            @if($detail->pack_description)
                                                <p style="margin: 4px 0 0; font-size: 12px; line-height: 1.45; color: #8082A6;">
                                                    {{ $detail->pack_description }}
                                                </p>
                                            @endif
                                        </td>
                                        <td align="right" valign="top" style="padding: 6px 0 6px 12px; white-space: nowrap;">
                                            <span style="font-size: 14px; font-weight: 700; color: #46334F;">
                                                ${{ number_format((float) $detail->pack_price, 2, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            @endforeach

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse; margin-top: 8px;">
                                <tr>
                                    <td align="left" style="font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #8082A6;">
                                        Total abonado
                                    </td>
                                    <td align="right" style="font-size: 20px; font-weight: 800; color: #46334F;">
                                        ${{ number_format((float) $sell->getGrossAmount(), 2, ',', '.') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            @endif
        </td>
    </tr>

    <!-- CTA Footer inside Card -->
    <tr>
        <td align="center" style="padding: 24px 28px 28px; background-color: #FFFFFF;">
            <a href="{{ $purchasesUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 13px 28px; border-radius: 12px; background-color: #F24F13; color: #FFFFFF; font-size: 14px; font-weight: 700; text-decoration: none;">
                Ver en Mis Reservas
            </a>
            <p style="margin: 14px 0 0; font-size: 12px; color: #8082A6;">
                Gracias por rescatar alimentos y evitar el desperdicio con Tatelestai.
            </p>
        </td>
    </tr>
@endsection
