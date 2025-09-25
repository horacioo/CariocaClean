<?php
while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $titulo = get_the_title();
    $resumo = get_the_excerpt();

    // Adicionar schema para Post (Article)
    $article_schema = 'itemscope itemtype="https://schema.org/Article"';

    if (is_single()) {
        $current_category = get_the_category($id);
        $idDaCategoria = $current_category[0]->term_id;
    }

    /**************************************************************/
    $image_id = get_post_thumbnail_id($id); // Obter ID do thumbnail
    $image_path = get_attached_file($image_id); // Caminho absoluto 
    /**************************************************************/
    $tamanhos = [
        ['largura' => 1100, 'altura' => 400, 'qualidade' => 50],
    ];
    $imagens = reduzirImagem($image_path, $tamanhos, "jpeg");
    /**************************************************************/

    $conteudo  = get_the_content();
    $categoria = get_the_category($id);
    $content = inserir_html_no_meio_do_conteudo($conteudo, $categoria);

    // Adicionar schema para Imagem (ImageObject)
    if (is_array($imagens)):

        echo '<img title=' . get_the_excerpt($id) . ' width="219" height="134" alt="corretora de seguros em santos ' . $image_id . ' " src="' . $imagens['urls']['1100x400'] . '" itemprop="url image" class="thumb">';
        echo '<meta itemprop="width" content="219">';
        echo '<meta itemprop="height" content="134">';
        echo '<meta itemprop="contentUrl" content="' . $imagens['urls']['1100x400'] . '">';
        echo '<meta itemprop="encodingFormat" content="image/jpeg">'; // ou outro formato, como 'image/png'

    endif;

    // Iniciar o conteúdo principal com schema Article

    echo "<main id='content' $article_schema>";
    echo '<h1 itemprop="headline">' . $titulo . '</h1>'; // Adicionar itemprop para título
    echo '<div itemprop="articleBody">' . $content . '</div>'; // Adicionar itemprop para conteúdo
    echo "</main>";


    /*************************************************************************************************/
    /*************************************************************************************************/
    $imagem1 = get_field('imagem1');
    $image_path1 = get_attached_file($imagem1); // Caminho absoluto 
    $tamanhos = [
        ['largura' => 1026, 'altura' => 1259, 'qualidade' => 90],
        ['largura' => 261, 'altura' => 320, 'qualidade' => 90],
    ];
    $imagens = reduzirImagem($image_path1, $tamanhos, "jpeg");
    echo "<div id='lateral1'>
    <picture ><img src=" . $imagens['urls']['1026x1259'] . "></picture></div>";
    /*************************************************************************************************/
    /*************************************************************************************************/




    /************************************************************/
    /************************************************************/
    /************************************************************/
    ob_start();
    get_template_part('partes/links/pedaco');
    $services = ob_get_clean();
    echo "<div id='servicos' class='LinksCq'> " . $services . " </div>";

    /************************************************************/
    /************************************************************/
    /************************************************************/





    /*************************************************************************************************/
    /*************************************************************************************************/
    $imagem2 = get_field('imagem2');
    $image_path2 = get_attached_file($imagem2);
    $tamanhos2 = [
        ['largura' => 1026, 'altura' => 1259, 'qualidade' => 90],
        ['largura' => 261, 'altura' => 320, 'qualidade' => 90],
    ];
    $imagens2 = reduzirImagem($image_path2, $tamanhos2, "jpeg");

    echo "<div id='fotoSalaRetrato'>
    <picture ><img src=" . $imagens2['urls']['1026x1259'] . "></picture></div>";
    /*************************************************************************************************/
    /*************************************************************************************************/


    /*************************************************************************************************/
    echo "<div id='complementoCariocaClean'>" . get_field('complemento_do_texto') . "</div>";
    /*************************************************************************************************/





    /*************************************************************************************************/
    /*************************************************************************************************/
    $imagem3 = get_field('imagem3');
    $image_path3 = get_attached_file($imagem3);
    $tamanhos3 = [
        ['largura' => 1026, 'altura' => 1259, 'qualidade' => 90],
        ['largura' => 261, 'altura' => 320, 'qualidade' => 90],
    ];
    $imagens3 = reduzirImagem($image_path3, $tamanhos3, "jpeg");
    /*************************************************************************************************/
    /*************************************************************************************************/
    echo "<div id='pic2'><picture><img src=" . $imagens3['urls']['1026x1259'] . "></picture>  </div>";
    echo "<div id='form'>
    <h2>Ready to see your upholstery get a new lease on life?</h2>
    <p>Simply fill out the form below to ensure personalized service. Our team will contact you quickly to understand your needs, present the best proposal, and schedule the service.  📌 We provide services by appointment, with no delays, and a satisfaction guarantee. Don't delay the care your upholstery deserves—fill out the form now and start the transformation!</p>
    <span id='form'></span>
    </div>";
    echo "<div id='map'>
    <span id='AddresMap'></spa>
    <span id='text'>
       <h3>Address</span>
       <p>633 Crouch Street, OceanSide, California</p>
       <p>(760)  525-9117</p>
    </span>
    </div>";

endwhile;
