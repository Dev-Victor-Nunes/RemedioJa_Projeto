<?php

require_once 'database.php';

class medicamento {

    // Buscar medicamento por ID
    public static function buscaById($id) {
        $tabela = 'medicamento';

        $conexao = new PDO(
            dbDrive . ':host=' . dbEndereco . ';dbname=' . dbNome,
            dbUsuario,
            dbSenha
        );

        $sql = "SELECT 
                    m.id AS medicamento_id,
                    m.nome AS medicamento_nome,
                    m.tarja,
                    e.quantidade,
                    CASE 
                        WHEN e.disponibilidade = 1 THEN 'Disponível'
                        ELSE 'Indisponível'
                    END AS disponibilidade,
                    c.id AS centro_id,
                    c.nome AS centro_nome,
                    c.endereco,
                    c.telefone,
                    ci.nome AS cidade_nome,
                    ci.uf
                FROM $tabela m
                INNER JOIN EstoqueMedicamento e ON e.medicamento_id = m.id
                INNER JOIN CentroMedico c ON e.centro_medico_id = c.id
                INNER JOIN Cidade ci ON c.cidade_id = ci.id
                WHERE m.id = :id";

        $stm = $conexao->prepare($sql);
        $stm->bindValue(':id', $id);
        $stm->execute();

        if ($stm->rowCount() > 0) {
            $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

            return [
                'status' => true,
                'mensagem' => 'Dados encontrados',
                'dados' => $dados
            ];
        } else {
            return [
                'status' => false,
                'mensagem' => 'Nenhum dado encontrado',
                'dados' => []
            ];
        }
    }

    // Buscar todos os medicamentos
    public static function buscarTodos() {
        $tabela = 'medicamento';

        $conexao = new PDO(
            dbDrive . ':host=' . dbEndereco . ';dbname=' . dbNome,
            dbUsuario,
            dbSenha
        );

        $sql = "SELECT 
                    m.id AS medicamento_id,
                    m.nome AS medicamento_nome,
                    m.tarja,
                    e.quantidade,
                    CASE 
                        WHEN e.disponibilidade = 1 THEN 'Disponível'
                        ELSE 'Indisponível'
                    END AS disponibilidade,
                    c.id AS centro_id,
                    c.nome AS centro_nome,
                    c.endereco,
                    c.telefone,
                    ci.nome AS cidade_nome,
                    ci.uf
                FROM $tabela m
                INNER JOIN EstoqueMedicamento e ON e.medicamento_id = m.id
                INNER JOIN CentroMedico c ON e.centro_medico_id = c.id
                INNER JOIN Cidade ci ON c.cidade_id = ci.id";

        $stm = $conexao->prepare($sql);
        $stm->execute();

        if ($stm->rowCount() > 0) {
            $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

            return [
                'status' => true,
                'mensagem' => 'Dados encontrados',
                'dados' => $dados
            ];
        } else {
            return [
                'status' => false,
                'mensagem' => 'Nenhum dado encontrado',
                'dados' => []
            ];
        }
    }

