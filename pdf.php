<?php
require('fpdf/fpdf.php');
include('exam/application/models/mod_parametre.php');

class PDF extends FPDF{



function Footer()
    {
        // Positionnement à 1,5 cm du bas
        // $this->SetY(-14);
        // Police Arial italique 8
        $this->parametre = new MOD_Parametre();
        $this->SetFont('Arial', 'I', 10);
        // Numéro de page centré
        $data['parametre'] = $this->parametre->obtenir_parametre()->row();
        $date_deliberation = date("d/m/Y", strtotime(strtr($data['parametre']->date_deliberation, '-', '/')));

        $this->Cell(66, 20,'Délibération faite à '.$data['parametre']->localite.' le '.$date_deliberation, 0, 0, 'L');
        //$this->Cell(150, 20, 'Page '.$this->PageNo(), 0, 0, 'C');
        $this->Cell(150, 20, '', 0, 0, 'C');
        $this->Cell(66, 20,'CHEF DE CENTRE DE COMPOSITION' , 0, 0, 'C');

    }
}