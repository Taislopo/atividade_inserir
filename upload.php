<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "db_animais";


$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// testar conexao do banco
if ($conexao->connect_error){
    die("Falha na conexão do banco" . $conexao->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // verifica se uma variavel existe na estrutura 
    if(isset($_FILES["foto_animal"]) && $_FILES["foto_animal"] ["error"]  == 0){
        $nome_animal = $conexao->real_escape_string($_POST['nome_animal']);
        $arquivo_tmp = $_FILES['foto_animal'] ['tmp_name'];
        $nome_original = $_FILES['foto_animal']['name'];

        // captura qual extensao está usando
        $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);

        $novo_nome = uniqid() . "." . $extensao;
        //  $novo_nome = $nome_original;

        $caminho_upload = "./uploads/" .$novo_nome;

        if(move_uploaded_file($arquivo_tmp, $caminho_upload)){

            $sql = "INSERT INTO fotos (nome, nome_arquivo, localizacao,foto) VALUES ('$nome_animal','$novo_nome', '$caminho_upload',' $arquivo_tmp ')";
        }
            if($conexao->query($sql) == TRUE) {
                echo "<h1> Foto cadastrada com sucesso</h1>";
                echo "<p> Nome do Animal: {$nome_animal}</p>";
                echo "<p> Nome do arquivo: {$novo_nome}</p>";
                echo "<a href='./index.php'>Cadastrar outra foto</a>";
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

