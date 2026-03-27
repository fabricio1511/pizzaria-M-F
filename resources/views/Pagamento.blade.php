<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pagamento</title>

<style>
body { background:#1a1a1a; color:#fff; font-family:Arial; }
.container {
    max-width:400px; margin:40px auto;
    background:#2d2d2d; padding:20px; border-radius:15px;
}
.btn {
    display:block; width:100%; padding:12px;
    border-radius:25px; background:#ff6b6b;
    color:#fff; text-align:center; text-decoration:none;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="container">
<h2>💳 Pagamento</h2>

@if(isset($dados))
    <p><strong>Nome:</strong> {{ $dados['nome'] }}</p>
    <p><strong>Pizza:</strong> {{ $dados['pizza'] }}</p>
    <p><strong>Tamanho:</strong> {{ $dados['tamanho'] }}</p>
    <p><strong>Endereço:</strong> {{ $dados['endereco'] }}</p>
@else
    <p>Nenhum pedido recebido.</p>
@endif

<a href="{{ route('pedido.finalizado') }}" class="btn">Finalizar Pedido</a>
<a href="{{ route('pedido') }}" class="btn">Voltar</a>

</div>

</body>
</html>