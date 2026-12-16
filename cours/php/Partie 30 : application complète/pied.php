<footer>
    <p>Compétition e-sport — BTS SIO</p>
    <?php if (isset($_SESSION['id_utilisateur'])) { ?>
        <p><a href="deconnexion.php">Se déconnecter</a></p>
    <?php } ?>
</footer>
</body>

</html>
