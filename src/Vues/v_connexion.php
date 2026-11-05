<?php
/**
 * Vue Connexion
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 * @link      https://getbootstrap.com/docs/3.3/ Documentation Bootstrap v3
 */
?>
<div class="row">
    <div class="d-flex justify-content-center">
        <div class="col-md-6 col-md-offset-3">
            <h1 style="justify-self: center; margin: 15px;">
                <img src="./images/logo.jpg" class="img-fluid" 
                     alt="Laboratoire Galaxy-Swiss Bourdin" 
                     title="Laboratoire Galaxy-Swiss Bourdin">
            </h1>
            <div class="card card-default">
                <div class="card-heading">
                    <h3 style="justify-self: center; margin: 15px;" class=".card-title fs-3">Identification utilisateur</h3>
                </div>
                <div class="card-body">
                    <form role="form" method="post" 
                          action="index.php?uc=connexion&action=valideConnexion">
                        <fieldset>
                            <div class="form-control">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <i class="glyphicon glyphicon-user"></i>
                                    </span>
                                    <input class="form-control" placeholder="Login"
                                           name="login" type="text" maxlength="45">
                                </div>
                            </div>
                            <div class="form-control">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <i class="glyphicon glyphicon-lock"></i>
                                    </span>
                                    <input class="form-control"
                                           placeholder="Mot de passe" name="mdp"
                                           type="password" maxlength="45">
                                </div>
                            </div>
                            <input style="margin-top: 15px;"
                                   class="btn btn-lg btn-success btn-block"
                                   type="submit" value="Se connecter">
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>