<?php 

$routes = 
[
    "onas",
    "rezervace",
];


$URL = $_SERVER['REQUEST_URI'];

$clearURL = str_replace("/", "", $URL);

if(in_array($clearURL, $routes))
{
    require "{$clearURL}.php"; //require "/onas.php" require "onas.php"
}else
{
    require "error.html";
}