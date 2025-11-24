<?php
session_start();
include '../app/controllers/AuthController.php';

logoutUser();
header("Location: ../views/login_view.php");
exit();
?>