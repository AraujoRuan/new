<!DOCTYPE html>
<html>
<head>
    <title>Novo Resgate de Prêmio</title>
</head>
<body>
    <h2>Novo Resgate de Prêmio</h2>
    
    <p><strong>Parceiro:</strong> {{ $parceiro->nome }}</p>
    <p><strong>Documento:</strong> {{ $parceiro->documento }}</p>
    <p><strong>Prêmio:</strong> {{ $premio->nome }}</p>
    <p><strong>Pontos Gastos:</strong> {{ $resgate->pontos_gastos }}</p>
    <p><strong>Data do Resgate:</strong> {{ $resgate->created_at->format('d/m/Y H:i') }}</p>
    
    <p>Entre em contato com o parceiro para combinar a entrega do prêmio.</p>
</body>
</html>