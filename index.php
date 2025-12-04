<?php 
$user = "Cedric"; //Step 1
$pagbati = "Hello " . $user; //Step 2
$offer = [ 
    'item' => 'Capuccino',
    'qty' => 3,
    'usual_srp' => 5,
    'discountsrp_per_pack' => 3
]; //step 3
$reg_price = $offer['usual_srp'] * $offer['qty']; //step 4
$offer_price = $offer['discountsrp_per_pack'] * $offer['qty']; //step 5
$saving = $reg_price - $offer_price; //step 6
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Document</title>
</head>
<?php require 'header.php' ?> <!--Part3-->
<body>
    <h1>Cafe Menu</h1>
    <h2><?= $pagbati ?></h2> <!--Step 7-->
    
    <div class="circleholder">Save $<?= $saving?></div><!--Step 8-->
    <p>Buy <?= $offer['qty']; ?> <?= $offer['item']?>s <!--Step 9--> for $<?= $offer_price?>
        (usual price $<?= $reg_price ?>)<!--Step 10-->
    </p>
</body>
<?php include 'footer.php' ?> <!--Part3-->
</html>