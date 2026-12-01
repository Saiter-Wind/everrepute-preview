<?php
/**
 * Ever Repute Corporate Theme Functions
 * 專為客服人員設計：內建「客戶諮詢紀錄」後台、「企業聯絡資訊」自訂面板、原生文章開課公告連動。
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. 主題基本支援與樣式載入
 */
function er_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'er_theme_setup');

function er_enqueue_assets() {
    wp_enqueue_style(
        'er-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+TC:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );
    wp_enqueue_script('er-tailwind', 'https://cdn.tailwindcss.com', array(), null, false);
    wp_enqueue_style('er-main-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'er_enqueue_assets');

/**
 * 2. 註冊「客戶諮詢紀錄」後台選單（讓客服小姐登入 WordPress 就能直接看所有表單留言）
 */
function er_register_inquiry_cpt() {
    register_post_type('er_inquiry', array(
        'labels' => array(
            'name'          => '客戶諮詢紀錄',
            'singular_name' => '諮詢紀錄',
            'menu_name'     => '客戶諮詢紀錄',
            'all_items'     => '所有諮詢留言',
            'view_item'     => '檢視諮詢內容',
            'search_items'  => '搜尋諮詢紀錄',
            'not_found'     => '目前尚無客戶諮詢紀錄',
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-email-alt',
        'menu_position' => 25,
        'supports'      => array('title', 'editor'),
        'capabilities'  => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap'  => true,
    ));
}
add_action('init', 'er_register_inquiry_cpt');

/**
 * 3. 在 WordPress「外觀 → 自訂」建立「乘譽企業資訊設定」面板（免寫程式就能改電話、信箱、地址、LINE@）
 */
function er_customize_register($wp_customize) {
    $wp_customize->add_section('er_company_info', array(
        'title'       => '乘譽企業聯絡資訊設定',
        'description' => '在此修改電話、傳真、信箱、地址與社群連結，儲存後全站立即同步更新。',
        'priority'    => 30,
    ));

    $fields = array(
        'er_phone'      => array('聯絡電話', '+886-3-321-2151'),
        'er_fax'        => array('公司傳真', '+886-3-321-2002'),
        'er_email'      => array('收件與聯絡信箱', 'sales@everrepute.com.tw'),
        'er_address_zh' => array('公司地址（繁中）', '33859 桃園市蘆竹區南崁路一段83號12樓-4'),
        'er_address_en' => array('公司地址（英文）', '12F-4, No. 83, Sec. 1, Nankan Rd., Luzhu Dist., Taoyuan City 33859, Taiwan'),
        'er_line_url'   => array('LINE@ 官方帳號連結', 'https://www.everrepute.com.tw/contact.html'),
        'er_fb_url'     => array('Facebook 粉絲團連結', 'https://www.everrepute.com.tw/contact.html'),
    );

    foreach ($fields as $key => $cfg) {
        $wp_customize->add_setting($key, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control($key, array(
            'label'   => $cfg[0],
            'section' => 'er_company_info',
            'type'    => 'text',
        ));
    }

    // 正式版開關：預設隱藏示意「合作迴響」，待填入真實客戶評價後再勾選顯示
    $wp_customize->add_setting('er_show_testimonials', array(
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('er_show_testimonials', array(
        'label'       => '顯示「合作迴響」區塊',
        'description' => '正式上線預設隱藏，待替換為真實客戶見證後可勾選開啟。',
        'section'     => 'er_company_info',
        'type'        => 'checkbox',
    ));
}
add_action('customize_register', 'er_customize_register');

function er_get_opt($key, $default = '') {
    return get_theme_mod($key, $default);
}

/**
 * 4. 處理前台聯絡表單送出（AJAX：同時寫入 WordPress 後台「客戶諮詢紀錄」+ 寄送 Email 給業務）
 */
function er_handle_contact_inquiry() {
    check_ajax_referer('er_contact_nonce', 'nonce');

    $name    = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $company = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $email   = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field(wp_unslash($_POST['service'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (empty($name) || !is_email($email) || empty($message)) {
        wp_send_json_error(array('msg' => '請完整填寫必填欄位（姓名、有效信箱與諮詢內容）。'));
    }

    $body = sprintf(
        "【乘譽國際官網線上諮詢】\n\n姓名：%s\n公司／單位：%s\n聯絡電話：%s\n電子信箱：%s\n諮詢服務類別：%s\n\n諮詢內容：\n%s\n\n送出時間：%s",
        $name,
        $company ?: '（未填寫）',
        $phone ?: '（未填寫）',
        $email,
        $service,
        $message,
        current_time('Y-m-d H:i:s')
    );

    wp_insert_post(array(
        'post_type'    => 'er_inquiry',
        'post_status'  => 'publish',
        'post_title'   => sprintf('[%s] %s (%s)', $service, $name, $company ?: $email),
        'post_content' => $body,
    ));

    $to      = er_get_opt('er_email', 'sales@everrepute.com.tw');
    $subject = sprintf('【乘譽官網諮詢】%s - %s', $service, $name);
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );
    wp_mail($to, $subject, $body, $headers);

    wp_send_json_success(array('msg' => 'ok'));
}
add_action('wp_ajax_er_submit_inquiry', 'er_handle_contact_inquiry');
add_action('wp_ajax_nopriv_er_submit_inquiry', 'er_handle_contact_inquiry');

/**
 * 5. 處理頁尾電子報訂閱（寫入後台紀錄並通知業務信箱）
 */
function er_handle_newsletter_subscribe() {
    check_ajax_referer('er_contact_nonce', 'nonce');
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!is_email($email)) {
        wp_send_json_error(array('msg' => '請輸入有效的電子信箱。'));
    }

    $body = sprintf("訂閱者 Email：%s\n訂閱時間：%s", $email, current_time('Y-m-d H:i:s'));
    wp_insert_post(array(
        'post_type'    => 'er_inquiry',
        'post_status'  => 'publish',
        'post_title'   => sprintf('[法規快訊訂閱] %s', $email),
        'post_content' => $body,
    ));

    $to = er_get_opt('er_email', 'sales@everrepute.com.tw');
    wp_mail($to, '【乘譽官網】法規與開課快訊新訂閱：' . $email, $body);

    wp_send_json_success(array('msg' => 'ok'));
}
add_action('wp_ajax_er_subscribe_newsletter', 'er_handle_newsletter_subscribe');
add_action('wp_ajax_nopriv_er_subscribe_newsletter', 'er_handle_newsletter_subscribe');
