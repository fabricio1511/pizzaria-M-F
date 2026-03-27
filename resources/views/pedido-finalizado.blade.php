<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pedido Finalizado</title>

<style>
body {
    background:#1a1a1a;
    color:#fff;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container {
    background:#2d2d2d;
    padding:40px;
    border-radius:15px;
    text-align:center;
}

.btn {
    display:inline-block;
    background:#ff6b6b;
    padding:12px 25px;
    border-radius:30px;
    color:#fff;
    text-decoration:none;
    margin-top:20px;
}
</style>
</head>

<body> 

<div class="container">
<h1>✅ Pedido Finalizado!</h1>
<p>Seu pedido foi enviado com sucesso 🚀</p>

<a href="{{ route('home') }}" class="btn">Voltar ao Início</a>
</div>

</body>
</html>