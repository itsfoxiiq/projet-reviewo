<?php
require 'config.php';

if (utilisateur()) {
    rediriger('index.php');
}

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['password_confirm'] ?? '';

    // Vérifications
    if ($pseudo === '' || mb_strlen($pseudo) > 50) {
        $erreurs[] = 'Le pseudo est obligatoire (50 caractères maximum).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (strlen($password) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    }
    if ($password !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
    }

    // Email déjà utilisé ?
    if (!$erreurs) {
        $requete = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $requete->execute(['email' => $email]);
        if ($requete->fetch()) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse email.';
        }
    }

    if (!$erreurs) {
        // On ne stocke JAMAIS le mot de passe en clair
        $requete = $pdo->prepare('INSERT INTO users (pseudo, email, password) VALUES (:pseudo, :email, :password)');
        $requete->execute([
            'pseudo'   => $pseudo,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        // Connexion automatique après l'inscription
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'     => $pdo->lastInsertId(),
            'pseudo' => $pseudo,
            'role'   => 'utilisateur',
        ];
        message_flash('Bienvenue ' . $pseudo . ', votre compte a été créé.');
        rediriger('index.php');
    }
}

$titre = 'Inscription';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="boite-formulaire">
        <h1>Créer un compte</h1>
        <p>Gratuit, il suffit d'un email.</p>

        <?php if ($erreurs): ?>
            <div class="message message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <?= e($erreur) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="inscription.php" method="post">
            <div class="champ">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" maxlength="50" value="<?= e($pseudo) ?>" required>
            </div>

            <div class="champ">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" placeholder="vous@exemple.fr" value="<?= e($email) ?>" required>
            </div>

            <div class="champ">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" minlength="8" required>
                <p class="aide">8 caractères minimum.</p>
            </div>

            <div class="champ">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-principal btn-large">S'inscrire</button>
        </form>

        <p class="lien-bas">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
