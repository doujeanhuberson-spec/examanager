
<nav class="navbar navbar-inverse navbar-fixed-top" style="padding: 0 10px;">
        <div class="navbar-brand">
            <span><span class="glyphicon glyphicon-book"></span> EXA-MANAGER</span>
        </div>
        <ul class="nav navbar-nav">
            <li class="dropdown">
                <a data-toggle="dropdown" href="">BEPC<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <!-- <li><a href="<?=base_url().'accueil'; ?>"><span class="glyphicon glyphicon-home"></span> Accueil</a></li> -->
                    <li><a target="_blank" href="<?=base_url().'bepc/candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Inscrire un candidat</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/candidat/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/candidat/telecharger_liste'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter la liste des candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/listing'; ?>"><span class="glyphicon glyphicon-print"></span> Listing de salle</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/fiche'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches de table</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/fiche/emargement'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches emargement</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/fiche/note_oral'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral anglais</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/fiche/note_eps'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes EPS</a></li>
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Ajouter une salle</a></li>-->
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les salles</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bepc/matrice'; ?>"><span class="glyphicon glyphicon-pencil"></span> Saisir les notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/matrice/telecharger_note_csv'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter les notes</a></li>
                    <!--<li><a href="<?=base_url().'bepc/matrice/gestion_notes'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les notes</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les convocations</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les listes de salle</a></li>-->
                    <!--<li><a href=""><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de vacation</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de table</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bepc/bulletin'; ?>"><span class="glyphicon glyphicon-print"></span> Relevés de notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/resultat'; ?>"><span class="glyphicon glyphicon-print"></span> Notes et résultats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/admis'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admis</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admissible</a></li>
                    <li><a target="_blank" href="<?=base_url().'bepc/note_admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Notes spécifique des admissibles</a></li>
                    <?php foreach($classes_bepc as $classe): ?>
                        <li><a target="_blank" href="<?=base_url().'bepc/matrice/afficher_matrice_classe/'.$classe->classe_candidat; ?>"><span class="glyphicon glyphicon-print"></span> <?= 'Matrice '.$classe->classe_candidat; ?></a></li>
                    <?php endforeach; ?>
                    <li><a target="_blank" href="<?=base_url().'bepc/statistique'; ?>"><span class="glyphicon glyphicon-stats"></span> Statistiques</a></li>

                    <!-- <li><a href=""><span class="glyphicon glyphicon-cog"></span> Parametres</a></li> -->
                </ul>
            </li>
            <li class="dropdown">
                <a data-toggle="dropdown" href="">BAC A1<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <!-- <li><a href="<?=base_url().'accueil'; ?>"><span class="glyphicon glyphicon-home"></span> Accueil</a></li> -->
                    <li><a target="_blank" href="<?=base_url().'baca1/candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Inscrire un candidat</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/candidat/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/candidat/telecharger_liste'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter la liste des candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/listing'; ?>"><span class="glyphicon glyphicon-print"></span> Listing de salle</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/fiche'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches de table</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/fiche/emargement'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches emargement</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/fiche/note_oral_francais'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral français</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/fiche/note_oral_lv2'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral LV2</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/fiche/note_eps'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes EPS</a></li>
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Ajouter une salle</a></li>-->
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les salles</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'baca1/matrice'; ?>"><span class="glyphicon glyphicon-pencil"></span> Saisir les notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/matrice/telecharger_note_csv'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter les notes</a></li>
                    <!--<li><a href="<?=base_url().'bepc/matrice/gestion_notes'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les notes</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les convocations</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les listes de salle</a></li>-->
                    <!--<li><a href=""><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de vacation</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de table</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'baca1/bulletin'; ?>"><span class="glyphicon glyphicon-print"></span> Relevés de notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/resultat'; ?>"><span class="glyphicon glyphicon-print"></span> Notes et résultats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/admis'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admis</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admissible</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca1/note_admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Notes spécifique des admissibles</a></li>
                    <?php foreach($classes_baca1 as $classe): ?>
                        <li><a target="_blank" href="<?=base_url().'baca1/matrice/afficher_matrice_classe/'.$classe->classe_candidat; ?>"><span class="glyphicon glyphicon-print"></span> <?= 'Matrice '.$classe->classe_candidat; ?></a></li>
                    <?php endforeach; ?>
                    <li><a target="_blank" href="<?=base_url().'baca1/statistique'; ?>"><span class="glyphicon glyphicon-stats"></span> Statistiques</a></li>
                    <!-- <li><a href=""><span class="glyphicon glyphicon-cog"></span> Parametres</a></li> -->
                </ul>
            </li>
            <li class="dropdown">
                <a data-toggle="dropdown" href="">BAC A2<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <!-- <li><a href="<?=base_url().'accueil'; ?>"><span class="glyphicon glyphicon-home"></span> Accueil</a></li> -->
                    <li><a target="_blank" href="<?=base_url().'baca2/candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Inscrire un candidat</a></li>

                    <li><a target="_blank" href="<?=base_url().'baca2/candidat/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/candidat/telecharger_liste'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter la liste des candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/listing'; ?>"><span class="glyphicon glyphicon-print"></span> Listing de salle</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches de table</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche/emargement'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches emargement</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche/note_oral_fra'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral français</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche/note_oral_lv1'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral LV1</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche/note_oral_lv2'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral LV2</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/fiche/note_eps'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes EPS</a></li>
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Ajouter une salle</a></li>-->
                    <!--<li><a href="<?=base_url().'bepc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les salles</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'baca2/matrice'; ?>"><span class="glyphicon glyphicon-pencil"></span> Saisir les notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/matrice/telecharger_note_csv'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter les notes</a></li>
                    <!--<li><a href="<?=base_url().'bepc/matrice/gestion_notes'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les notes</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les convocations</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les listes de salle</a></li>-->
                    <!--<li><a href=""><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de vacation</a></li>-->
                    <!--<li><a href="listing_salle_bepc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de table</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'baca2/bulletin'; ?>"><span class="glyphicon glyphicon-print"></span> Relevés de notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/resultat'; ?>"><span class="glyphicon glyphicon-print"></span> Notes et résultats</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/admis'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admis</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admissible</a></li>
                    <li><a target="_blank" href="<?=base_url().'baca2/note_admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Notes spécifique des admissibles</a></li>
                    <?php foreach($classes_baca2 as $classe): ?>
                        <li><a target="_blank" href="<?=base_url().'baca2/matrice/afficher_matrice_classe/'.$classe->classe_candidat; ?>"><span class="glyphicon glyphicon-print"></span> <?= 'Matrice '.$classe->classe_candidat; ?></a></li>
                    <?php endforeach; ?>
                    <li><a target="_blank" href="<?=base_url().'baca1/statistique'; ?>"><span class="glyphicon glyphicon-stats"></span> Statistiques</a></li>
                    <!-- <li><a href=""><span class="glyphicon glyphicon-cog"></span> Parametres</a></li> -->
                </ul>
            </li>
            <li class="dropdown">
                <a data-toggle="dropdown" href="">BAC C<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a target="_blank" href="<?=base_url().'bacc/candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Inscrire un candidat</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/candidat/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/candidat/telecharger_liste'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter la liste des candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/listing'; ?>"><span class="glyphicon glyphicon-print"></span> Listing de salle</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/fiche'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches de table</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/fiche/emargement'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches emargement</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/fiche/note_oral'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral anglais</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/fiche/note_eps'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes EPS</a></li>
                    <!--<li><a href="<?=base_url().'bacc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Ajouter une salle</a></li>-->
                    <!--<li><a href="<?=base_url().'bacc/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les salles</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bacc/matrice'; ?>"><span class="glyphicon glyphicon-pencil"></span> Saisir les notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/matrice/telecharger_note_csv'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter les notes</a></li>
                    <!--<li><a href="<?=base_url().'bacc/matrice/gestion_notes'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les notes</a></li>-->
                    <!--<li><a href="listing_salle_bacc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les convocations</a></li>-->
                    <!--<li><a href="listing_salle_bacc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les listes de salle</a></li>-->
                    <!--<li><a href=""><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de vacation</a></li>-->
                    <!--<li><a href="listing_salle_bacc.php"><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de table</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bacc/bulletin'; ?>"><span class="glyphicon glyphicon-print"></span> Relevés de notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/resultat'; ?>"><span class="glyphicon glyphicon-print"></span> Notes et résultats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/admis'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admis</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admissible</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacc/note_admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Notes spécifique des admissibles</a></li>
                    <?php foreach($classes_bacc as $classe): ?>
                        <li><a target="_blank" href="<?=base_url().'bacc/matrice/afficher_matrice_classe/'.$classe->classe_candidat; ?>"><span class="glyphicon glyphicon-print"></span> <?= 'Matrice '.$classe->classe_candidat; ?></a></li>
                    <?php endforeach; ?>
                    <li><a target="_blank" href="<?=base_url().'bacc/statistique'; ?>"><span class="glyphicon glyphicon-stats"></span> Statistiques</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a data-toggle="dropdown" href="">BAC D<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a target="_blank" href="<?=base_url().'bacd/candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Inscrire un candidat</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/candidat/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/candidat/telecharger_liste'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter la liste des candidats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/listing'; ?>"><span class="glyphicon glyphicon-print"></span> Listing de salle</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/fiche'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches de table</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/fiche/emargement'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches emargement</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/fiche/note_oral_fra'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral français</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/fiche/note_oral_ang'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes oral anglais</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/fiche/note_eps'; ?>"><span class="glyphicon glyphicon-print"></span> Fiches notes EPS</a></li>
                    <!--<li><a href="<?=base_url().'bacd/gestion_candidat'; ?>"><span class="glyphicon glyphicon-pencil"></span> Ajouter une salle</a></li>-->
                    <!--<li><a href="<?=base_url().'bacd/gestion_candidat'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les salles</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bacd/matrice'; ?>"><span class="glyphicon glyphicon-pencil"></span> Saisir les notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/matrice/telecharger_note_csv'; ?>"><span class="glyphicon glyphicon-download"></span> Exporter les notes</a></li>
                    <!--<li><a href="<?=base_url().'bacd/matrice/gestion_notes'; ?>"><span class="glyphicon glyphicon-folder-close"></span> Gérer les notes</a></li>-->
                    <!--<li><a href="listing_salle_bacd.php"><span class="glyphicon glyphicon-print"></span> Imprimer les convocations</a></li>-->
                    <!--<li><a href="listing_salle_bacd.php"><span class="glyphicon glyphicon-print"></span> Imprimer les listes de salle</a></li>-->
                    <!--<li><a href=""><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de vacation</a></li>-->
                    <!--<li><a href="listing_salle_bacd.php"><span class="glyphicon glyphicon-print"></span> Imprimer les fiches de table</a></li>-->
                    <li><a target="_blank" href="<?=base_url().'bacd/bulletin'; ?>"><span class="glyphicon glyphicon-print"></span> Relevés de notes</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/resultat'; ?>"><span class="glyphicon glyphicon-print"></span> Notes et résultats</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/admis'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admis</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Candidats admissible</a></li>
                    <li><a target="_blank" href="<?=base_url().'bacd/note_admissible'; ?>"><span class="glyphicon glyphicon-print"></span> Notes spécifique des admissibles</a></li>
                    <?php foreach($classes_bacd as $classe): ?>
                        <li><a target="_blank" href="<?=base_url().'bacd/matrice/afficher_matrice_classe/'.$classe->classe_candidat; ?>"><span class="glyphicon glyphicon-print"></span> <?= 'Matrice '.$classe->classe_candidat; ?></a></li>
                    <?php endforeach; ?>
                    <li><a target="_blank" href="<?=base_url().'bacd/statistique'; ?>"><span class="glyphicon glyphicon-stats"></span> Statistiques</a></li>
                </ul>
            </li>
            <!-- <li><a href="">Parametres</a></li> -->
            <!-- <li><a href="">Aide</a></li> -->
            <!-- <li><a href="generer_info_candidat.php" class="btn"><span class="glyphicon glyphicon-download"></a></li> -->
        </ul>
        <ul class="nav navbar-nav navbar-right">
            <!--<li><a href="<?=base_url().'accueil'; ?>"><span class="glyphicon glyphicon-home"></span> Accueil</a></li>-->
            <!-- <li><a href=""><i class="glyphicon glyphicon-user"></i> <?php echo $this->session->userdata('login'); ?></a></li> -->
            <li><a target="_blank" href="<?=base_url().'parametre'; ?>"><i class="glyphicon glyphicon-cog"></i> Paramètres</a></li>
            <li><a href="<?=base_url().'logout'; ?>"><i class="glyphicon glyphicon-log-out"></i> Se déconnecter</a></li>
        </ul>
    </nav>

