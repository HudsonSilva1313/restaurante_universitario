<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Gera um código único para o ticket
$codigo = "TKT-" . uniqid() . "-" . date("YmdHis");
echo json_encode(["codigo" => $codigo]);
?>