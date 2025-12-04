<?php 
$user = "Cedric"; //Step 1
$greet = "Hello"; //Step 2

if ($user) {//step 3
    $greet = "Hello " . $user . "! Welcome to our store!"; //step 4
} 

$product = "Latte"; //step5
$cost = 10;

for ($i = 1; $i <= 10; $i++) { //step7
    $subtotal = $cost * $i; //step 8
    $discount = ($cost / 100) * ($i * 4); //step 9
    $totals[$i] = $subtotal - $discount; //step 10

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Document</title>
</head>
<?php require 'header.php' ?> <!--Step 12-->
    <p><?= $greet ?></p> <!--Step 13-->

    <h2>Latte Discounts</h2> <!--Step 14-->
    
    <table><!--Step 15-->
        <tr>
            <th>Order</th>
            <th>Price</th>
        </tr>

        <?php 
        foreach ($totals as $quantity => $price) {  //step 16
        ?>
        <tr>
            <td>
                <?php 
                    echo $quantity; //step 17
                    echo ($quantity == 1) ? ' pack' : ' packs'; //step 18
                ?>
            </td>
            <td>
                <?= $price; ?> <!-- Step 19-->
            </td>
        </tr>
        <?php }?> <!--Step 20-->
        

    </table>
</body>
<?php include 'footer.php' ?>
</html>