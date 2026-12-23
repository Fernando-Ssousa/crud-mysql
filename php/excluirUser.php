<?php
include "../classes/Db.class.php";
echo "<link rel='stylesheet' href='../css/style.css'>";

$db = new Db();
$db->conectar();
$db->setTabela("usuarios");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $where = "idusuarios = $id";
    $db->excluir($where);

    echo "<h2>Usuário excluído com sucesso!</h2>";
    echo "<br><a href='listaUsers.php'>Voltar</a>";
} else {
    echo "Erro: ID inválido.";
}
?>