    // Incluir novo medicamento
    public static function incluir($dados) {
        $tabelas = ['medicamento', 'estoquemedicamento', 'cidade', 'centromedico'];

        $conexao = new PDO(
            dbDrive . ':host=' . dbEndereco . ';dbname=' . dbNome,
            dbUsuario,
            dbSenha
        );

        // 1 - Inserir cidade
        $sqlCidade = "INSERT INTO $tabelas[2] (nome, uf) VALUES (:nome, :uf)";

        $stm = $conexao->prepare($sqlCidade);
        $stm->bindValue(':nome', $dados['cidade_nome']);
        $stm->bindValue(':uf', $dados['uf']);
        $stm->execute();
        $cidadeId = $conexao->lastInsertId();

        // 2 - Inserir centro médico
        $sqlCentro = "INSERT INTO $tabelas[3] (nome, endereco, telefone, cidade_id) 
                    VALUES (:nome, :endereco, :telefone, :cidade_id)";

        $stm = $conexao->prepare($sqlCentro);
        $stm->bindValue(':nome', $dados['centro_nome']);
        $stm->bindValue(':endereco', $dados['endereco']);
        $stm->bindValue(':telefone', $dados['telefone']);
        $stm->bindValue(':cidade_id', $cidadeId);
        $stm->execute();
        $centroId = $conexao->lastInsertId();

        // 3 - Inserir medicamento
        $sqlMed = "INSERT INTO $tabelas[0] (nome, tarja) VALUES (:nome, :tarja)";

        $stm = $conexao->prepare($sqlMed);
        $stm->bindValue(':nome', $dados['medicamento_nome']);
        $stm->bindValue(':tarja', $dados['tarja']);
        $stm->execute();
        $medId = $conexao->lastInsertId();

        // 4 - Inserir estoque ( incluindo disponibilidade )
        $sqlEstoque = "INSERT INTO $tabelas[1] (centro_medico_id, medicamento_id, quantidade, disponibilidade) 
                    VALUES (:centro_id, :med_id, :quantidade, :disponibilidade)";

        $stm = $conexao->prepare($sqlEstoque);
        $stm->bindValue(':centro_id', $centroId);
        $stm->bindValue(':med_id', $medId);
        $stm->bindValue(':quantidade', $dados['quantidade']);
        $stm->bindValue(':disponibilidade', isset($dados['disponibilidade']) ? $dados['disponibilidade'] : 1);
        $stm->execute();

        return [
            'status' => true,
            'mensagem' => 'Dados inseridos com sucesso'
        ];
    }

    public static function alterar($id, $dados) {
    $tabelas = ['medicamento', 'estoquemedicamento', 'cidade', 'centromedico'];

    $conexao = new PDO(
        dbDrive . ':host=' . dbEndereco . ';dbname=' . dbNome,
        dbUsuario,
        dbSenha
    );

         //  1. Buscar IDs relacionados pelo medicamento_id
         $sqlBusca = "SELECT 
                    c.id AS centro_id, 
                    ci.id AS cidade_id, 
                    e.id AS estoque_id
                 FROM medicamento m
                 INNER JOIN estoquemedicamento e ON e.medicamento_id = m.id
                 INNER JOIN centromedico c ON e.centro_medico_id = c.id
                 INNER JOIN cidade ci ON c.cidade_id = ci.id
                 WHERE m.id = :id";

         $stm = $conexao->prepare($sqlBusca);
         $stm->bindValue(':id', $id);
         $stm->execute();
         $relacionamentos = $stm->fetch(PDO::FETCH_ASSOC);

        if (!$relacionamentos) {
            return [
            'status' => false,
            'mensagem' => 'Medicamento não encontrado'
         ];
        }

        $cidadeId = $relacionamentos['cidade_id'];
        $centroId = $relacionamentos['centro_id'];
        $estoqueId = $relacionamentos['estoque_id'];

         //  2. Atualizar cidade
        $sqlCidade = "UPDATE $tabelas[2] 
                  SET nome = :nome, uf = :uf 
                  WHERE id = :id";
        $stm = $conexao->prepare($sqlCidade);
        $stm->bindValue(':id', $cidadeId);
        $stm->bindValue(':nome', $dados['cidade_nome']);
        $stm->bindValue(':uf', $dados['cidade_uf']);
        $stm->execute();

        //  3. Atualizar centro médico
        $sqlCentro = "UPDATE $tabelas[3] 
                  SET nome = :nome, endereco = :endereco, telefone = :telefone, cidade_id = :cidade_id
                  WHERE id = :id";
         $stm = $conexao->prepare($sqlCentro);
         $stm->bindValue(':id', $centroId);
         $stm->bindValue(':nome', $dados['centro_nome']);
         $stm->bindValue(':endereco', $dados['centro_endereco']);
         $stm->bindValue(':telefone', $dados['centro_telefone']);
         $stm->bindValue(':cidade_id', $cidadeId);
         $stm->execute();

        //  4. Atualizar medicamento
        $sqlMed = "UPDATE $tabelas[0] 
                 SET nome = :nome, tarja = :tarja 
                 WHERE id = :id";
        $stm = $conexao->prepare($sqlMed);
        $stm->bindValue(':id', $id);
        $stm->bindValue(':nome', $dados['medicamento_nome']);
        $stm->bindValue(':tarja', $dados['tarja']);
        $stm->execute();

        //  5. Atualizar estoque
         $sqlEstoque = "UPDATE $tabelas[1] 
                     SET centro_medico_id = :centro_id, medicamento_id = :med_id, 
                        quantidade = :quantidade, disponibilidade = :disponibilidade
                    WHERE id = :id";
        $stm = $conexao->prepare($sqlEstoque);
        $stm->bindValue(':id', $estoqueId);
        $stm->bindValue(':centro_id', $centroId);
        $stm->bindValue(':med_id', $id);
        $stm->bindValue(':quantidade', $dados['quantidade']);
        $stm->bindValue(':disponibilidade', isset($dados['disponibilidade']) ? $dados['disponibilidade'] : 1);
        $stm->execute();

        return [
            'status' => true,
            'mensagem' => 'Dados alterados com sucesso'
        ];
    }

