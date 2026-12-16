<?php
require_once __DIR__ . '/auth.php';

// Déjà connecté : inutile de se reconnecter
if (est_connecte()) {
    header('Location: index.php');
    exit;
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['password'] ?? '';

    // 1. On cherche l'utilisateur par son email
    $stmt = $pdo->prepare('SELECT id, pseudo, email, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. On vérifie le mot de passe
    if ($user && password_verify($mdp, $user['password'])) {
        // Sécurité : nouvel identifiant de session après connexion
        session_regenerate_id(true);

        // On garde en session tout SAUF le mot de passe
        $_SESSION['user'] = [
            'id'     => $user['id'],
            'pseudo' => $user['pseudo'],
            'email'  => $user['email'],
            'role'   => $user['role'],
        ];

        message_flash('Bienvenue ' . $user['pseudo'] . ' !', 'succes');
        header('Location: index.php');
        exit;
    }

    // Même message dans les deux cas (email inconnu ou mauvais mot de passe)
    $erreur = 'Email ou mot de passe incorrect.';
}

$titre = 'Connexion';
$page  = 'connexion';
require __DIR__ . '/../includes/header.php';
?>

<main class="conteneur">
    <div class="boite-formulaire">
        <h1>Connexion</h1>
        <p>Connectez-vous pour écrire et aimer des critiques.</p>

        <?php if ($erreur): ?>
            <div class="message message-erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="connexion.php">
            <div class="champ">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email"
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="champ">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-principal btn-large">Se connecter</button>
        </form>

        <p class="lien-bas">Pas encore de compte ? <a href="inscription.php">Inscris-toi</a></p>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>