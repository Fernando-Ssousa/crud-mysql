<?php
include "../classes/Db.class.php";
echo "<link rel='stylesheet' href='../css/buscaUser.css'>";

$db = new Db();
$db->conectar();
$db->setTabela("usuarios");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $campoBusca = $_POST['campoBusca'];
    $valorBusca = $_POST['valorBusca'];
    
    $where = "$campoBusca LIKE '%$valorBusca%'";
    $usuarios = $db->consultar("*", $where);
    
    if (count($usuarios) > 0) {
        echo "<h2>Resultados da Busca</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>CPF</th><th>Nome</th><th>Celular</th><th>Email</th><th>Login</th></tr>";
        
        foreach ($usuarios as $usuario) {
            echo "<tr>";
            echo "<td>{$usuario['idusuarios']}</td>";
            echo "<td>{$usuario['cpf']}</td>";
            echo "<td>{$usuario['nome']}</td>";
            echo "<td>{$usuario['celular']}</td>";
            echo "<td>{$usuario['email']}</td>";
            echo "<td>{$usuario['login']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<br><a href='buscaUser.php'>Voltar</a>";
    } else {
        echo "<h2>Nenhum usuário encontrado.</h2>";
        echo "<br><a href='buscaUser.php'>Voltar</a>";
    }
} else {
    include "../html/buscarUsuario.html";
    echo "<br><a href='../'>Voltar</a>";
}
?>
