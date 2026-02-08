# TODO: Reverter Variáveis para Inglês

## Arquivos a Editar
- [x] config/db.php
- [x] model/Cart.php
- [x] model/Order.php
- [x] model/User.php
- [x] model/Product.php
- [x] controller/AuthController.php
- [x] Verificar outros arquivos - Nenhum outro arquivo precisa de reversão

## Mapeamento de Reversão
- $conexao -> $pdo
- $declaracao -> $stmt
- $usuario -> $user
- $produto -> $product
- $carrinho -> $cart
- $pedido -> $order
- $nome -> $name
- $descricao -> $description
- $preco -> $price
- $imagem -> $image
- $quantidade -> $quantity
- $acao -> $action
- $erro -> $error
- $quantidade_atual -> $current_quantity
- Outros conforme encontrados

## Testes Após Edições
- [ ] Executar setup.php
- [ ] Testar login
- [ ] Testar cadastro
- [ ] Testar carrinho (adicionar, atualizar, remover)
- [ ] Testar finalização de pedido
- [ ] Testar painel admin
