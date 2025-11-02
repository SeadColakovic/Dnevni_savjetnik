<?php
/*
Autor : [ Sead Čolaković ]
Domaća Zadaća : Personalizirani Dnevni Savjetnik

Ovdje definiramo " ulazne podatke " o trenutnoj situaciji 
MIJENJATE OVE VRIJEDNOSTI KAKO BISTE TESTIRALI SVE SCENARIJE !
*/

$korisnickoIme = " Dominik " ;  //  Ime korisnika koji pristupa stranici
$danUTjednu = " Petak " ;   //  Koji je dan ? ( npr. " Ponedeljak " , " Utorak " , ..... )
$dobaDana = " Večer " ;     // Koje je doba dana ? ( npr. " Jutro " , " Popodne " , " Večer " )
$jeZaposlen = true ;    // Je li korisnik zaposlen ? ( true ili false )

/* POZDRAVNA PORUKA
SVAKO DOBA DRUGI POZDRAV 
*/

if ( $dobaDana == " Jutro " ) {
    $pozdravnaPoruka = " Dobro jutro , " . $korisnickoIme ;
}
elseif ( $dobaDana == " Popodne " ) {
    $pozdravnaPoruka = " Dobar dan , " . $korisnickoIme ;
} 
elseif ( $dobaDana == " Večer " ) {
    $pozdravnaPoruka = " Dobra večer , " . $korisnickoIme ;
} 
else {
     $pozdravnaPoruka = " Bok , " . $korisnickoIme ;
}

/* SWITCH CASE METODA 
DANI U TJEDNU 
*/

switch ( $danUTjednu ) {
    case " Ponedeljak " :
        $porukaDana = " Početak tjedna . Kreni organizirano ! " ;
        break ;
    case " Utorak " :
    case " Srijeda " :
    case " Četvrtak " :
        $porukaDana = " Sredina tjedna . Izdrži ! " ;
        break ;
    case " Petak " :
        $porukaDana = " Petak ! Vikend samo što nije stigao . " ;
        break ;
    case " Subota " :
    case " Nedelja " :
        $porukaDana = " Vrijeme je za opuštanje i domor . " ;
        break ;
    default : 
        $porukaDana = " Niste unijeli ispravan dan . " ;
        break ;
}

/* SAVJET ZA POSAO 
ZAPOSLEN ILI SLOBODAN DAN 
*/

if ( $jeZaposlen == true && $danUTjednu == " Ponedeljak " ) {
    $savjetZaPosao = " Ne zaboravi popiti kavu prije posla ! " ;
}
elseif ( $jeZaposlen == false && ( $danUTjednu == " Subota " || $danUTjednu == " Nedelja " )) {
    $savjetZaPosao = " Danas odmaraš od posla . Zasluženo ! " ;
}


?>


<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Dnevni Savjetnik</title>
  </head>
<body>

<h2> <?php echo $pozdravnaPoruka ; ?> </h2>
<p> Danas je dan : <?php echo $danUTjednu ; ?> </p>
<p> Poruka ovog dana : <?php echo $porukaDana ; ?> </p>
<p> Savjet za posao : <?php echo $savjetZaPosao ; ?> </p>

<h3> Hvala što ste posjetili stranicu našu ! </h3> 

</body>
</html>
