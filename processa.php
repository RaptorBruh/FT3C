<?php
session_start();
include_once("conexao.php");

if(!empty($_POST['estrela'])){
    $estrela = $_POST['estrela'];

    //Salvar na base de dados
    $result_avaliacos = "INSERT INTO avaliacos (qnt_estrela, created) VALUES ('$estrela', NOW())";
    $resultado_avaliacos = mysqli_query($conn, $result_avaliacos);

    if(mysqli_insert_id($conn)){
        $_SESSION['msg'] = "Avaliação registada com sucesso";
        header("Location: index.php");
    }else{
        $_SESSION['msg'] = "Erro ao registar a avaliação";
        header("Location: index.php");
    }
}else{
    $_SESSION['msg'] = "É Necessário selecionar pelo menos 1 estrela";
    header("Location: index.php");
}