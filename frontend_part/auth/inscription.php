<?php
require_once __DIR__ . '/auth.php';

// Déjà connecté : inutile de s'inscrire
if (est_connecte()) {
    header('Location: index.php');
    exit;
}

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo  = trim($_POST['pseudo'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $mdp     = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    // 1. Validation des champs
    if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 50) {
        $erreurs[] = 'Le pseudo doit faire entre 3 et 50 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (strlen($mdp) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    }
    if ($mdp !== $confirm) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }

    // 2. Email ou pseudo déjà pris ?
    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR pseudo = ?');
        $stmt->execute([$email, $pseudo]);
        if ($stmt->fetch()) {
            $erreurs[] = 'Cet email ou ce pseudo est déjà utilisé.';
        }
    }

    // 3. Création du compte
    if (empty($erreurs)) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (pseudo, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$pseudo, $email, $hash]);

        message_flash('Compte créé ! Vous pouvez maintenant vous connecter.', 'succes');
        header('Location: connexion.php');
        exit;
    }
}

$titre = 'Inscription';
$page  = 'inscription';
require __DIR__ . '/../includes/header.php';
?>

<main class="conteneur">
    <h1>Inscription</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="message message-erreur">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>

    <form method="post" action="inscription.php">
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" required
               value="<?= htmlspecialchars($pseudo, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required
               value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required minlength="8">

        <label for="password_confirm">Confirmer le mot de passe</label>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="8">

        <button type="submit" class="btn btn-principal">Créer mon compte</button>
    </form>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>