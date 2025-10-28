<?php
// Tema Viana Designer Construction - Functions

// Definir constantes do tema
define('VIANA_THEME_VERSION', '1.0.4');
define('VIANA_THEME_URL', get_template_directory_uri());
define('VIANA_THEME_PATH', get_template_directory());

// Configurações básicas do tema
function viana_theme_setup() {
    // Suporte a recursos do WordPress
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    
    // Registrar menus
    register_nav_menus(array(
        'primary' => 'Menu Principal',
        'footer' => 'Menu do Footer'
    ));
    
    // Suporte a imagens destacadas
    add_image_size('service-thumb', 300, 200, true);
    add_image_size('gallery-thumb', 400, 280, true);
}
add_action('after_setup_theme', 'viana_theme_setup');

// Enfileirar scripts e estilos
function viana_enqueue_scripts() {
    // CSS
    wp_enqueue_style('viana-style', get_stylesheet_uri(), array(), VIANA_THEME_VERSION);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0');
    wp_enqueue_style('glightbox-css', 'https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css', array(), '3.2.0');
    
    // JavaScript
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0', true);
    wp_enqueue_script('glightbox-js', 'https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js', array(), '3.2.0', true);
    wp_enqueue_script('viana-main', get_template_directory_uri() . '/js/main.js', array('jquery', 'swiper-js', 'glightbox-js'), VIANA_THEME_VERSION, true);

    // Localizar script para AJAX e dados do tema
    $hero_images = get_option('viana_hero_images', array());
    $hero_opacity = get_option('viana_hero_opacity', 0.7);

    wp_localize_script('viana-main', 'viana_theme_data', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('viana_ajax_nonce'),
        'hero_images' => array_values(array_filter($hero_images)), // Garante array limpo e reindexado
        'hero_opacity' => floatval($hero_opacity)
    ));
}
add_action('wp_enqueue_scripts', 'viana_enqueue_scripts');

// Adicionar campos personalizados ao admin
function viana_add_meta_boxes() {
    add_meta_box(
        'viana_home_settings',
        'Configurações da Página Inicial',
        'viana_home_meta_box_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'viana_add_meta_boxes');

// Callback para campos personalizados
function viana_home_meta_box_callback($post) {
    wp_nonce_field('viana_save_meta_box_data', 'viana_meta_box_nonce');
    
    $hero_title = get_post_meta($post->ID, '_viana_hero_title', true);
    $hero_subtitle = get_post_meta($post->ID, '_viana_hero_subtitle', true);
    $about_title = get_post_meta($post->ID, '_viana_about_title', true);
    $about_text1 = get_post_meta($post->ID, '_viana_about_text1', true);
    $about_text2 = get_post_meta($post->ID, '_viana_about_text2', true);
    $about_image = get_post_meta($post->ID, '_viana_about_image', true);
    $license_text = get_post_meta($post->ID, '_viana_license_text', true);
    
    echo '<table class="form-table">';
    echo '<tr><td colspan="2"><h3>Seção Hero (Principal)</h3></td></tr>';
    echo '<tr><th><label for="viana_hero_title">Título Principal:</label></th>';
    echo '<td><input type="text" id="viana_hero_title" name="viana_hero_title" value="' . esc_attr($hero_title) . '" style="width: 100%;" /></td></tr>';
    echo '<tr><th><label for="viana_hero_subtitle">Subtítulo:</label></th>';
    echo '<td><textarea id="viana_hero_subtitle" name="viana_hero_subtitle" rows="3" style="width: 100%;">' . esc_textarea($hero_subtitle) . '</textarea></td></tr>';
    echo '<tr><td colspan="2"><p><strong>Nota:</strong> As imagens de fundo do Hero são configuradas em <strong>Aparência > Configurações Viana > Hero Slider</strong>.</p></td></tr>';
    echo '<tr><td colspan="2"><h3>Seção Sobre Nós</h3></td></tr>';
    echo '<tr><th><label for="viana_about_title">Título da Seção:</label></th>';
    echo '<td><input type="text" id="viana_about_title" name="viana_about_title" value="' . esc_attr($about_title) . '" style="width: 100%;" /></td></tr>';
    echo '<tr><th><label for="viana_about_text1">Primeiro Parágrafo:</label></th>';
    echo '<td><textarea id="viana_about_text1" name="viana_about_text1" rows="4" style="width: 100%;">' . esc_textarea($about_text1) . '</textarea></td></tr>';
    echo '<tr><th><label for="viana_about_text2">Segundo Parágrafo:</label></th>';
    echo '<td><textarea id="viana_about_text2" name="viana_about_text2" rows="4" style="width: 100%;">' . esc_textarea($about_text2) . '</textarea></td></tr>';
    echo '<tr><th><label for="viana_about_image">URL da Imagem:</label></th>';
    echo '<td><input type="url" id="viana_about_image" name="viana_about_image" value="' . esc_url($about_image) . '" style="width: 100%;" /></td></tr>';
    echo '<tr><th><label for="viana_license_text">Texto da Licença:</label></th>';
    echo '<td><input type="text" id="viana_license_text" name="viana_license_text" value="' . esc_attr($license_text) . '" style="width: 100%;" /></td></tr>';
    echo '</table>';
}

// Salvar campos personalizados
function viana_save_meta_box_data($post_id) {
    if (!isset($_POST['viana_meta_box_nonce']) || !wp_verify_nonce($_POST['viana_meta_box_nonce'], 'viana_save_meta_box_data') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) return;
    if (!current_user_can('edit_page', $post_id)) return;
    
    $fields = array(
        'viana_hero_title' => '_viana_hero_title', 'viana_hero_subtitle' => '_viana_hero_subtitle',
        'viana_about_title' => '_viana_about_title', 'viana_about_text1' => '_viana_about_text1',
        'viana_about_text2' => '_viana_about_text2', 'viana_about_image' => '_viana_about_image',
        'viana_license_text' => '_viana_license_text'
    );
    foreach ($fields as $field => $meta_key) {
        if (isset($_POST[$field])) update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$field]));
    }
}
add_action('save_post', 'viana_save_meta_box_data');

