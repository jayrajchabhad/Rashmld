<?php
session_start();
$data = json_decode(file_get_contents("php://input"),true);

$_SESSION['cust_name']    = $data['name'];
$_SESSION['cust_mobile'] = $data['mobile'];
$_SESSION['cust_address']= $data['address'];
