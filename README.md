# promoção madeira e cia

esse projeto foi feito em php para calcular o desconto de uma compra de acordo com a forma de pagamento escolhida.

os descontos são:

* depósito: 10%
* boleto: 8%
* cartão de crédito: sem desconto

o formulário pede o nome do cliente, o valor da compra e a forma de pagamento. depois disso, o sistema mostra o desconto recebido e o valor final da compra.

## como abrir

coloque a pasta do projeto dentro da pasta `htdocs` do xampp, inicie o apache e acesse:

`http://localhost/madeira-cia-promocao/`

## testes

usei uma compra de r$ 1.000,00 nos três testes:

* depósito: desconto de r$ 100,00 e valor final de r$ 900,00
* boleto: desconto de r$ 80,00 e valor final de r$ 920,00
* cartão de crédito: sem desconto e valor final de r$ 1.000,00
