<?php
// Encerra a sessão e volta para o login
require '../config/inicio.php';

session_destroy();
redirecionar('login.php');
