<?php
require 'config.php';

// Déjà connecté : retour à l'accueil
if (utilisateur()) {
    rediriger('index.php');
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $requete = $pdo->prepare('SELECT * FROM users WHERE email = :email');
    $requete->execute(['email' => $email]);
    $user = $requete->fetch();

    // password_verify compare avec le mot de passe haché par password_hash
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'     => $user['id'],
            'pseudo' => $user['pseudo'],
            'role'   => $user['role'],
        ];
        message_flash('Bonjour ' . $user['pseudo'] . ' !');
        rediriger('index.php');
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="boite-formulaire">
        <h1>Connexion</h1>
        <p>Connectez-vous pour écrire et liker des critiques.</p>

        <?php if ($erreur): ?>
            <div class="message message-erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form action="connexion.php" method="post">
            <div class="champ">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="vous@exemple.fr" value="<?= e($email) ?>" required>
            </div>

            <div class="champ">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-principal btn-large">Se connecter</button>
        </form>

        <p class="lien-bas">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
