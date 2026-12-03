<?php

    $host     = 'localhost';
    $db       = 'dbmarcapagina'; 
    $user     = 'root';       
    $password = '';            
    $charset  = 'utf8mb4';     


    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mostra erros detalhados de SQL
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     
        PDO::ATTR_EMULATE_PREPARES   => false,                // Usa prepared statements reais contra SQL Injection
    ];


    try {
        $pdo = new PDO($dsn, $user, $password, $options);

    } catch (\PDOException $e) {

        die("Erro ao conectar com o banco de dados: " . $e->getMessage());
    }
?>
