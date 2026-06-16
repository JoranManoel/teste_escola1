<?php 

// IMPLEMENTAR O CÓDIGO AQUI

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <div class="menu">
        <a href="index.php">Início</a>
        <a href="listar.php">Listar</a>
    </div>
    <h2>Cadastro de Computador</h2>
    <form action="atualizar.php" method="post">
        <label>Patrimônio:</label><input type="text" name="patrimonio" value="<?php echo $computador['patrimonio']; ?>"><br>
        <label>Nome:</label><input type="text" name="nome" value="<?php echo $computador['nome']; ?>"><br>
        <label>Laboratório:</label><input type="text" name="laboratorio" value="<?php echo $computador['laboratorio']; ?>"><br>
        <label>Sistema Operacional:</label><input type="text" name="sistema_operacional" value="<?php echo $computador['sistema_operacional']; ?>"><br>
        <label>Status:</label>
        <select name="status">
            <option value="Ativo" <?php echo ($computador['status'] === 'Ativo') ? 'selected' : ''; ?>>Ativo</option>
            <option value="Manutenção" <?php echo ($computador['status'] === 'Manutenção') ? 'selected' : ''; ?>>Manutenção</option>
        </select><br><br>
        <button type="submit">Salvar</button>
    </form>
</body>

</html>