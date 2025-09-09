


<div class="container">
    <nav class="menuLeft">
       
<form method="POST" action="index.php?uc=cumulFrais&action=validerCumul">
    <h2>État de tous les frais par mois</h2>

    <label for="mois">Mois/Année :</label>
    <input type="month" id="mois" name="mois" required>

    <label for="typeFrais">Type de frais :</label>
    <select id="typeFrais" name="typeFrais" required>
        <option value="forfait">Frais au forfait</option>
        <option value="hors_forfait">Frais hors forfait</option>
    </select>

    <h3>Frais au forfait</h3>
    <table>
        <tr>
            <th>Numéro de visiteur</th>
            <th>Montant (€)</th>
        </tr>
        <tr>
            <td><input type="text" name="visiteur[]" required></td>
            <td><input type="number" name="montant[]" step="0.01" required></td>
        </tr>
    </table>

    <button type="submit">Valider</button>
</form>
    </nav>

    <section class="content">
<nav class="menuLeft">
    <ul class="menu-ul">
        <li class="menu-item"><a href="index.php">retour</a></li>

        <li class="menu-item">
            Visiteur :<br>
            <?php echo $_SESSION['prenom'] . "  " . $_SESSION['nom'] ?>
        </li>

        <li class="menu-item">
            <a href="index.php?uc=etatFrais&action=selectionnerMois" title="Consultation de mes fiches de frais">Mes
                fiches de frais</a>
        </li>

        <li class="menu-item">
            <a href="index.php?uc=connexion&action=deconnexion" title="Se déconnecter">Déconnexion</a>
        </li>
    </ul>
</nav>
<section class="content">

    </section>
</div>
