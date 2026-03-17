<?php

//echo "cao";

$proizvodi = array(
    array(
        'id' => 1,
        'name' => "Laptop",
        'price' => 1000
    ),
    array(
        'id' => 2,
        'name' => "Mis",
        'price' => 30
    ),
    array(
        'id' => 3,
        'name' => "Monitor",
        'price' => 300
    ),
);

session_start();
if(!isset($_SESSION['total'])){
    $_SESSION['total'] = 0;
}


if(isset($_POST['submit']) && $_POST['submit'] == 'Kupi'){
    $prID = $_POST['id'];
    foreach($proizvodi as $pr){
        if($pr['id'] == $prID){
            $_SESSION['total'] += $pr['price'];
        }
    }

}

if(isset($_GET['vidi_korpu'])){
    include "korpa.php";
    exit();
}


include "katalog.php";

?>