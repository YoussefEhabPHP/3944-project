<?php
const DB_HOST = 'localhost';
const DB_NAME = 'data2';
const DB_USER = 'root';
const DB_PASS = '';

$db=new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result=$db->query("SELECT * FROM customers");

$customers = $result->fetch_all(MYSQLI_ASSOC);

print_r($customers);

