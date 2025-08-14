$(function () {
    $('.qtde').change(function () {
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
            success: function () {
                location.reload();
            }
        });
    });
});