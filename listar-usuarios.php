<h1>Listar Usuários</h1>
<?php 
    $sql = "SELECT * FROM usuarios;";

    $res = $conn->query($sql);

    $qtd = $res->num_rows;

    if ($qtd > 0) {
        // A MUDANÇA É SÓ AQUI:
        print "<table class='table table-striped table-hover'>"; 
            
            // Para o cabeçalho ficar escuro (opcional, mas bonito):
            print "<thead class='thead-dark'>"; // Ou 'thead-light'
                print "<tr>";
                print "<th>#ID</th>";
                print "<th>Nome</th>";
                print "<th>E-mail</th>";
                print "<th>Ações</th>"; 
                print "</tr>";
            print "</thead>";
            
            print "<tbody>";
        
        while ($row = $res->fetch_object()) {
            print "<tr>";
            print "<td>" . $row->id . "</td>";
            print "<td>" . $row->nome . "</td>";
            print "<td>" . $row->email . "</td>";
            print "<td>
                     <button 
                        onclick=\"location.href='?page=editar&id=" .$row->id. "';\" 
                        class='btn btn-warning btn-sm'>
                        Editar
                    </button>
                     <button 
                        onclick=\"if(confirm('Tem certeza que deseja excluir?')) location.href='?page=salvar&acao=deletar&id=" .$row->id. "';\" 
                        class='btn btn-danger btn-sm'>
                        Excluir
                    </button>
                   </td>";
            print "</tr>";
        }
        
            print "</tbody>";
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou nenhum usuário.</p>";
    }
?>