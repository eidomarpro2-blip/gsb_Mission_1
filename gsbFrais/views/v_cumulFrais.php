<!-- Vue : v_cumulFrais.php -->
<link rel="stylesheet" href="css/styles.css">
<h2>Visualisation du cumul des frais par visiteur</h2>
<form action="index.php?uc=cumulFrais&action=voirCumul" method="post">
    <label for="mois">Mois :</label>
    <input type="text" id="mois" name="mois" maxlength="2" required placeholder="MM">
    <label for="annee">Année :</label>
    <input type="text" id="annee" name="annee" maxlength="4" required placeholder="AAAA">
    <label for="typeFrais">Type de frais :</label>
    <select id="typeFrais" name="typeFrais" required>
        <option value="ETP">Forfait Etape</option>
        <option value="KM">Frais Kilométrique</option>
        <option value="NUI">Nuitée Hôtel</option>
        <option value="REP">Repas Restaurant</option>
    </select>
    <button type="submit">Valider</button>
</form>

<?php if (isset($cumulFrais)) { ?>
    <h3>Résultat pour le mois <?= htmlspecialchars($mois) ?>/<?= htmlspecialchars($annee) ?>, type : <?= htmlspecialchars($typeFrais) ?></h3>
    <table>
        <thead>
            <tr><th>Visiteur</th><th>Cumul</th></tr>
        </thead>
        <tbody>
        <?php foreach ($cumulFrais as $visiteur => $montant) { ?>
            <tr><td><?= htmlspecialchars($visiteur) ?></td><td><?= htmlspecialchars($montant) ?></td></tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>
