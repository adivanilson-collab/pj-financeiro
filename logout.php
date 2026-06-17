<?php
session_start();
session_destroy(); // Limpa os dados da sessão
header("Location: login.php"); // Redireciona para o login
exit;
