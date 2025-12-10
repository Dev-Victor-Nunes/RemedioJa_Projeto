<?php

    include_once 'medService.php';
    include_once 'util.php';


    header("Access-Control-Allow-Origin: *");

    // Permite os métodos (GET, POST, etc.) que sua API usará.
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

    // Permite cabeçalhos comuns.
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
        if (@$_REQUEST['url']) {
        $url = explode('/', $_REQUEST['url']);

        if ($url[0] === 'apiMed') {
            array_shift($url); // remove 'apiMed'
            $service = ucfirst($url[0]) . "Service"; // ex: 'MedicamentosService'
            $method = $_SERVER["REQUEST_METHOD"];

            echo "Método: $method";

            try {
                // pegar ID se houver
                $id = isset($url[1]) ? $url[1] : null;
                $response = call_user_func_array(array(new $service, $method), [$id]);

                http_response_code(200);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($response);
            } catch (Exception $erro) {
                http_response_code(500);
                echo "<br>ERRO NA API - " . $erro->getMessage();
            }
        } else {
            echo "Endpoint incorreto";
        }
    } else {
        echo "Endpoint incorreto";
    }


?>