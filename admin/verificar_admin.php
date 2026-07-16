<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["rol"] != "admin"){
    header("Location: ../pages/login.php");
    exit;
}