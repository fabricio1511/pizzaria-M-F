<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pizzaria Sabor & Fogo</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #1a1a1a;
    color: #fff;
}

header {
    background: linear-gradient(135deg, #d32f2f, #b71c1c);
    padding: 30px;
    text-align: center;
}

nav {
    background: #2d2d2d;
    text-align: center;
    padding: 10px;
}

nav a {
    color: #fff;
    margin: 0 15px;
    text-decoration: none;
    font-weight: 500;
}

nav a:hover {
    color: #ff6b6b;
}

.container {
    text-align: center;
    padding: 60px 20px;
}

h2 {
    font-size: 2.2rem;
    margin-bottom: 10px;
}

p {
    opacity: 0.8;
    margin-bottom: 30px;
}

.btn {
    background: #ff6b6b;
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    color: #fff;
    font-weight: bold;
}

.btn:hover {
    background: #ff4b4b;
}
</style>
</head>

<body>

<header>
    <h1><i class="fas fa-fire"></i> Pizzaria M&F</h1>
</header>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('cardapio') }}">Cardápio</a>
    <a href="{{ route('pedido') }}">Pedido</a>
    <a href="{{ route('pagamento') }}">Pagamento</a>
</nav>

<div class="container">
    <h2>🍕 Sabor que conquista</h2>
    <p>Forno a lenha, ingredientes frescos e entrega rápida.</p>

    <a href="{{ route('cardapio') }}" class="btn">Ver Cardápio</a>
</div>

</body>
</html>