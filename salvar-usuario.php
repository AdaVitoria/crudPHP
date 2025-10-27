<?php 
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $senha = md5($_POST["senha"]);
            $data_nasc = $_POST["data_nasc"];

            $sql = "INSERT INTO usuarios (nome, email, senha, data_nasc) VALUES ('{$nome}', '{$email}', '{$senha}', '{$data_nasc}')";
            $res= $conn->query($sql);

            if($res==true){
                print "<script>alert('Cadastro realizado com sucesso!');</script>";
                print "<script>location.href='?page=listar';</script>";
            }
            else{
                print "<script>alert('Não foi possível realizar o cadastro');</script>";
                print "<script>location.href='?page=novo';</script>";
            }
            break;
        case 'editar':
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $data_nasc = $_POST["data_nasc"];
            $senha = md5($_POST["senha"]);
        
            $sql = "UPDATE usuarios SET 
                        nome='{$nome}', 
                        email='{$email}', 
                        data_nasc='{$data_nasc}',
                        senha='{$senha}'
                    WHERE 
                        id=".$_REQUEST["id"];
            
            $res = $conn->query($sql);

            if($res==true){
                print "<script>alert('Editado com sucesso!');</script>";
                print "<script>location.href='?page=listar';</script>";
            } else {
                print "<script>alert('Não foi possível editar');</script>";
                print "<script>location.href='?page=listar';</script>";
            }
            break;
        case 'deletar':
            $sql = "DELETE FROM usuarios WHERE id=".$_REQUEST["id"]; 
            $res = $conn->query($sql);

            if($res==true){
                print "<script>alert('Usuário deletado!');</script>";
                print "<script>location.href='?page=listar';</script>";
            } else {
                print "<script>alert('Não foi possível excluir o usuário');</script>";
                print "<script>location.href='?page=listar';</script>";
            }
            break;
    }
?>