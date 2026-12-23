<?php
include "../classes/Db.class.php";
echo "<link rel='stylesheet' href='../css/style.css'>";

$db = new Db();
$db->conectar();
$db->setTabela("usuarios");

$usuario = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['idusuarios'];
    $nome = $_POST['nome'];
    $celular = $_POST['celular'];
    $email = $_POST['email'];
    $login = $_POST['login'];

    $dados = [
        "nome" => $nome,
        "celular" => $celular,
        "email" => $email,
        "login" => $login
    ];

    $where = "idusuarios = $id";
    $db->alterar($where, $dados);

    echo "<h2>Usuário atualizado com sucesso!</h2>";
    echo "<br><a href='listaUsers.php'>Voltar</a>";
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $resultado = $db->consultar("*", "idusuarios = $id");

    if ($resultado && count($resultado) > 0) {
        $usuario = $resultado[0];
    } else {
        echo "Erro: Usuário não encontrado.";
        exit;
    }
} else {
    echo "Erro: ID do usuário não fornecido ou inválido.";
    exit;
}

echo "<h2>Editar Usuário</h2>";

echo "<form action='atualizaUser.php' method='post'>";
echo "<input type='hidden' name='idusuarios' value='" . $usuario['idusuarios'] . "'>";

echo "<label for='nome'>Nome:</label>";
echo "<input type='text' name='nome' value='" . $usuario['nome'] . "' required><br>";

echo "<label for='celular'>Celular:</label>";
echo "<input type='text' name='celular' value='" . $usuario['celular'] . "' required><br>";

echo "<label for='email'>Email:</label>";
echo "<input type='email' name='email' value='" . $usuario['email'] . "' required><br>";

echo "<label for='login'>Login:</label>";
echo "<input type='text' name='login' value='" . $usuario['login'] . "' required><br>";

echo "<button type='submit'>Salvar Alterações</button>";
echo "</form>";

echo "<br>";
echo "<a href='listaUsers.php'>Voltar</a>";
