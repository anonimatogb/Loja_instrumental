te# TODO: Renomear Variáveis para Português

## Arquivos a Editar
- [x] config/db.php
- [ ] controller/AdminController.php
- [ ] controller/AuthController.php
- [ ] controller/CartController.php
- [ ] controller/OrderController.php
- [ ] controller/ProductController.php
- [x] model/Cart.php
- [x] model/Order.php
- [ ] model/Product.php
- [ ] model/User.php
- [ ] view/add_to_cart.php
- [ ] view/admin.php
- [ ] view/cadastro.php
- [ ] view/carrinho.php
- [ ] view/finalizacao.php
- [ ] view/inicio.php
- [ ] view/login.php
- [ ] view/update_cart.php
- [ ] setup.php
- [ ] test.php

## Mapeamento de Variáveis
- $pdo -> $conexao
- $stmt -> $declaracao
- $email -> $email (manter)
- $password -> $senha
- $user -> $usuario
- $product -> $produto
- $cart -> $carrinho
- $order -> $pedido
- $total -> $total (manter)
- $id -> $id (manter)
- $name -> $nome
- $description -> $descricao
- $price -> $preco
- $image -> $imagem
- $quantity -> $quantidade
- $action -> $acao
- $error -> $erro
- $item -> $item (manter)
- $current_quantity -> $quantidade_atual
- Outros conforme encontrados

## Testes Após Edições
- [ ] Executar setup.php
- [ ] Testar login
- [ ] Testar cadastro
- [ ] Testar carrinho (adicionar, atualizar, remover)
- [ ] Testar finalização de pedido
- [ ] Testar painel admin
