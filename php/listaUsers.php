<?php
include "../classes/Db.class.php";
echo "<link rel='stylesheet' href='../css/lista.css'>";

$db = new Db();
$db->conectar();
$db->setTabela("usuarios");

$usuarios = $db->consultar("*");

if (empty($usuarios)) {
    echo "<p>Nenhum usuário encontrado.</p>";
} else {
    echo "<h2>Lista de Usuários</h2>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>";

    foreach ($usuarios as $usuario) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($usuario['idusuarios']) . "</td>";
        echo "<td>" . htmlspecialchars($usuario['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($usuario['email']) . "</td>";
        echo "<td>
                <a href='atualizaUser.php?id=" . $usuario['idusuarios'] . "'>✏️ Editar</a> | 
                <a href='excluirUser.php?id=" . $usuario['idusuarios'] . "' onclick='return confirm(\"Tem certeza que deseja excluir este usuário?\");'>❌ Excluir</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<br><a href='../'>Voltar</a>";
?>
