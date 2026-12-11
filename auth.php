<?php
// Shared auth helpers for TP 05
session_start();
require_once 'config.php';

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
