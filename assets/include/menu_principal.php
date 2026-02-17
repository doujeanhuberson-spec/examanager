<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="navbar-brand">
        <a href="accueil.php" style="text-decoration: none;">EASY-EXAM</a>
    </div>
    <ul class="nav navbar-nav">
        <li class="dropdown">
            <a data-toggle="dropdown" href="">BEPC<b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li><a href="enregistrer_candidat_bepc.php">Saisir les informations</a></li>
                <li><a href="gestion_candidat_bepc.php">Modifier les informations</a></li>
                <li><a href="enregistrer_note_candidat_bepc.php">Saisir les notes</a></li>
                <li><a href="gestion_note_bepc.php">Modifier les notes</a></li>
                <!-- <li><a href="listing_salle_bepc.php">Listing de salle</a></li> -->
                <!-- <li><a href="">Proces Verbal</a></li> -->
                <!-- <li><a href="">Bulletins</a></li> -->
                <li><a href="statistiques_bepc.php">Statistiques</a></li>
                <li><a href="">Telechargements</a></li>
                <li><a href="parametres_bepc.php">Parametres</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a data-toggle="dropdown" href="">BAC A1<b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li><a href="">Enregistrer Candidats</a></li>
                <li><a href="">Gestion Candidats</a></li>
                <li><a href="">Saisir Notes</a></li>
                <li><a href="">Listing</a></li>
                <li><a href="">Proces Verbal</a></li>
                <li><a href="">Bulletins</a></li>
                <li><a href="">Statistiques</a></li>
                <li><a href="">Parametres</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a data-toggle="dropdown" href="">BAC A2<b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li><a href="">Enregistrer Candidats</a></li>
                <li><a href="">Gestion Candidats</a></li>
                <li><a href="">Saisir Notes</a></li>
                <li><a href="">Listing</a></li>
                <li><a href="">Proces Verbal</a></li>
                <li><a href="">Bulletins</a></li>
                <li><a href="">Statistiques</a></li>
                <li><a href="">Parametres</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a data-toggle="dropdown" href="">BAC C<b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li><a href="">Enregistrer Candidats</a></li>
                <li><a href="">Gestion Candidats</a></li>
                <li><a href="">Saisir Notes</a></li>
                <li><a href="">Listing</a></li>
                <li><a href="">Proces Verbal</a></li>
                <li><a href="">Bulletins</a></li>
                <li></span><a href="">Statistiques</a></li>
                <li><a href="">Parametres</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a data-toggle="dropdown" href="">BAC D<b class="caret"></b></a>
            <ul class="dropdown-menu">
                <li><a href="">Enregistrer Candidats</a></li>
                <li><a href="">Gestion Candidats</a></li>
                <li><a href="">Saisir Notes</a></li>
                <li><a href="">Listing</a></li>
                <li><a href="">Proces Verbal</a></li>
                <li><a href="">Bulletins</a></li>
                <li><a href="">Statistiques</a></li>
                <li><a href="">Parametres</a></li>
            </ul>
        </li>
        <!-- <li><a href="">Parametres</a></li> -->
        <!-- <li><a href="">Aide</a></li> -->
        <!-- <li><a href="generer_info_candidat.php" class="btn"><span class="glyphicon glyphicon-download"></a></li> -->
    </ul>
    <ul class="nav navbar-nav navbar-right">
        <li><a href=""><i class="glyphicon glyphicon-user"></i> <?= $_SESSION['utilisateur']; ?></a></li>
        <li><a href="logout.php"><i class="glyphicon glyphicon-log-out"></i> Deconnexion</a></li>
    </ul>
</nav>