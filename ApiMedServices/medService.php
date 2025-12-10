<?php
include_once 'medicamento.php';

class MedicamentosService {

    // Execução dos métodos GET
    public function get($id = null) {
        if ($id) {
            return medicamento::buscaById($id);
        } else {
            return medicamento::buscarTodos();
        }
    }

    // Execução do método POST
    public function post() {
        $dados = json_decode(file_get_contents('php://input'), true, 512);
        if ($dados == null) {
            return [
                'status' => false,
                'mensagem' => 'Por favor, insira os dados do medicamento.'
            ];
        } else {
            return medicamento::incluir($dados);
        }
    }

    //Execução do método PUT
    public function put( $id = null ) {
        if ( $id == null ) {
            throw new Exception("Falta o código.") ;
        }
        // Pega os dados em formato JSON para incluir no Banco
        $dados =  json_decode( file_get_contents('php://input'), true , 512 );
        if ( $dados == null ) {
            throw new Exception("Falta informações.") ;
        }
        return medicamento::alterar( $id , $dados );
    }

    //Execução do método DELETE
     public function delete( $id = null ) {
        if ( $id == null ) {
            throw new Exception("Falta o código.") ;
        }

        return medicamento::deletar( $id );
    }

}
    
?>
