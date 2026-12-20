<?php
/**
 * Plugin Name: Souqna DZ Marketplace
 * Description: سوق إعلانات جزائري مع أدلة رقمية وإحالات ومتابعة حالة الإعلان.
 * Version: 1.1.2
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: souqna-dz
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SOUQNA_DZ_VERSION', '1.1.2');
define('SOUQNA_DZ_FILE', __FILE__);
define('SOUQNA_DZ_DIR', plugin_dir_path(__FILE__));
define('SOUQNA_DZ_URL', plugin_dir_url(__FILE__));

function souqna_dz_categories() {
    return array('سيارات و مركبات','عقارات','قطع غيار','هواتف و أكسسوارات','إعلام آلي','أجهزة إلكترونية','ملابس و موضة','صحة و جمال','أثاث و منزل','تسلية و ترفيه','رياضة','عروض و طلبات العمل','معدات و مواد','مواد غذائية','سياحة و سفر','خدمات','أخرى');
}

function souqna_dz_text_length($value) {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    return preg_match_all('/./us', $value, $matches);
}

function souqna_dz_wilayas() {
    return array('أدرار','الشلف','الأغواط','أم البواقي','باتنة','بجاية','بسكرة','بشار','البليدة','البويرة','تمنراست','تبسة','تلمسان','تيارت','تيزي وزو','الجزائر','الجلفة','جيجل','سطيف','سعيدة','سكيكدة','سيدي بلعباس','عنابة','قالمة','قسنطينة','المدية','مستغانم','المسيلة','معسكر','ورقلة','وهران','البيض','إليزي','برج بوعريريج','بومرداس','الطارف','تندوف','تيسمسيلت','الوادي','خنشلة','سوق أهراس','تيبازة','ميلة','عين الدفلى','النعامة','عين تموشنت','غرداية','غليزان','تيميمون','برج باجي مختار','أولاد جلال','بني عباس','عين صالح','عين قزام','تقرت','جانت','المغير','المنيعة');
}

function souqna_dz_activate() {
    souqna_dz_register_post_type();
    $existing = get_page_by_path('souqna-dz');
    if (!$existing) {
        $page_id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'draft',
            'post_title' => 'سوقنا DZ',
            'post_name' => 'souqna-dz',
            'post_content' => '[souqna_dz]',
        ));
        if (!is_wp_error($page_id) && $page_id) {
            update_post_meta($page_id, '_wp_page_template', 'souqna-dz-full.php');
        }
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'souqna_dz_activate');
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');

function souqna_dz_register_post_type() {
    register_post_type('souqna_ad', array(
        'labels' => array(
            'name' => 'إعلانات سوقنا',
            'singular_name' => 'إعلان سوقنا',
            'add_new_item' => 'إضافة إعلان',
            'edit_item' => 'مراجعة الإعلان',
            'search_items' => 'البحث في الإعلانات',
            'not_found' => 'لا توجد إعلانات',
        ),
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon' => 'dashicons-store',
        'supports' => array('title', 'editor'),
        'capability_type' => 'post',
        'map_meta_cap' => true,
    ));
    register_post_status('souqna_rejected', array(
        'label' => 'مرفوض',
        'public' => false,
        'internal' => false,
        'protected' => true,
        'show_in_admin_all_list' => true,
        'show_in_admin_status_list' => true,
        'label_count' => _n_noop('مرفوض <span class="count">(%s)</span>', 'مرفوض <span class="count">(%s)</span>'),
    ));
}
add_action('init', 'souqna_dz_register_post_type');

function souqna_dz_templates($templates) {
    $templates['souqna-dz-full.php'] = 'Souqna DZ — صفحة كاملة';
    return $templates;
}
add_filter('theme_page_templates', 'souqna_dz_templates');

function souqna_dz_use_full_template($template) {
    if (is_page() && get_page_template_slug(get_queried_object_id()) === 'souqna-dz-full.php') {
        return SOUQNA_DZ_DIR . 'templates/full-page.php';
    }
    return $template;
}
add_filter('template_include', 'souqna_dz_use_full_template', 99);

function souqna_dz_is_front_template() {
    return is_singular('page') && get_page_template_slug(get_queried_object_id()) === 'souqna-dz-full.php';
}

function souqna_dz_document_title($title) {
    if (souqna_dz_is_front_template()) {
        return 'سوقنا DZ | السوق الجزائري للإعلانات';
    }
    return $title;
}
add_filter('pre_get_document_title', 'souqna_dz_document_title', 99);

function souqna_dz_document_title_parts($parts) {
    if (souqna_dz_is_front_template()) {
        $parts['title'] = 'سوقنا DZ';
        $parts['site'] = 'سوقنا DZ';
        unset($parts['tagline']);
    }
    return $parts;
}
add_filter('document_title_parts', 'souqna_dz_document_title_parts', 99);

function souqna_dz_social_meta() {
    if (!souqna_dz_is_front_template()) {
        return;
    }
    $title = 'سوقنا DZ | إعلانات محلية في الجزائر حسب الولاية والقسم';
    $description = 'سوقنا DZ منصة إعلانات جزائرية للبحث حسب القسم والولاية. تصفح الإعلانات المنشورة أو أرسل إعلانك للمراجعة؛ النتائج تتغير حسب الإعلانات الموافق عليها.';
    $url = get_permalink(get_queried_object_id());
    $image = SOUQNA_DZ_URL . 'assets/souqna-social.png?ver=' . rawurlencode(SOUQNA_DZ_VERSION);
    echo '<meta property="og:locale" content="ar_DZ">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="سوقنا DZ">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta property="og:image:secure_url" content="' . esc_url($image) . '">' . "\n";
    echo '<meta property="og:image:type" content="image/png">' . "\n";
    echo '<meta property="og:image:width" content="1200">' . "\n";
    echo '<meta property="og:image:height" content="630">' . "\n";
    echo '<meta property="og:image:alt" content="سوقنا DZ، سوق الإعلانات الجزائري">' . "\n";
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
}
add_action('wp_head', 'souqna_dz_social_meta', 1);


function souqna_dz_seo_faqs() {
    return array(
        array(
            'question' => 'كيف أجد إعلانات سيارات مستعملة في تلمسان؟',
            'answer' => 'من قسم الإعلانات اختر «سيارات و مركبات» والولاية «تلمسان»، ثم ابحث في النتائج. تظهر الإعلانات بعد مراجعتها والموافقة عليها؛ وقد لا توجد نتيجة منشورة مطابقة في الوقت الحالي.',
        ),
        array(
            'question' => 'كيف أنشر إعلاناً على سوقنا DZ؟',
            'answer' => 'املأ نموذج أضف إعلانك بالعنوان والوصف والسعر والقسم والولاية ورقم الاتصال، وأكد أن لديك حق نشر المحتوى. يُرسل الإعلان للمراجعة ولا يظهر للزوار إلا بعد الموافقة.',
        ),
        array(
            'question' => 'هل توجد إعلانات في كل ولاية جزائرية؟',
            'answer' => 'يمكن اختيار الولايات الجزائرية من مرشح البحث، لكن توفر الإعلانات يتغير حسب ما يرسله البائعون وما تتم الموافقة عليه. اختيار الولاية لا يعني ضمان وجود إعلان فيها.',
        ),
        array(
            'question' => 'هل يتم الدفع أو توصيل المنتجات عبر سوقنا؟',
            'answer' => 'سوقنا يعرض معلومات الإعلانات ووسيلة التواصل التي يضعها البائع. لا يعالج الموقع المدفوعات أو التوصيل؛ تحقق من التفاصيل والسعر مباشرة مع البائع قبل إتمام أي اتفاق.',
        ),
    );
}

function souqna_dz_seo_schema() {
    if (!souqna_dz_is_front_template() || (isset($_GET['souqna_followup']) && sanitize_text_field(wp_unslash($_GET['souqna_followup'])) === '1')) {
        return;
    }
    $entities = array();
    foreach (souqna_dz_seo_faqs() as $faq) {
        $entities[] = array(
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq['answer']),
        );
    }
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    );
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>' . "\n";
}
add_action('wp_head', 'souqna_dz_seo_schema', 2);

function souqna_dz_enqueue_assets() {
    if (!is_singular()) {
        return;
    }
    $post = get_queried_object();
    if (!$post || (!has_shortcode($post->post_content, 'souqna_dz') && get_page_template_slug($post->ID) !== 'souqna-dz-full.php')) {
        return;
    }
    wp_enqueue_style('souqna-dz-app', SOUQNA_DZ_URL . 'assets/app.css', array(), SOUQNA_DZ_VERSION);
    wp_enqueue_script('souqna-dz-app', SOUQNA_DZ_URL . 'assets/app.js', array(), SOUQNA_DZ_VERSION, true);
    wp_localize_script('souqna-dz-app', 'SouqnaDZ', array(
        'restUrl' => esc_url_raw(rest_url('souqna/v1')),
        'restNonce' => wp_create_nonce('wp_rest'),
        'pageUrl' => esc_url_raw(get_permalink($post->ID)),
        'siteUrl' => esc_url_raw(home_url('/')),
        'maxUploadBytes' => (int) wp_max_upload_size(),
        'maxPostBytes' => (int) wp_convert_hr_to_bytes(ini_get('post_max_size')),
        'categories' => souqna_dz_categories(),
        'wilayas' => souqna_dz_wilayas(),
    ));
}
add_action('wp_enqueue_scripts', 'souqna_dz_enqueue_assets');

function souqna_dz_rest_routes() {
    register_rest_route('souqna/v1', '/ads', array(
        array('methods' => WP_REST_Server::READABLE, 'callback' => 'souqna_dz_list_ads', 'permission_callback' => '__return_true'),
        array('methods' => WP_REST_Server::CREATABLE, 'callback' => 'souqna_dz_submit_ad', 'permission_callback' => '__return_true'),
    ));
    register_rest_route('souqna/v1', '/status/(?P<token>[A-Za-z0-9_-]+)', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'souqna_dz_submission_status',
        'permission_callback' => '__return_true',
    ));
    register_rest_route('souqna/v1', '/referrals/(?P<code>[A-Za-z0-9_-]+)', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'souqna_dz_referral_stats',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'souqna_dz_rest_routes');

function souqna_dz_error($message, $status = 400) {
    return new WP_Error('souqna_dz_error', $message, array('status' => $status));
}

function souqna_dz_request_allowed($request) {
    $nonce = $request->get_header('X-WP-Nonce');
    if (!$nonce || !wp_verify_nonce($nonce, 'wp_rest')) {
        return souqna_dz_error('حدّث الصفحة ثم أعد المحاولة.', 403);
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $key = 'souqna_dz_rate_' . md5($ip);
    $count = (int) get_transient($key);
    if ($count >= 8) {
        return souqna_dz_error('طلبات كثيرة، حاول لاحقاً.', 429);
    }
    set_transient($key, $count + 1, 10 * MINUTE_IN_SECONDS);
    return true;
}

function souqna_dz_ascii_digits($value) {
    return strtr((string) $value, array('٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9','۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'));
}

function souqna_dz_normalize_phone($value) {
    $digits = preg_replace('/[^0-9]/', '', souqna_dz_ascii_digits($value));
    if (preg_match('/^213[567][0-9]{8}$/', $digits)) {
        $digits = '0' . substr($digits, 3);
    }
    return preg_match('/^0[567][0-9]{8}$/', $digits) ? $digits : '';
}

function souqna_dz_find_referrer($code) {
    if (!$code || !preg_match('/^[A-Za-z0-9]{12,32}$/', $code)) {
        return 0;
    }
    $posts = get_posts(array(
        'post_type' => 'souqna_ad',
        'post_status' => 'publish',
        'numberposts' => 1,
        'fields' => 'ids',
        'meta_query' => array(array('key' => '_souqna_referral_code', 'value' => $code, 'compare' => '=')),
    ));
    return $posts ? (int) $posts[0] : 0;
}

function souqna_dz_flatten_uploads($file) {
    if (!is_array($file) || !isset($file['name'])) {
        return array();
    }
    if (!is_array($file['name'])) {
        return array($file);
    }
    $items = array();
    foreach ($file['name'] as $index => $name) {
        $items[] = array(
            'name' => $name,
            'type' => isset($file['type'][$index]) ? $file['type'][$index] : '',
            'tmp_name' => isset($file['tmp_name'][$index]) ? $file['tmp_name'][$index] : '',
            'error' => isset($file['error'][$index]) ? $file['error'][$index] : UPLOAD_ERR_NO_FILE,
            'size' => isset($file['size'][$index]) ? (int) $file['size'][$index] : 0,
        );
    }
    return $items;
}

function souqna_dz_delete_attachments($attachment_ids) {
    foreach ($attachment_ids as $attachment_id) {
        wp_delete_attachment((int) $attachment_id, true);
    }
}

function souqna_dz_upload_media($file_params) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $allowed_mimes = array('jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'mp4' => 'video/mp4', 'webm' => 'video/webm');
    $definitions = array(
        array('field' => 'images', 'alias' => 'images[]', 'type' => 'image', 'max' => 4, 'bytes' => 8 * MB_IN_BYTES, 'mimes' => array('image/jpeg','image/png','image/webp')),
        array('field' => 'video', 'alias' => 'video', 'type' => 'video', 'max' => 1, 'bytes' => 25 * MB_IN_BYTES, 'mimes' => array('video/mp4','video/webm')),
    );
    $result = array('images' => array(), 'video' => '', 'attachment_ids' => array());
    foreach ($definitions as $definition) {
        $field = isset($file_params[$definition['field']]) ? $definition['field'] : $definition['alias'];
        if (!isset($file_params[$field])) {
            continue;
        }
        $items = array_values(array_filter(souqna_dz_flatten_uploads($file_params[$field]), function($file) {
            return isset($file['error']) && (int) $file['error'] !== UPLOAD_ERR_NO_FILE && !empty($file['name']);
        }));
        if (count($items) > $definition['max']) {
            souqna_dz_delete_attachments($result['attachment_ids']);
            return souqna_dz_error($definition['type'] === 'image' ? 'يمكنك رفع 4 صور كحد أقصى.' : 'يمكنك رفع فيديو واحد فقط.', 413);
        }
        foreach ($items as $file) {
            if ((int) $file['error'] !== UPLOAD_ERR_OK) {
                souqna_dz_delete_attachments($result['attachment_ids']);
                return souqna_dz_error('تعذّر استقبال أحد الملفات. تحقق من حد الرفع في الاستضافة ثم حاول مجدداً.', 413);
            }
            if ((int) $file['size'] <= 0 || (int) $file['size'] > $definition['bytes']) {
                souqna_dz_delete_attachments($result['attachment_ids']);
                return souqna_dz_error($definition['type'] === 'image' ? 'حجم الصورة يجب ألا يتجاوز 8MB.' : 'حجم الفيديو يجب ألا يتجاوز 25MB.', 413);
            }
            $checked = wp_check_filetype_and_ext($file['tmp_name'], $file['name'], $allowed_mimes);
            if (empty($checked['type']) || !in_array($checked['type'], $definition['mimes'], true)) {
                souqna_dz_delete_attachments($result['attachment_ids']);
                return souqna_dz_error($definition['type'] === 'image' ? 'نوع صورة غير مدعوم. استخدم JPG أو PNG أو WebP.' : 'نوع فيديو غير مدعوم. استخدم MP4 أو WebM.');
            }
            $file['type'] = $checked['type'];
            $attachment_id = media_handle_sideload($file, 0);
            if (is_wp_error($attachment_id)) {
                souqna_dz_delete_attachments($result['attachment_ids']);
                return souqna_dz_error('تعذّر حفظ الملف في مكتبة الوسائط. تحقق من صلاحيات التخزين وحدود الاستضافة.', 500);
            }
            $result['attachment_ids'][] = (int) $attachment_id;
            $url = wp_get_attachment_url($attachment_id);
            if ($definition['type'] === 'image') {
                $result['images'][] = $url;
            } else {
                $result['video'] = $url;
            }
        }
    }
    return $result;
}

function souqna_dz_submit_ad($request) {
    $allowed = souqna_dz_request_allowed($request);
    if (is_wp_error($allowed)) {
        return $allowed;
    }
    $data = $request->get_json_params();
    if (!is_array($data)) {
        $data = $request->get_body_params();
    }
    if (!is_array($data)) {
        $data = $request->get_params();
    }
    $file_params = $request->get_file_params();
    if (empty($file_params) && !empty($_FILES)) {
        $file_params = $_FILES;
    }
    if (!is_array($data) || !empty($data['website'])) {
        return souqna_dz_error('تعذّر إرسال الإعلان.');
    }
    $title = sanitize_text_field(isset($data['title']) ? $data['title'] : '');
    $description = sanitize_textarea_field(isset($data['description']) ? $data['description'] : '');
    $price_raw = preg_replace('/[^0-9]/', '', souqna_dz_ascii_digits(isset($data['price']) ? $data['price'] : ''));
    $price = $price_raw === '' ? -1 : (float) $price_raw;
    $category = sanitize_text_field(isset($data['category']) ? $data['category'] : '');
    $wilaya = sanitize_text_field(isset($data['wilaya']) ? $data['wilaya'] : '');
    $phone = souqna_dz_normalize_phone(isset($data['phone']) ? $data['phone'] : '');
    if (souqna_dz_text_length($title) < 4 || souqna_dz_text_length($title) > 120 || !in_array($category, souqna_dz_categories(), true) || !in_array($wilaya, souqna_dz_wilayas(), true) || !$phone || $price < 0 || $price > 1000000000000 || empty($data['consent'])) {
        return souqna_dz_error('تحقق من العنوان والسعر والقسم والولاية ورقم الهاتف والموافقة.');
    }

    $referrer_id = 0;
    $referral_code = sanitize_text_field(isset($data['referral']) ? $data['referral'] : '');
    if ($referral_code !== '') {
        $referrer_id = souqna_dz_find_referrer($referral_code);
        if (!$referrer_id) {
            return souqna_dz_error('رابط الإحالة غير صالح أو لم يعد نشطاً.');
        }
        if (souqna_dz_normalize_phone(get_post_meta($referrer_id, '_souqna_phone', true)) === $phone) {
            return souqna_dz_error('لا يمكن إحالة إعلان باستخدام رقم الهاتف نفسه.');
        }
    }

    $media = souqna_dz_upload_media($file_params);
    if (is_wp_error($media)) {
        return $media;
    }

    $post_id = wp_insert_post(wp_slash(array(
        'post_type' => 'souqna_ad',
        'post_status' => 'pending',
        'post_title' => $title,
        'post_content' => $description,
    )), true);
    if (is_wp_error($post_id)) {
        souqna_dz_delete_attachments($media['attachment_ids']);
        return souqna_dz_error('تعذّر حفظ الإعلان. حاول مرة أخرى.', 500);
    }

    foreach ($media['attachment_ids'] as $attachment_id) {
        wp_update_post(array('ID' => $attachment_id, 'post_parent' => (int) $post_id));
    }
    if (!empty($media['attachment_ids']) && !empty($media['images'])) {
        set_post_thumbnail($post_id, $media['attachment_ids'][0]);
    }

    $tracking_token = wp_generate_password(48, false, false);
    $new_referral_code = wp_generate_password(16, false, false);
    update_post_meta($post_id, '_souqna_price', (string) $price_raw);
    update_post_meta($post_id, '_souqna_category', $category);
    update_post_meta($post_id, '_souqna_wilaya', $wilaya);
    update_post_meta($post_id, '_souqna_phone', $phone);
    update_post_meta($post_id, '_souqna_images', $media['images']);
    update_post_meta($post_id, '_souqna_video', $media['video']);
    update_post_meta($post_id, '_souqna_media_ids', $media['attachment_ids']);
    update_post_meta($post_id, '_souqna_tracking_hash', hash('sha256', $tracking_token));
    update_post_meta($post_id, '_souqna_referral_code', $new_referral_code);
    update_post_meta($post_id, '_souqna_referred_by', $referrer_id ? (string) $referrer_id : '');
    souqna_dz_notify_event('ad.submitted', $post_id);

    return new WP_REST_Response(array(
        'id' => (int) $post_id,
        'status' => 'pending',
        'trackingToken' => $tracking_token,
        'referralCode' => $new_referral_code,
    ), 201);
}

function souqna_dz_list_ads() {
    $posts = get_posts(array('post_type' => 'souqna_ad', 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => 'date', 'order' => 'DESC'));
    $ads = array();
    foreach ($posts as $post) {
        $ads[] = array(
            'id' => (int) $post->ID,
            'title' => get_the_title($post),
            'description' => $post->post_content,
            'price' => (int) get_post_meta($post->ID, '_souqna_price', true),
            'category' => get_post_meta($post->ID, '_souqna_category', true),
            'wilaya' => get_post_meta($post->ID, '_souqna_wilaya', true),
            'phone' => get_post_meta($post->ID, '_souqna_phone', true),
            'images' => get_post_meta($post->ID, '_souqna_images', true) ?: array(),
            'video' => get_post_meta($post->ID, '_souqna_video', true) ?: '',
        );
    }
    return rest_ensure_response(array('ads' => $ads));
}

function souqna_dz_submission_status($request) {
    $token = sanitize_text_field($request['token']);
    if (strlen($token) < 32) {
        return souqna_dz_error('رابط المتابعة غير صالح.', 404);
    }
    $posts = get_posts(array(
        'post_type' => 'souqna_ad',
        'post_status' => array('pending', 'publish', 'souqna_rejected'),
        'numberposts' => 1,
        'fields' => 'ids',
        'meta_query' => array(array('key' => '_souqna_tracking_hash', 'value' => hash('sha256', $token), 'compare' => '=')),
    ));
    if (!$posts) {
        return souqna_dz_error('رابط المتابعة غير صالح.', 404);
    }
    $status = get_post_status($posts[0]);
    $status = $status === 'publish' ? 'approved' : ($status === 'souqna_rejected' ? 'rejected' : 'pending');
    return rest_ensure_response(array('status' => $status));
}

function souqna_dz_referral_stats($request) {
    $code = sanitize_text_field($request['code']);
    $owner_id = souqna_dz_find_referrer($code);
    if (!$owner_id) {
        return souqna_dz_error('رابط الإحالة غير صالح أو غير نشط.', 404);
    }
    $referred = get_posts(array(
        'post_type' => 'souqna_ad',
        'post_status' => array('pending', 'publish', 'souqna_rejected'),
        'numberposts' => -1,
        'fields' => 'ids',
        'meta_query' => array(array('key' => '_souqna_referred_by', 'value' => (string) $owner_id, 'compare' => '=')),
    ));
    $stats = array('total' => count($referred), 'approved' => 0, 'pending' => 0, 'rejected' => 0);
    foreach ($referred as $post_id) {
        $status = get_post_status($post_id);
        if ($status === 'publish') {
            $stats['approved']++;
        } elseif ($status === 'souqna_rejected') {
            $stats['rejected']++;
        } else {
            $stats['pending']++;
        }
    }
    return rest_ensure_response($stats);
}

function souqna_dz_add_meta_boxes() {
    add_meta_box('souqna-dz-details', 'تفاصيل إعلان سوقنا', 'souqna_dz_meta_box', 'souqna_ad', 'normal', 'high');
}
add_action('add_meta_boxes_souqna_ad', 'souqna_dz_add_meta_boxes');

function souqna_dz_meta_box($post) {
    wp_nonce_field('souqna_dz_save_ad', 'souqna_dz_nonce');
    $price = get_post_meta($post->ID, '_souqna_price', true);
    $category = get_post_meta($post->ID, '_souqna_category', true);
    $wilaya = get_post_meta($post->ID, '_souqna_wilaya', true);
    $phone = get_post_meta($post->ID, '_souqna_phone', true);
    $images = get_post_meta($post->ID, '_souqna_images', true);
    $video = get_post_meta($post->ID, '_souqna_video', true);
    echo '<p><label>السعر بالدينار<br><input type="number" min="0" name="souqna_price" value="' . esc_attr($price) . '" class="widefat"></label></p>';
    echo '<p><label>القسم<br><select name="souqna_category" class="widefat">';
    foreach (souqna_dz_categories() as $option) {
        echo '<option value="' . esc_attr($option) . '" ' . selected($category, $option, false) . '>' . esc_html($option) . '</option>';
    }
    echo '</select></label></p><p><label>الولاية<br><select name="souqna_wilaya" class="widefat">';
    foreach (souqna_dz_wilayas() as $option) {
        echo '<option value="' . esc_attr($option) . '" ' . selected($wilaya, $option, false) . '>' . esc_html($option) . '</option>';
    }
    echo '</select></label></p>';
    echo '<p><label>رقم الهاتف (ينشر عند الموافقة)<br><input type="text" name="souqna_phone" value="' . esc_attr($phone) . '" class="widefat"></label></p>';
    echo '<p><label>روابط الصور HTTPS — رابط بكل سطر<br><textarea name="souqna_images" rows="4" class="widefat">' . esc_textarea(implode("\n", is_array($images) ? $images : array())) . '</textarea></label></p>';
    if ($video) {
        echo '<p><strong>الفيديو المرفوع:</strong></p><video controls preload="metadata" style="max-width:420px;width:100%"><source src="' . esc_url($video) . '"></video>';
    }
    echo '<p><small>كود الإحالة: ' . esc_html(get_post_meta($post->ID, '_souqna_referral_code', true)) . '</small></p>';
}

function souqna_dz_save_ad($post_id) {
    if (!isset($_POST['souqna_dz_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['souqna_dz_nonce'])), 'souqna_dz_save_ad')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['souqna_price'])) {
        update_post_meta($post_id, '_souqna_price', preg_replace('/[^0-9]/', '', souqna_dz_ascii_digits(wp_unslash($_POST['souqna_price']))));
    }
    foreach (array('category' => 'souqna_category', 'wilaya' => 'souqna_wilaya') as $key => $field) {
        if (isset($_POST[$field])) {
            $value = sanitize_text_field(wp_unslash($_POST[$field]));
            $options = $key === 'category' ? souqna_dz_categories() : souqna_dz_wilayas();
            if (in_array($value, $options, true)) {
                update_post_meta($post_id, '_souqna_' . $key, $value);
            }
        }
    }
    if (isset($_POST['souqna_phone'])) {
        $phone = souqna_dz_normalize_phone(wp_unslash($_POST['souqna_phone']));
        if ($phone) {
            update_post_meta($post_id, '_souqna_phone', $phone);
        }
    }
    if (isset($_POST['souqna_images'])) {
        $images = array();
        $lines = preg_split('/\r\n|\r|\n/', wp_unslash($_POST['souqna_images']));
        foreach (array_slice($lines, 0, 4) as $line) {
            $image = esc_url_raw(trim($line));
            if ($image && strtolower((string) wp_parse_url($image, PHP_URL_SCHEME)) === 'https') {
                $images[] = $image;
            }
        }
        update_post_meta($post_id, '_souqna_images', $images);
    }
}
add_action('save_post_souqna_ad', 'souqna_dz_save_ad');

function souqna_dz_reject_action() {
    $post_id = isset($_GET['post_id']) ? absint($_GET['post_id']) : 0;
    if (!$post_id || !current_user_can('edit_post', $post_id) || !wp_verify_nonce(isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '', 'souqna_dz_reject_' . $post_id)) {
        wp_die('غير مصرح.');
    }
    wp_update_post(array('ID' => $post_id, 'post_status' => 'souqna_rejected'));
    wp_safe_redirect(admin_url('edit.php?post_type=souqna_ad'));
    exit;
}
add_action('admin_post_souqna_dz_reject', 'souqna_dz_reject_action');

function souqna_dz_row_actions($actions, $post) {
    if ($post->post_type === 'souqna_ad' && $post->post_status !== 'souqna_rejected') {
        $url = wp_nonce_url(admin_url('admin-post.php?action=souqna_dz_reject&post_id=' . $post->ID), 'souqna_dz_reject_' . $post->ID);
        $actions['souqna_reject'] = '<a href="' . esc_url($url) . '" style="color:#a22">رفض الإعلان</a>';
    }
    return $actions;
}
add_filter('post_row_actions', 'souqna_dz_row_actions', 10, 2);

function souqna_dz_admin_columns($columns) {
    $columns['souqna_price'] = 'السعر';
    $columns['souqna_category'] = 'القسم';
    $columns['souqna_wilaya'] = 'الولاية';
    return $columns;
}
add_filter('manage_souqna_ad_posts_columns', 'souqna_dz_admin_columns');

function souqna_dz_admin_column_content($column, $post_id) {
    $keys = array('souqna_price' => '_souqna_price', 'souqna_category' => '_souqna_category', 'souqna_wilaya' => '_souqna_wilaya');
    if (isset($keys[$column])) {
        $value = get_post_meta($post_id, $keys[$column], true);
        echo esc_html($column === 'souqna_price' ? number_format_i18n((int) $value) . ' دج' : $value);
    }
}
add_action('manage_souqna_ad_posts_custom_column', 'souqna_dz_admin_column_content', 10, 2);


function souqna_dz_register_import_page() {
    add_submenu_page('edit.php?post_type=souqna_ad', 'استيراد الإعلانات من CSV', 'استيراد CSV', 'manage_options', 'souqna-dz-import', 'souqna_dz_import_page');
}
add_action('admin_menu', 'souqna_dz_register_import_page');

function souqna_dz_import_result_key() {
    return 'souqna_dz_csv_result_' . get_current_user_id();
}

function souqna_dz_import_redirect($result) {
    set_transient(souqna_dz_import_result_key(), $result, 5 * MINUTE_IN_SECONDS);
    wp_safe_redirect(admin_url('edit.php?post_type=souqna_ad&page=souqna-dz-import'));
    exit;
}

function souqna_dz_import_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $result = get_transient(souqna_dz_import_result_key());
    if ($result) {
        delete_transient(souqna_dz_import_result_key());
        $class = !empty($result['ok']) ? 'notice-success' : 'notice-error';
        echo '<div class="notice ' . esc_attr($class) . '"><p>' . esc_html($result['message']) . '</p>';
        if (!empty($result['errors'])) {
            echo '<ul>';
            foreach ($result['errors'] as $error) {
                echo '<li>' . esc_html($error) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';
    }
    $template_url = wp_nonce_url(admin_url('admin-post.php?action=souqna_dz_download_csv_template'), 'souqna_dz_download_csv_template');
    echo '<div class="wrap"><h1>استيراد الإعلانات من CSV</h1>';
    echo '<p>ارفع ملف CSV بترميز UTF-8. الأعمدة المطلوبة: <code>title,description,price,category,wilaya,phone</code>. يجب كتابة القسم والولاية كما يظهران في الموقع. يمكنك تنزيل قالب فارغ للبدء.</p>';
    echo '<p><a class="button" href="' . esc_url($template_url) . '">تنزيل قالب CSV</a> الحد الأقصى 2 ميغابايت و200 إعلان لكل مرة. لا يدعم الاستيراد الصور أو الفيديو حالياً.</p>';
    echo '<details><summary>الأقسام والولايات المقبولة</summary><p><strong>الأقسام:</strong> ' . esc_html(implode('، ', souqna_dz_categories())) . '</p><p><strong>الولايات:</strong> ' . esc_html(implode('، ', souqna_dz_wilayas())) . '</p></details>';
    echo '<p><strong>للحماية:</strong> ستُضاف الإعلانات بحالة «قيد المراجعة» ولن تظهر للزوار قبل موافقتك. لا تستورد بيانات أو أرقام هواتف إلا إذا كان لديك إذن باستخدامها.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" enctype="multipart/form-data">';
    wp_nonce_field('souqna_dz_import_csv');
    echo '<input type="hidden" name="action" value="souqna_dz_import_csv">';
    echo '<p><label for="souqna-dz-csv"><strong>اختر ملف CSV</strong></label><br><input id="souqna-dz-csv" type="file" name="souqna_csv" accept=".csv,text/csv" required></p>';
    echo '<p><label><input type="checkbox" name="souqna_data_permission" value="1" required> أؤكد أنني مخوّل باستخدام هذه البيانات ونشر أرقام الاتصال بعد مراجعة الإعلانات.</label></p>';
    echo '<p><button type="submit" class="button button-primary">استيراد للمراجعة</button></p></form></div>';
}

function souqna_dz_download_csv_template() {
    if (!current_user_can('manage_options') || !check_admin_referer('souqna_dz_download_csv_template')) {
        wp_die('غير مصرح.');
    }
    $path = SOUQNA_DZ_DIR . 'assets/import-template.csv';
    if (!is_readable($path)) {
        wp_die('تعذّر العثور على قالب CSV.');
    }
    nocache_headers();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="souqna-dz-import-template.csv"');
    readfile($path);
    exit;
}
add_action('admin_post_souqna_dz_download_csv_template', 'souqna_dz_download_csv_template');

function souqna_dz_import_csv_action() {
    if (!current_user_can('manage_options')) {
        wp_die('غير مصرح.');
    }
    check_admin_referer('souqna_dz_import_csv');
    if (empty($_POST['souqna_data_permission']) || empty($_FILES['souqna_csv'])) {
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'اختر ملفاً وأكد صلاحية استخدام البيانات.'));
    }
    $file = $_FILES['souqna_csv'];
    if (!isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK || empty($file['tmp_name']) || (int) $file['size'] > 2 * MB_IN_BYTES) {
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'تعذّر قراءة الملف. تأكد أن حجمه لا يتجاوز 2 ميغابايت.'));
    }
    $handle = fopen($file['tmp_name'], 'rb');
    if (!$handle) {
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'تعذّر فتح ملف CSV.'));
    }
    $headers = fgetcsv($handle, 1000000, ',', '"', '');
    if (!is_array($headers)) {
        fclose($handle);
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'الملف فارغ أو ليس CSV صالحاً.'));
    }
    $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
    $headers = array_map(function ($header) { return strtolower(trim((string) $header)); }, $headers);
    $required = array('title', 'description', 'price', 'category', 'wilaya', 'phone');
    if (array_diff($required, $headers) || count($headers) !== count(array_unique($headers))) {
        fclose($handle);
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'أعمدة الملف غير مطابقة للقالب. نزّل القالب ولا تغيّر أسماء الأعمدة.'));
    }
    $column_indexes = array_flip($headers);
    $rows = array();
    $errors = array();
    $seen = array();
    $line = 1;
    while (($values = fgetcsv($handle, 1000000, ',', '"', '')) !== false) {
        $line++;
        if (count($values) === 1 && trim((string) $values[0]) === '') {
            continue;
        }
        if (count($rows) + count($errors) >= 200) {
            $errors[] = 'الملف يتجاوز الحد الأقصى: 200 إعلان.';
            break;
        }
        if (count($values) > count($headers)) {
            $errors[] = 'السطر ' . $line . ': عدد الخانات لا يطابق عناوين الأعمدة.';
            continue;
        }
        $values = array_pad($values, count($headers), '');
        $record = array();
        foreach ($required as $field) {
            $record[$field] = isset($values[$column_indexes[$field]]) ? trim((string) $values[$column_indexes[$field]]) : '';
        }
        $title = sanitize_text_field($record['title']);
        $description = sanitize_textarea_field($record['description']);
        $price_digits = preg_replace('/[^0-9]/', '', souqna_dz_ascii_digits($record['price']));
        $price = $price_digits === '' ? -1 : (float) $price_digits;
        $category = sanitize_text_field($record['category']);
        $wilaya = sanitize_text_field($record['wilaya']);
        $phone = souqna_dz_normalize_phone($record['phone']);
        $row_errors = array();
        if (souqna_dz_text_length($title) < 4 || souqna_dz_text_length($title) > 120) {
            $row_errors[] = 'العنوان يجب أن يكون بين 4 و120 حرفاً';
        }
        if (souqna_dz_text_length($description) > 3000) {
            $row_errors[] = 'الوصف يتجاوز 3000 حرف';
        }
        if ($price < 0 || $price > 1000000000000) {
            $row_errors[] = 'السعر غير صالح';
        }
        if (!in_array($category, souqna_dz_categories(), true)) {
            $row_errors[] = 'القسم غير مطابق للقائمة';
        }
        if (!in_array($wilaya, souqna_dz_wilayas(), true)) {
            $row_errors[] = 'الولاية غير مطابقة للقائمة';
        }
        if (!$phone) {
            $row_errors[] = 'رقم الهاتف غير صالح';
        }
        $fingerprint = hash('sha256', function_exists('mb_strtolower') ? mb_strtolower($title, 'UTF-8') . '|' . $phone : strtolower($title) . '|' . $phone);
        if (isset($seen[$fingerprint])) {
            $row_errors[] = 'إعلان مكرر داخل الملف';
        }
        if ($row_errors) {
            $errors[] = 'السطر ' . $line . ': ' . implode('، ', $row_errors) . '.';
            continue;
        }
        $seen[$fingerprint] = true;
        $rows[] = array('line' => $line, 'title' => $title, 'description' => $description, 'price' => $price_digits, 'category' => $category, 'wilaya' => $wilaya, 'phone' => $phone, 'fingerprint' => $fingerprint);
    }
    fclose($handle);
    if (!$rows && !$errors) {
        $errors[] = 'لا توجد إعلانات في الملف.';
    }
    foreach ($rows as $row) {
        $duplicates = get_posts(array(
            'post_type' => 'souqna_ad',
            'post_status' => array('pending', 'publish', 'draft', 'private', 'future', 'souqna_rejected'),
            'numberposts' => 1,
            'fields' => 'ids',
            'meta_query' => array(array('key' => '_souqna_csv_fingerprint', 'value' => $row['fingerprint'], 'compare' => '=')),
        ));
        if ($duplicates) {
            $errors[] = 'السطر ' . $row['line'] . ': إعلان سبق استيراده إلى الموقع.';
        }
    }
    if ($errors) {
        souqna_dz_import_redirect(array('ok' => false, 'message' => 'لم يُستورد أي إعلان. أصلح الأخطاء ثم ارفع الملف مجدداً.', 'errors' => array_slice($errors, 0, 30)));
    }
    $imported = 0;
    foreach ($rows as $row) {
        $post_id = wp_insert_post(wp_slash(array('post_type' => 'souqna_ad', 'post_status' => 'pending', 'post_title' => $row['title'], 'post_content' => $row['description'])), true);
        if (is_wp_error($post_id)) {
            $errors[] = 'توقف الاستيراد بعد ' . $imported . ' إعلان بسبب خطأ في حفظ البيانات.';
            break;
        }
        update_post_meta($post_id, '_souqna_price', $row['price']);
        update_post_meta($post_id, '_souqna_category', $row['category']);
        update_post_meta($post_id, '_souqna_wilaya', $row['wilaya']);
        update_post_meta($post_id, '_souqna_phone', $row['phone']);
        update_post_meta($post_id, '_souqna_images', array());
        update_post_meta($post_id, '_souqna_video', '');
        update_post_meta($post_id, '_souqna_csv_fingerprint', $row['fingerprint']);
        update_post_meta($post_id, '_souqna_referral_code', wp_generate_password(16, false, false));
        update_post_meta($post_id, '_souqna_referred_by', '');
        $imported++;
    }
    $message = $errors ? 'تم استيراد ' . $imported . ' إعلان، وتوقف الاستيراد بسبب خطأ داخلي.' : 'تم استيراد ' . $imported . ' إعلاناً إلى قائمة المراجعة. لم تُنشر الإعلانات تلقائياً.';
    souqna_dz_import_redirect(array('ok' => !$errors, 'message' => $message));
}
add_action('admin_post_souqna_dz_import_csv', 'souqna_dz_import_csv_action');


function souqna_dz_notification_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $result_key = 'souqna_dz_notification_result_' . get_current_user_id();
    $notice = get_transient($result_key);
    if ($notice) {
        delete_transient($result_key);
        echo '<div class="notice ' . (!empty($notice['ok']) ? 'notice-success' : 'notice-error') . '"><p>' . esc_html($notice['message']) . '</p></div>';
    }
    $email = get_option('souqna_dz_notification_email', get_option('admin_email'));
    $webhook_url = get_option('souqna_dz_webhook_url', '');
    $webhook_secret = get_option('souqna_dz_webhook_secret', '');
    echo '<div class="wrap"><h1>إشعارات سوقنا</h1>';
    echo '<p>تصل الإشعارات إلى مدير الموقع فقط، ولا تُرسل رسائل تلقائية إلى البائعين. أحداث البيع غير متاحة حالياً لعدم وجود نظام دفع أو طلبات.</p>';
    echo '<p>الأحداث المدعومة: إعلان جديد أُرسل للمراجعة، إعلان نُشر، وإعلان رُفض. لا يُرسل رقم الهاتف أو وصف الإعلان إلى Webhook.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    wp_nonce_field('souqna_dz_save_notification_settings');
    echo '<input type="hidden" name="action" value="souqna_dz_save_notification_settings">';
    echo '<table class="form-table"><tr><th scope="row"><label for="souqna-notify-email">بريد الإشعارات</label></th><td><input id="souqna-notify-email" type="email" class="regular-text" name="souqna_notification_email" value="' . esc_attr($email) . '"><p class="description">يُرسل بريد عند الإعلان الجديد وعند نشره أو رفضه. اتركه فارغاً لتعطيل إشعارات البريد. يعتمد الإرسال على إعداد البريد في استضافتك.</p></td></tr>';
    echo '<tr><th scope="row"><label for="souqna-webhook-url">رابط Webhook (اختياري)</label></th><td><input id="souqna-webhook-url" type="url" class="large-text" name="souqna_webhook_url" value="' . esc_attr($webhook_url) . '" placeholder="https://..." dir="ltr"><p class="description">رابط HTTPS من Zapier أو IFTTT أو خادمك. اتركه فارغاً لتعطيل الإرسال الخارجي.</p></td></tr>';
    echo '<tr><th scope="row">مفتاح التوقيع</th><td><input type="text" class="large-text code" readonly value="' . esc_attr($webhook_secret) . '" dir="ltr"><p class="description">يُرسل كتوقيع HMAC-SHA256 في الترويسة <code>X-Souqna-Signature</code> كي يتحقق الطرف المستقبل من مصدر الطلب. لا تشاركه علناً.</p><label><input type="checkbox" name="souqna_regenerate_webhook_secret" value="1"> إنشاء مفتاح جديد (يعطّل التحقق بالمفتاح القديم)</label></td></tr></table>';
    submit_button('حفظ الإعدادات');
    echo '</form></div>';
}

function souqna_dz_register_notification_settings_page() {
    add_submenu_page('edit.php?post_type=souqna_ad', 'إعدادات إشعارات سوقنا', 'إعدادات الإشعارات', 'manage_options', 'souqna-dz-notifications', 'souqna_dz_notification_settings_page');
}
add_action('admin_menu', 'souqna_dz_register_notification_settings_page');


function souqna_dz_review_guide_page() {
    if (!current_user_can('edit_posts')) {
        return;
    }
    echo '<div class="wrap"><h1>دليل مراجعة إعلانات سوقنا</h1>';
    echo '<p>استخدم هذه القائمة قبل النشر. الموافقة تعني أن الإعلان راجعه المشرف وفق هذه الإرشادات؛ ولا تعني توثيق هوية البائع أو ضمان السلعة أو الصفقة.</p>';
    echo '<h2>قائمة المراجعة</h2><ol>';
    echo '<li><strong>العنوان والوصف:</strong> هل يصفان السلعة أو الخدمة بوضوح ومن دون ادعاءات مضللة أو معلومات شخصية غير لازمة؟</li>';
    echo '<li><strong>السعر والتصنيف:</strong> هل السعر مفهوم، والقسم والولاية مناسبين لمحتوى الإعلان؟</li>';
    echo '<li><strong>الاتصال والخصوصية:</strong> هل يبدو رقم الهاتف صالحاً، وهل وافق صاحبه على نشره؟ سيظهر للزوار بعد نشر الإعلان.</li>';
    echo '<li><strong>الوسائط:</strong> هل الصور والفيديو ذات صلة، ويبدو أن المرسل يملك حق نشرها؟ ارفض المواد غير المناسبة أو المضللة، أو الصور المعدلة بالذكاء الاصطناعي إذا كانت تغيّر شكل السلعة أو لونها أو حالتها.</li>';
    echo '<li><strong>السلامة والمشروعية:</strong> لا تنشر محتوى احتيالياً أو محظوراً أو عروضاً تدّعي ضماناً غير مثبت. عند الشك، لا توافق قبل التحقق.</li>';
    echo '</ol><h2>اتخاذ القرار</h2><ul>';
    echo '<li>انشر الإعلان إذا كانت معلوماته واضحة ومناسبة، وحرّر حقول الإعلان عند الحاجة قبل النشر.</li>';
    echo '<li>استخدم إجراء <strong>رفض الإعلان</strong> إذا كان المحتوى غير مناسب أو لا يمكن التحقق من صلاحية نشره.</li>';
    echo '<li>لا تطلب أو تخزّن وثائق هوية في وصف الإعلان أو ملاحظاته. لا يعالج سوقنا المدفوعات أو التوصيل، ولا يضمن إتمام البيع.</li>';
    echo '</ul><p><a class="button button-primary" href="' . esc_url(admin_url('edit.php?post_type=souqna_ad')) . '">فتح قائمة الإعلانات</a></p></div>';
}

function souqna_dz_register_review_guide_page() {
    add_submenu_page('edit.php?post_type=souqna_ad', 'دليل مراجعة الإعلانات', 'دليل المراجعة', 'edit_posts', 'souqna-dz-review-guide', 'souqna_dz_review_guide_page');
}
add_action('admin_menu', 'souqna_dz_register_review_guide_page');

function souqna_dz_save_notification_settings() {
    if (!current_user_can('manage_options')) {
        wp_die('غير مصرح.');
    }
    check_admin_referer('souqna_dz_save_notification_settings');
    $email_value = isset($_POST['souqna_notification_email']) && is_string($_POST['souqna_notification_email']) ? wp_unslash($_POST['souqna_notification_email']) : '';
    $email = sanitize_email($email_value);
    if ($email !== '' && !is_email($email)) {
        set_transient('souqna_dz_notification_result_' . get_current_user_id(), array('ok' => false, 'message' => 'صيغة البريد الإلكتروني غير صالحة.'), 60);
        wp_safe_redirect(admin_url('edit.php?post_type=souqna_ad&page=souqna-dz-notifications'));
        exit;
    }
    $webhook_value = isset($_POST['souqna_webhook_url']) && is_string($_POST['souqna_webhook_url']) ? wp_unslash($_POST['souqna_webhook_url']) : '';
    $webhook_url = esc_url_raw(trim($webhook_value));
    if ($webhook_url !== '' && (strtolower((string) wp_parse_url($webhook_url, PHP_URL_SCHEME)) !== 'https' || !wp_http_validate_url($webhook_url))) {
        set_transient('souqna_dz_notification_result_' . get_current_user_id(), array('ok' => false, 'message' => 'أدخل رابط HTTPS صالحاً ومتاحاً من الإنترنت، أو اترك الحقل فارغاً.'), 60);
        wp_safe_redirect(admin_url('edit.php?post_type=souqna_ad&page=souqna-dz-notifications'));
        exit;
    }
    update_option('souqna_dz_notification_email', $email, false);
    update_option('souqna_dz_webhook_url', $webhook_url, false);
    $secret = get_option('souqna_dz_webhook_secret', '');
    if ($secret === '' || !empty($_POST['souqna_regenerate_webhook_secret'])) {
        $secret = wp_generate_password(64, false, false);
        update_option('souqna_dz_webhook_secret', $secret, false);
    }
    set_transient('souqna_dz_notification_result_' . get_current_user_id(), array('ok' => true, 'message' => 'تم حفظ إعدادات الإشعارات.'), 60);
    wp_safe_redirect(admin_url('edit.php?post_type=souqna_ad&page=souqna-dz-notifications'));
    exit;
}
add_action('admin_post_souqna_dz_save_notification_settings', 'souqna_dz_save_notification_settings');

function souqna_dz_notification_event_label($event) {
    $labels = array('ad.submitted' => 'إعلان جديد قيد المراجعة', 'ad.approved' => 'تم نشر إعلان', 'ad.rejected' => 'تم رفض إعلان', 'integration.test' => 'اختبار تكامل سوقنا');
    return isset($labels[$event]) ? $labels[$event] : 'تحديث إعلان';
}

function souqna_dz_notify_event($event, $post_id = 0) {
    $admin_email = get_option('souqna_dz_notification_email', get_option('admin_email'));
    $label = souqna_dz_notification_event_label($event);
    if ($admin_email && is_email($admin_email)) {
        $subject = '[سوقنا DZ] ' . $label;
        $body = $label . "\n";
        if ($post_id) {
            $body .= 'رقم الإعلان: ' . (int) $post_id . "\n";
            $body .= 'الحالة: ' . sanitize_text_field((string) get_post_status($post_id)) . "\n";
            $body .= 'فتح الإعلان في لوحة الإدارة: ' . admin_url('post.php?post=' . (int) $post_id . '&action=edit') . "\n";
        }
        $body .= "\nلم تُضمّن أرقام الهواتف أو بيانات المرسل في هذا الإشعار.";
        wp_mail($admin_email, $subject, $body);
    }

    $webhook_url = get_option('souqna_dz_webhook_url', '');
    $secret = get_option('souqna_dz_webhook_secret', '');
    if (!$webhook_url || !$secret || !wp_http_validate_url($webhook_url) || strtolower((string) wp_parse_url($webhook_url, PHP_URL_SCHEME)) !== 'https') {
        return;
    }
    $payload = array(
        'event' => $event,
        'timestamp' => gmdate('c'),
        'site_url' => home_url('/'),
        'ad' => $post_id ? array(
            'id' => (int) $post_id,
            'status' => sanitize_text_field((string) get_post_status($post_id)),
            'edit_url' => admin_url('post.php?post=' . (int) $post_id . '&action=edit'),
        ) : null,
    );
    $body = wp_json_encode($payload);
    if (!is_string($body)) {
        return;
    }
    $signature = 'sha256=' . hash_hmac('sha256', $body, $secret);
    wp_safe_remote_post($webhook_url, array(
        'method' => 'POST',
        'timeout' => 3,
        'blocking' => false,
        'redirection' => 0,
        'headers' => array(
            'Content-Type' => 'application/json; charset=utf-8',
            'X-Souqna-Event' => $event,
            'X-Souqna-Signature' => $signature,
            'X-Souqna-Delivery' => wp_generate_uuid4(),
        ),
        'body' => $body,
        'data_format' => 'body',
    ));
}

function souqna_dz_notify_status_change($new_status, $old_status, $post) {
    if (!$post || $post->post_type !== 'souqna_ad' || $old_status !== 'pending') {
        return;
    }
    if ($new_status === 'publish') {
        souqna_dz_notify_event('ad.approved', $post->ID);
    } elseif ($new_status === 'souqna_rejected') {
        souqna_dz_notify_event('ad.rejected', $post->ID);
    }
}
add_action('transition_post_status', 'souqna_dz_notify_status_change', 10, 3);

function souqna_dz_resources() {
    return array(
        array('category'=>'دليل البيع','icon'=>'✎','title'=>'إعلان واضح يبيع أسرع','text'=>'اكتب الموديل والحالة والسعر والولاية بوضوح. استخدم صوراً حقيقية وأظهر أي عيب مهم.'),
        array('category'=>'الذكاء الاصطناعي','icon'=>'✦','title'=>'اكتب وصفاً بمساعدة AI','text'=>'اطلب ترتيب المعلومات فقط، ولا تسمح للأداة باختراع مزايا أو ضمانات. لا تدخل بيانات زبائنك في أدوات عامة.'),
        array('category'=>'أدوات البائع','icon'=>'▦','title'=>'عدة رقمية بسيطة للبائع','text'=>'نظّم صور المنتجات والطلبات في مجلد وجدول بسيطين. ابدأ بالأدوات التي تعرفها قبل الاشتراك بخدمات مدفوعة.'),
        array('category'=>'العروض والشفافية','icon'=>'٪','title'=>'تحقق من العرض قبل الاشتراك','text'=>'راجع الموقع الرسمي وتاريخ الانتهاء وسعر التجديد والعملة وشروط الإلغاء. يجب الإفصاح عن الروابط التابعة.'),
    );
}

function souqna_dz_shortcode() {
    $followup = isset($_GET['souqna_followup']) && sanitize_text_field(wp_unslash($_GET['souqna_followup'])) === '1';
    $token = $followup && isset($_GET['token']) ? sanitize_text_field(wp_unslash($_GET['token'])) : '';
    $code = $followup && isset($_GET['code']) ? sanitize_text_field(wp_unslash($_GET['code'])) : '';
    $posts = get_posts(array('post_type'=>'souqna_ad','post_status'=>'publish','numberposts'=>100,'orderby'=>'date','order'=>'DESC'));
    $ads = array();
    foreach ($posts as $post) {
        $ads[] = array(
            'title' => get_the_title($post),
            'description' => $post->post_content,
            'price' => (int) get_post_meta($post->ID, '_souqna_price', true),
            'category' => get_post_meta($post->ID, '_souqna_category', true),
            'wilaya' => get_post_meta($post->ID, '_souqna_wilaya', true),
            'phone' => get_post_meta($post->ID, '_souqna_phone', true),
            'images' => get_post_meta($post->ID, '_souqna_images', true) ?: array(),
            'video' => get_post_meta($post->ID, '_souqna_video', true) ?: '',
        );
    }
    if (!$ads) {
        $ads = array(
            array('title'=>'سيارة رونو كليو 4 نظيفة','description'=>'مثال توضيحي فقط','price'=>2450000,'category'=>'سيارات و مركبات','wilaya'=>'الجزائر','phone'=>'','images'=>array(),'demo'=>true),
            array('title'=>'شقة جميلة للبيع في وسط المدينة','description'=>'مثال توضيحي فقط','price'=>12500000,'category'=>'عقارات','wilaya'=>'وهران','phone'=>'','images'=>array(),'demo'=>true),
            array('title'=>'هاتف بحالة ممتازة','description'=>'مثال توضيحي فقط','price'=>85000,'category'=>'هواتف و أكسسوارات','wilaya'=>'تلمسان','phone'=>'','images'=>array(),'demo'=>true),
            array('title'=>'حاسوب محمول للعمل والدراسة','description'=>'مثال توضيحي فقط','price'=>72000,'category'=>'إعلام آلي','wilaya'=>'سطيف','phone'=>'','images'=>array(),'demo'=>true),
        );
    }
    $payload = array('ads'=>$ads, 'categories'=>souqna_dz_categories(), 'wilayas'=>souqna_dz_wilayas());
    ob_start();
    ?>
    <div class="souqna-page" dir="rtl" lang="ar" data-followup="<?php echo $followup ? '1' : '0'; ?>" data-token="<?php echo esc_attr($token); ?>" data-code="<?php echo esc_attr($code); ?>">
      <header class="sq-header"><div class="sq-wrap sq-nav"><a class="sq-logo" href="<?php echo esc_url(home_url('/')); ?>"><span class="sq-mark">◈</span><span>سوقنا<small>SOUQNA DZ</small></span></a><nav aria-label="التنقل الرئيسي"><a href="#categories">التصنيفات</a><a href="#digital">الأدلة الرقمية</a><a href="#listings">الإعلانات</a><a href="#seller-funnel">للبائعين</a><a href="#invite">ادعُ نشاطاً</a></nav><a class="sq-primary" href="#submit">＋ أضف إعلانك</a></div></header>
      <main>
      <?php if ($followup) : ?>
        <section class="sq-followup sq-wrap"><span class="sq-overline">تحديثات إعلانك</span><h1>تابع حالة إعلانك</h1><p>يُراجع فريق سوقنا كل إعلان قبل نشره. احتفظ بهذه الصفحة للعودة إلى آخر تحديث.</p><div class="sq-status" aria-live="polite"><span id="sq-status-mark">…</span><div><strong id="sq-status-title">جارٍ التحقق…</strong><p id="sq-status-message">نجيبلك آخر تحديث.</p></div></div><section class="sq-referral" id="sq-referral" hidden><span class="sq-overline">ساعد بائعاً آخر</span><h2>شارك رابط الإحالة الخاص بك</h2><p>تظهر الإحصاءات بعد مراجعة الإعلانات المُحالة. لا توجد عمولات أو مكافآت آلية حالياً.</p><div class="sq-copy-row"><input id="sq-referral-link" readonly><button type="button" id="sq-copy">نسخ الرابط</button></div><div class="sq-stats"><div><b id="sq-total">—</b><span>الإجمالي</span></div><div><b id="sq-pending">—</b><span>قيد المراجعة</span></div><div><b id="sq-approved">—</b><span>منشور</span></div></div></section><div class="sq-follow-links"><a href="<?php echo esc_url(home_url('/')); ?>">العودة إلى سوقنا</a><a href="<?php echo esc_url(get_permalink()); ?>#submit">إرسال إعلان آخر</a></div></section>
      <?php else : ?>
        <section class="sq-hero"><div class="sq-wrap sq-hero-inner"><div><span class="sq-overline">السوق الجزائري بين يديك</span><h1>كل واش تحتاج،<br><em>تلقاه في سوقنا.</em></h1><p>بيع، شري، واكتشف فرص قريبة ليك.<br>وتعلّم كيف تعرض منتجك وتختار أدواتك الرقمية.</p><div class="sq-hero-actions"><a class="sq-primary" href="#listings">اكتشف الإعلانات <span>←</span></a><a class="sq-secondary" href="#seller-funnel">أضف إعلانك</a></div></div><div class="sq-hero-art" aria-hidden="true"><span>🚙</span><b>لقاها في سوقنا</b><small>من كل ولاية، لكل الجزائر</small><i>✦</i></div></div></section>
        <section class="sq-search sq-wrap"><form id="sq-search-form"><label>عن ماذا تبحث؟<input id="sq-query" type="search" placeholder="سيارة، هاتف، منزل..."></label><label>القسم<select id="sq-category-select"><option value="">كل الأقسام</option><?php foreach (souqna_dz_categories() as $category) : ?><option><?php echo esc_html($category); ?></option><?php endforeach; ?></select></label><label>الولاية<select id="sq-wilaya"><option value="">كل الولايات</option><?php foreach (souqna_dz_wilayas() as $wilaya) : ?><option><?php echo esc_html($wilaya); ?></option><?php endforeach; ?></select></label><button class="sq-primary" type="submit">ابحث الآن</button></form></section>
        <section class="sq-section sq-wrap" id="categories"><div class="sq-section-head"><div><span class="sq-overline">تصفح بكل سهولة</span><h2>واش راك تبحث؟</h2></div></div><div class="sq-category-grid" id="sq-category-grid"></div></section>
        <section class="sq-listings" id="listings"><div class="sq-wrap"><div class="sq-section-head"><div><span class="sq-overline">اكتشف سوقنا</span><h2>إعلانات قد تهمك</h2><p>إذا لم توجد إعلانات حقيقية بعد، نعرض أمثلة توضيحية موسومة بوضوح.</p></div><span id="sq-count" aria-live="polite"></span></div><div class="sq-filters" id="sq-filters"></div><div class="sq-listing-grid" id="sq-listings"></div><p id="sq-empty" class="sq-empty" hidden>ما لقيناش نتائج مطابقة. جرّب بحثاً آخر.</p></div></section>
        <section class="sq-seo-content sq-wrap" id="local-guide">
          <span class="sq-overline">دليل البحث والنشر</span>
          <h2>سوق إعلانات محلية في الجزائر حسب الولاية والقسم</h2>
          <p>سوقنا DZ مساحة للبحث عن إعلانات السلع والخدمات المحلية في الجزائر، أو إرسال إعلان ليُراجع قبل نشره. استخدم مرشحي القسم والولاية للعثور على النتائج المنشورة المطابقة؛ القوائم أدناه توضح خيارات البحث ولا تعني أن إعلاناً متاحاً في كل قسم أو ولاية.</p>
          <div class="sq-seo-quicklinks">
            <a href="<?php echo esc_url(add_query_arg(array('sq_category' => 'سيارات و مركبات', 'sq_wilaya' => 'تلمسان'), get_permalink()) . '#listings'); ?>">ابحث عن سيارات في تلمسان</a>
            <a href="<?php echo esc_url(add_query_arg(array('sq_category' => 'عقارات', 'sq_wilaya' => 'وهران'), get_permalink()) . '#listings'); ?>">ابحث عن عقارات في وهران</a>
            <a href="<?php echo esc_url(add_query_arg(array('sq_category' => 'هواتف و أكسسوارات', 'sq_wilaya' => 'الجزائر'), get_permalink()) . '#listings'); ?>">ابحث عن هواتف في الجزائر</a>
          </div>
          <div class="sq-seo-columns">
            <div><h3>الأقسام المتاحة للبحث</h3><p><?php echo esc_html(implode('، ', souqna_dz_categories())); ?></p></div>
            <div><h3>ولايات البحث</h3><details><summary>عرض الولايات المدعومة</summary><p><?php echo esc_html(implode('، ', souqna_dz_wilayas())); ?></p></details></div>
          </div>
          <h3>أسئلة شائعة عن سوقنا</h3>
          <div class="sq-seo-faq"><?php foreach (souqna_dz_seo_faqs() as $faq) : ?><details><summary><?php echo esc_html($faq['question']); ?></summary><p><?php echo esc_html($faq['answer']); ?></p></details><?php endforeach; ?></div>
        </section>
        <section class="sq-seller-funnel" id="seller-funnel">
          <div class="sq-wrap">
            <span class="sq-overline">مسار البائع في سوقنا</span>
            <h2>ابدأ بإعلان واضح، وتابع مراجعته خطوة بخطوة</h2>
            <p class="sq-seller-intro">أرسل معلومات سلعتك أو خدمتك، وحدد القسم والولاية ليسهل على الزوار البحث عنها. لا نعد بعدد مشاهدات أو بعملية بيع؛ فالنتيجة تعتمد على الإعلان واهتمام المشترين.</p>
            <div class="sq-seller-steps">
              <article><span>01</span><h3>جهّز التفاصيل</h3><p>اكتب عنواناً دقيقاً وسعراً ووصفاً صادقاً، واختر القسم والولاية الصحيحين. استخدم صوراً حقيقية للسلعة تملكها أو لديك إذن باستخدامها؛ لا تستخدم صور AI تغيّر لونها أو تفاصيلها.</p></article>
              <article><span>02</span><h3>أرسل للمراجعة</h3><p>أكمل نموذج الإعلان وأكد حقك في نشر المحتوى ورقم الاتصال. يراجع مدير سوقنا الإعلان قبل ظهوره.</p></article>
              <article><span>03</span><h3>تابع الحالة</h3><p>بعد الإرسال، احتفظ برابط المتابعة. إذا تمت الموافقة، يظهر الإعلان في النتائج ويمكن للمهتم التواصل معك مباشرة.</p></article>
            </div>
            <div class="sq-seller-cta"><a class="sq-primary" href="#submit">ابدأ بإضافة إعلانك</a><p>سوقنا لا يعالج الدفع أو التوصيل؛ اتفق مع المشتري مباشرة وتحقق من تفاصيل الصفقة.</p></div>
            <details class="sq-seller-guide"><summary>دليل سريع لكتابة إعلان واضح</summary><ul>
              <li>اكتب عنواناً يذكر نوع السلعة أو الخدمة والموديل أو الحالة عند الحاجة.</li>
              <li>صف الحالة بدقة، واكتب السعر بالدينار واختر القسم والولاية المطابقين.</li>
              <li>أضف صوراً أو فيديو حقيقياً للسلعة تملكها أو لديك إذن بنشره. لا تستخدم صوراً مولّدة أو معدّلة بالذكاء الاصطناعي كصور للسلعة إذا كانت تغيّر اللون أو الشكل أو الحالة؛ يمكن استخدامها للترويج العام فقط إذا لم توهم الزائر بأنها صورة المنتج الحقيقي. لا تضع معلومات خاصة في الوصف العام.</li>
              <li>أدخل رقم اتصال صحيحاً، وتذكر أنه قد يظهر للزوار بعد الموافقة على الإعلان.</li>
              <li>أرسل الإعلان للمراجعة واحتفظ برابط المتابعة؛ الموافقة لا تضمن البيع ولا تعني أن سوقنا تحقّق من هوية البائع.</li>
            </ul></details>
          </div>
        </section>
        <section class="sq-digital" id="digital"><div class="sq-wrap"><span class="sq-overline">سوقنا | أدوات ومعرفة</span><h2>دليلك الرقمي، من أول فكرة حتى أول بيعة.</h2><p class="sq-section-intro">مقالات قصيرة وعملية تساعدك تختار أدواتك وتعرض منتجاتك بذكاء.</p><div class="sq-resource-grid"><?php foreach (souqna_dz_resources() as $resource) : ?><details class="sq-resource"><summary><span class="sq-resource-icon"><?php echo esc_html($resource['icon']); ?></span><small><?php echo esc_html($resource['category']); ?></small><strong><?php echo esc_html($resource['title']); ?></strong><span><?php echo esc_html($resource['text']); ?></span></summary></details><?php endforeach; ?></div><p class="sq-disclosure"><strong>شفافية قبل كل شيء.</strong> لا توجد هنا عروض موثقة حالياً. أي عرض أو رابط شراكة مستقبلي سيُراجع ويُوسم بوضوح.</p></div></section>
        <section class="sq-invite" id="invite"><div class="sq-wrap sq-invite-inner"><div><span class="sq-overline">كبر مجتمع سوقنا</span><h2>تعرف صاحب محل أو مقدم خدمة؟</h2><p>ابعث له دعوة يشارك نشاطه وإعلاناته مع ناس من ولايته.</p></div><div class="sq-invite-controls"><label>اسم النشاط (اختياري)<input id="sq-invite-name" type="text" maxlength="100" placeholder="مثال: محل الأناقة"></label><label>نوع النشاط<select id="sq-invite-type"><option value="محل أو متجر">محل أو متجر</option><option value="خدمة">مقدم خدمة</option></select></label><div class="sq-invite-actions"><button type="button" id="sq-invite-whatsapp">WhatsApp</button><button type="button" id="sq-invite-facebook">Facebook</button><button type="button" id="sq-invite-telegram">Telegram</button><button type="button" id="sq-invite-linkedin">LinkedIn</button><button type="button" id="sq-invite-instagram">Instagram (نسخ)</button><button type="button" id="sq-invite-share">مشاركة</button><button type="button" id="sq-invite-copy">نسخ الدعوة</button><a id="sq-invite-email" href="mailto:">البريد الإلكتروني</a></div><p id="sq-invite-status" role="status"></p><small>لن يرسل الموقع رسائل تلقائية أو يجمع بيانات المدعوين؛ اختر جهة الاتصال وأرسل الدعوة بنفسك.</small></div></div></section>
        <section class="sq-sell sq-wrap" id="submit"><div><span class="sq-overline">عندك حاجة للبيع؟</span><h2>إعلانك الجاي يبدأ من هنا.</h2><p>أرسل إعلانك للمراجعة، وبعد الموافقة يظهر في سوقنا.</p><form id="sq-ad-form" enctype="multipart/form-data"><label class="sq-trap" aria-hidden="true">اترك هذا الحقل فارغاً<input name="website" tabindex="-1" autocomplete="off"></label><label>عنوان الإعلان<input name="title" required minlength="4" maxlength="120"></label><label>الوصف<textarea name="description" rows="4" maxlength="3000"></textarea></label><div class="sq-form-row"><label>السعر بالدينار<input name="price" type="number" min="0" max="1000000000000" required></label><label>رقم الهاتف<input name="phone" required placeholder="0550123456"></label></div><div class="sq-form-row"><label>القسم<select name="category" required><?php foreach (souqna_dz_categories() as $item) : ?><option><?php echo esc_attr($item); ?></option><?php endforeach; ?></select></label><label>الولاية<select name="wilaya" required><?php foreach (souqna_dz_wilayas() as $item) : ?><option><?php echo esc_attr($item); ?></option><?php endforeach; ?></select></label></div><label>صور السلعة الحقيقية (حتى 4 صور JPG أو PNG أو WebP، بحد 8MB للصورة؛ لا تستخدم صور AI تغيّر شكل السلعة أو لونها)<input id="sq-images-input" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></label><div id="sq-image-preview" class="sq-media-preview" aria-live="polite"></div><label>فيديو واحد MP4 أو WebM (حتى 25MB حسب حدود الاستضافة)<input id="sq-video-input" type="file" name="video" accept="video/mp4,video/webm"></label><div id="sq-video-preview" class="sq-media-preview" aria-live="polite"></div><label class="sq-consent"><input type="checkbox" name="consent" required><span>أؤكد أنني مالك المحتوى أو مخوّل بنشره، وأوافق على إرسال الإعلان ورقم الهاتف للمراجعة والنشر.</span></label><button class="sq-primary" type="submit">إرسال للمراجعة</button><p id="sq-form-message" role="status"></p><small class="sq-privacy">بعد الإرسال يظهر رابط آمن لمتابعة الحالة، ورابط الإحالة بعد الموافقة على الإعلان.</small></form></div></section>
        <script type="application/json" id="sq-data"><?php echo wp_json_encode($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
      <?php endif; ?>
      </main><footer class="sq-footer"><div class="sq-wrap"><strong>سوقنا DZ</strong><p>سوق جزائري ومعرفة رقمية تساعدك تنطلق. 🇩🇿</p><small>© <?php echo esc_html(wp_date('Y')); ?> سوقنا DZ</small></div></footer>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('souqna_dz', 'souqna_dz_shortcode');
