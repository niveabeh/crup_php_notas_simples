<?php 

define('HOST', 'localhost');
define('DBNAME', 'crud'); 
define('USER', 'root');
define('PASSWORD', '');

class Conexao {

    protected $conexao;

    public function __construct() {
        $this->conexaoBancoDados();
    }

    private function conexaoBancoDados() {
        try {
            $this->conexao = new PDO(
                'mysql:host=' . HOST . ';dbname=' . DBNAME . ';charset=utf8mb4',
                USER,
                PASSWORD
            );

            // Ativar erros do PDO
            $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            echo "Erro na conexão: " . $e->getMessage();
            die();
        }
    }

    public function getConexao() {
        return $this->conexao;
    }
}

?>