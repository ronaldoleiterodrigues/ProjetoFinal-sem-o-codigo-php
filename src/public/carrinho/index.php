<?php require_once 'public/Shared/header.php'; ?>

<section class="carrinho">
    <div class="container">
        <div class="box-6">
            <form action="index.php?arquivo=Controlador&metodo=finalizarCarrinho" method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Produto</th>
                            <th>Qtde</th>
                            <th>Preço</th>
                            <th>Imagem</th>
                            <th>Subtotal</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                                <tr>
                                    <td></td>
                                    <td></td>

                                    <td>
                                        <input class='qtde' rel='' type='text' name='qtde' size='2' value='' />
                                    </td>

                                    <td></td>

                                    <td><img class="logo-60" src="lib/img/" alt=""></td>

                                    <td> </td>
                                    <td>
                                        <a href="index.php?arquivo=Controlador&metodo=atualizarCarrinho&linha=" class="btn-action">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <tr>
                                <td colspan="4" class="total-label">Total:</td>
                                <td class="total-value">R$ </td>
                                <td></td>
                            </tr>

                            <!-- Adicionando formulário para selecionar cliente e pagamento -->
                            <tr>
                                <td colspan="6">
                                    <label for="cliente">Selecione o Cliente:</label>
                                    <select name="cliente" id="cliente">
                                       
                                    </select>

                                    <label for="pagamento">Forma de Pagamento:</label>
                                    <select name="pagamento" id="pagamento">
                                        <option value="CartaoCredito">Cartão de Crédito</option>
                                        <option value="PayPal">PayPal</option>
                                        <option value="Boleto">Boleto</option>
                                    </select>
                                </td>
                            </tr>
                       
                        <tr>
                            <td colspan="6">
                                <a href="index.php?arquivo=Controlador&metodo=listarProdutos" class="btn bg-p1-amarelo">Comprar Mais</a>
                                <input type="submit" value="Finalizar" class="btn bg-p1-amarelo"/>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
    <div class="limpar"></div>
</section>
<script type="text/javascript" src="lib/js/jquery-3.6.4.min.js"></script>
<!-- <script type="text/javascript" src="lib/js/ajax.js" ></script> -->
<script>
    $(function() {
        $('.qtde').change(function() {
            //Pega a linha da sessão
            var linha = $(this).attr('rel');
            //Pegar a quantidade digitada no input
            var quantidade = $(this).val();
            //Função ajax        
            $.ajax({
                //Tipo do envio POST ou GET
                type: "POST",
                //camiho para a mudança
                url: "index.php?arquivo=Controlador&metodo=atualizarCarrinho",

                //dados passados via POST
                data: "quantidade=" + quantidade + "&linha=" + linha,
                //se tiver tudo OK carrega a mesma página
                success: function() {
                    location.reload();
                }

            });
        });
    });
</script>
<?php require_once "public/Shared/footer.php"; ?>