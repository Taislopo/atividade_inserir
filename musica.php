<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Album</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Musicas</h1>
        <form action="upload_music.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="album_musica">Nome do album:</label>
                <input type="text" id="album_musica" name="album_musica" required>
                <label for="nome_musica">Nome da musica:</label>
                <input type="text" id="nome_musica" name="nome_musica" required>
            </div>
            <div class="form-group">
                <label for="audio_musica">Selecione uma musica:</label>
             
                <input type="file" id="audio_musica" name="audio_musica" accept="audio/mp3" required>
                                       <!-- audio/*
                                            audio/mp3
                                            video/mp4
                                            .doc, .xls, .xlsx 
                                       -->
            </div>
            <button type="submit">Cadastrar musica</button>
        </form>
    </div>
</body>
</html>