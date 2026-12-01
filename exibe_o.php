<?php

function tabela(){

    include("conecta.php");

    $sql = "SELECT * FROM login";
    $resultado = $conn->query($sql);

    while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {

        echo '
        <section class="card-usuario">

            <div class="card-header">
                <div class="avatar">
                    ' . strtoupper(substr($linha['nm_nome'], 0, 1)) . '
                </div>

                <div class="usuario-info">
                    <h3>' . htmlspecialchars($linha['nm_nome']) . '</h3>
                    <span>Usuário cadastrado</span>
                </div>
            </div>

            <div class="card-body">
                <p class="email">
                    <strong>E-mail:</strong><br>
                    ' . htmlspecialchars($linha['ds_email']) . '
                </p>

                <div class="card-actions">
                    <a href="#" class="btn-editar">Editar</a>
                    <a href="#" class="btn-excluir">Excluir</a>
                </div>
            </div>

        </section>
        ';
    }
}
?>