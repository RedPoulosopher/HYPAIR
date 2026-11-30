<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: Arial, sans-serif;">

    <div style="max-width: 600px; margin: 40px auto; background: #ffffff; padding: 40px; border-radius: 8px;">

        <h1 style="margin-top: 0;">
            Rénisialisation du mot de passe !
        </h1>

        <p>
            Bonjour {{ $user->nom ?? '' }} {{ $user->prenom ?? '' }},
        </p>

        <p>
            Le mot de passe de votre compte Hypair a été rénisialisé.
        </p>

        <p>
            Veuillez définir votre nouveau mot de passe
            en cliquant sur le bouton ci-dessous.
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}"
               style="
                    display: inline-block;
                    padding: 14px 25px;
                    background-color: #2563eb;
                    color: #ffffff;
                    text-decoration: none;
                    border-radius: 6px;
                    font-weight: bold;
               ">
                Définir mon mot de passe
            </a>
        </div>

        <p>
            Pour des raisons de sécurité, ce lien est temporaire(60 minutes).
        </p>

        <p>
            Si vous n'êtes pas à l'origine de cette invitation, vous pouvez ignorer cet e-mail.
        </p>

        <p>
            À bientôt,<br>
            <strong>Bot de {{ config('app.name') }}</strong>
        </p>

    </div>

</body>
</html>