    public static function deletar($id) {
    $tabelas = ['medicamento', 'estoquemedicamento', 'cidade', 'centromedico'];

        $conexao = new PDO(
            dbDrive . ':host=' . dbEndereco . ';dbname=' . dbNome,
            dbUsuario,
            dbSenha
        );

        // 1. Buscar os relacionamentos
        $sqlBusca = "SELECT 
                        e.id AS estoque_id,
                        c.id AS centro_id,
                        ci.id AS cidade_id
                    FROM medicamento m
                    INNER JOIN estoquemedicamento e ON e.medicamento_id = m.id
                    INNER JOIN centromedico c ON e.centro_medico_id = c.id
                    INNER JOIN cidade ci ON c.cidade_id = ci.id
                    WHERE m.id = :id";

        $stm = $conexao->prepare($sqlBusca);
        $stm->bindValue(':id', $id);
        $stm->execute();
        $relacionamentos = $stm->fetch(PDO::FETCH_ASSOC);

        if (!$relacionamentos) {
            return [
                'status' => false,
                'mensagem' => 'Medicamento não encontrado'
            ];
        }

        $estoqueId = $relacionamentos['estoque_id'];
        $centroId  = $relacionamentos['centro_id'];
        $cidadeId  = $relacionamentos['cidade_id'];

        // 2. Excluir estoque
        $sqlEstoque = "DELETE FROM $tabelas[1] WHERE id = :id";
        $stm = $conexao->prepare($sqlEstoque);
        $stm->bindValue(':id', $estoqueId);
        $stm->execute();

        // 3. Excluir centro médico
        $sqlCentro = "DELETE FROM $tabelas[3] WHERE id = :id";
        $stm = $conexao->prepare($sqlCentro);
        $stm->bindValue(':id', $centroId);
        $stm->execute();

        // 4. Excluir cidade
        $sqlCidade = "DELETE FROM $tabelas[2] WHERE id = :id";
        $stm = $conexao->prepare($sqlCidade);
        $stm->bindValue(':id', $cidadeId);
        $stm->execute();

        //  5. Excluir medicamento
        $sqlMed = "DELETE FROM $tabelas[0] WHERE id = :id";
        $stm = $conexao->prepare($sqlMed);
        $stm->bindValue(':id', $id);
        $stm->execute();

        return [
            'status' => true,
            'mensagem' => 'Medicamento e registros relacionados excluídos com sucesso'
        ];
    }

}
?>
