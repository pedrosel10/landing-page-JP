<?php
/* O login agora é o da Central. Este arquivo continua aqui porque o deploy não apaga
   nada no servidor: sem ele, a tela antiga de login continuaria no ar. */
header('Cache-Control: no-store');
header('Location: ../central/login.php');
exit;
