<?php
    namespace Projeto\DAO;
    require_once ('conexao.php');
    use Projeto\DAO\Conexao;

    class Inserir{
        public function cadastrarCliente(conexao $conexao, string $nome, string $telefone, string $dtNascimento, string $endereco){
            try{
                $conn = $conexao->conectar();//Abrir o acesso ao BD
                $sql = "insert into cliente(cod, nome, telefone, dtNascimento, endereco) values('', '$nome','$telefone','$dtNascimento','$endereco')";
                $result = mysqli_query($conn, $sql);//Executando o comando
                //Fechar a conexao com o banco
                mysqli_close($conn);
                //Aviso para o usuário se o dado foi colocado na tabela
                if($conn){
                    return "<br><br>Inserido com sucesso!";
                }
                return "<br><br>Não inserido!";
            }
            catch(Exception $erro){
                return "<br><br>Algo deu errado!!!<br><br> $erro";
            }
        }
    }


?>