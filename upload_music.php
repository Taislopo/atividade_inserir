<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "db_album";


$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error){
    die("Falha na conexão do banco" . $conexao->connect_error);
}

if(isset($_FILES["audio_musica"]) && $_FILES["audio_musica"] ["error"]  == 0){
    $nome_album = $conexao->real_escape_string($_POST['album_musica']);
    $nome_musica = $conexao->real_escape_string($_POST['nome_musica']);
    $arquivo_tmp = $_FILES['audio_musica'] ['tmp_name'];
    $nome_original = $_FILES['audio_musica']['name'];

    $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_upload = "./uploads/" .$novo_nome;

    if (move_uploaded_file($arquivo_tmp, $caminho_upload)){
         $sql = "INSERT INTO fotos (nome_album,nome_musica,nome_arquivo,localizacao) VALUES ('$nome_album','$nome_musica','$novo_nome','$caminho_upload')";

         if($conexao->query($sql) == TRUE) {
            echo "<h1> Musica cadastrada com sucesso</h1>";
            echo "<p> Nome do Album: {$nome_album}</p>";
            echo "<p> Nome da Musica: {$nome_musica}</p>";
            echo "<p> Nome do arquivo: {$novo_nome}</p>";
            echo "<a href='./musica.php'>Cadastrar outra musica</a>";
        }
        else
        {
            echo"Erro ao salvar a foto";
        }
    }
    else
        {
            echo"Nenhum arquivo enviado";
        }
    
}

$conexao->close();


?>