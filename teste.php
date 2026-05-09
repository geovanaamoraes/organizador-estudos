<?php
// Simples teste de integração
function testarConexaoViaCep() {
    $url = "https://viacep.com.br/ws/01001000/json/";
    $resposta = file_get_contents($url);
    $dados = json_decode($resposta, true);

    // Se o logradouro for 'Praça da Sé', a integração está funcionando!
    if (isset($dados['logradouro']) && $dados['logradouro'] === 'Praça da Sé') {
        echo "✅ TESTE DE INTEGRAÇÃO PASSOU: Conexão com ViaCEP funcionando!";
        exit(0); // Sucesso
    } else {
        echo "❌ TESTE DE INTEGRAÇÃO FALHOU: Dados não conferem.";
        exit(1); // Erro
    }
}

testarConexaoViaCep();
?>