<?php

$search = $_POST['search'];

$properties = [
"Single Room - Ranchi",
"Shared Room - Near University",
"Hostel Room - City Center"
];


foreach($properties as $property){

if($search=="" || stripos($property,$search)!==false){

echo "<div class='alert alert-info'>
$property
</div>";

}

}

?>