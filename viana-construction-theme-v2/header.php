<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="main-header">
        <div class="container">
            <?php
            $custom_logo_html = get_custom_logo();
            if ($custom_logo_html) {
                // Adiciona a classe 'logo' ao link do logo para manter os estilos
                echo str_replace('class="custom-logo-link"', 'class="custom-logo-link logo"', $custom_logo_html);
            } else {
                // Fallback para o nome do site se não houver logo
                echo '<a href="' . esc_url(home_url('/')) . '" class="logo"><h1>' . get_bloginfo('name') . '</h1></a>';
            }
            ?>
            <nav class="main-nav">
                <div class="close-btn" id="mobile-menu-close">
                    <i class="fas fa-times"></i>
                </div>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'items_wrap' => '<ul>%3$s</ul>',
                    'fallback_cb' => 'viana_primary_menu_fallback',
                ));
                ?>
            </nav>
            <div class="menu-toggle" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>