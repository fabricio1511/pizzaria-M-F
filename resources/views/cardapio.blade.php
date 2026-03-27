<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cardápio</title>

<style>
body {
    background: #1a1a1a;
    color: #fff;
    font-family: Arial;
}

h1 {
    text-align: center;
    margin-top: 30px;
}

.menu {
    max-width: 600px;
    margin: 40px auto;
}

.item {
    background: #2d2d2d;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
}

.btn {
    display: block;
    text-align: center;
    margin: 20px auto;
    width: 200px;
    padding: 10px;
    background: #ff6b6b;
    border-radius: 25px;
    text-decoration: none;
    color: #fff;
}
</style>
</head>

<body>

<h1>🍕 Cardápio</h1>

<div class="menu">
    <div class="item"><span>Calabresa</span><span>R$ 35</span></div>
    <div class="item"><span>Mussarela</span><span>R$ 32</span></div>
    <div class="item"><span>Frango c/ Catupiry</span><span>R$ 42</span></div>
</div>

<a href="{{ route('pedido') }}" class="btn">Fazer Pedido</a>
<a href="{{ route('home') }}" class="btn">Voltar</a>

</body>
</html>