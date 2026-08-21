<?php
session_start();
session_unset();
session_destroy();

header('Location: /proyectoAdmin/A.D.M.I.N/login/index.php');
exit;
