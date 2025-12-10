<?php
// Arquivo: BackendAdmin/admin_auth.php

// Cabeçalhos para evitar erros de CORS e permitir JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Configuração do Banco de Dados
$host = 'localhost';
$db_name = 'api_medicines'; // Conforme sua imagem
$username = 'root';         // Padrão do XAMPP
$password = '';             // Padrão do XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    echo json_encode(["status" => false, "mensagem" => "Erro de conexão com o banco: " . $exception->getMessage()]);
    exit;
}

// Receber dados JSON enviados pelo HTML
$data = json_decode(file_get_contents("php://input"));

// Verificar se existe uma ação definida
if (!isset($data->acao)) {
    echo json_encode(["status" => false, "mensagem" => "Nenhuma ação especificada."]);
    exit;
}

// --- ROTA DE LOGIN ---
if ($data->acao === 'login') {
    $email = $data->email ?? '';
    $senha = $data->senha ?? '';

    if(!empty($email) && !empty($senha)) {
        // Busca o usuário pelo email
        $query = "SELECT id, nome, email, senha FROM admins WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Verifica se a senha bate com o hash no banco
            if(password_verify($senha, $row['senha'])) {
                // Sucesso! Removemos a senha antes de enviar de volta pro front
                unset($row['senha']); 
                echo json_encode([
                    "status" => true,
                    "mensagem" => "Login realizado com sucesso!",
                    "dados" => $row
                ]);
            } else {
                echo json_encode(["status" => false, "mensagem" => "Senha incorreta."]);
            }
        } else {
            echo json_encode(["status" => false, "mensagem" => "E-mail não encontrado."]);
        }
    } else {
        echo json_encode(["status" => false, "mensagem" => "Preencha todos os campos."]);
    }
}

// --- ROTA DE CADASTRO ---
elseif ($data->acao === 'register') {
    $nome = $data->nome ?? '';
    $email = $data->email ?? '';
    $senha = $data->senha ?? '';

    if(!empty($nome) && !empty($email) && !empty($senha)) {
        // Verifica se o email já existe
        $checkQuery = "SELECT id FROM admins WHERE email = :email";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();

        if($checkStmt->rowCount() > 0){
            echo json_encode(["status" => false, "mensagem" => "Este e-mail já está cadastrado."]);
        } else {
            // Cria o Hash da senha para segurança
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $query = "INSERT INTO admins (nome, email, senha) VALUES (:nome, :email, :senha)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senhaHash);

            if($stmt->execute()) {
                echo json_encode(["status" => true, "mensagem" => "Administrador cadastrado com sucesso!"]);
            } else {
                echo json_encode(["status" => false, "mensagem" => "Erro ao salvar no banco."]);
            }
        }
    } else {
        echo json_encode(["status" => false, "mensagem" => "Dados incompletos."]);
    }
}
?>