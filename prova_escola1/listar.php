<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Computadores</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="container">

    <div class="menu">
        <a href="index.php">Início</a>
        <a href="cadastrar.html">Cadastrar</a>
    </div>

    <div class="card">

        <h2>Computadores Cadastrados</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Patrimônio</th>
                <th>Nome</th>
                <th>Laboratório</th>
                <th>Sistema Operacional</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>

            <?php
            // IMPLEMENTAR O SELECT AQUI

            
            foreach(... as $computador)
            {
                echo "
                <tr>
                    <td>{$computador['id_computador']}</td>
                    <td>{$computador['patrimonio']}</td>
                    <td>{$computador['nome']}</td>
                    <td>{$computador['laboratorio']}</td>
                    <td>{$computador['sistema_operacional']}</td>
                    <td>{$computador['status']}</td>
                    <td>
                        <a class='btn-editar'
                           href='editar.php?id={$computador['id_computador']}'>
                           Editar
                        </a>

                        <a class='btn-excluir'
                           href='excluir.php?id={$computador['id_computador']}'>
                           Excluir
                        </a>
                    </td>
                </tr>
                ";
            }

            ?>

        </table>

    </div>

</div>

</body>
</html>