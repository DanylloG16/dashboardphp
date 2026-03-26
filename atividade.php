<?php

function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}
function analisarDesempenho($vendaItem, $faturamentoTotal) {
    
    if ($faturamentoTotal <= 0) {
        return "ALERTA: Faturamento inválido";
    }

    
    $porcentagem = ($vendaItem / $faturamentoTotal) * 100;

    
    if ($porcentagem < 10) {
        return "ALERTA: Baixa Conversão";
    } else {
        return "Produto Estrela";
    }
}

function gerarCardHTML($nome, $precoFormatado, $mensagemBI) {
    
    $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');

    
    $corDestaque = ($mensagemBI === "ALERTA: Baixa Conversão") ? "#d9534f" : "#5cb85c";

    
    $html = "<div style='border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 16px; font-family: Arial, sans-serif; max-width: 300px; box-shadow: 2px 2px 8px rgba(0,0,0,0.1);'>";
    $html .= "  <h3 style='margin-top: 0; color: #333;'>{$nomeSeguro}</h3>";
    $html .= "  <p style='font-size: 1.1em; color: #555;'><strong>Preço:</strong> {$precoFormatado}</p>";
    $html .= "  <p style='background-color: {$corDestaque}; color: white; padding: 8px; border-radius: 4px; text-align: center; font-weight: bold; margin-bottom: 0;'>";
    $html .= "      {$mensagemBI}";
    $html .= "  </p>";
    $html .= "</div>";

    return $html;
}

$faturamentoDoMes = 50000.00;

$nomeProduto1 = "Água Mineral com Gás <script>alert('teste')</script>"; 
$precoProduto1 = 5.50;
$totalVendasProduto1 = 2000.00; 

$nomeProduto2 = "Hambúrguer Artesanal da Casa";
$precoProduto2 = 45.00;
$totalVendasProduto2 = 15000.00; 

$precoFormatado1 = formatarMoeda($precoProduto1);
$statusBI1 = analisarDesempenho($totalVendasProduto1, $faturamentoDoMes);
echo gerarCardHTML($nomeProduto1, $precoFormatado1, $statusBI1);

$precoFormatado2 = formatarMoeda($precoProduto2);
$statusBI2 = analisarDesempenho($totalVendasProduto2, $faturamentoDoMes);
echo gerarCardHTML($nomeProduto2, $precoFormatado2, $statusBI2);

?>