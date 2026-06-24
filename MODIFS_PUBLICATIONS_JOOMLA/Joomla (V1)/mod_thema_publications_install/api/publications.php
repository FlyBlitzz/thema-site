<?php

$dbConfig = require __DIR__ . '/database.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

// Connexion à la base de données PostgreSQL et récupération des publications en fonction de l'année sélectionnée, avec les détails des auteurs et les traductions pour les types de publication et les langues
$conn = pg_connect("host={$dbConfig['host']} dbname={$dbConfig['dbname']} user={$dbConfig['user']} password={$dbConfig['password']}");
$anneeParam = trim((string) ($_GET['annee'] ?? ''));

if ($anneeParam !== '' && ctype_digit($anneeParam)) {
    $annee = (int) $anneeParam;
} else {
    $resMax = pg_query($conn, "SELECT MAX(EXTRACT(YEAR FROM date_publication))::int AS maxy FROM publication");
    $maxy = $resMax ? pg_fetch_result($resMax, 0, 'maxy') : null;
    $annee = $maxy ? (int) $maxy : (int) date('Y');
}

$result = pg_query_params(
    $conn,
    "SELECT p.id_publication, p.title, p.url, p.doc_type, p.date_publication, l.langue_fr, l.langue_en, a.first_name_auteur, a.last_name_auteur, a.auteur_thema, pa.ordre_auteur, tp.libelle_fr, tp.libelle_en
    FROM publication p
    INNER JOIN type_publication tp ON tp.doc_type = p.doc_type
    LEFT JOIN langue l ON l.langue_accronyme = p.langue_accronyme
    LEFT JOIN publication_auteur pa ON pa.id_publication = p.id_publication
    LEFT JOIN auteur a ON a.id_auteur = pa.id_auteur
    WHERE EXTRACT(YEAR FROM p.date_publication) = $1 AND tp.afficher = TRUE
    ORDER BY p.doc_type, p.date_publication DESC",
    [$annee]
);

// Traitement des résultats
$maxAuteursAffiches = 10;
$rows = pg_fetch_all($result) ?: [];
$publications = [];

// Parcours des résultats pour construire un tableau de publications avec les détails de base et les auteurs associés, en regroupant les auteurs par publication
foreach ($rows as $row) {
    $id = $row['id_publication'];

    // Si la publication n'existe pas encore dans le tableau des publications, l'ajouter avec les détails de base et un tableau vide pour les auteurs
    if (!isset($publications[$id])) {
        $publications[$id] = [
            'title' => $row['title'],
            'url' => $row['url'],
            'doc_type' => $row['doc_type'],
            'libelle_fr' => $row['libelle_fr'],
            'libelle_en' => $row['libelle_en'],
            'date_publication' => $row['date_publication'],
            'langue_fr' => $row['langue_fr'],
            'langue_en' => $row['langue_en'],
            'auteurs_data' => []
        ];
    }

    // Ajout des détails de l'auteur à la publication correspondante, en incluant le nom complet, le statut "thema" et l'ordre de l'auteur
    $publications[$id]['auteurs_data'][] = [
        'nom' => trim($row['first_name_auteur'] . ' ' . $row['last_name_auteur']),
        'thema' => ($row['auteur_thema'] === 't' || $row['auteur_thema'] === true),
        'ordre' => (int) $row['ordre_auteur']
    ];
}

// Traitement des publications pour sélectionner les auteurs à afficher
foreach ($publications as &$publication) {
    $auteurs = $publication['auteurs_data'];
    usort($auteurs, fn($a, $b) => $a['ordre'] <=> $b['ordre']);
    $selection = [];

    // Priorité 1 : l'auteur "thema" s'il existe, sinon le premier auteur de la liste
    if (!empty($auteurs)) {
        $selection[] = $auteurs[0];
    }

    // Priorité 2 : les autres auteurs "thema" s'ils existent, jusqu'à un maximum de 10 auteurs affichés
    foreach ($auteurs as $auteur) {
        if ($auteur['thema'] && !in_array($auteur, $selection, true)) {
            $selection[] = $auteur;
        }
    }

    // Priorité 3 : les autres auteurs non "thema", jusqu'à un maximum de 10 auteurs affichés au total
    foreach ($auteurs as $auteur) {
        if (count($selection) >= $maxAuteursAffiches) {
            break;
        }

        // Si l'auteur n'est pas déjà dans la sélection, l'ajouter à la sélection
        if (!in_array($auteur, $selection, true)) {
            $selection[] = $auteur;
        }
    }

    // Tri de la sélection finale des auteurs par ordre d'apparition dans la publication, puis construction d'une chaîne de caractères avec les noms des auteurs séparés par des virgules
    usort($selection, fn($a, $b) => $a['ordre'] <=> $b['ordre']);
    $publication['auteurs'] = implode(', ', array_column($selection, 'nom'));
    unset($publication['auteurs_data']);
}

// Retour des publications au format JSON, en utilisant array_values pour réindexer le tableau des publications et éviter les clés d'identification basées sur les ID de publication
echo json_encode(array_values($publications));