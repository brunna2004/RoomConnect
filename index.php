<?php
session_start();
header('Location: ' . (!empty($_SESSION['logado']) ? 'principal.php' : 'login.php'));
exit;
