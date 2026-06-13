<?php

// Convertit un nombre de points (0 à 3) en notation tennis (0, 15, 30, 40)
function notationPoints($nbPoints) {
    $notations = ["0", "15", "30", "40"];
    return $notations[$nbPoints];
}

function calculerScore($points, $nom1, $nom2) {

    $setsTermines = [];
    $jeuxTermines = [];
    $jeuxDuSetActuel = [];

    $jeuxJ1 = 0;
    $jeuxJ2 = 0;
    $pointsJ1 = 0;
    $pointsJ2 = 0;
    $setsGagnesJ1 = 0;
    $setsGagnesJ2 = 0;

    $matchTermine = false;
    $vainqueur = null;

    foreach ($points as $point) {

        if ($matchTermine) {
            break;
        }

        // Tie-break si 6 jeux partout
        $estTieBreak = ($jeuxJ1 == 6 && $jeuxJ2 == 6);

        if ($point == "J1") {
            $pointsJ1++;
        } else {
            $pointsJ2++;
        }

        // 4 points pour gagner un jeu normal, 7 en tie-break
        $pointsRequis = $estTieBreak ? 7 : 4;
        $ecartPoints = abs($pointsJ1 - $pointsJ2);
        $maxPoints = max($pointsJ1, $pointsJ2);

        if ($maxPoints >= $pointsRequis && $ecartPoints >= 2) {

            if ($pointsJ1 > $pointsJ2) {
                $jeuxJ1++;
            } else {
                $jeuxJ2++;
            }

            $jeuxDuSetActuel[] = [$pointsJ1, $pointsJ2];

            $pointsJ1 = 0;
            $pointsJ2 = 0;

            // Vérification fin de set
            $setTermine = false;
            $maxJeux = max($jeuxJ1, $jeuxJ2);
            $ecartJeux = abs($jeuxJ1 - $jeuxJ2);

            if (($jeuxJ1 == 7 && $jeuxJ2 == 6) || ($jeuxJ1 == 6 && $jeuxJ2 == 7)) {
                $setTermine = true;
            } elseif ($maxJeux >= 6 && $ecartJeux >= 2) {
                $setTermine = true;
            }

            if ($setTermine) {
                $setsTermines[] = [$jeuxJ1, $jeuxJ2];
                $jeuxTermines[] = $jeuxDuSetActuel;
                $jeuxDuSetActuel = [];

                if ($jeuxJ1 > $jeuxJ2) {
                    $setsGagnesJ1++;
                } else {
                    $setsGagnesJ2++;
                }

                $jeuxJ1 = 0;
                $jeuxJ2 = 0;

                if ($setsGagnesJ1 == 3) {
                    $matchTermine = true;
                    $vainqueur = $nom1;
                } elseif ($setsGagnesJ2 == 3) {
                    $matchTermine = true;
                    $vainqueur = $nom2;
                }
            }
        }
    }

    // Sets/jeux à afficher : tous les sets terminés + le set en cours si match pas fini
    $setsAffiches = $setsTermines;
    $jeuxAffiches = $jeuxTermines;
    if (!$matchTermine) {
        $setsAffiches[] = [$jeuxJ1, $jeuxJ2];
        $jeuxAffiches[] = $jeuxDuSetActuel;
    }

    // Score du jeu en cours
    $scoreJeuJ1 = "-";
    $scoreJeuJ2 = "-";

    if (!$matchTermine) {
        $estTieBreakActuel = ($jeuxJ1 == 6 && $jeuxJ2 == 6);

        if ($estTieBreakActuel) {
            $scoreJeuJ1 = (string)$pointsJ1;
            $scoreJeuJ2 = (string)$pointsJ2;
        } elseif ($pointsJ1 <= 3 && $pointsJ2 <= 3) {
            $scoreJeuJ1 = notationPoints($pointsJ1);
            $scoreJeuJ2 = notationPoints($pointsJ2);
        } elseif ($pointsJ1 == $pointsJ2) {
            $scoreJeuJ1 = "40";
            $scoreJeuJ2 = "40";
        } elseif ($pointsJ1 > $pointsJ2) {
            $scoreJeuJ1 = "AV";
            $scoreJeuJ2 = "-";
        } else {
            $scoreJeuJ1 = "-";
            $scoreJeuJ2 = "AV";
        }
    }

    return [
        "matchTermine" => $matchTermine,
        "vainqueur"    => $vainqueur,
        "sets"         => $setsAffiches,
        "jeux"         => $jeuxAffiches,
        "scoreJeuJ1"   => $scoreJeuJ1,
        "scoreJeuJ2"   => $scoreJeuJ2,
    ];
}


// Point d'entrée : réception du POST en JSON, calcul, réponse en JSON

header('Content-Type: application/json');

$donneesRecues = json_decode(file_get_contents('php://input'), true);

// Validation des données reçues
if (!is_array($donneesRecues)
    || empty($donneesRecues['points'])
    || !is_array($donneesRecues['points'])
    || empty($donneesRecues['nom1'])
    || empty($donneesRecues['nom2'])
) {
    http_response_code(400);
    echo json_encode(["erreur" => "Données invalides. Champs requis : points (tableau), nom1, nom2."]);
    exit;
}

$points = $donneesRecues['points'];
$nom1   = $donneesRecues['nom1'];
$nom2   = $donneesRecues['nom2'];

// On vérifie que chaque point est bien "J1" ou "J2"
foreach ($points as $p) {
    if ($p !== "J1" && $p !== "J2") {
        http_response_code(400);
        echo json_encode(["erreur" => "Chaque point doit être 'J1' ou 'J2'."]);
        exit;
    }
}

$resultat = calculerScore($points, $nom1, $nom2);

echo json_encode($resultat);