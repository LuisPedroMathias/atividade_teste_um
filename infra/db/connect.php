<?php

    //Aqui nós lincamos a as variáveis ao nosso banco de dados

    //Aqui nós também declaramos as variáveis
    $host = "localhost";
    $user = "root";
    $pass = "root";
    $db = "sistema_simples_m1";

    //Declaramos a variável conexão, que vai receber a resposta do sistema refente a comunicação do banco.
    $conn = new mysqli($host,$user,$pass,$db);

    //Validando se o banco está resposndendo o sistema.
    if($conn->connect_error){
        die("Erro na conexão!");
    }else{
        echo "<script>console.log('Banco conectado com sucesso!')</script>";
    };

?>