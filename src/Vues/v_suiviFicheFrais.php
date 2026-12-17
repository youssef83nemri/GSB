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
        <input type="search" name="recherche" placeholder="rechercher un visiteur">
    </form>
    <table style="margin-top: 10px;" class = "table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Nom visiteur</th>
                <th>Prenom visiteur</th>
                <th>Mois</th>
                <th>Montant</th>
                <th>Consulter la fiche</th>
                <th>Mettre en payement</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($lesVisiteurs)) {
                foreach ($lesMoisValide as $unMoisValide) {
                    $nomVisiteur = $unMoisValide['nom'];
                    $prenomVisiteur = $unMoisValide['prenom'];
                    $mois = $unMoisValide['mois'];
                    $numAnnee = substr($mois, 0, 4);
                    $numMois = substr($mois, 4, 2);
                    $montant = $unMoisValide['montantvalide'];
                    ?>
                    <tr>
                        <td><?php echo $nomVisiteur ?></td>
                        <td><?php echo $prenomVisiteur ?></td>
                        <td><?php echo $numMois . '/' . $numAnnee ?></td>
                        <td><?php echo $montant ?></td>
                        <td>
                            <form id="formHF" action="index.php?uc=suiviFrais&moisValide=<?php echo $mois; ?>&action=consulterFiche" method="POST">
                                <input type="hidden" name="idemploye" value="<?php echo $unMoisValide['idvisiteur']; ?>">
                                <button method="POST" class="nav-link" type="submit">
                                    consulter la fiche 
                                </button> 
                            </form>
                        </td>
                        <td>
                            <form action="index.php?uc=suiviFrais&action=mettreEnPaiement" method="post" role="form">
                                <input type="hidden" name="idVisiteur" value="<?php echo $unMoisValide['idvisiteur'] ?>">
                                <input type="hidden" name="mois" value="<?php echo $mois ?>">
                                <button class="btn btn-success" type="submit"
                                        onclick="return confirm('Voulez-vous vraiment mettre cette fiche en paiement ?');">
                                    Mettre en paiement
                                </button>
                            </form>
                        </td>

                    </tr>
                    <?php
                }
            } else {
                foreach ($lesMoisValide as $unMoisValide) {
                    $nomVisiteur = $unMoisValide['nom'];
                    $prenomVisiteur = $unMoisValide['prenom'];
                    $mois = $unMoisValide['mois'];
                    $numAnnee = substr($mois, 0, 4);
                    $numMois = substr($mois, 4, 2);
                    $montant = $unMoisValide['montantvalide'];
                    ?>
                    <tr>
                        <td><?php echo $nomVisiteur ?></td>
                        <td><?php echo $prenomVisiteur ?></td>
                        <td><?php echo $numMois . '/' . $numAnnee ?></td>
                        <td><?php echo $montant ?></td>
                        <td>
                            <form id="formHF" action="index.php?uc=suiviFrais&moisValide=<?php echo $mois; ?>&action=consulterFiche" method="POST">
                                <input type="hidden" name="idemploye" value="<?php echo $unMoisValide['idvisiteur']; ?>">
                                <button method="POST" class="nav-link" type="submit">
                                    consulter la fiche 
                                </button> 
                            </form>
                        </td>
                        <td>
                            <form action="index.php?uc=suiviFrais&action=mettreEnPaiement" method="post" role="form">
                                <input type="hidden" name="idVisiteur" value="<?php echo $unMoisValide['idvisiteur'] ?>">
                                <input type="hidden" name="mois" value="<?php echo $mois ?>">
                                <button class="btn btn-success" type="submit"
                                        onclick="return confirm('Voulez-vous vraiment mettre cette fiche en paiement ?');">
                                    Mettre en paiement
                                </button>
                            </form>
                        </td>

                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>
