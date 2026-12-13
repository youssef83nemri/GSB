<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>

<div class="row">
    <h2>Fiches de frais validées</h2>

    <form method="GET"> 
        <input type="hidden" name="uc" value="suiviFrais">
        <input method="GET" name="moisValide" placeholder="choisir le mois a valider" >
    </form>

    <?php
    if (!$lesMoisValide) {
        ?> <p> aucune fiche pour se mois <?php echo $mois ?> </p>
        <?php
    } else {
        ?>
        <table class = "table table-bordered table-responsive">
            <thead>
                <tr>
                    <th>Nom visiteur</th>
                    <th>Prenom visiteur</th>
                    <th>Mois</th>
                    <th>Etat</th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($lesMoisValide as $unMoisValide) {
                    $nomVisiteur = $unMoisValide['nom'];
                    $prenomVisiteur = $unMoisValide['prenom'];
                    $mois = $unMoisValide['mois'];
                    $numAnnee = substr($mois, 0, 4);
                    $numMois = substr($mois, 4, 2);
                    $etat = $unMoisValide['libelle'];
                    ?>
                    <tr>
                        <td><?php echo $nomVisiteur ?></td>
                        <td><?php echo $prenomVisiteur ?></td>
                        <td><?php echo $numMois . '/' . $numAnnee ?></td>
                        <td><?php echo $etat ?></td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>
