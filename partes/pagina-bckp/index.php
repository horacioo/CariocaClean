<?php
while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $titulo = get_the_title();
    $resumo = get_the_excerpt();

    $qualidadeDaImagem = 80;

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
    $tamanhos = [['largura' => 1100, 'altura' => 400, 'qualidade' => 50],];
    $imagens = reduzirImagem($image_path, $tamanhos, "jpeg");
    /**************************************************************/

    $conteudo  = get_the_content();
    $categoria = get_the_category($id);
    $content = inserir_html_no_meio_do_conteudo($conteudo, $categoria);

    $id = $image_id;
    $largura = 1800;
    $altura = 600;
    $qualidade = $qualidadeDaImagem;
    $outros = array();
    echo  '<div class="thumb">' . ImgP1($id, $largura, $altura, $qualidade, 1920, $outros) . '</div>';


    echo "<main id='content' $article_schema>";
    echo '<h1 itemprop="headline">' . $titulo . '</h1>'; // Adicionar itemprop para título
    echo '<div itemprop="articleBody">' . $content . '</div>'; // Adicionar itemprop para conteúdo
    echo "</main>";


    /*************************************************************************************************/
    /*************************************************************************************************/

    $imagem1 = get_field('imagem1');
    $id = $imagem1;
    $largura = 501;
    $altura = 614;
    $qualidade = $qualidadeDaImagem;
    $outros = array("alt" => "Plano de saúde na Baixada Santista", "title" => "imagem3", "id" => "figura simples");
    echo  "<div id='lateral1'>" . ImgP1($id, $largura, $altura, $qualidade, 1920, $outros) . "</div>";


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
    $id = $imagem2;
    $largura = 501;
    $altura = 1054;
    $qualidade = $qualidadeDaImagem;
    $outros = array("alt" => "Plano de saúde na Baixada Santista", "title" => "informações", "id" => "figura simples");
    echo  "<div id='fotoSalaRetrato'>" . ImgP1($id, $largura, $altura, $qualidade, 1920, $outros) . "</div>";




    /*************************************************************************************************/
    echo "<div id='complementoCariocaClean'>" . get_field('complemento_do_texto') . "</div>";
    /*************************************************************************************************/





    /*************************************************************************************************/
    /*************************************************************************************************/

    $imagem3 = get_field('imagem3');
    $id = $imagem3;
    $largura = 375;
    $altura = 500;
    $qualidade = $qualidadeDaImagem;
    $outros = array("alt" => "Plano de saúde na Baixada Santista", "title" => "imagem3", "id" => "figura simples");
    echo  "<div id='pic2'>" . ImgP1($id, $largura, $altura, $qualidade, 1920, $outros) . "</div>";



    echo "<div id='form'>
    <h2>Ready to see your upholstery get a new lease on life?</h2>
    <p>Simply fill out the form below to ensure personalized service. Our team will contact you quickly to understand your needs, present the best proposal, and schedule the service. 📌 We provide services by appointment, with no delays, and a satisfaction guarantee. Don't delay the care your upholstery deserves—fill out the form now and start the transformation!</p>
    
    <span id='form'>
    <h3>Contato</h3>
    ";
    echo do_shortcode('[contact-form-7 id="e133f36" title="carioca Clean"]'); 
    echo "</span>

    </div>";
    echo "<div id='map'>
    <span id='AddresMap'>
    <iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3338.704725187883!2d-117.35647122373491!3d33.19561636247518!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80dc71db881faa1f%3A0x26e977adfeddba26!2s633%20Crouch%20St%2C%20Oceanside%2C%20CA%2092054%2C%20EUA!5e0!3m2!1spt-BR!2sbr!4v1758608710163!5m2!1spt-BR!2sbr' width='600' height='450' style='border:0;' allowfullscreen='' loading='lazy' referrerpolicy='no-referrer-when-downgrade'></iframe>
    </spa>
    <span id='text'>
       <h3>Address</h3>
       <p id='addrHq'>633 Crouch Street, OceanSide, California</p>
       <p id='phone'>(760)  525-9117</p>
    </span>
    </div>";

endwhile;
