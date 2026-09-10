<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande de rendez-vous</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f1ec; font-family:Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f1ec; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.06);">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color:#2c2620; padding:24px 40px; text-align:center;">
                            <img src="https://chaimarideaux.com/assets/img/photos/logo.png" alt="Chaima Rideaux" width="140" style="display:block; margin:0 auto;">
                        </td>
                    </tr>

                    {{-- Bandeau titre --}}
                    <tr>
                        <td style="background-color:#b8905a; padding:14px 40px; text-align:center;">
                            <p style="margin:0; color:#ffffff; font-size:13px; letter-spacing:0.5px; text-transform:uppercase;">Nouvelle demande de rendez-vous</p>
                        </td>
                    </tr>

                    {{-- Corps --}}
                    <tr>
                        <td style="padding:32px 40px;">
                            <p style="margin:0 0 20px; font-size:14px; color:#4a4540;">
                                Une nouvelle demande de rendez-vous a été reçue. Voici les détails du client :
                            </p>

                            {{-- Tableau détails client --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e8e0d4; border-radius:6px; overflow:hidden;">
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; width:38%; text-transform:uppercase; letter-spacing:0.3px;">Nom complet</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620; font-weight:bold;">{{ $appointment->firstname }} {{ $appointment->lastname }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Téléphone</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px;">
                                        <a href="tel:{{ $appointment->phone }}" style="color:#b8905a; text-decoration:none;">{{ $appointment->phone }}</a>
                                        @if($appointment->phoneTwo)
                                            <br><a href="tel:{{ $appointment->phoneTwo }}" style="color:#b8905a; text-decoration:none;">{{ $appointment->phoneTwo }}</a>
                                        @endif
                                    </td>
                                </tr>
                                @if($appointment->email)
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Email</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px;">
                                        <a href="mailto:{{ $appointment->email }}" style="color:#b8905a; text-decoration:none;">{{ $appointment->email }}</a>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Commune</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">{{ $appointment->city->fr_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Wilaya</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">{{ $appointment->city->state->fr_name }}</td>
                                </tr>
                                @if($appointment->address)
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Adresse</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">{{ $appointment->address }}</td>
                                </tr>
                                @endif
                             @if($appointment->localisation)
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Localisation GPS</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">
                                        {{ $appointment->localisation }}<br><br>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($appointment->localisation) }}" target="_blank"
                                           style="display:inline-block; background-color:#b8905a; color:#ffffff; text-decoration:none; font-size:13px; font-weight:bold; padding:10px 20px; border-radius:6px;">
                                            Voir sur la carte
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Nombre de fenêtres</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">{{ $appointment->windows }}</td>
                                </tr>
                                @if($appointment->description)
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; border-bottom:1px solid #e8e0d4; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Description</td>
                                    <td style="padding:12px 16px; border-bottom:1px solid #e8e0d4; font-size:14px; color:#2c2620;">{{ $appointment->description }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:12px 16px; background-color:#faf7f2; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.3px;">Date de RDV souhaitée</td>
                                    <td style="padding:12px 16px; font-size:14px; color:#2c2620; font-weight:bold;">{{ $appointment->formatted_client_date }}</td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 0; font-size:13px; color:#4a4540; line-height:1.6;">
                                Merci de contacter le client pour confirmer ou modifier ce rendez-vous dès que possible.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#2c2620; padding:18px 40px; text-align:center;">
                            <p style="margin:0; font-size:11px; color:#8a8378;">Notification interne — Chaima Rideaux</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
