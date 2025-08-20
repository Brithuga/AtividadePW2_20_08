<?php
$server = "localhost";
$user = "root";
$password = "root";
$database = "db_escola";

$conecta = new mysqli($server, $user, $password, $database);

if($conecta == true){
    echo "conexão realizada com sucesso!";

}
    
    $acao = $_POST['acao'];

    

    if ($acao == "criar"){
    $sql = "CREATE TABLE tb_escola (
        id_aluno int auto_increment primary key,
        nm_aluno varchar(45),
        idade int
        )";
    
    
    $conecta->query($sql);
    $insert = "INSERT INTO tb_escola VALUE (NULL, 'Lorenzo Britto', 17)";
    $conecta->query($insert);
}
    
if ($acao == "buscar") {
$sql = "SELECT * FROM tb_escola";
$conecta->query($sql);

}
if ($acao == "atualizar") {
    $atualizar = "UPDATE FROM tb_escola SET nm_aluno = 'Mariana' WHERE ID_'1'";
    $conecta->query($atualizar);
}

if ($acao == "deletar"){
    $deletar = "DELETE FROM tbm_escola WHERE id=1";
}   $conecta->query($deletar);
    ?>