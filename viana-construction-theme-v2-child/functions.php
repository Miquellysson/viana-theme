<?php
/**
 * Funções e definições do tema filho Viana Construction Theme V2 Child.
 */

add_action( 'wp_enqueue_scripts', 'enqueue_parent_theme_styles' );

/**
 * Carrega a folha de estilo do tema pai.
 *
 * Este é o método recomendado pelo WordPress para carregar o CSS do pai.
 * get_template_directory_uri() -> Referencia o diretório do PAI.
 * get_stylesheet_directory_uri() -> Referencia o diretório do FILHO (ativo).
 */
function enqueue_parent_theme_styles() {
    wp_enqueue_style(
        'viana-construction-theme-v2-style', // Handle do estilo do pai
        get_template_directory_uri() . '/style.css' // Caminho para o style.css do PAI
    );
}

/**
 * Adicione suas funções customizadas abaixo desta linha.
 * (Como a função para desativar o lightbox e carregar o JS do fullscreen)
 */


?>
