<?php
include('config/sessao.php');
session_destroy();

header("Location: login/login.php");
exit();
?>