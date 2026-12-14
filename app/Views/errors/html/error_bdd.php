<?php
/**
 * Page affichée quand la base de données est inaccessible.
 * Appelée par app/Libraries/ErreurBaseDeDonnees.php
 *
 * Cette page ne doit RIEN lire dans la base (puisqu'elle ne répond pas) :
 * pas de header du site, pas de session, juste du HTML et du CSS.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site momentanément indisponible | Cyber4all</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            text-align: center;
            max-width: 600px;
        }

        .icone {
            font-size: 90px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 2em;
            color: #2d3436;
            margin-bottom: 15px;
        }

        p {
            font-size: 1.1em;
            color: #636e72;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 15px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .icone { font-size: 60px; }
            h1 { font-size: 1.5em; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="icone">🛠️</div>
    <h1>Le site est momentanément indisponible</h1>
    <p>Cyber4all n'arrive pas à accéder à sa base de données.</p>
    <p>Réessayez dans quelques instants. Si le problème continue, prévenez l'administrateur du site.</p>

    <!-- Recharge la page d'accueil : si la base répond à nouveau, le site s'affiche normalement -->
    <a class="btn" href="<?= base_url() ?>">Réessayer</a>
</div>
</body>
</html>
