<?php
require('../fpdf/fpdf.php');
include ('../include/navbar.php');


// 👉 Si on demande le PDF
if(isset($_GET['print'])) {

    class FacturePDF extends FPDF {

        function Header() {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'FACTURE',0,1,'C');
            $this->Ln(5);
        }

        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
    }

    $pdf = new FacturePDF();
    $pdf->AddPage();

    // ENTREPRISE
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(100,6,'Mon Entreprise SARL',0,1);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(100,5,'Bafoussam - Cameroun',0,1);
    $pdf->Cell(100,5,'Tel : 6XX XX XX XX',0,1);

    $pdf->Ln(5);

    // CLIENT
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(100,6,'Client :',0,1);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(100,5,'Jean Dupont',0,1);
    $pdf->Cell(100,5,'Douala',0,1);

    $pdf->Ln(5);

    // INFOS FACTURE
    $pdf->Cell(100,5,'Numero : FAC-001',0,1);
    $pdf->Cell(100,5,'Date : '.date('d/m/Y'),0,1);

    $pdf->Ln(10);

    // TABLE
    $pdf->SetFont('Arial','B',11);
    $pdf->SetFillColor(200,200,200);

    $pdf->Cell(80,8,'Produit',1,0,'C',true);
    $pdf->Cell(30,8,'Quantite',1,0,'C',true);
    $pdf->Cell(40,8,'Prix',1,0,'C',true);
    $pdf->Cell(40,8,'Total',1,1,'C',true);

    $produits = [
        ["nom"=>"Ordinateur", "qte"=>1, "prix"=>250000],
        ["nom"=>"Souris", "qte"=>2, "prix"=>5000],
        ["nom"=>"Clavier", "qte"=>1, "prix"=>10000],
    ];

    $pdf->SetFont('Arial','',10);

    $total = 0;

    foreach($produits as $p){
        $t = $p['qte'] * $p['prix'];
        $total += $t;

        $pdf->Cell(80,8,$p['nom'],1);
        $pdf->Cell(30,8,$p['qte'],1,0,'C');
        $pdf->Cell(40,8,number_format($p['prix'],0,'',' ').' FCFA',1,0,'R');
        $pdf->Cell(40,8,number_format($t,0,'',' ').' FCFA',1,1,'R');
    }

    $tva = $total * 0.1925;
    $ttc = $total + $tva;

    $pdf->Ln(5);

    $pdf->Cell(150,8,'Total HT',1);
    $pdf->Cell(40,8,number_format($total,0,'',' ').' FCFA',1,1,'R');

    $pdf->Cell(150,8,'TVA (19.25%)',1);
    $pdf->Cell(40,8,number_format($tva,0,'',' ').' FCFA',1,1,'R');

    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(150,8,'Total TTC',1);
    $pdf->Cell(40,8,number_format($ttc,0,'',' ').' FCFA',1,1,'R');

    $pdf->Ln(10);
    $pdf->SetFont('Arial','I',10);
    $pdf->Cell(0,10,'Merci pour votre confiance !',0,1,'C');

    // Impression auto
    $pdf->IncludeJS("this.print(true);");

    $pdf->Output();
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Facture</title>
</head>
<body>

<h2>Facturation</h2>

<button onclick="imprimer()">🖨️ Imprimer la facture</button>

<script>
function imprimer() {
    let win = window.open('facture.php?print=1', '_blank');

    setTimeout(() => {
        win.print();
    }, 1000);
}
</script>

</body>
</html>