// Página de configurações do tema
function viana_add_theme_settings_page() {
    add_theme_page('Configurações do Tema', 'Configurações Viana', 'manage_options', 'viana-settings', 'viana_settings_page_callback');
}
add_action('admin_menu', 'viana_add_theme_settings_page');

function viana_settings_page_callback() {
    if (isset($_POST['submit'])) {
        $options_to_save = array(
            'phone1' => 'sanitize_text_field', 'phone2' => 'sanitize_text_field',
            'email' => 'sanitize_email', 'address' => 'sanitize_text_field',
            'facebook' => 'esc_url_raw', 'instagram' => 'esc_url_raw',
            'location_title' => 'sanitize_text_field', 'location_text' => 'sanitize_textarea_field',
            'map_embed' => 'wp_kses_post', 'hero_opacity' => 'floatval'
        );
        foreach ($options_to_save as $key => $cb) {
            if (isset($_POST['viana_' . $key])) update_option('viana_' . $key, call_user_func($cb, $_POST['viana_' . $key]));
        }
        if (isset($_POST['viana_hero_images']) && is_array($_POST['viana_hero_images'])) {
            update_option('viana_hero_images', array_map('esc_url_raw', $_POST['viana_hero_images']));
        }
        echo '<div class="notice notice-success"><p>Configurações salvas!</p></div>';
    }
    
    $phone1 = get_option('viana_phone1', ''); $phone2 = get_option('viana_phone2', '');
    $email = get_option('viana_email', ''); $address = get_option('viana_address', '');
    $facebook = get_option('viana_facebook', ''); $instagram = get_option('viana_instagram', '');
    $location_title = get_option('viana_location_title', ''); $location_text = get_option('viana_location_text', '');
    $map_embed = get_option('viana_map_embed', ''); $hero_images = get_option('viana_hero_images', array());
    $hero_opacity = get_option('viana_hero_opacity', 0.7);
    ?>
    <div class="wrap">
        <h1>Configurações do Tema Viana</h1>
        <form method="post" action="">
            <table class="form-table">
                <tr><th colspan="2"><h2>Hero Slider (Página Inicial)</h2></th></tr>
                <tr>
                    <th scope="row">Imagens do Slider (máx. 5)</th>
                    <td>
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <input type="url" name="viana_hero_images[]" value="<?php echo isset($hero_images[$i]) ? esc_url($hero_images[$i]) : ''; ?>" class="regular-text" placeholder="URL da imagem <?php echo $i + 1; ?>" style="margin-bottom: 5px; display: block;">
                        <?php endfor; ?>
                        <p class="description">Adicione URLs completas das imagens da Biblioteca de Mídia.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Opacidade do Overlay (0 a 1)</th>
                    <td>
                        <input type="number" name="viana_hero_opacity" value="<?php echo esc_attr($hero_opacity); ?>" step="0.05" min="0" max="1" style="width: 80px;">
                        <p class="description">Ex: 0.7 para 70% de opacidade escura.</p>
                    </td>
                </tr>
                <tr><th colspan="2"><h2>Informações de Contato</h2></th></tr>
                <tr><th scope="row">Telefone 1:</th><td><input type="text" name="viana_phone1" value="<?php echo esc_attr($phone1); ?>" class="regular-text" /></td></tr>
                <tr><th scope="row">Telefone 2:</th><td><input type="text" name="viana_phone2" value="<?php echo esc_attr($phone2); ?>" class="regular-text" /></td></tr>
                <tr><th scope="row">Email:</th><td><input type="email" name="viana_email" value="<?php echo esc_attr($email); ?>" class="regular-text" /></td></tr>
                <tr><th scope="row">Endereço:</th><td><input type="text" name="viana_address" value="<?php echo esc_attr($address); ?>" class="regular-text" /></td></tr>
                <tr><th colspan="2"><h2>Redes Sociais</h2></th></tr>
                <tr><th scope="row">Facebook URL:</th><td><input type="url" name="viana_facebook" value="<?php echo esc_url($facebook); ?>" class="regular-text" /></td></tr>
                <tr><th scope="row">Instagram URL:</th><td><input type="url" name="viana_instagram" value="<?php echo esc_url($instagram); ?>" class="regular-text" /></td></tr>
                <tr><th colspan="2"><h2>Seção de Localização</h2></th></tr>
                <tr><th scope="row">Título:</th><td><input type="text" name="viana_location_title" value="<?php echo esc_attr($location_title); ?>" class="regular-text" /></td></tr>
                <tr><th scope="row">Texto:</th><td><textarea name="viana_location_text" rows="4" class="large-text"><?php echo esc_textarea($location_text); ?></textarea></td></tr>
                <tr><th scope="row">Código do Mapa (iframe):</th><td><textarea name="viana_map_embed" rows="6" class="large-text"><?php echo esc_textarea($map_embed); ?></textarea></td></tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function viana_get_option($option, $default = '') { return get_option('viana_' . $option, $default); }
function viana_create_services_post_type() { register_post_type('viana_service', array('labels' => array('name' => 'Serviços', 'singular_name' => 'Serviço'), 'public' => true, 'has_archive' => false, 'menu_icon' => 'dashicons-hammer', 'supports' => array('title', 'editor', 'thumbnail'), 'show_in_rest' => true)); }
add_action('init', 'viana_create_services_post_type');
function viana_create_testimonials_post_type() { register_post_type('viana_testimonial', array('labels' => array('name' => 'Depoimentos', 'singular_name' => 'Depoimento'), 'public' => true, 'has_archive' => false, 'menu_icon' => 'dashicons-format-quote', 'supports' => array('title', 'editor'), 'show_in_rest' => true)); }
add_action('init', 'viana_create_testimonials_post_type');
function viana_create_gallery_post_type() { register_post_type('viana_gallery', array('labels' => array('name' => 'Galeria', 'singular_name' => 'Projeto da Galeria'), 'public' => true, 'has_archive' => false, 'menu_icon' => 'dashicons-format-gallery', 'supports' => array('title', 'editor', 'thumbnail', 'page-attributes'), 'show_in_rest' => true)); }
add_action('init', 'viana_create_gallery_post_type');
function viana_add_testimonial_meta_boxes() { add_meta_box('viana_testimonial_details', 'Detalhes do Depoimento', 'viana_testimonial_meta_box_callback', 'viana_testimonial', 'normal', 'high'); }
add_action('add_meta_boxes', 'viana_add_testimonial_meta_boxes');
function viana_testimonial_meta_box_callback($post) { wp_nonce_field('viana_save_testimonial_data', 'viana_testimonial_nonce'); $author = get_post_meta($post->ID, '_viana_testimonial_author', true); $rating = get_post_meta($post->ID, '_viana_testimonial_rating', true); echo '<p><label>Autor: <input type="text" name="viana_testimonial_author" value="' . esc_attr($author) . '" style="width:100%"></label></p><p><label>Avaliação (1-5): <input type="number" name="viana_testimonial_rating" value="' . esc_attr($rating) . '" min="1" max="5"></label></p>'; }
function viana_save_testimonial_data($post_id) { if (!isset($_POST['viana_testimonial_nonce']) || !wp_verify_nonce($_POST['viana_testimonial_nonce'], 'viana_save_testimonial_data')) return; if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return; if (isset($_POST['viana_testimonial_author'])) update_post_meta($post_id, '_viana_testimonial_author', sanitize_text_field($_POST['viana_testimonial_author'])); if (isset($_POST['viana_testimonial_rating'])) update_post_meta($post_id, '_viana_testimonial_rating', intval($_POST['viana_testimonial_rating'])); }
add_action('save_post', 'viana_save_testimonial_data');
function viana_create_contact_post_type() { register_post_type('viana_contact', array('labels' => array('name' => 'Mensagens de Contato', 'singular_name' => 'Mensagem'), 'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'supports' => array('title', 'editor'), 'capabilities' => array('create_posts' => false), 'map_meta_cap' => true)); }
add_action('init', 'viana_create_contact_post_type');
function viana_process_contact_form() { if (!isset($_POST['viana_contact_nonce']) || !wp_verify_nonce($_POST['viana_contact_nonce'], 'viana_contact_form')) wp_die('Security error.'); $name = sanitize_text_field($_POST['name']); $email = sanitize_email($_POST['email']); $service = sanitize_text_field($_POST['service']); $message = sanitize_textarea_field($_POST['message']); if (empty($name) || empty($email) || empty($message)) wp_die('Missing fields.'); $post_id = wp_insert_post(array('post_title' => 'Contact from: ' . $name, 'post_content' => $message, 'post_status' => 'private', 'post_type' => 'viana_contact')); if ($post_id) { update_post_meta($post_id, '_viana_contact_name', $name); update_post_meta($post_id, '_viana_contact_email', $email); update_post_meta($post_id, '_viana_contact_service', $service); wp_redirect(add_query_arg('contact_success', '1', wp_get_referer() . '#contact')); } else { wp_redirect(add_query_arg('contact_error', '1', wp_get_referer() . '#contact')); } exit; }
add_action('admin_post_viana_contact_form', 'viana_process_contact_form');
add_action('admin_post_nopriv_viana_contact_form', 'viana_process_contact_form');
function viana_ajax_contact_form() { check_ajax_referer('viana_ajax_nonce', 'nonce'); $name = sanitize_text_field($_POST['name']); $email = sanitize_email($_POST['email']); $message = sanitize_textarea_field($_POST['message']); if (empty($name) || empty($email) || empty($message)) { wp_send_json_error(['message' => 'Missing fields.']); } $post_id = wp_insert_post(['post_title' => 'Contact from: ' . $name, 'post_content' => $message, 'post_status' => 'private', 'post_type' => 'viana_contact']); if ($post_id) { update_post_meta($post_id, '_viana_contact_name', $name); update_post_meta($post_id, '_viana_contact_email', $email); update_post_meta($post_id, '_viana_contact_service', sanitize_text_field($_POST['service'])); wp_send_json_success(['message' => 'Message sent successfully!']); } else { wp_send_json_error(['message' => 'Server error.']); } }
add_action('wp_ajax_viana_contact_form', 'viana_ajax_contact_form');
add_action('wp_ajax_nopriv_viana_contact_form', 'viana_ajax_contact_form');
add_action('add_meta_boxes', function() { add_meta_box('viana_contact_details', 'Detalhes da Mensagem', function($post) { echo '<p><strong>Nome:</strong> ' . esc_html(get_post_meta($post->ID, '_viana_contact_name', true)) . '</p><p><strong>Email:</strong> <a href="mailto:' . esc_attr(get_post_meta($post->ID, '_viana_contact_email', true)) . '">' . esc_html(get_post_meta($post->ID, '_viana_contact_email', true)) . '</a></p><p><strong>Serviço:</strong> ' . esc_html(get_post_meta($post->ID, '_viana_contact_service', true)) . '</p>'; }, 'viana_contact', 'normal', 'high'); });
add_filter('manage_viana_contact_posts_columns', function($columns) { return ['cb' => $columns['cb'], 'title' => 'Mensagem', 'contact_name' => 'Nome', 'contact_email' => 'Email', 'date' => 'Data']; });
add_action('manage_viana_contact_posts_custom_column', function($column, $post_id) { if ($column == 'contact_name') echo esc_html(get_post_meta($post_id, '_viana_contact_name', true)); if ($column == 'contact_email') echo esc_html(get_post_meta($post_id, '_viana_contact_email', true)); }, 10, 2);
add_action('wp_dashboard_setup', function() { wp_add_dashboard_widget('viana_recent_contacts', 'Mensagens Recentes', function() { $contacts = get_posts(['post_type' => 'viana_contact', 'posts_per_page' => 5, 'post_status' => 'private']); if ($contacts) { echo '<ul>'; foreach ($contacts as $contact) echo '<li><strong>' . esc_html(get_post_meta($contact->ID, '_viana_contact_name', true)) . '</strong> - ' . get_the_date('d/m/Y', $contact->ID) . '</li>'; echo '</ul>'; } else { echo '<p>Nenhuma mensagem.</p>'; } }); });
function viana_primary_menu_fallback() { echo '<ul><li><a href="#home">Home</a></li><li><a href="#contact">Contact</a></li></ul>'; }
?>