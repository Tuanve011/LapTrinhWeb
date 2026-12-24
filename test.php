<?php
require_once "config/config.php";
require_once "models/BrandModel.php";
$brandModel = new BrandModel();
$data=[
    "brand_name"=>"WE DON'T TALK ENYMORE",
    "trash"=>0,
    "status"=>1,
    "slug"=>"we-don't-talk-enymore"
];
$id=19;
$brands = $brandModel->insert($data);
echo "<pre>";
print_r($brands);
echo "</pre>";
?>