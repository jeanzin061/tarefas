<?php

$response = file_get_contents("https://viacep.com.br/ws/01001000/json/");
$data = json_decode($response, true);

if(isset($data["logradouro"])){
    echo "Teste OK - API funcionando";
} else {
    echo "Teste Falhou";
}
?>