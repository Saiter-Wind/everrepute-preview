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
 * 2b. 註冊「專業服務項目」後台管理（支援標題、摘要、詳細內文、精選圖片與排序）
 */
function er_register_service_cpt() {
    register_post_type('er_service', array(
        'labels' => array(
            'name'                  => '專業服務項目',
            'singular_name'         => '服務項目',
            'menu_name'             => '專業服務項目',
            'all_items'             => '所有服務項目',
            'add_new'               => '新增服務項目',
            'add_new_item'          => '新增服務項目',
            'edit_item'             => '編輯服務項目',
            'featured_image'        => '服務項目圖片（建議 4:3 或 16:9）',
            'set_featured_image'    => '上傳／設定服務圖片',
            'remove_featured_image' => '移除服務圖片',
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-portfolio',
        'menu_position' => 24,
        'supports'      => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),
    ));
}
add_action('init', 'er_register_service_cpt');

function er_add_service_metabox() {
    add_meta_box('er_service_meta', '服務項目進階設定（編號、分類、重點條列與英文內容）', 'er_render_service_metabox', 'er_service', 'normal', 'high');
}
add_action('add_meta_boxes', 'er_add_service_metabox');

function er_render_service_metabox($post) {
    wp_nonce_field('er_service_meta_nonce', 'er_service_nonce');
    $code       = get_post_meta($post->ID, '_er_svc_code', true) ?: '01';
    $cat        = get_post_meta($post->ID, '_er_svc_cat', true) ?: 'transport';
    $bullets_zh = get_post_meta($post->ID, '_er_svc_bullets_zh', true);
    $title_en   = get_post_meta($post->ID, '_er_svc_title_en', true);
    $summary_en = get_post_meta($post->ID, '_er_svc_summary_en', true);
    $detail_en  = get_post_meta($post->ID, '_er_svc_detail_en', true);
    $bullets_en = get_post_meta($post->ID, '_er_svc_bullets_en', true);
    ?>
    <p style="color:#64748b;margin-bottom:12px;">💡 <strong>操作說明</strong>：上方標題＝服務名稱、上方「內容編輯區」＝詳細規範說明、右側「摘要」＝卡片簡短介紹、右側「服務項目圖片」＝上傳圖片（可選）。</p>
    <table class="form-table">
      <tr>
        <th><label for="er_svc_code">顯示編號</label></th>
        <td><input type="text" id="er_svc_code" name="er_svc_code" value="<?php echo esc_attr($code); ?>" class="small-text" placeholder="01" /> <span class="description">若要調整前後順序，請改右側「頁面屬性 → 順序」數字。</span></td>
      </tr>
      <tr>
        <th><label for="er_svc_cat">服務分類</label></th>
        <td>
          <select id="er_svc_cat" name="er_svc_cat">
            <option value="transport" <?php selected($cat, 'transport'); ?>>運輸與申報 (Transport &amp; DGD)</option>
            <option value="packaging" <?php selected($cat, 'packaging'); ?>>UN 包裝與標籤 (UN Packaging &amp; Labels)</option>
            <option value="training" <?php selected($cat, 'training'); ?>>訓練與法規 (Training &amp; Compliance)</option>
          </select>
        </td>
      </tr>
      <tr>
        <th><label for="er_svc_bullets_zh">重點服務條列（中文）</label></th>
        <td><textarea id="er_svc_bullets_zh" name="er_svc_bullets_zh" rows="4" class="large-text" placeholder="一行輸入一項重點..."><?php echo esc_textarea($bullets_zh); ?></textarea></td>
      </tr>
      <tr><th colspan="2"><hr /><strong>英文版內容（選填，若留空則英文版自動顯示中文內容）</strong></th></tr>
      <tr>
        <th><label for="er_svc_title_en">英文標題</label></th>
        <td><input type="text" id="er_svc_title_en" name="er_svc_title_en" value="<?php echo esc_attr($title_en); ?>" class="regular-text" /></td>
      </tr>
      <tr>
        <th><label for="er_svc_summary_en">英文卡片簡介</label></th>
        <td><textarea id="er_svc_summary_en" name="er_svc_summary_en" rows="2" class="large-text"><?php echo esc_textarea($summary_en); ?></textarea></td>
      </tr>
      <tr>
        <th><label for="er_svc_detail_en">英文詳細規範</label></th>
        <td><textarea id="er_svc_detail_en" name="er_svc_detail_en" rows="3" class="large-text"><?php echo esc_textarea($detail_en); ?></textarea></td>
      </tr>
      <tr>
        <th><label for="er_svc_bullets_en">英文重點條列</label></th>
        <td><textarea id="er_svc_bullets_en" name="er_svc_bullets_en" rows="3" class="large-text" placeholder="One item per line..."><?php echo esc_textarea($bullets_en); ?></textarea></td>
      </tr>
    </table>
    <?php
}

