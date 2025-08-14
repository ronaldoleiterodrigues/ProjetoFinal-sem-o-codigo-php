<?php require_once 'public/Shared/header.php'; ?>
<div class="banner">
    <div class="box-8 flex justify-center item-centro">
        <div class="box-6 mg-t-10">
            <span class=" pd-l-1 block bg-p1-laranja wd-50 fonte16">Grandes Promoções</span>
            <h2 class="fonte50 fnc-preto-1">
                Venha conferir!<br>
                Nosso preços estão incriveis</h2>
        </div>

    </div>
    <div class="limpar"></div>
</div>
<!-- SESSÃO DE PRODUTOS -->
<section class="prod mg-t-8 pd-b-8">
    <div class="container  bg-branco radius">
        <div class="box-12 pd-t-2">
            <h3 class=" poppins-black espaco-letra fnc-preto-1"> Produtos em destaque</h3>
        </div>
        <!-- LISTANDO TODOS OS PRODUTOS EXISTENTES -->
        


                <div class="box-2 borda-1 mg-t-4 pd-10 mg-b-4 radius shadow-down flex justify-center flex-colum">

                    <div class="box-12">
                        <h4 class="fonte16 espaco-letra  fnc-preto-1 fw-600 pd-l-1 radius">
                            Promoção
                        </h4>
                    </div>

                    <div class="box-8 mg-t-3 txt-c">
                        <img class="img-produto" src="lib/img/" alt=""/>
                    </div>

                    <div class="box-12 mg-t-2">
                        <p class="fonte14 espaco-letra "></p>
                        <div class="divider mg-t-1"> </div>
                    </div>

                    <div class="box-12 mg-t-2">
                        <p class="fonte18 espaco-letra fnc-preto-1 poppins-black txt-c">R$ </p>
                    </div>

                    <div class="box-12 mg-t-2">
                        <a href="index.php?arquivo=Controlador&metodo=inserirCarrinho&id=" class=" btn-100 bg-p7-electric fnc-branco poppins-black fonte12 bg-p1-verde-hover">Inserir no Carrinho</a>
                    </div>

                </div>

        <!-- FIM DA LISTAGEM DOS PRODUTOS EXISTENTES -->
    </div>
  <div class="limpar"></div>
</section>

<?php require_once "public/Shared/footer.php"; ?>