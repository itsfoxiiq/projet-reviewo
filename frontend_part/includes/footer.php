    <footer class="pied">
        <div class="conteneur">
            <span>© <?= date('Y') ?> GameCritic</span>
            <span><a href="jeux.php">Jeux</a> · <a href="critiques.php">Critiques</a><?php if (function_exists('est_critique') && est_critique()): ?> · <a href="ecrire-critique.php">Écrire une critique</a><?php endif; ?></span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Likes en AJAX (bouton « J'aime » des critiques) -->
    <script src="js/likes.js"></script>
    <!-- Filtrage dynamique des listes (pages Jeux et Critiques) -->
    <script src="js/filters.js"></script>
    <script src="js/caroussel.js"></script>
</body>
</html>
