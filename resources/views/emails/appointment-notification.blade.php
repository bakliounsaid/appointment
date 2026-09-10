<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de rendez-vous</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f1ec; font-family:Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f1ec; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.06);">

                    {{-- Header avec logo --}}
                    <tr>
                        <td style="background-color:#2c2620; padding:28px 40px; text-align:center;">
                            {{-- Remplace par l'URL de ton logo hébergé --}}
                            <img src="https://chaimarideaux.com/assets/img/photos/logo.png" alt="Chaima Rideaux" width="160" style="display:block; margin:0 auto;">
                        </td>
                    </tr>

                    {{-- Bandeau titre --}}
                    <tr>
                        <td style="background-color:#b8905a; padding:16px 40px; text-align:center;">
                            <p style="margin:0; color:#ffffff; font-size:14px; letter-spacing:0.5px; text-transform:uppercase;">Confirmation de rendez-vous</p>
                        </td>
                    </tr>

                    {{-- Corps --}}
                    <tr>
                        <td style="padding:40px;">
                            <h1 style="margin:0 0 16px; font-size:22px; color:#2c2620;">Bonjour {{ $appointment->firstname }} {{ $appointment->lastname }},</h1>
                            <p style="margin:0 0 24px; font-size:15px; line-height:1.6; color:#4a4540;">
                                Nous avons le plaisir de vous confirmer votre rendez-vous pour la consultation de vos fenêtres.
                            </p>

                            {{-- Carte date RDV --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#faf7f2; border:1px solid #e8e0d4; border-radius:6px; margin-bottom:28px;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 4px; font-size:12px; color:#8a8378; text-transform:uppercase; letter-spacing:0.5px;">Date et heure</p>
                                        <p style="margin:0; font-size:18px; color:#2c2620; font-weight:bold;">{{ $appointment->formatted_admin_date }}</p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Bouton itinéraire --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://maps.app.goo.gl/WoJwWXBDZ4URtmDj6" target="_blank"
                                           style="display:inline-block; background-color:#b8905a; color:#ffffff; text-decoration:none; font-size:14px; font-weight:bold; padding:14px 32px; border-radius:6px;">
                                            Voir l'itinéraire sur Google Maps
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <hr style="border:none; border-top:1px solid #e8e0d4; margin:0 0 24px;">

                            {{-- Message de clôture --}}
                            <p style="margin:0 0 24px; font-size:14px; color:#4a4540;">
                                Une question, besoin de modifier votre rendez-vous ? N'hésitez pas à nous contacter.
                            </p>

                            {{-- Signature façon email professionnel --}}
                            <table role="presentation" cellpadding="0" cellspacing="0" style="border-top:1px solid #e8e0d4; padding-top:20px; margin-top:8px;">
                                <tr>
                                    <td style="padding-top:20px;">
                                        <p style="margin:0 0 4px; font-size:15px; color:#2c2620; font-weight:bold;">Cordialement,</p>
                                        <p style="margin:0 0 12px; font-size:15px; color:#b8905a; font-weight:bold;">L'équipe Chaima Rideaux</p>
                                        <p style="margin:0 0 2px; font-size:13px; color:#4a4540;">
                                            ✉️ <a href="mailto:Chaimarideaux@gmail.com" style="color:#4a4540; text-decoration:none;">Chaimarideaux@gmail.com</a>
                                        </p>
                                        <p style="margin:0 0 2px; font-size:13px; color:#4a4540;">
                                            🌐 <a href="https://chaimarideaux.com" style="color:#4a4540; text-decoration:none;">chaimarideaux.com</a>
                                        </p>
                                        <p style="margin:0; font-size:13px; color:#4a4540;">
                                            📞 <a href="tel:+213671369955" style="color:#4a4540; text-decoration:none;">0671 36 99 55</a>
                                            &nbsp;·&nbsp;
                                            <a href="tel:+213552419092" style="color:#4a4540; text-decoration:none;">0552 41 90 92</a>
                                            &nbsp;·&nbsp;
                                            <a href="tel:+213667879955" style="color:#4a4540; text-decoration:none;">0667 87 99 55</a>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#2c2620; padding:24px 40px; text-align:center;">
                            <p style="margin:0; font-size:13px; color:#b8905a;">Nous avons hâte de vous rencontrer !</p>
                            <p style="margin:8px 0 0; font-size:12px; color:#8a8378;">&copy; {{ date('Y') }} Chaima Rideaux — Tous droits réservés</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
