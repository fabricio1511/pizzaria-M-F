<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pedido</title>

<style>
body { background:#1a1a1a; color:#fff; font-family:Arial; }
.container {
    max-width:400px; margin:40px auto;
    background:#2d2d2d; padding:20px; border-radius:15px;
}
input, select {
    width:100%; padding:10px; margin-bottom:15px;
    border-radius:8px; border:none; background:#404040; color:#fff;
}
.btn {
    width:100%; padding:12px; border-radius:25px;
    background:#ff6b6b; color:#fff; border:none; cursor:pointer;
    margin-top:10px;
}
a.btn { display:block; text-align:center; text-decoration:none; }
</style>
</head>

<body>

<div class="container">
<h2>🛒 Fazer Pedido</h2>

<form action="{{ route('pagamento') }}" method="POST">
    @csrf

    <input type="text" name="nome" placeholder="Nome" required>

    <select name="pizza" required>
        <option value="">Escolha a pizza</option>
        <option>Calabresa</option>
        <option>Mussarela</option>
        <option>Frango</option>
    </select>

    <select name="tamanho" required>
        <option value="">Tamanho</option>
        <option>Pequena</option>
        <option>Média</option>
        <option>Grande</option>
    </select>

    <input type="text" name="endereco" placeholder="Endereço" required>

    <button type="submit" class="btn">Ir para Pagamento</button>
</form>

<a href="{{ route('cardapio') }}" class="btn">Voltar</a>

</div>

</body>
</html>