<?php
    // Impedindo que o usuário saia e volte sem fazer login(ele tranca o site)
    session_start();
    session_destroy();
    header("Location: ../index.php");
    exit();

?>