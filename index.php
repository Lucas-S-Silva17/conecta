<?php
include("exibe_o.php");
?>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#botao').click(function() {

                var nome = $('#nome').val();
                var email = $('#email').val();
                var request = $.ajax({

                    url: "insere.php",
                    type: "POST",
                    data: {
                        nome: nome,
                        email: email
                    },
                    dataType: "html",
                    success: function(resposta) {
                        console.log(resposta);
                        tabela();
                    },
                    error: function(jqXHR, textStatus) {
                        console.log("Request failed: " + textStatus)
                    }
                });
            });
        });
    </script>
</head>
<style>
    body {
        background: #f5f5f5;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }
    .card-usuario {
    width: 320px;
    background: #ffffff;
    border-radius: 15px;
    padding: 20px;
    margin: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid #eeeeee;
    transition: 0.3s;
    font-family: Arial, sans-serif;
        width: 320px;
    margin: 0;
    flex-shrink: 0;
}
#tabela {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    align-items: flex-start;
    gap: 15px;
}
.card-usuario:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.13);
}

.card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #292e6e;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    font-weight: bold;
}

.usuario-info h3 {
    margin: 0;
    font-size: 17px;
    color: #292e6e;
}

.usuario-info span {
    font-size: 12px;
    color: #888888;
}

.card-body {
    border-top: 1px solid #eeeeee;
    padding-top: 15px;
}

.email {
    font-size: 14px;
    color: #555555;
    line-height: 1.6;
    margin-bottom: 20px;
    overflow-wrap: anywhere;
}

.card-actions {
    display: flex;
    gap: 10px;
}

.card-actions a {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: 0.2s;
}

.btn-editar {
    background: #eef0ff;
    color: #292e6e;
}

.btn-editar:hover {
    background: #292e6e;
    color: white;
}

.btn-excluir {
    background: #fff0f0;
    color: #dc3545;
}

.btn-excluir:hover {
    background: #dc3545;
    color: white;
}

.form-cadastro {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 320px;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    margin-top: 500px;
    margin-bottom: 50px;
    align-self: center;
    justify-self: center;
    color: #1d2255;

}

.form-cadastro input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fafafa;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
}

.form-cadastro input:focus {
    border-color: #292e6e;
    background: white;
    box-shadow: 0 0 0 3px rgba(41, 46, 110, 0.10);
}

.form-cadastro input::placeholder {
    color: #999;
}

.form-cadastro button {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #292e6e;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.form-cadastro button:hover {
    background: #1d2255;
    transform: translateY(-2px);
}
</style>
<body>

    <main class="layout">


    <div class="form-cadastro">

            <h2>Novo usuário</h2>
            <p>Preencha os dados para cadastrar um usuário.</p>

            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome"
                    placeholder="Digite seu nome">
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="text" name="email" id="email"
                    placeholder="Digite seu e-mail">
            </div>

            <button type="button" id="botao">Cadastrar usuário</button>

    
    </div>

        <div id="tabela">
            <?php tabela(); ?>
        </div>

    </main>

</body>

</html>