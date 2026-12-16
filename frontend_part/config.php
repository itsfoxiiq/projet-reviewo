<?php
// Connexion PDO ($pdo) + session_start()
require __DIR__ . '/../partie_sql/pdo.php';

$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Backend des critiques (contrôleur + repository)
require __DIR__ . '/../backend/autoload.php';

$critiqueController = new App\Controllers\CritiqueController(
    new App\Repositories\CritiqueRepository($pdo)
);

// ---------- Affichage ----------

// Protège l'affichage d'un texte (évite les failles XSS)
function e($texte)
{
    return htmlspecialchars((string) ($texte ?? ''), ENT_QUOTES, 'UTF-8');
}

// Classe CSS de la note : vert >= 7, jaune >= 5, rouge en dessous, gris si pas de note
function classe_note($note)
{
    if ($note === null) return 'note-vide';
    if ($note >= 7) return 'note-haute';
    if ($note >= 5) return 'note-moyenne';
    return 'note-basse';
}

// Note moyenne avec une décimale (ex : 8.2), ou un tiret si aucune critique
function afficher_moyenne($moyenne)
{
    return $moyenne === null ? '–' : number_format((float) $moyenne, 1, '.', '');
}

// 2026-12-12 14:30:00 -> 12/12/2026
function date_courte($date)
{
    return date('d/m/Y', strtotime($date));
}

// Raccourcit un texte trop long pour les listes (découpe UTF-8, même sans mbstring)
function extrait($texte, $longueur = 220)
{
    $caracteres = preg_split('//u', (string) $texte, -1, PREG_SPLIT_NO_EMPTY);
    if (count($caracteres) <= $longueur) return (string) $texte;
    return rtrim(implode('', array_slice($caracteres, 0, $longueur))) . '…';
}

// Jaquette d'un jeu (image, ou fond gris avec le nom s'il n'y a pas d'image)
function jaquette($jeu)
{
    if (empty($jeu['image'])) {
        return '<div class="carte-jeu-image sans-image">' . e($jeu['nom']) . '</div>';
    }

    // Les images carrées ou en paysage sont affichées en entier sur fond noir
    $classes = 'carte-jeu-image';
    $chemin = __DIR__ . '/img/' . basename($jeu['image']);
    if (is_file($chemin)) {
        $taille = getimagesize($chemin);
        if ($taille && $taille[0] >= $taille[1]) {
            $classes .= ' jaquette-carree';
        }
    }

    return '<div class="' . $classes . '"><img src="img/' . e($jeu['image']) . '" alt="Jaquette de ' . e($jeu['nom']) . '"></div>';
}

// ---------- Navigation ----------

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

// Utilisateur connecté (id, pseudo, role) ou null
function utilisateur()
{
    return $_SESSION['user'] ?? null;
}

function est_admin()
{
    return (utilisateur()['role'] ?? '') === 'admin';
}

// Page réservée aux membres connectés
function exiger_connexion()
{
    if (!utilisateur()) {
        message_flash('Vous devez être connecté pour accéder à cette page.', 'erreur');
        rediriger('index.php');
    }
}

// Page réservée aux admins
function exiger_admin()
{
    exiger_connexion();
    if (!est_admin()) {
        message_flash('Cette page est réservée aux administrateurs.', 'erreur');
        rediriger('index.php');
    }
}

// ---------- Requêtes ----------

// Jeux avec leur note moyenne et leur nombre de critiques (à compléter par GROUP BY j.id ...)
function sql_jeux()
{
    return "SELECT j.*, ROUND(AVG(c.note), 1) AS moyenne, COUNT(c.id) AS nb_critiques
            FROM jeux j
            LEFT JOIN critiques c ON c.id_jeu = j.id";
}

// Critiques avec leur auteur, leur jeu et leur nombre de likes.
// $where : conditions SQL en plus (ex : "c.id_jeu = :id_jeu"), avec leurs valeurs dans $params
function recuperer_critiques($pdo, $where = '', $params = [], $ordre = 'c.date_creation DESC', $limite = null)
{
    $sql = "SELECT c.*, u.pseudo, u.role, j.nom AS nom_jeu,
                   (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id) AS nb_likes
            FROM critiques c
            JOIN users u ON u.id = c.id_user
            JOIN jeux j ON j.id = c.id_jeu";

    if ($where) $sql .= " WHERE $where";
    $sql .= " ORDER BY $ordre";
    if ($limite) $sql .= ' LIMIT ' . (int) $limite;

    $requete = $pdo->prepare($sql);
    $requete->execute($params);
    return $requete->fetchAll();
}

// Identifiants des critiques déjà aimées par l'utilisateur connecté (tableau vide si visiteur).
// La requête n'est faite qu'une fois par page, même si plusieurs cartes l'appellent.
function critiques_aimees()
{
    global $pdo;
    static $ids = null;

    if ($ids === null) {
        $ids = [];
        if (utilisateur()) {
            $requete = $pdo->prepare('SELECT id_critique FROM likes WHERE id_user = :id_user');
            $requete->execute(['id_user' => utilisateur()['id']]);
            $ids = array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
        }
    }
    return $ids;
}

// ---------- Sécurité : jeton CSRF ----------

// Jeton secret propre à la session, à mettre dans les formulaires et les requêtes AJAX
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Vérifie le jeton envoyé (empêche un autre site d'agir à la place de l'utilisateur)
function csrf_valide($jeton)
{
    return is_string($jeton) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $jeton);
}

// ---------- Rôles ----------
// est_connecte(), est_critique() et exiger_critique() sont dans auth/auth.php :
// on les charge ici pour qu'elles soient disponibles sur toutes les pages.
require_once __DIR__ . '/auth/auth.php';
