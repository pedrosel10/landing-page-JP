<?php
/* A conta mudou para a Central (o login é um só para tudo). */
header('Cache-Control: no-store');
header('Location: ../central/conta.php');
exit;
