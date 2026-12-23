<?php
include "../classes/Db.class.php";
include "../classes/Usuario.php";
echo "<link rel='stylesheet' href='../css/style.css'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf = $_POST['cpf'];
    $nome = $_POST['nome'];
    $celular = $_POST['celular'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $db = new Db();
    $db->conectar();
    $db->setTabela("usuarios");

    $usuario = new Usuario($cpf, $nome, $celular, $email, $login, $senha);
    $usuario->gravar($db);

    echo "<h2>Usuário cadastrado com sucesso!</h2>";
    echo "<br><a href='../'>Voltar</a>";
} else {
    echo "<h2>Método inválido.</h2>";
}