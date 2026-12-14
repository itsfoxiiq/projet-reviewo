<?php
/* =========================================================
   FONCTIONS UTILES (utilisées sur plusieurs pages)
   ========================================================= */

// Protège l'affichage d'un texte (évite les failles XSS)
function e($texte)
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Redirige vers une autre page et arrête le script
function rediriger($url)
{
    header('Location: ' . $url);
    exit;
}

// Message à afficher une seule fois sur la page suivante
function message_flash($texte, $type = 'succes')
{
    $_SESSION['flash'] = ['texte' => $texte, 'type' => $type];
}

// ---------- Utilisateur connecté ----------

// Renvoie l'utilisateur connecté (id, pseudo, role) ou null
function utilisateur()
{
    return $_SESSION['user'] ?? null;
}

function est_admin()
{
    return utilisateur() && utilisateur()['role'] === 'admin';
}

// À appeler en haut d'une page réservée aux membres
function exiger_connexion()
{
    if (!utilisateur()) {
        message_flash('Vous devez être connecté pour accéder à cette page.', 'erreur');
        rediriger('connexion.php');
    }
}

// À appeler en haut d'une page réservée aux admins
function exiger_admin()
{
    exiger_connexion();
    if (!est_admin()) {
        rediriger('index.php');
    }
}

// ---------- Affichage ----------

// Classe CSS de la note : vert >= 7, jaune >= 5, rouge en dessous, gris si pas de note
function classe_note($note)
{
    if ($note === null) return 'note-vide';
    if ($note >= 7) return 'note-haute';
    if ($note >= 5) return 'note-moyenne';
    return 'note-basse';
}

// Note moyenne affichée avec une décimale (ex : 8.2), ou un tiret si aucune critique
function afficher_moyenne($moyenne)
{
    return $moyenne === null ? '–' : number_format($moyenne, 1, '.', '');
}

// 2026-12-12 14:30:00 -> 12/12/2026
function date_courte($date)
{
    return date('d/m/Y', strtotime($date));
}

// 2020-06-02 -> 2 juin 2020
function date_longue($date)
{
    if (!$date) return 'Non communiquée';
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $mois[date('n', $t) - 1] . ' ' . date('Y', $t);
}

// Raccourcit un texte trop long pour les listes
function extrait($texte, $longueur = 220)
{
    if (mb_strlen($texte) <= $longueur) return $texte;
    return rtrim(mb_substr($texte, 0, $longueur)) . '…';
}

// Bloc jaquette d'un jeu (image, ou fond gris avec le nom s'il n'y a pas d'image)
function jaquette($jeu, $classe_en_plus = '')
{
    $classes = trim('carte-jeu-image ' . $classe_en_plus);

    if (empty($jeu['image'])) {
        return '<div class="' . $classes . ' sans-image">' . e($jeu['nom']) . '</div>';
    }

    // Les images carrées (comme RDR2) sont affichées en entier sur fond noir
    $chemin = __DIR__ . '/../img/' . $jeu['image'];
    if (is_file($chemin)) {
        $taille = getimagesize($chemin);
        if ($taille && $taille[0] >= $taille[1]) {
            $classes .= ' jaquette-carree';
        }
    }

    return '<div class="' . $classes . '"><img src="img/' . e($jeu['image']) . '" alt="Jaquette de ' . e($jeu['nom']) . '"></div>';
}

// ---------- Requêtes ----------

// Requête de base pour les jeux, avec leur note moyenne et leur nombre de critiques
function sql_jeux()
{
    return "SELECT j.*, ROUND(AVG(c.note), 1) AS moyenne, COUNT(c.id) AS nb_critiques
            FROM jeux j
            LEFT JOIN critiques c ON c.id_jeu = j.id";
}

// Récupère des critiques avec leur auteur, leur jeu, leur nombre de likes
// et si l'utilisateur connecté les a déjà likées.
// $where : conditions SQL en plus (ex : "c.id_jeu = :id_jeu")
function recuperer_critiques($pdo, $where = '', $params = [], $ordre = 'c.date_creation DESC', $limite = null)
{
    $sql = "SELECT c.*, u.pseudo, u.role, j.nom AS nom_jeu,
                   (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id) AS nb_likes,
                   (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id AND l.id_user = :moi) AS deja_aime
            FROM critiques c
            JOIN users u ON u.id = c.id_user
            JOIN jeux j ON j.id = c.id_jeu";

    if ($where) $sql .= " WHERE $where";
    $sql .= " ORDER BY $ordre";
    if ($limite) $sql .= ' LIMIT ' . (int) $limite;

    $params['moi'] = utilisateur()['id'] ?? 0;

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    return $requete->fetchAll();
}
