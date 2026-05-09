<?php
// O CEP que queremos pesquisar (podia vir de um formulário)
$cep = "01001000"; 
$url = "https://viacep.com.br/ws/{$cep}/json/";

// Fazendo a requisição para a API
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$resultado = curl_exec($ch);
curl_close($ch);

// Transformando o JSON em um Array do PHP
$dados = json_decode($resultado, true);

// Exibindo os dados na tela
echo "<h1>Consulta de Endereço</h1>";
if (isset($dados['logradouro'])) {
    echo "<p><b>Rua:</b> " . $dados['logradouro'] . "</p>";
    echo "<p><b>Bairro:</b> " . $dados['bairro'] . "</p>";
    echo "<p><b>Cidade:</b> " . $dados['localidade'] . " - " . $dados['uf'] . "</p>";
} else {
    echo "<p>CEP não encontrado ou erro na API.</p>";
}
?>