function er_save_service_metabox($post_id) {
    if (!isset($_POST['er_service_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['er_service_nonce'])), 'er_service_meta_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $text_fields = array('er_svc_code', 'er_svc_cat', 'er_svc_title_en');
    foreach ($text_fields as $f) {
        if (isset($_POST[$f])) update_post_meta($post_id, '_' . $f, sanitize_text_field(wp_unslash($_POST[$f])));
    }
    $area_fields = array('er_svc_bullets_zh', 'er_svc_summary_en', 'er_svc_detail_en', 'er_svc_bullets_en');
    foreach ($area_fields as $f) {
        if (isset($_POST[$f])) update_post_meta($post_id, '_' . $f, sanitize_textarea_field(wp_unslash($_POST[$f])));
    }
}
add_action('save_post_er_service', 'er_save_service_metabox');

function er_seed_default_services() {
    if (get_option('er_services_seeded')) return;
    $existing = get_posts(array('post_type' => 'er_service', 'post_status' => 'any', 'posts_per_page' => 1));
    if (!empty($existing)) {
        update_option('er_services_seeded', 1);
        return;
    }

    $defaults = array(
        array('01', 'transport', '危險品及化學品運送', '九大類危險物品陸、海、空運合規封裝、申報與化學品登錄，確保安全送達全球目的地。', '在九大類危險物品當中，常見品項如瓦斯罐、酒精、乾洗手、次氯酸水、顯影液或腐蝕性液體等，為符合危險物品運輸規則（DGR）、航空公司及內陸卡車運送之規範，事前必須依據相關規定做正確數量之封裝、申報或化學品登錄，方能安全合規運往目的地。', "涵蓋九大類危險物品（易燃液體、氣體、腐蝕性物質、氧化劑等）\n整合陸運、海運、空運多模式客製化運輸規劃\n事前法規檢核，大幅降低退關與罰鍰風險", 'Dangerous Goods & Chemical Shipping', 'Compliant multimodal road, ocean, and air transport solutions across all 9 UN hazard classes.', 'Across all 9 classes of dangerous goods—such as aerosols, alcohol, hand sanitizers, developers, and corrosive liquids—shipments must comply with IATA DGR, airline variations, and inland transport rules prior to dispatch.', "Full coverage of UN Classes 1–9 (flammables, gases, corrosives, oxidizers, etc.)\nTailored multimodal planning for air, ocean, and inland trucking\nPre-shipment regulatory verification to prevent customs holds and penalties"),
        array('02', 'packaging', 'UN 紙箱及 UN 包裝服務', '提供多款 PG I / II / III 等級 UN 認證紙箱、客製化訂做、專業封裝及乾冰／保冷袋溫控包裝。', '危險物品（DG）依危險性區分為 Packing Group (PG) I、II、III 三種等級。我們提供多款形式與尺寸的 UN 紙箱／容器與溫控箱，並同步考量內包裝容器材質、裝載淨量與乾冰／保冷袋溫控需求，提供客製化訂做與現場封裝服務。', "現貨多尺寸 UN 認證紙箱（4G / 4GV）與內包裝容器\n支援客製化 UN 紙箱訂做與專業代客封裝服務\n乾冰（Dry Ice）及保冷袋（Ice Bag）冷鏈溫控方案", 'UN Certified Boxes & Packing Service', 'PG I / II / III UN-certified boxes, custom sizing, professional packing, and dry ice temperature control.', 'We supply UN-certified outer boxes (4G/4GV), inner packagings, and thermal containers across PG I, II, and III, along with custom fabrication and dry ice / gel pack cold-chain packing.', "In-stock multi-size UN certified cartons (4G / 4GV) and inner containers\nCustom UN packaging fabrication and professional on-site packing\nDry ice and ice-bag temperature-controlled shipping solutions"),
        array('03', 'transport', '危險物品申報 (DGD) 服務', '精準處理各國際航空公司嚴格條款與淨量限制，出具專業合規之危險物品申報單。', '特定航空公司（如 CI 華航、BR 長榮、EK 阿聯酋、UPS、FedEx）對於部分危險物品可能訂定比 ICAO、IATA 更嚴格之限定或禁止條款，我們協助精準判讀並完成 DGD 申報。', "國際航空公司指定授權處理資格，流程精準可靠\n熟悉 CI、BR、EK、UPS、FedEx 等各航司特別規定\n文件審核、包裝檢驗與申報簽署一次到位", 'DG Declaration (DGD) Service', 'Authoritative shipper’s declaration handling aligned with strict airline operator variations.', 'Leading carriers (CI, BR, EK, UPS, FedEx) enforce operator variations stricter than ICAO/IATA standards. We review, inspect, and issue compliant Shipper’s Declarations for Dangerous Goods.', "Authorized dangerous goods handler for major international airlines\nDeep familiarity with CI, BR, EK, UPS, and FedEx carrier variations\nEnd-to-end documentation review, inspection, and compliant signing"),
        array('04', 'transport', '鋰電池運輸服務', '協助鋰離子、鋰金屬電池及含電池電子設備安排最適切航空服務，符合國際民航規範。', '針對鋰金屬電池、鋰離子電池與相關電子設備，安排最適切之國際航空運輸服務，並確保完整符合最新 IATA DGR 與航空公司對電量（Wh）、測試摘要（UN38.3）與包裝指令要求。', "UN3480 / UN3481 鋰離子電池與 UN3090 / UN3091 鋰金屬電池\n協助檢核 UN38.3 測試摘要與包裝指令（PI965–PI970）\n因應最新年度 DGR 鋰電池充電狀態（SoC）與新規範", 'Lithium Battery Air Transport', 'Compliant global air freight for lithium-ion, lithium-metal batteries, and battery-powered devices.', 'We arrange optimal air freight for standalone or equipment-installed lithium batteries, ensuring full compliance with IATA DGR, Wh thresholds, UN38.3 Test Summaries, and SoC rules.', "UN3480 / UN3481 (Lithium-ion) and UN3090 / UN3091 (Lithium-metal)\nUN38.3 Test Summary verification & Packing Instructions PI965–PI970\nUp-to-date compliance with annual IATA DGR SoC and regulatory updates"),
        array('05', 'training', 'IATA DGR 國際空運規則訓練', '針對企業產品特性提供國際航空危險品運輸教學，建立團隊正確認知與標準作業流程。', '針對客戶的產品提供國際航空危險物品運輸規範教學（含 IATA CBTA 課程），為企業培訓員工了解產品危險性，建立運送處理之正確認知與實務操作能力，並協助針對新產品建立標準作業流程（SOP）。', "2026~2027 IATA CBTA DGR 認證與年度法規更新班\n可量身規劃企業內訓專班，直接以貴司產品案例教學\n協助建立研發、倉儲與物流端跨部門合規 SOP", 'IATA DGR & CBTA Training', 'Practical air transport compliance courses and tailored corporate SOP workshops.', 'We deliver IATA CBTA competency-based dangerous goods training tailored to your specific products, empowering R&D, warehouse, and logistics teams to build compliant shipping SOPs.', "2026–2027 IATA CBTA DGR certification and annual update workshops\nCustomized corporate in-house training using your real product catalog\nCross-functional SOP design for R&D, warehousing, and export teams"),
        array('06', 'transport', '電動自行車及無人機運送', '高容量鋰電池載具、電動自行車、空拍機與工業無人機之專案空海運合規解決方案。', '電動自行車、空拍機及工業級無人機常搭載高瓦時（>100Wh）大型鋰電池模組，我們提供電池拆裝評估、UN 專屬緩衝防震包裝與合規危險品申報，協助順利出口參展、維修或海外銷售。', "高瓦時大型電池載具專屬 UN 包裝與貨運安排\n支援海外參展、樣品寄送、售後返修與量產出口\n完整對應海空運最新電池載具 UN 編號規範", 'E-Bike & Drone / UAV Logistics', 'Specialized air & ocean shipping for high-capacity battery vehicles, e-bikes, and industrial drones.', 'We provide battery assessment, shock-absorbing UN packaging, and compliant declarations for high-Wh (>100Wh) e-bikes and industrial UAVs.', "Dedicated UN packaging and freight routing for high-Wh battery vehicles\nSupports international exhibitions, samples, RMA returns, and volume exports\nAligned with the latest UN numbers for battery-powered vehicles"),
        array('07', 'training', '物質安全資料表 (SDS) 編寫', '依化學成分（CAS Number）濃度與物化特性，編寫符合歐美及各國法規之專業 SDS。', '依化學成分（CAS Number）、濃度比例與物化危害特性，編寫符合 GHS 規範與目標出口國（美國、歐盟、台灣等）要求之 16 大項物質安全資料表（SDS）。', "依成分 CAS Number 與濃度進行精確危害分類\n對應第 14 項運輸資訊（UN Number / Class / PG）一致化\n支援繁體中文、英文等多語系合規版本製作", 'Safety Data Sheet (SDS) Authoring', 'GHS-compliant 16-section SDS authoring based on CAS numbers, concentrations, and target market rules.', 'We author compliant 16-section Safety Data Sheets aligned with GHS and US/EU/Taiwan regulations based on CAS numbers and physicochemical hazards.', "Accurate hazard classification by CAS number and ingredient concentration\nSection 14 transport data harmonized with UN Number, Class, and Packing Group\nAvailable in Traditional Chinese, English, and multilingual formats"),
        array('08', 'packaging', '危險品標籤及操作標籤', '供應符合 IATA / IMDG 規格尺寸與耐候標準之九大類危害標誌、鋰電池與各類操作標籤。', '提供符合國際尺寸、色彩與黏著耐候規範之九大類危險品菱形標籤、僅限貨機（CAO）標籤、向上箭頭及鋰電池操作標籤。', "九大類危險品標準菱形危害標籤（Hazard Labels）\nCAO 僅限貨機、方向標籤、鋰電池專屬操作標籤\n搭配 UN 包裝採購，確保標貼位置與規範零失誤", 'Hazard & Handling Labels', 'IATA / IMDG compliant hazard diamonds, Cargo Aircraft Only (CAO), and lithium battery marks.', 'We supply durable, specification-grade hazard labels across all 9 classes, plus Cargo Aircraft Only (CAO), orientation arrows, and lithium battery handling marks.', "Standard diamond Hazard Labels for UN Classes 1–9\nCargo Aircraft Only (CAO), Orientation Arrows, and Lithium Battery Marks\nOne-stop supply alongside UN boxes for error-free application")
    );

    foreach ($defaults as $idx => $d) {
        $pid = wp_insert_post(array(
            'post_type'    => 'er_service',
            'post_status'  => 'publish',
            'post_title'   => $d[2],
            'post_excerpt' => $d[3],
            'post_content' => $d[4],
            'menu_order'   => $idx + 1,
        ));
        if ($pid && !is_wp_error($pid)) {
            update_post_meta($pid, '_er_svc_code', $d[0]);
            update_post_meta($pid, '_er_svc_cat', $d[1]);
            update_post_meta($pid, '_er_svc_bullets_zh', $d[5]);
            update_post_meta($pid, '_er_svc_title_en', $d[6]);
            update_post_meta($pid, '_er_svc_summary_en', $d[7]);
            update_post_meta($pid, '_er_svc_detail_en', $d[8]);
            update_post_meta($pid, '_er_svc_bullets_en', $d[9]);
        }
    }
    update_option('er_services_seeded', 1);
}
add_action('init', 'er_seed_default_services', 20);

function er_get_services_for_js() {
    $posts = get_posts(array(
        'post_type'      => 'er_service',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
    ));
    $cat_labels = array(
        'transport' => array('運輸與申報', 'Transport & DGD'),
        'packaging' => array('UN 包裝與標籤', 'UN Packaging & Labels'),
        'training'  => array('訓練與法規', 'Training & Compliance'),
    );
    $out = array();
    foreach ($posts as $i => $p) {
        $cat  = get_post_meta($p->ID, '_er_svc_cat', true) ?: 'transport';
        $code = get_post_meta($p->ID, '_er_svc_code', true) ?: str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
        $img  = get_the_post_thumbnail_url($p->ID, 'medium_large') ?: '';

        $title_zh   = $p->post_title;
        $detail_zh  = wp_strip_all_tags($p->post_content);
        $summary_zh = $p->post_excerpt ? $p->post_excerpt : wp_trim_words($detail_zh, 40, '...');
        $raw_b_zh   = get_post_meta($p->ID, '_er_svc_bullets_zh', true);
        $bullets_zh = $raw_b_zh ? array_values(array_filter(array_map('trim', explode("\n", $raw_b_zh)))) : array();

        $title_en   = get_post_meta($p->ID, '_er_svc_title_en', true) ?: $title_zh;
        $summary_en = get_post_meta($p->ID, '_er_svc_summary_en', true) ?: $summary_zh;
        $detail_en  = get_post_meta($p->ID, '_er_svc_detail_en', true) ?: $detail_zh;
        $raw_b_en   = get_post_meta($p->ID, '_er_svc_bullets_en', true);
        $bullets_en = $raw_b_en ? array_values(array_filter(array_map('trim', explode("\n", $raw_b_en)))) : $bullets_zh;

        $labels = isset($cat_labels[$cat]) ? $cat_labels[$cat] : $cat_labels['transport'];
        $out[] = array(
            'id'        => 'svc-' . $p->ID,
            'category'  => $cat,
            'code'      => $code,
            'image'     => $img,
            'selectKey' => $title_zh,
            'zh' => array(
                'tag'     => $labels[0],
                'title'   => $title_zh,
                'summary' => $summary_zh,
                'detail'  => $detail_zh ?: $summary_zh,
                'bullets' => $bullets_zh,
            ),
            'en' => array(
                'tag'     => $labels[1],
                'title'   => $title_en,
                'summary' => $summary_en,
                'detail'  => $detail_en ?: $summary_en,
                'bullets' => $bullets_en,
            ),
        );
    }
    return $out;
}

/**
 * 2c. 自動建立預設 3 則「即時資訊與開課公告」文章與分類（僅執行一次，方便後台直接修改或刪除）
 */
function er_seed_default_news_posts() {
    if (get_option('er_news_seeded')) return;

    $existing = get_posts(array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 5,
    ));
    foreach ($existing as $ep) {
        if ($ep->post_title !== 'Hello world!' && $ep->post_title !== '網站第一篇文章') {
            update_option('er_news_seeded', 1);
            return;
        }
    }

    $posts_data = array(
        array(
            'title'   => '報名表：2027 最新鋰電池規定 & DGR 更新',
            'date'    => '2026-11-13 09:00:00',
            'cat'     => '最新法規',
            'excerpt' => '針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。',
            'content' => "針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。\n\n歡迎點擊下方聯絡按鈕索取最新報名表與課程簡章，或來電 +886-3-321-2151 洽詢。",
        ),
        array(
            'title'   => '2026~2027 IATA CBTA DGR 課程開始報名！',
            'date'    => '2026-09-14 10:00:00',
            'cat'     => '證照課程',
            'excerpt' => '依據國際航空運輸協會 CBTA（職能導向訓練評估）架構開辦，適合託運人、包裝人員、貨運承攬與供應鏈法規專員參與。',
            'content' => "依據國際航空運輸協會 CBTA（職能導向訓練評估）架構開辦，適合託運人、包裝人員、貨運承攬與供應鏈法規專員參與。\n\n歡迎預約報名，或洽詢企業專班包班。",
        ),
        array(
            'title'   => '賴老師開課啦！危險品運輸實務與企業內訓',
            'date'    => '2026-09-14 09:00:00',
            'cat'     => '企業專班',
            'excerpt' => '結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。',
            'content' => "結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。\n\n請透過官網諮詢表單或官方 LINE@ 預約課程時間。",
        ),
    );

    if (!function_exists('wp_insert_term')) {
        require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
    }

    foreach ($posts_data as $item) {
        $term = term_exists($item['cat'], 'category');
        if (!$term) {
            $term = wp_insert_term($item['cat'], 'category');
        }
        $cat_id = is_array($term) ? (int)$term['term_id'] : (int)$term;

        wp_insert_post(array(
            'post_type'     => 'post',
            'post_status'   => 'publish',
            'post_title'    => $item['title'],
            'post_excerpt'  => $item['excerpt'],
            'post_content'  => $item['content'],
            'post_date'     => $item['date'],
            'post_category' => $cat_id ? array($cat_id) : array(),
        ));
    }

    update_option('er_news_seeded', 1);
}
add_action('init', 'er_seed_default_news_posts', 25);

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
