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
    if (get_option('er_services_seeded_v2')) return;
    $existing = get_posts(array('post_type' => 'er_service', 'post_status' => 'any', 'posts_per_page' => -1));
    if (!empty($existing)) {
        $has_imdg = false;
        foreach ($existing as $ep) {
            if (stripos($ep->post_title, 'IMDG') !== false) $has_imdg = true;
            if (strpos($ep->post_title, 'IATA DGR') !== false) {
                update_post_meta($ep->ID, '_er_svc_title_en', 'IATA CBTA DGR Training');
            }
        }
        if (!$has_imdg) {
            $pid = wp_insert_post(array(
                'post_type'    => 'er_service',
                'post_status'  => 'publish',
                'post_title'   => 'IMDG Code 國際海運危險物品規則',
                'post_excerpt' => '協助企業產品在規劃海運運輸時建立正確的危險物品運送規則及操作認知，確保貨物在全球運輸時均能符合法規要求。',
                'post_content' => '協助企業產品在規劃海運運輸時建立正確的危險物品運送規則及操作認知，確保貨物在全球運輸時均能符合國際海事組織（IMO）IMDG Code 法規要求，順利通關並降低海運退櫃風險。',
                'menu_order'   => 9,
            ));
            if ($pid && !is_wp_error($pid)) {
                update_post_meta($pid, '_er_svc_code', '09');
                update_post_meta($pid, '_er_svc_cat', 'training');
                update_post_meta($pid, '_er_svc_bullets_zh', "國際海運危險物品規則（IMDG Code）法規培訓\n海運貨櫃分類、隔離、標記與申報實務\n協助企業建立全球海運危險品合規作業流程");
                update_post_meta($pid, '_er_svc_title_en', 'International Maritime Dangerous Goods Code (IMDG Code)');
                update_post_meta($pid, '_er_svc_summary_en', 'Assist enterprises in establishing proper regulations and operational awareness for the transport of dangerous goods during the planning of ocean freight, ensuring full regulatory compliance throughout the global shipping process.');
                update_post_meta($pid, '_er_svc_detail_en', 'Assist enterprises in establishing proper regulations and operational awareness for the transport of dangerous goods during the planning of ocean freight, ensuring full regulatory compliance throughout the global shipping process.');
                update_post_meta($pid, '_er_svc_bullets_en', "International Maritime Dangerous Goods Code (IMDG Code) training\nOcean freight classification, segregation, marking, and documentation\nFull global maritime regulatory compliance advisory");
            }
        }
        update_option('er_services_seeded_v2', 1);
        return;
    }

    $defaults = array(
        array('01', 'transport', '危險品及化學品運送', '九大類危險物品陸、海、空運合規封裝、申報與化學品登錄，確保安全送達全球目的地。', '在九大類危險物品當中，常見品項如瓦斯罐、酒精、乾洗手、次氯酸水、顯影液或腐蝕性液體等，為符合危險物品運輸規則（DGR）、航空公司及內陸卡車運送之規範，事前必須依據相關規定做正確數量之封裝、申報或化學品登錄，方能安全合規運往目的地。', "涵蓋九大類危險物品（易燃液體、氣體、腐蝕性物質、氧化劑等）\n整合陸運、海運、空運多模式客製化運輸規劃\n事前法規檢核，大幅降低退關與罰鍰風險", 'Dangerous Goods & Chemical Shipping', 'Compliant multimodal road, ocean, and air transport solutions across all 9 UN hazard classes.', 'Across all 9 classes of dangerous goods—such as aerosols, alcohol, hand sanitizers, developers, and corrosive liquids—shipments must comply with IATA DGR, airline variations, and inland transport rules prior to dispatch.', "Full coverage of UN Classes 1–9 (flammables, gases, corrosives, oxidizers, etc.)\nTailored multimodal planning for air, ocean, and inland trucking\nPre-shipment regulatory verification to prevent customs holds and penalties"),
        array('02', 'packaging', 'UN 紙箱及 UN 包裝服務', '提供多款 PG I / II / III 等級 UN 認證紙箱、客製化訂做、專業封裝及乾冰／保冷袋溫控包裝。', '危險物品（DG）依危險性區分為 Packing Group (PG) I、II、III 三種等級。我們提供多款形式與尺寸的 UN 紙箱／容器與溫控箱，並同步考量內包裝容器材質、裝載淨量與乾冰／保冷袋溫控需求，提供客製化訂做與現場封裝服務。', "現貨多尺寸 UN 認證紙箱（4G）與內包裝容器\n支援客製化 UN 紙箱訂做與專業代客封裝服務\n乾冰（Dry Ice）及保冷袋（Ice Bag）冷鏈溫控方案", 'UN Certified Boxes & Packing Service', 'PG I / II / III UN-certified boxes, custom sizing, professional packing, and dry ice temperature control.', 'We supply UN-certified outer boxes (4G), inner packagings, and thermal containers across PG I, II, and III, along with custom fabrication and dry ice / gel pack cold-chain packing.', "In-stock multi-size UN certified cartons (4G) and inner containers\nCustom UN packaging fabrication and professional on-site packing\nDry ice and ice-bag temperature-controlled shipping solutions"),
        array('03', 'transport', '危險物品申報 (DGD) 服務', '精準處理各國際航空公司嚴格條款與淨量限制，出具專業合規之危險物品申報單。', '特定航空公司（如 CI 華航、BR 長榮、EK 阿聯酋、UPS、FedEx）對於部分危險物品可能訂定比 ICAO、IATA 更嚴格之限定或禁止條款，我們協助精準判讀並完成 DGD 申報。', "國際航空公司指定授權處理資格，流程精準可靠\n熟悉 CI、BR、EK、UPS、FedEx 等各航司特別規定\n文件審核、包裝檢驗與申報簽署一次到位", 'DG Declaration (DGD) Service', 'Authoritative shipper’s declaration handling aligned with strict airline operator variations.', 'Leading carriers (CI, BR, EK, UPS, FedEx) enforce operator variations stricter than ICAO/IATA standards. We review, inspect, and issue compliant Shipper’s Declarations for Dangerous Goods.', "Authorized dangerous goods handler for major international airlines\nDeep familiarity with CI, BR, EK, UPS, and FedEx carrier variations\nEnd-to-end documentation review, inspection, and compliant signing"),
        array('04', 'transport', '鋰電池運輸服務', '協助鋰離子、鋰金屬電池及含電池電子設備安排最適切航空服務，符合國際民航規範。', '針對鋰金屬電池、鋰離子電池與相關電子設備，安排最適切之國際航空運輸服務，並確保完整符合最新 IATA DGR 與航空公司對電量（Wh）、測試摘要（UN38.3）與包裝指令要求。', "UN3480 / UN3481 鋰離子電池與 UN3090 / UN3091 鋰金屬電池\n協助檢核 UN38.3 測試摘要與包裝指令（PI965–PI970）\n因應最新年度 DGR 鋰電池充電狀態（SoC）與新規範", 'Lithium Battery Air Transport', 'Compliant global air freight for lithium-ion, lithium-metal batteries, and battery-powered devices.', 'We arrange optimal air freight for standalone or equipment-installed lithium batteries, ensuring full compliance with IATA DGR, Wh thresholds, UN38.3 Test Summaries, and SoC rules.', "UN3480 / UN3481 (Lithium-ion) and UN3090 / UN3091 (Lithium-metal)\nUN38.3 Test Summary verification & Packing Instructions PI965–PI970\nUp-to-date compliance with annual IATA DGR SoC and regulatory updates"),
        array('05', 'training', 'IATA DGR 國際空運規則訓練', '針對企業產品特性提供國際航空危險品運輸教學，建立團隊正確認知與標準作業流程。', '針對客戶的產品提供國際航空危險物品運輸規範教學（含 IATA CBTA 課程），為企業培訓員工了解產品危險性，建立運送處理之正確認知與實務操作能力，並協助針對新產品建立標準作業流程（SOP）。', "2026~2027 IATA CBTA DGR 認證與年度法規更新班\n可量身規劃企業內訓專班，直接以貴司產品案例教學\n協助建立研發、倉儲與物流端跨部門合規 SOP", 'IATA CBTA DGR Training', 'Practical air transport compliance courses and tailored corporate SOP workshops.', 'We deliver IATA CBTA competency-based dangerous goods training tailored to your specific products, empowering R&D, warehouse, and logistics teams to build compliant shipping SOPs.', "2026–2027 IATA CBTA DGR certification and annual update workshops\nCustomized corporate in-house training using your real product catalog\nCross-functional SOP design for R&D, warehousing, and export teams"),
        array('06', 'transport', '電動自行車及無人機運送', '高容量鋰電池載具、電動自行車、空拍機與工業無人機之專案空海運合規解決方案。', '電動自行車、空拍機及工業級無人機常搭載高瓦時（>100Wh）大型鋰電池模組，我們提供電池拆裝評估、UN 專屬緩衝防震包裝與合規危險品申報，協助順利出口參展、維修或海外銷售。', "高瓦時大型電池載具專屬 UN 包裝與貨運安排\n支援海外參展、樣品寄送、售後返修與量產出口\n完整對應海空運最新電池載具 UN 編號規範", 'E-Bike & Drone / UAV Logistics', 'Specialized air & ocean shipping for high-capacity battery vehicles, e-bikes, and industrial drones.', 'We provide battery assessment, shock-absorbing UN packaging, and compliant declarations for high-Wh (>100Wh) e-bikes and industrial UAVs.', "Dedicated UN packaging and freight routing for high-Wh battery vehicles\nSupports international exhibitions, samples, RMA returns, and volume exports\nAligned with the latest UN numbers for battery-powered vehicles"),
        array('07', 'training', '物質安全資料表 (SDS) 編寫', '依化學成分（CAS Number）濃度與物化特性，編寫符合歐美及各國法規之專業 SDS。', '依化學成分（CAS Number）、濃度比例與物化危害特性，編寫符合 GHS 規範與目標出口國（美國、歐盟、台灣等）要求之 16 大項物質安全資料表（SDS）。', "依成分 CAS Number 與濃度進行精確危害分類\n對應第 14 項運輸資訊（UN Number / Class / PG）一致化\n支援繁體中文、英文等多語系合規版本製作", 'Safety Data Sheet (SDS) Authoring', 'GHS-compliant 16-section SDS authoring based on CAS numbers, concentrations, and target market rules.', 'We author compliant 16-section Safety Data Sheets aligned with GHS and US/EU/Taiwan regulations based on CAS numbers and physicochemical hazards.', "Accurate hazard classification by CAS number and ingredient concentration\nSection 14 transport data harmonized with UN Number, Class, and Packing Group\nAvailable in Traditional Chinese, English, and multilingual formats"),
        array('08', 'packaging', '危險品標籤及操作標籤', '供應符合 IATA / IMDG 規格尺寸與耐候標準之九大類危害標誌、鋰電池與各類操作標籤。', '提供符合國際尺寸、色彩與黏著耐候規範之九大類危險品菱形標籤、僅限貨機（CAO）標籤、向上箭頭及鋰電池操作標籤。', "九大類危險品標準菱形危害標籤（Hazard Labels）\nCAO 僅限貨機、方向標籤、鋰電池專屬操作標籤\n搭配 UN 包裝採購，確保標貼位置與規範零失誤", 'Hazard & Handling Labels', 'IATA / IMDG compliant hazard diamonds, Cargo Aircraft Only (CAO), and lithium battery marks.', 'We supply durable, specification-grade hazard labels across all 9 classes, plus Cargo Aircraft Only (CAO), orientation arrows, and lithium battery handling marks.', "Standard diamond Hazard Labels for UN Classes 1–9\nCargo Aircraft Only (CAO), Orientation Arrows, and Lithium Battery Marks\nOne-stop supply alongside UN boxes for error-free application"),
        array('09', 'training', 'IMDG Code 國際海運危險物品規則', '協助企業產品在規劃海運運輸時建立正確的危險物品運送規則及操作認知，確保貨物在全球運輸時均能符合法規要求。', '協助企業產品在規劃海運運輸時建立正確的危險物品運送規則及操作認知，確保貨物在全球運輸時均能符合國際海事組織（IMO）IMDG Code 法規要求，順利通關並降低海運退櫃風險。', "國際海運危險物品規則（IMDG Code）法規培訓\n海運貨櫃分類、隔離、標記與申報實務\n協助企業建立全球海運危險品合規作業流程", 'International Maritime Dangerous Goods Code (IMDG Code)', 'Assist enterprises in establishing proper regulations and operational awareness for the transport of dangerous goods during the planning of ocean freight, ensuring full regulatory compliance throughout the global shipping process.', 'Assist enterprises in establishing proper regulations and operational awareness for the transport of dangerous goods during the planning of ocean freight, ensuring full regulatory compliance throughout the global shipping process.', "International Maritime Dangerous Goods Code (IMDG Code) training\nOcean freight classification, segregation, marking, and documentation\nFull global maritime regulatory compliance advisory")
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
    update_option('er_services_seeded_v2', 1);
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
function er_add_post_en_metabox() {
    add_meta_box('er_post_en_meta', '英文版公告內容（切換英文模式時顯示，選填）', 'er_render_post_en_metabox', 'post', 'normal', 'default');
}
add_action('add_meta_boxes', 'er_add_post_en_metabox');

function er_render_post_en_metabox($post) {
    wp_nonce_field('er_post_en_nonce', 'er_post_en_nonce_field');
    $t_en    = get_post_meta($post->ID, '_er_post_title_en', true);
    $e_en    = get_post_meta($post->ID, '_er_post_excerpt_en', true);
    $c_en    = get_post_meta($post->ID, '_er_post_cat_en', true);
    $body_en = get_post_meta($post->ID, '_er_post_content_en', true);
    ?>
    <table class="form-table">
      <tr><th><label for="er_post_cat_en">英文分類標籤</label></th><td><input type="text" id="er_post_cat_en" name="er_post_cat_en" value="<?php echo esc_attr($c_en); ?>" class="regular-text" placeholder="e.g. Regulation / Certification / In-House" /></td></tr>
      <tr><th><label for="er_post_title_en">英文標題</label></th><td><input type="text" id="er_post_title_en" name="er_post_title_en" value="<?php echo esc_attr($t_en); ?>" class="large-text" /></td></tr>
      <tr><th><label for="er_post_excerpt_en">英文摘要</label></th><td><textarea id="er_post_excerpt_en" name="er_post_excerpt_en" rows="2" class="large-text"><?php echo esc_textarea($e_en); ?></textarea></td></tr>
      <tr>
        <th><label for="er_post_content_en">英文版內文<br /><span style="font-weight:normal;font-size:12px;color:#64748b;">（點進文章內頁切換 EN 時顯示）</span></label></th>
        <td>
          <?php
          wp_editor($body_en, 'er_post_content_en', array(
              'textarea_name' => 'er_post_content_en',
              'textarea_rows' => 12,
              'media_buttons' => true,
          ));
          ?>
        </td>
      </tr>
    </table>
    <?php
}

function er_save_post_en_metabox($post_id) {
    if (!isset($_POST['er_post_en_nonce_field']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['er_post_en_nonce_field'])), 'er_post_en_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['er_post_cat_en'])) update_post_meta($post_id, '_er_post_cat_en', sanitize_text_field(wp_unslash($_POST['er_post_cat_en'])));
    if (isset($_POST['er_post_title_en'])) update_post_meta($post_id, '_er_post_title_en', sanitize_text_field(wp_unslash($_POST['er_post_title_en'])));
    if (isset($_POST['er_post_excerpt_en'])) update_post_meta($post_id, '_er_post_excerpt_en', sanitize_textarea_field(wp_unslash($_POST['er_post_excerpt_en'])));
    if (isset($_POST['er_post_content_en'])) update_post_meta($post_id, '_er_post_content_en', wp_kses_post(wp_unslash($_POST['er_post_content_en'])));
}
add_action('save_post_post', 'er_save_post_en_metabox');

function er_seed_default_news_posts() {
    if (get_option('er_news_seeded_v4')) return;

    $cbta_html = '<h3><strong>2027 IATA CBTA DGR 課程</strong></h3>
<p><strong>1. (7.1 &amp; 7.3) 課程梯次：</strong></p>
<table style="width:100%;border-collapse:collapse;border:1px solid #cbd5e1;margin:12px 0;text-align:center;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th style="border:1px solid #cbd5e1;padding:8px;">年度 / 月份</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">2027/1 月</th>
      <th style="border:1px solid #cbd5e1;padding:8px;background:#e0f2fe;">2027/2 月</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">2027/3 月</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">初訓梯次</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">1/4~1/8 <span style="color:#dc2626;font-weight:700;">(額滿)</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;background:#f0f9ff;">2/22~2/26</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">3/8~3/12</td>
    </tr>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">複訓梯次</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">1/18~1/20<br /><span style="color:#dc2626;font-size:12px;">*證書於 3 月底前到期者，均可報名</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;background:#f0f9ff;">2/17~2/19<br /><span style="color:#dc2626;font-size:12px;">*證書於 4 月底前到期者，均可報名</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;">3/3~3/5<br /><span style="color:#dc2626;font-size:12px;">*證書於 5 月底前到期者，均可報名</span></td>
    </tr>
  </tbody>
</table>
<p style="font-size:13px;color:#64748b;">*班別若有調整會另行通知</p>

<p style="margin-top:20px;"><strong>2. 課程費用：（均為含稅價格）</strong></p>
<table style="width:100%;max-width:560px;border-collapse:collapse;border:1px solid #cbd5e1;margin:12px 0;text-align:center;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th colspan="2" style="border:1px solid #cbd5e1;padding:8px;">優惠方案（每人）</th>
      <th style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;">2 人(含)以上報名<br /><span style="font-size:12px;color:#334155;">完成報名 &amp; 繳費</span></th>
    </tr>
    <tr style="background:#f8fafc;">
      <th style="border:1px solid #cbd5e1;padding:8px;">課程項目</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">訂價</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">特惠價</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">初訓課程</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">$14,000</td>
      <td style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;font-weight:700;">$13,500</td>
    </tr>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">複訓課程</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">$9,000</td>
      <td style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;font-weight:700;">$8,500</td>
    </tr>
  </tbody>
</table>
<p style="font-size:13px;font-weight:600;">*書本 DGR $11,500 / 人；電子版 e-DGR 請與我們聯繫。</p>

<p style="margin-top:20px;"><strong>3. 授課方式：</strong></p>
<ol style="padding-left:20px;margin:8px 0;line-height:1.8;">
  <li>採線上教學，請學員務必自備筆記型電腦（具備網路連線、攝影鏡頭、音響及麥克風功能），並且能熟悉電腦軟體操作（ex: Microsoft Office）。</li>
  <li>上課軟體平台：<strong>Zoom</strong>。</li>
  <li>報名學員必須具備基礎英語閱讀能力，以理解法規及課程內容。</li>
</ol>

<p style="margin-top:20px;"><strong>4. 報名方式：</strong>請先於 Google 表單進行報名作業（各班人數有限名額）</p>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin:12px 0;">
  <a href="https://forms.gle/rnHw4rfrNdmUAQgJ8" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:10px 20px;background:#005ea8;color:#ffffff;font-weight:700;text-decoration:none;border-radius:4px;">初訓報名連結 ↗</a>
  <a href="https://forms.gle/oApy7AmZpXJ5ugry7" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:10px 20px;background:#091a30;color:#ffffff;font-weight:700;text-decoration:none;border-radius:4px;">複訓報名連結 ↗</a>
</div>
<p style="color:#dc2626;font-size:13px;font-weight:600;">（報名複訓者，請確保您報名該班時 DGR 證書仍處於有效期限內！）</p>
<p style="font-size:13px;color:#475569;">*報名完成後，請儘速於一周內完成匯款。最先完成匯款作業者，優先保留其該班次名額。</p>

<p style="margin-top:20px;"><strong>5. 匯款資訊：</strong></p>
<div style="background:#f8fafc;border:1px solid #cbd5e1;padding:16px;margin:10px 0;line-height:1.8;">
  <p style="margin:0;"><strong>帳戶名稱：</strong>乘譽國際有限公司</p>
  <p style="margin:0;"><strong>銀行：</strong>台灣銀行 (004)，南崁分行 (1230)</p>
  <p style="margin:0;"><strong>帳號：</strong><span style="font-family:monospace;font-weight:700;font-size:15px;">123001028929</span></p>
</div>
<p style="font-size:13px;color:#475569;margin-bottom:4px;">*網銀匯款時請務必註記學員「中文全名」，以供我們查詢確認。</p>
<p style="font-size:13px;color:#475569;">*臨櫃或 ATM 匯款完後，請 Email 告知我們：您的全名 &amp; 匯款帳號末 5 碼。</p>
<p style="margin-top:12px;line-height:1.8;">
  <strong>聯絡信箱：</strong><a href="mailto:stacy@everrepute.com.tw">stacy@everrepute.com.tw</a> ／ <a href="mailto:training_er@everrepute.com.tw">training_er@everrepute.com.tw</a><br />
  <strong>聯絡電話：</strong>03-3212151 Stacy<br />
  <strong>公司地址：</strong>乘譽國際有限公司｜桃園市蘆竹區南崁路一段83號12F-4
</p>';

    $cbta_html_en = '<h3><strong>2027 IATA CBTA DGR Training Courses</strong></h3>
<p><strong>1. (7.1 &amp; 7.3) Course Schedule:</strong></p>
<table style="width:100%;border-collapse:collapse;border:1px solid #cbd5e1;margin:12px 0;text-align:center;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th style="border:1px solid #cbd5e1;padding:8px;">Year / Month</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">Jan 2027</th>
      <th style="border:1px solid #cbd5e1;padding:8px;background:#e0f2fe;">Feb 2027</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">Mar 2027</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">Initial Course</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">Jan 4–8 <span style="color:#dc2626;font-weight:700;">(Full)</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;background:#f0f9ff;">Feb 22–26</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">Mar 8–12</td>
    </tr>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">Recurrent Course</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">Jan 18–20<br /><span style="color:#dc2626;font-size:12px;">*Eligible for certificates expiring by end of Mar</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;background:#f0f9ff;">Feb 17–19<br /><span style="color:#dc2626;font-size:12px;">*Eligible for certificates expiring by end of Apr</span></td>
      <td style="border:1px solid #cbd5e1;padding:8px;">Mar 3–5<br /><span style="color:#dc2626;font-size:12px;">*Eligible for certificates expiring by end of May</span></td>
    </tr>
  </tbody>
</table>
<p style="font-size:13px;color:#64748b;">*Schedule is subject to change with prior notice.</p>

<p style="margin-top:20px;"><strong>2. Tuition Fees (Tax Included, NTD):</strong></p>
<table style="width:100%;max-width:560px;border-collapse:collapse;border:1px solid #cbd5e1;margin:12px 0;text-align:center;">
  <thead>
    <tr style="background:#f1f5f9;">
      <th colspan="2" style="border:1px solid #cbd5e1;padding:8px;">Group Discount (Per Person)</th>
      <th style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;">2+ Participants<br /><span style="font-size:12px;color:#334155;">Registration &amp; Payment Completed</span></th>
    </tr>
    <tr style="background:#f8fafc;">
      <th style="border:1px solid #cbd5e1;padding:8px;">Course</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">Standard</th>
      <th style="border:1px solid #cbd5e1;padding:8px;">Special Rate</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">Initial Course</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">NT$14,000</td>
      <td style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;font-weight:700;">NT$13,500</td>
    </tr>
    <tr>
      <td style="border:1px solid #cbd5e1;padding:8px;font-weight:700;">Recurrent Course</td>
      <td style="border:1px solid #cbd5e1;padding:8px;">NT$9,000</td>
      <td style="border:1px solid #cbd5e1;padding:8px;color:#1d4ed8;font-weight:700;">NT$8,500</td>
    </tr>
  </tbody>
</table>
<p style="font-size:13px;font-weight:600;">*Printed IATA DGR Manual: NT$11,500 / person; please contact us for e-DGR digital edition.</p>

<p style="margin-top:20px;"><strong>3. Delivery Method:</strong></p>
<ol style="padding-left:20px;margin:8px 0;line-height:1.8;">
  <li>Online live instruction. Participants must prepare a laptop with stable internet, webcam, speakers, and microphone, and be comfortable using Microsoft Office.</li>
  <li>Platform: <strong>Zoom</strong>.</li>
  <li>Basic English reading proficiency is required to understand IATA regulations and course materials.</li>
</ol>

<p style="margin-top:20px;"><strong>4. Registration:</strong> Please register via Google Form (limited seats per session)</p>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin:12px 0;">
  <a href="https://forms.gle/rnHw4rfrNdmUAQgJ8" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:10px 20px;background:#005ea8;color:#ffffff;font-weight:700;text-decoration:none;border-radius:4px;">Initial Course Registration ↗</a>
  <a href="https://forms.gle/oApy7AmZpXJ5ugry7" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:10px 20px;background:#091a30;color:#ffffff;font-weight:700;text-decoration:none;border-radius:4px;">Recurrent Course Registration ↗</a>
</div>
<p style="color:#dc2626;font-size:13px;font-weight:600;">(For Recurrent Course applicants, please ensure your current DGR certificate is still valid at the time of the session!)</p>
<p style="font-size:13px;color:#475569;">*Please complete remittance within one week of registration. Seats are reserved in order of payment confirmation.</p>

<p style="margin-top:20px;"><strong>5. Bank Remittance Information:</strong></p>
<div style="background:#f8fafc;border:1px solid #cbd5e1;padding:16px;margin:10px 0;line-height:1.8;">
  <p style="margin:0;"><strong>Account Name:</strong> Ever Repute Corporation (乘譽國際有限公司)</p>
  <p style="margin:0;"><strong>Bank:</strong> Bank of Taiwan (004), Nankan Branch (1230)</p>
  <p style="margin:0;"><strong>Account No.:</strong> <span style="font-family:monospace;font-weight:700;font-size:15px;">123001028929</span></p>
</div>
<p style="font-size:13px;color:#475569;margin-bottom:4px;">*For online transfers, please include the participant’s full name in the remittance memo.</p>
<p style="font-size:13px;color:#475569;">*After counter or ATM transfer, please email your full name &amp; last 5 digits of your account number to us.</p>
<p style="margin-top:12px;line-height:1.8;">
  <strong>Email:</strong> <a href="mailto:stacy@everrepute.com.tw">stacy@everrepute.com.tw</a> / <a href="mailto:training_er@everrepute.com.tw">training_er@everrepute.com.tw</a><br />
  <strong>TEL:</strong> +886-3-321-2151 (Stacy)<br />
  <strong>Address:</strong> Ever Repute Corporation | 12F-4, No. 83, Sec. 1, Nankan Rd., Luzhu Dist., Taoyuan City, Taiwan
</p>';

    $en_map = array(
        '鋰電池' => array(
            'Regulation',
            'Registration: 2027 Lithium Battery Rules & DGR Update',
            'In-depth briefing on the 2027 IATA DGR amendments and updated lithium-ion / lithium-metal air transport requirements.',
            '<p>In-depth briefing on the 2027 IATA Dangerous Goods Regulations (DGR) amendments and updated lithium-ion / lithium-metal battery air transport requirements, helping export enterprises prepare in advance.</p><p>Please click the inquiry button below to request the latest registration form and course brochure, or call us at <strong>+886-3-321-2151</strong>.</p>',
        ),
        'CBTA'  => array(
            'Certification',
            '2026–2027 IATA CBTA DGR Courses Now Open!',
            'Structured under IATA’s Competency-Based Training and Assessment (CBTA) framework for shippers, packers, forwarders, and compliance teams.',
            $cbta_html_en,
        ),
        '賴老師' => array(
            'In-House',
            'Corporate DG Workshops & Tailored In-House Training',
            'Hands-on case studies and new-product SOP workshops customized around your company’s exact chemicals, batteries, or devices.',
            '<p>Combining practical case studies with new-product shipping SOP development, we offer customized corporate in-house training tailored to your company’s specific chemicals, lithium batteries, or electronic vehicles.</p><p>Please contact us via the online inquiry form or our official LINE@ to schedule a session.</p>',
        ),
    );

    $existing = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 10));
    $has_real = false;
    foreach ($existing as $ep) {
        if ($ep->post_title !== 'Hello world!' && $ep->post_title !== '網站第一篇文章') {
            $has_real = true;
            foreach ($en_map as $kw => $en) {
                if (strpos($ep->post_title, $kw) !== false) {
                    if (!get_post_meta($ep->ID, '_er_post_title_en', true)) {
                        update_post_meta($ep->ID, '_er_post_cat_en', $en[0]);
                        update_post_meta($ep->ID, '_er_post_title_en', $en[1]);
                        update_post_meta($ep->ID, '_er_post_excerpt_en', $en[2]);
                    }
                    if (!get_post_meta($ep->ID, '_er_post_content_en', true)) {
                        update_post_meta($ep->ID, '_er_post_content_en', $en[3]);
                    }
                    if ($kw === 'CBTA' && strpos($ep->post_content, 'rnHw4rfrNdmUAQgJ8') === false) {
                        wp_update_post(array('ID' => $ep->ID, 'post_content' => $cbta_html));
                    }
                }
            }
        }
    }
    if ($has_real) {
        update_option('er_news_seeded_v4', 1);
        return;
    }

    $posts_data = array(
        array(
            'title'      => '報名表：2027 最新鋰電池規定 & DGR 更新',
            'date'       => '2026-11-13 09:00:00',
            'cat'        => '最新法規',
            'excerpt'    => '針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。',
            'content'    => "針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。\n\n歡迎點擊下方聯絡按鈕索取最新報名表與課程簡章，或來電 +886-3-321-2151 洽詢。",
            'en'         => $en_map['鋰電池'],
        ),
        array(
            'title'      => '2026~2027 IATA CBTA DGR 課程開始報名！',
            'date'       => '2026-09-14 10:00:00',
            'cat'        => '證照課程',
            'excerpt'    => '依據國際航空運輸協會 CBTA（職能導向訓練評估）架構開辦，適合託運人、包裝人員、貨運承攬與供應鏈法規專員參與。',
            'content'    => $cbta_html,
            'en'         => $en_map['CBTA'],
        ),
        array(
            'title'      => '賴老師開課啦！危險品運輸實務與企業內訓',
            'date'       => '2026-09-14 09:00:00',
            'cat'        => '企業專班',
            'excerpt'    => '結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。',
            'content'    => "結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。\n\n請透過官網諮詢表單或官方 LINE@ 預約課程時間。",
            'en'         => $en_map['賴老師'],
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

        $pid = wp_insert_post(array(
            'post_type'     => 'post',
            'post_status'   => 'publish',
            'post_title'    => $item['title'],
            'post_excerpt'  => $item['excerpt'],
            'post_content'  => $item['content'],
            'post_date'     => $item['date'],
            'post_category' => $cat_id ? array($cat_id) : array(),
        ));
        if ($pid && !is_wp_error($pid)) {
            update_post_meta($pid, '_er_post_cat_en', $item['en'][0]);
            update_post_meta($pid, '_er_post_title_en', $item['en'][1]);
            update_post_meta($pid, '_er_post_excerpt_en', $item['en'][2]);
            update_post_meta($pid, '_er_post_content_en', $item['en'][3]);
        }
    }

    update_option('er_news_seeded_v4', 1);
}
add_action('init', 'er_seed_default_news_posts', 25);

/**
 * 2d. 註冊「UN 紙箱規格」後台管理（支援型號、內徑尺寸 cm、UN 認證規格與實品圖片）
 */
function er_register_box_cpt() {
    register_post_type('er_box', array(
        'labels' => array(
            'name'                  => 'UN 紙箱規格',
            'singular_name'         => 'UN 紙箱',
            'menu_name'             => 'UN 紙箱規格',
            'all_items'             => '所有 UN 紙箱',
            'add_new'               => '新增紙箱型號',
            'add_new_item'          => '新增 UN 紙箱型號',
            'edit_item'             => '編輯 UN 紙箱型號',
            'featured_image'        => '紙箱實品圖片（建議白底）',
            'set_featured_image'    => '上傳／更換紙箱圖片',
            'remove_featured_image' => '移除圖片',
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-archive',
        'menu_position' => 24,
        'supports'      => array('title', 'thumbnail', 'page-attributes'),
    ));
}
add_action('init', 'er_register_box_cpt');

function er_add_box_metabox() {
    add_meta_box('er_box_meta', 'UN 紙箱規格設定（內徑尺寸、認證規格與英文名稱）', 'er_render_box_metabox', 'er_box', 'normal', 'high');
}
add_action('add_meta_boxes', 'er_add_box_metabox');

function er_render_box_metabox($post) {
    wp_nonce_field('er_box_meta_nonce', 'er_box_nonce');
    $dim       = get_post_meta($post->ID, '_er_box_dim', true);
    $outer_dim = get_post_meta($post->ID, '_er_box_outer_dim', true);
    $spec      = get_post_meta($post->ID, '_er_box_spec', true);
    $name_en   = get_post_meta($post->ID, '_er_box_name_en', true);
    $def_img   = get_post_meta($post->ID, '_er_box_default_img', true);
    ?>
    <p style="color:#64748b;margin-bottom:10px;">💡 上方標題請填寫<strong>型號代碼</strong>（例如 <code>APP047</code>、<code>ERC001</code>）；若為桶類請於「內徑／容量」填 <code>25L</code> 並將外徑留空。</p>
    <table class="form-table">
      <tr>
        <th><label for="er_box_dim">內徑尺寸 / 容量</label></th>
        <td><input type="text" id="er_box_dim" name="er_box_dim" value="<?php echo esc_attr($dim); ?>" class="regular-text" placeholder="例如：265 x 265 x 230 mm 或 25L" /></td>
      </tr>
      <tr>
        <th><label for="er_box_outer_dim">外徑尺寸（選填）</label></th>
        <td><input type="text" id="er_box_outer_dim" name="er_box_outer_dim" value="<?php echo esc_attr($outer_dim); ?>" class="regular-text" placeholder="例如：280 x 280 x 245 mm" /></td>
      </tr>
      <tr>
        <th><label for="er_box_spec">UN 認證／備註</label></th>
        <td><input type="text" id="er_box_spec" name="er_box_spec" value="<?php echo esc_attr($spec); ?>" class="regular-text" placeholder="例如：12 kg / PG X 或 25L UN 塑膠桶" /></td>
      </tr>
      <tr>
        <th><label for="er_box_name_en">英文名稱（選填）</label></th>
        <td><input type="text" id="er_box_name_en" name="er_box_name_en" value="<?php echo esc_attr($name_en); ?>" class="regular-text" placeholder="留空則同中文型號" /></td>
      </tr>
    </table>
    <?php if ($def_img && !has_post_thumbnail($post->ID)) : ?>
      <p class="description">目前使用佈景主題內建實品圖：<code><?php echo esc_html($def_img); ?></code>（若於右側上傳新圖片將自動取代）。</p>
    <?php endif;
}

function er_save_box_metabox($post_id) {
    if (!isset($_POST['er_box_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['er_box_nonce'])), 'er_box_meta_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    foreach (array('er_box_dim', 'er_box_outer_dim', 'er_box_spec', 'er_box_name_en') as $f) {
        if (isset($_POST[$f])) update_post_meta($post_id, '_' . $f, sanitize_text_field(wp_unslash($_POST[$f])));
    }
}
add_action('save_post_er_box', 'er_save_box_metabox');

function er_seed_default_boxes() {
    if (get_option('er_boxes_seeded_v3')) return;
    $existing = get_posts(array('post_type' => 'er_box', 'post_status' => 'any', 'posts_per_page' => -1));
    $outer_map = array(
        'ERC001' => '280 x 280 x 245 mm',
        'APP048' => '250 x 250 x 425 mm',
        'APP060' => '385 x 281 x 320 mm',
        'APP047' => '545 x 465 x 370 mm',
        'APP056' => '325 x 325 x 561 mm',
        'APP051' => '490 x 490 x 465 mm',
        'APP055' => '915 x 275 x 215 mm',
    );
    if (!empty($existing)) {
        foreach ($existing as $ep) {
            if (isset($outer_map[$ep->post_title]) && !get_post_meta($ep->ID, '_er_box_outer_dim', true)) {
                update_post_meta($ep->ID, '_er_box_outer_dim', $outer_map[$ep->post_title]);
            }
            if ($ep->post_title === 'UN 塑膠桶') {
                update_post_meta($ep->ID, '_er_box_dim', '25L');
            }
        }
        update_option('er_boxes_seeded_v3', 1);
        return;
    }

    $defaults = array(
        array('ERC001', '265 x 265 x 230 mm', '280 x 280 x 245 mm', '12 kg / PG X', 'ERC001', 'ERC001.jpg'),
        array('APP048', '235 x 235 x 410 mm', '250 x 250 x 425 mm', '20 kg / PG X', 'APP048', 'APP048.jpg'),
        array('APP060', '370 x 266 x 305 mm', '385 x 281 x 320 mm', '30 kg / PG X', 'APP060', 'APP060.jpg'),
        array('APP047', '530 x 450 x 355 mm', '545 x 465 x 370 mm', '30 kg / PG X', 'APP047', 'APP047.jpg'),
        array('APP056', '310 x 310 x 546 mm', '325 x 325 x 561 mm', '40 kg / PG X', 'APP056', 'APP056.jpg'),
        array('APP051', '475 x 475 x 450 mm', '490 x 490 x 465 mm', '50 kg / PG X', 'APP051', 'APP051.jpg'),
        array('APP055', '900 x 260 x 200 mm', '915 x 275 x 215 mm', '30 kg / PG X', 'APP055', 'APP055.jpg'),
        array('UN 塑膠桶', '25L', '', 'UN 認證液體容器 (3H1)', 'UN Jerrycan', 'UN-Jerrycan.jpg'),
    );

    foreach ($defaults as $idx => $b) {
        $pid = wp_insert_post(array(
            'post_type'   => 'er_box',
            'post_status' => 'publish',
            'post_title'  => $b[0],
            'menu_order'  => $idx + 1,
        ));
        if ($pid && !is_wp_error($pid)) {
            update_post_meta($pid, '_er_box_dim', $b[1]);
            update_post_meta($pid, '_er_box_outer_dim', $b[2]);
            update_post_meta($pid, '_er_box_spec', $b[3]);
            update_post_meta($pid, '_er_box_name_en', $b[4]);
            update_post_meta($pid, '_er_box_default_img', $b[5]);
        }
    }
    update_option('er_boxes_seeded_v3', 1);
}
add_action('init', 'er_seed_default_boxes', 22);

function er_get_boxes_for_js() {
    $posts = get_posts(array(
        'post_type'      => 'er_box',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
    ));
    $base_uri = get_template_directory_uri() . '/assets/boxes/';
    $out = array();
    foreach ($posts as $p) {
        $img = get_the_post_thumbnail_url($p->ID, 'medium_large');
        if (!$img) {
            $def = get_post_meta($p->ID, '_er_box_default_img', true);
            $img = $def ? $base_uri . $def : $base_uri . 'all-boxes.jpg';
        }
        $out[] = array(
            'id'       => 'box-' . $p->ID,
            'code'     => $p->post_title,
            'codeEn'   => get_post_meta($p->ID, '_er_box_name_en', true) ?: $p->post_title,
            'dim'      => get_post_meta($p->ID, '_er_box_dim', true) ?: '請洽詢',
            'outerDim' => get_post_meta($p->ID, '_er_box_outer_dim', true) ?: '',
            'spec'     => get_post_meta($p->ID, '_er_box_spec', true) ?: 'UN 4G',
            'image'    => $img,
        );
    }
    return $out;
}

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

    // A. 主視覺與 KPI 數據設定
    $wp_customize->add_section('er_hero_section', array(
        'title'    => '乘譽首頁主視覺與 KPI 設定',
        'priority' => 31,
    ));

    $wp_customize->add_setting('er_hero_bg', array(
        'default'           => get_template_directory_uri() . '/assets/hero-cargo.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'er_hero_bg', array(
        'label'   => '主視覺背景圖片（建議 16:9 橫圖）',
        'section' => 'er_hero_section',
    )));

    $hero_fields = array(
        'er_hero_eyebrow' => array('頂部小標', 'EVER REPUTE CORPORATION — EST. 2015', 'text'),
        'er_hero_h1_1'    => array('主標題第一行', 'SAFE LOGISTICS.', 'text'),
        'er_hero_h1_2'    => array('主標題第二行', 'GLOBAL COMPLIANCE.', 'text'),
        'er_hero_sub'     => array('中文副標題', 'IATA CBTA DGR & IMDG CODE Training Center', 'text'),
        'er_hero_desc'    => array('主視覺說明文字', '國際航空運輸協會(IATA)指定之授證訓練中心，提供貨主或運輸相關業者符合全球危險物品操作之教育訓練，訓練考核通過後可獲頒 IATA 國際性訓練證書。並且提供 IMDG Code 海運規則訓練課程，協助企業及運輸業者合規布局全球市場。', 'textarea'),
        'er_stat1_num'    => array('KPI 1 數字', '10+ 年', 'text'),
        'er_stat1_t'      => array('KPI 1 說明', '危險品與化學品運輸顧問資歷', 'text'),
        'er_stat2_num'    => array('KPI 2 數字', '2018 起', 'text'),
        'er_stat2_t'      => array('KPI 2 說明', '國際航空公司指定授權處理資格', 'text'),
        'er_stat3_num'    => array('KPI 3 數字', '9 大類', 'text'),
        'er_stat3_t'      => array('KPI 3 說明', '全類別 UN 包裝、申報與溫控方案', 'text'),
        'er_stat4_num'    => array('KPI 4 數字', 'IATA DGR & IMDG', 'text'),
        'er_stat4_t'      => array('KPI 4 說明', '國際空運與海運法規培訓與企業內訓', 'text'),
    );
    foreach ($hero_fields as $k => $cfg) {
        $wp_customize->add_setting($k, array('default' => $cfg[1], 'sanitize_callback' => $cfg[2] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field'));
        $wp_customize->add_control($k, array('label' => $cfg[0], 'section' => 'er_hero_section', 'type' => $cfg[2]));
    }

    // B. 核心產業領域與兩大企業解決方案
    $wp_customize->add_section('er_solutions_section', array(
        'title'    => '乘譽解決方案與產業領域',
        'priority' => 32,
    ));

    $wp_customize->add_setting('er_p1_img', array(
        'default'           => get_template_directory_uri() . '/assets/un-packaging.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'er_p1_img', array(
        'label'   => '解決方案一圖片（UN 包裝實景）',
        'section' => 'er_solutions_section',
    )));

    $wp_customize->add_setting('er_p2_img', array(
        'default'           => get_template_directory_uri() . '/assets/advisory-team.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'er_p2_img', array(
        'label'   => '解決方案二圖片（顧問團隊／培訓）',
        'section' => 'er_solutions_section',
    )));

    $sol_fields = array(
        'er_sec_1'    => array('核心產業 1', '半導體與特用化學', 'text'),
        'er_sec_2'    => array('核心產業 2', '新能源與鋰電池', 'text'),
        'er_sec_3'    => array('核心產業 3', '無人機與電動載具', 'text'),
        'er_sec_4'    => array('核心產業 4', '生技醫療與冷鏈', 'text'),
        'er_sec_5'    => array('核心產業 5', '國際航空與貨運承攬', 'text'),
        'er_p1_badge' => array('方案一圖片標籤', 'PG I / II / III • UN 4G CERTIFIED', 'text'),
        'er_p1_title' => array('方案一標題', '國際航空授權處理與 UN 認證包裝', 'text'),
        'er_p1_desc'  => array('方案一說明', '針對各類化學品、鋰電池與溫控貨品，依據 Packing Group I、II、III 危險等級與內外包裝淨量規定，提供標準與客製化 UN 紙箱、乾冰／保冷袋溫控封裝，並精準對接各大國際航空公司特別條款完成 DGD 申報。', 'textarea'),
        'er_p1_b1_t'  => array('方案一重點 1 標題', '精準航司規範判讀', 'text'),
        'er_p1_b1_d'  => array('方案一重點 1 說明', '熟悉 CI 華航、BR 長榮、EK 阿聯酋、UPS 與 FedEx 之嚴格條款與淨量限制。', 'textarea'),
        'er_p1_b2_t'  => array('方案一重點 2 標題', '桃園機場即時作業支援', 'text'),
        'er_p1_b2_d'  => array('方案一重點 2 說明', '鄰近桃園國際機場貨運樞紐，快速支援現場封裝、標籤補正與緊急出貨。', 'textarea'),
        'er_p2_badge' => array('方案二圖片標籤', 'IATA CBTA • GHS / SDS ADVISORY', 'text'),
        'er_p2_title' => array('方案二標題', 'IATA CBTA DGR Training Provider', 'text'),
        'er_p2_desc'  => array('方案二說明', '2026年9月乘譽國際獲得IATA核可為CBTA Center Provider。同年10月起，我們陸續提供「以能力為基礎之訓練與評估」課程予貨主或運輸相關業者，協助受訓學員取得國際級DGR證照。', 'textarea'),
        'er_p2_b1_t'  => array('方案二重點 1 標題', '年度 DGR 與鋰電池法規更新', 'text'),
        'er_p2_b1_d'  => array('方案二重點 1 說明', '即時掌握最新年度 IATA DGR 修訂、UN38.3 規範與電池充電狀態（SoC）要求。', 'textarea'),
        'er_p2_b2_t'  => array('方案二重點 2 標題', '客製化企業出貨 SOP 建置', 'text'),
        'er_p2_b2_d'  => array('方案二重點 2 說明', '直接以貴司產品特性編寫 SDS 並建立標準作業流程，降低長期合規成本。', 'textarea'),
    );
    foreach ($sol_fields as $k => $cfg) {
        $wp_customize->add_setting($k, array('default' => $cfg[1], 'sanitize_callback' => $cfg[2] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field'));
        $wp_customize->add_control($k, array('label' => $cfg[0], 'section' => 'er_solutions_section', 'type' => $cfg[2]));
    }

    // C. 品牌里程碑與合作迴響
    $wp_customize->add_section('er_heritage_section', array(
        'title'    => '乘譽里程碑與合作迴響',
        'priority' => 33,
    ));
    $her_fields = array(
        'er_about_desc' => array('關於乘譽簡介', '乘譽國際（Ever Repute, GoER）企業總部位於台灣桃園，鄰近桃園國際機場航空物流樞紐。我們結合實務包裝技術、航空公司規範判讀與國際法規教學能量，協助台灣與全球企業在嚴格的跨國法規下，實現運輸安全最佳化。', 'textarea'),
        'er_ms1_year'   => array('里程碑 1 年份', '2015', 'text'),
        'er_ms1_t'      => array('里程碑 1 標題', '成立乘譽國際有限公司', 'text'),
        'er_ms1_d'      => array('里程碑 1 說明', '深耕台灣桃園，專注為全球客戶提供化學品及危險物品於陸、海、空運運輸模式中的客製化專業顧問與安全包裝服務。', 'textarea'),
        'er_ms2_year'   => array('里程碑 2 年份', '2018', 'text'),
        'er_ms2_t'      => array('里程碑 2 標題', '獲國際航空公司指定授權處理資格', 'text'),
        'er_ms2_d'      => array('里程碑 2 說明', '陸續受託成為全球知名國際級航空公司指定之危險物品授權處理公司，針對各航空公司之專業級客戶提供精確、即時的服務支援。', 'textarea'),
        'er_ms3_year'   => array('里程碑 3 年份', '2019–今', 'text'),
        'er_ms3_t'      => array('里程碑 3 標題', 'IATA DGR & IMDG 法規訓練及危險物品運輸顧問', 'text'),
        'er_ms3_d'      => array('里程碑 3 說明', '因應美國、歐盟及主要工業國家對危險品及化學品法規日趨嚴謹，提供空運及海運危險物品運送法規訓練，及企業全方位危險物品運輸顧問服務。', 'textarea'),
        'er_t1_quote'   => array('合作迴響 1 評語', '「我們出口歐美的半導體顯影液與特用化學品法規非常繁雜，乘譽團隊從 SDS 檢核、UN 紙箱配置到航空公司 DGD 申報全程把關，讓我們的急件出貨零退關、交期完全掌握。」', 'textarea'),
        'er_t1_author'  => array('合作迴響 1 稱謂', '陳經理', 'text'),
        'er_t1_role'    => array('合作迴響 1 職稱／公司', '供應鏈與出口物流主管｜台灣半導體化學材料製造商', 'text'),
        'er_t2_quote'   => array('合作迴響 2 評語', '「每年 IATA 鋰電池運輸規範都在更新，乘譽不僅協助我們解決高瓦時無人機電池的空運難題，更直接到廠開設企業內訓，幫助研發與包裝團隊建立完整 SOP。」', 'textarea'),
        'er_t2_author'  => array('合作迴響 2 稱謂', '林總監', 'text'),
        'er_t2_role'    => array('合作迴響 2 職稱／公司', '海外業務總監｜工業無人機與電動載具品牌', 'text'),
        'er_t3_quote'   => array('合作迴響 3 評語', '「身為貨運承攬業者，最看重授權處理夥伴的專業度與反應速度。乘譽鄰近桃園機場且熟悉華航、長榮與各大外籍航司條款，是我們處理高難度危險品的首選夥伴。」', 'textarea'),
        'er_t3_author'  => array('合作迴響 3 稱謂', '張副理', 'text'),
        'er_t3_role'    => array('合作迴響 3 職稱／公司', '空運出口部副理｜國際貨運承攬企業', 'text'),
    );
    foreach ($her_fields as $k => $cfg) {
        $wp_customize->add_setting($k, array('default' => $cfg[1], 'sanitize_callback' => $cfg[2] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field'));
        $wp_customize->add_control($k, array('label' => $cfg[0], 'section' => 'er_heritage_section', 'type' => $cfg[2]));
    }
}
add_action('customize_register', 'er_customize_register');

function er_get_opt($key, $default = '') {
    $val = get_theme_mod($key, $default);
    return ($val === '' || $val === null) ? $default : $val;
}

function er_get_zh_overrides_for_js() {
    return array(
        'hero_sub'   => er_get_opt('er_hero_sub', 'IATA CBTA DGR & IMDG CODE Training Center'),
        'hero_desc'  => er_get_opt('er_hero_desc', '國際航空運輸協會(IATA)指定之授證訓練中心，提供貨主或運輸相關業者符合全球危險物品操作之教育訓練，訓練考核通過後可獲頒 IATA 國際性訓練證書。並且提供 IMDG Code 海運規則訓練課程，協助企業及運輸業者合規布局全球市場。'),
        'stat1_num'  => er_get_opt('er_stat1_num', '10+ 年'),
        'stat1_t'    => er_get_opt('er_stat1_t', '危險品與化學品運輸顧問資歷'),
        'stat2_num'  => er_get_opt('er_stat2_num', '2018 起'),
        'stat2_t'    => er_get_opt('er_stat2_t', '國際航空公司指定授權處理資格'),
        'stat3_num'  => er_get_opt('er_stat3_num', '9 大類'),
        'stat3_t'    => er_get_opt('er_stat3_t', '全類別 UN 包裝、申報與溫控方案'),
        'stat4_num'  => er_get_opt('er_stat4_num', 'IATA DGR & IMDG'),
        'stat4_t'    => er_get_opt('er_stat4_t', '國際空運與海運法規培訓與企業內訓'),
        'sec_1'      => er_get_opt('er_sec_1', '半導體與特用化學'),
        'sec_2'      => er_get_opt('er_sec_2', '新能源與鋰電池'),
        'sec_3'      => er_get_opt('er_sec_3', '無人機與電動載具'),
        'sec_4'      => er_get_opt('er_sec_4', '生技醫療與冷鏈'),
        'sec_5'      => er_get_opt('er_sec_5', '國際航空與貨運承攬'),
        'p1_title'   => er_get_opt('er_p1_title', '國際航空授權處理與 UN 認證包裝'),
        'p1_desc'    => er_get_opt('er_p1_desc', '針對各類化學品、鋰電池與溫控貨品，依據 Packing Group I、II、III 危險等級與內外包裝淨量規定，提供標準與客製化 UN 紙箱、乾冰／保冷袋溫控封裝，並精準對接各大國際航空公司特別條款完成 DGD 申報。'),
        'p1_b1_t'    => er_get_opt('er_p1_b1_t', '精準航司規範判讀'),
        'p1_b1_d'    => er_get_opt('er_p1_b1_d', '熟悉 CI 華航、BR 長榮、EK 阿聯酋、UPS 與 FedEx 之嚴格條款與淨量限制。'),
        'p1_b2_t'    => er_get_opt('er_p1_b2_t', '桃園機場即時作業支援'),
        'p1_b2_d'    => er_get_opt('er_p1_b2_d', '鄰近桃園國際機場貨運樞紐，快速支援現場封裝、標籤補正與緊急出貨。'),
        'p2_title'   => er_get_opt('er_p2_title', 'IATA CBTA DGR Training Provider'),
        'p2_desc'    => er_get_opt('er_p2_desc', '2026年9月乘譽國際獲得IATA核可為CBTA Center Provider。同年10月起，我們陸續提供「以能力為基礎之訓練與評估」課程予貨主或運輸相關業者，協助受訓學員取得國際級DGR證照。'),
        'p2_b1_t'    => er_get_opt('er_p2_b1_t', '年度 DGR 與鋰電池法規更新'),
        'p2_b1_d'    => er_get_opt('er_p2_b1_d', '即時掌握最新年度 IATA DGR 修訂、UN38.3 規範與電池充電狀態（SoC）要求。'),
        'p2_b2_t'    => er_get_opt('er_p2_b2_t', '客製化企業出貨 SOP 建置'),
        'p2_b2_d'    => er_get_opt('er_p2_b2_d', '直接以貴司產品特性編寫 SDS 並建立標準作業流程，降低長期合規成本。'),
        'about_desc' => er_get_opt('er_about_desc', '乘譽國際（Ever Repute, GoER）企業總部位於台灣桃園，鄰近桃園國際機場航空物流樞紐。我們結合實務包裝技術、航空公司規範判讀與國際法規教學能量，協助台灣與全球企業在嚴格的跨國法規下，實現運輸安全最佳化。'),
        'ms1_t'      => er_get_opt('er_ms1_t', '成立乘譽國際有限公司'),
        'ms1_d'      => er_get_opt('er_ms1_d', '深耕台灣桃園，專注為全球客戶提供化學品及危險物品於陸、海、空運運輸模式中的客製化專業顧問與安全包裝服務。'),
        'ms2_t'      => er_get_opt('er_ms2_t', '獲國際航空公司指定授權處理資格'),
        'ms2_d'      => er_get_opt('er_ms2_d', '陸續受託成為全球知名國際級航空公司指定之危險物品授權處理公司，針對各航空公司之專業級客戶提供精確、即時的服務支援。'),
        'ms3_year'   => er_get_opt('er_ms3_year', '2019–今'),
        'ms3_t'      => er_get_opt('er_ms3_t', 'IATA DGR & IMDG 法規訓練及危險物品運輸顧問'),
        'ms3_d'      => er_get_opt('er_ms3_d', '因應美國、歐盟及主要工業國家對危險品及化學品法規日趨嚴謹，提供空運及海運危險物品運送法規訓練，及企業全方位危險物品運輸顧問服務。'),
    );
}

function er_get_testimonials_for_js() {
    return array(
        array(
            'zh' => array(
                'quote'  => er_get_opt('er_t1_quote', '「我們出口歐美的半導體顯影液與特用化學品法規非常繁雜，乘譽團隊從 SDS 檢核、UN 紙箱配置到航空公司 DGD 申報全程把關，讓我們的急件出貨零退關、交期完全掌握。」'),
                'author' => er_get_opt('er_t1_author', '陳經理'),
                'role'   => er_get_opt('er_t1_role', '供應鏈與出口物流主管｜台灣半導體化學材料製造商'),
            ),
            'en' => array(
                'quote'  => '"Exporting semiconductor developers and specialty chemicals to the US and EU involves complex regulations. Ever Repute handles everything from SDS verification and UN packaging to airline DGD filing—giving us zero rejections and reliable lead times."',
                'author' => 'Manager Chen',
                'role'   => 'Supply Chain & Export Logistics Lead | Semiconductor Chemical Manufacturer',
            ),
        ),
        array(
            'zh' => array(
                'quote'  => er_get_opt('er_t2_quote', '「每年 IATA 鋰電池運輸規範都在更新，乘譽不僅協助我們解決高瓦時無人機電池的空運難題，更直接到廠開設企業內訓，幫助研發與包裝團隊建立完整 SOP。」'),
                'author' => er_get_opt('er_t2_author', '林總監'),
                'role'   => er_get_opt('er_t2_role', '海外業務總監｜工業無人機與電動載具品牌'),
            ),
            'en' => array(
                'quote'  => '"With IATA lithium battery rules changing every year, Ever Repute not only solved our high-Wh drone battery air freight challenges, but also delivered on-site training to establish solid internal SOPs."',
                'author' => 'Director Lin',
                'role'   => 'Global Sales Director | Industrial UAV & EV Brand',
            ),
        ),
        array(
            'zh' => array(
                'quote'  => er_get_opt('er_t3_quote', '「身為貨運承攬業者，最看重授權處理夥伴的專業度與反應速度。乘譽鄰近桃園機場且熟悉華航、長榮與各大外籍航司條款，是我們處理高難度危險品的首選夥伴。」'),
                'author' => er_get_opt('er_t3_author', '張副理'),
                'role'   => er_get_opt('er_t3_role', '空運出口部副理｜國際貨運承攬企業'),
            ),
            'en' => array(
                'quote'  => '"As an international freight forwarder, we rely on fast, accurate authorized DG handlers. Located right next to TPE Airport and deeply versed in CI, BR, and global carrier rules, Ever Repute is our go-to partner."',
                'author' => 'Deputy Manager Chang',
                'role'   => 'Air Export Department | International Freight Forwarder',
            ),
        ),
    );
}

/**
 * 4. 處理前台聯絡表單送出（AJAX：同時寫入 WordPress 後台「客戶諮詢紀錄」+ 寄送 Email 給業務）
 */
function er_handle_contact_inquiry() {
    check_ajax_referer('er_contact_nonce', 'nonce');

    // 1. 隱形蜜罐陷阱（Honeypot）：機器人填寫隱藏欄位時靜默攔截（不寫入後台、不寄信）
    $hp = isset($_POST['website_url']) ? trim((string)wp_unslash($_POST['website_url'])) : '';
    if ($hp !== '') {
        wp_send_json_success(array('msg' => 'ok'));
    }

    // 2. 填寫時間鎖（Time-Trap）：載入後不到 3 秒即送出判定為機器人
    $form_ts = isset($_POST['form_ts']) ? (int)$_POST['form_ts'] : 0;
    if ($form_ts > 0 && (time() - $form_ts) < 3) {
        wp_send_json_error(array('msg' => '表單送出速度過快，請確認填寫內容後再試一次。'));
    }

    // 3. 同 IP 頻率限制（Rate Limiting）：10 分鐘內最多送出 3 次
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $rl_key = 'er_rl_' . md5($ip);
    $rl_cnt = (int)get_transient($rl_key);
    if ($rl_cnt >= 3) {
        wp_send_json_error(array('msg' => '短時間內送出次數過多，請於 10 分鐘後再試，或直接致電與我們聯繫。'));
    }
    set_transient($rl_key, $rl_cnt + 1, 10 * MINUTE_IN_SECONDS);

    $name    = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $company = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $email   = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field(wp_unslash($_POST['service'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (empty($name) || empty($phone) || !is_email($email) || empty($message)) {
        wp_send_json_error(array('msg' => '請完整填寫必填欄位（姓名、聯絡電話、有效信箱與諮詢內容）。'));
    }
    if (er_is_spam_email($email)) {
        wp_send_json_success(array('msg' => 'ok'));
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
 * 過濾常見 Gmail 多點號機器人（例如 ird.3q.da.n.ie.l.l.o.pez@gmail.com）
 */
function er_is_spam_email($email) {
    $parts = explode('@', strtolower(trim($email)));
    if (count($parts) !== 2) return true;
    list($local, $domain) = $parts;
    if (in_array($domain, array('gmail.com', 'googlemail.com'), true) && substr_count($local, '.') >= 3) {
        return true;
    }
    return false;
}

/**
 * 5. 處理頁尾電子報訂閱（含 4 重防機器人：蜜罐、時間鎖、IP 頻率限制、Gmail 點號過濾）
 */
function er_handle_newsletter_subscribe() {
    check_ajax_referer('er_contact_nonce', 'nonce');

    // 1. 隱形蜜罐陷阱
    $hp = isset($_POST['nl_website']) ? trim((string)wp_unslash($_POST['nl_website'])) : '';
    if ($hp !== '') {
        wp_send_json_success(array('msg' => 'ok'));
    }

    // 2. 填寫時間鎖（載入後不到 3 秒即送出靜默攔截）
    $nl_ts = isset($_POST['nl_ts']) ? (int)$_POST['nl_ts'] : 0;
    if ($nl_ts > 0 && (time() - $nl_ts) < 3) {
        wp_send_json_success(array('msg' => 'ok'));
    }

    // 3. 同 IP 頻率限制（10 分鐘內最多訂閱 2 次）
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $rl_key = 'er_nl_rl_' . md5($ip);
    $rl_cnt = (int)get_transient($rl_key);
    if ($rl_cnt >= 2) {
        wp_send_json_success(array('msg' => 'ok'));
    }
    set_transient($rl_key, $rl_cnt + 1, 10 * MINUTE_IN_SECONDS);

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!is_email($email)) {
        wp_send_json_error(array('msg' => '請輸入有效的電子信箱。'));
    }

    // 4. Gmail 多點號垃圾機器人過濾
    if (er_is_spam_email($email)) {
        wp_send_json_success(array('msg' => 'ok'));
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
// 電子報訂閱端點已停用，避免機器人直接透過 admin-ajax.php 發送垃圾訂閱信
// add_action('wp_ajax_er_subscribe_newsletter', 'er_handle_newsletter_subscribe');
// add_action('wp_ajax_nopriv_er_subscribe_newsletter', 'er_handle_newsletter_subscribe');

/**
 * 6. 內建 Zoho Mail / SMTP 寄信設定（免裝外掛，相容 WP 5.4.1，含一鍵寄送測試信）
 */
function er_register_smtp_menu() {
    add_submenu_page(
        'edit.php?post_type=er_inquiry',
        '郵件寄送 (SMTP) 設定',
        '郵件寄送 (SMTP) 設定',
        'manage_options',
        'er-smtp-settings',
        'er_render_smtp_settings_page'
    );
}
add_action('admin_menu', 'er_register_smtp_menu');

function er_configure_phpmailer($phpmailer) {
    $opts = get_option('er_smtp_settings', array());
    if (empty($opts['enabled']) || empty($opts['host']) || empty($opts['user']) || empty($opts['pass'])) {
        return;
    }
    $phpmailer->isSMTP();
    $phpmailer->Host       = trim($opts['host']);
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = !empty($opts['port']) ? (int)$opts['port'] : 465;
    $phpmailer->SMTPSecure = !empty($opts['secure']) ? $opts['secure'] : 'ssl';
    $phpmailer->Username   = trim($opts['user']);
    $phpmailer->Password   = $opts['pass'];
    // Zoho Mail 規定寄件者 From 必須與 SMTP 登入帳號一致，避免 553 Relaying disallowed
    $phpmailer->From       = trim($opts['user']);
    $phpmailer->FromName   = !empty($opts['from_name']) ? $opts['from_name'] : '乘譽國際官網 Ever Repute';
}
add_action('phpmailer_init', 'er_configure_phpmailer');

function er_render_smtp_settings_page() {
    if (!current_user_can('manage_options')) return;

    $opts = wp_parse_args(get_option('er_smtp_settings', array()), array(
        'enabled'   => 1,
        'host'      => 'smtp.zoho.com',
        'secure'    => 'ssl',
        'port'      => 465,
        'user'      => er_get_opt('er_email', 'sales@everrepute.com.tw'),
        'pass'      => '',
        'from_name' => '乘譽國際官網 Ever Repute',
    ));

    $notice = '';
    if (isset($_POST['er_smtp_save']) && check_admin_referer('er_smtp_nonce_action', 'er_smtp_nonce_field')) {
        $new_pass = isset($_POST['er_smtp_pass']) ? (string)wp_unslash($_POST['er_smtp_pass']) : '';
        $opts['enabled']   = !empty($_POST['er_smtp_enabled']) ? 1 : 0;
        $opts['host']      = sanitize_text_field(wp_unslash($_POST['er_smtp_host'] ?? 'smtp.zoho.com'));
        $opts['secure']    = in_array($_POST['er_smtp_secure'] ?? 'ssl', array('ssl', 'tls'), true) ? $_POST['er_smtp_secure'] : 'ssl';
        $opts['port']      = (int)($_POST['er_smtp_port'] ?? 465);
        $opts['user']      = sanitize_email(wp_unslash($_POST['er_smtp_user'] ?? ''));
        $opts['from_name'] = sanitize_text_field(wp_unslash($_POST['er_smtp_from_name'] ?? '乘譽國際官網 Ever Repute'));
        if ($new_pass !== '') {
            $opts['pass'] = $new_pass;
        }
        update_option('er_smtp_settings', $opts);
        $notice = '<div class="notice notice-success is-dismissible"><p><strong>SMTP 設定已儲存！</strong> 請點下方「寄送測試信」確認收信是否正常。</p></div>';
    }

    if (isset($_POST['er_smtp_test']) && check_admin_referer('er_smtp_nonce_action', 'er_smtp_nonce_field')) {
        $test_to = sanitize_email(wp_unslash($_POST['er_smtp_test_to'] ?? er_get_opt('er_email', 'sales@everrepute.com.tw')));
        $mail_err = '';
        $err_cb = function($wp_error) use (&$mail_err) {
            if (is_wp_error($wp_error)) {
                $mail_err = $wp_error->get_error_message();
            }
        };
        add_action('wp_mail_failed', $err_cb);
        $sent = wp_mail(
            $test_to,
            '【乘譽官網測試信】Zoho Mail SMTP 連線成功',
            "恭喜！您的乘譽國際官網已成功透過 Zoho Mail SMTP 寄出信件。\n\n測試時間：" . current_time('Y-m-d H:i:s')
        );
        remove_action('wp_mail_failed', $err_cb);
        if ($sent) {
            $notice = '<div class="notice notice-success is-dismissible"><p><strong>測試信寄出成功！</strong> 請至 <code>' . esc_html($test_to) . '</code> 收信確認。</p></div>';
        } else {
            $notice = '<div class="notice notice-error"><p><strong>測試信寄送失敗：</strong> ' . esc_html($mail_err ?: '請檢查 SMTP 主機、Port、帳號或 Zoho 應用程式密碼是否正確。') . '</p></div>';
        }
    }
    ?>
    <div class="wrap">
      <h1>郵件寄送 (SMTP) 設定 — Zoho Mail 專用</h1>
      <p>設定完成後，官網表單諮詢與快訊訂閱將自動透過 <strong>Zoho Mail SMTP</strong> 寄送到 <code><?php echo esc_html(er_get_opt('er_email', 'sales@everrepute.com.tw')); ?></code>，不需安裝任何第三方外掛。</p>
      <?php echo $notice; ?>
      <form method="post" style="max-width:720px;background:#fff;padding:20px 24px;border:1px solid #ccd0d4;margin-top:16px;">
        <?php wp_nonce_field('er_smtp_nonce_action', 'er_smtp_nonce_field'); ?>
        <table class="form-table">
          <tr>
            <th>啟用 SMTP 寄信</th>
            <td><label><input type="checkbox" name="er_smtp_enabled" value="1" <?php checked($opts['enabled'], 1); ?> /> 啟用自訂 SMTP 伺服器寄信</label></td>
          </tr>
          <tr>
            <th><label for="er_smtp_host">SMTP 主機</label></th>
            <td>
              <input type="text" id="er_smtp_host" name="er_smtp_host" value="<?php echo esc_attr($opts['host']); ?>" class="regular-text" />
              <p class="description">Zoho Mail 標準主機為 <code>smtp.zoho.com</code>（企業付費版若帳號為自訂網域亦可能為 <code>smtppro.zoho.com</code>）。</p>
            </td>
          </tr>
          <tr>
            <th><label for="er_smtp_secure">加密方式 &amp; 連接埠</label></th>
            <td>
              <select id="er_smtp_secure" name="er_smtp_secure">
                <option value="ssl" <?php selected($opts['secure'], 'ssl'); ?>>SSL（建議，Port 465）</option>
                <option value="tls" <?php selected($opts['secure'], 'tls'); ?>>TLS（Port 587）</option>
              </select>
              <input type="number" name="er_smtp_port" value="<?php echo esc_attr($opts['port']); ?>" style="width:90px;margin-left:8px;" />
            </td>
          </tr>
          <tr>
            <th><label for="er_smtp_user">Zoho 信箱帳號</label></th>
            <td>
              <input type="email" id="er_smtp_user" name="er_smtp_user" value="<?php echo esc_attr($opts['user']); ?>" class="regular-text" placeholder="sales@everrepute.com.tw" />
              <p class="description">必須填寫完整的 Zoho 信箱帳號（例如 <code>sales@everrepute.com.tw</code>）。</p>
            </td>
          </tr>
          <tr>
            <th><label for="er_smtp_pass">Zoho 密碼 / 應用程式密碼</label></th>
            <td>
              <input type="password" id="er_smtp_pass" name="er_smtp_pass" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo !empty($opts['pass']) ? '（已儲存密碼，不修改請留空）' : '請輸入密碼或 Zoho App Password'; ?>" />
              <p class="description">若 Zoho 帳號有開啟兩步驟驗證 (2FA)，請至 Zoho 帳號安全性建立一組「應用程式專屬密碼 (App Password)」貼上。</p>
            </td>
          </tr>
          <tr>
            <th><label for="er_smtp_from_name">寄件者顯示名稱</label></th>
            <td><input type="text" id="er_smtp_from_name" name="er_smtp_from_name" value="<?php echo esc_attr($opts['from_name']); ?>" class="regular-text" /></td>
          </tr>
        </table>
        <p class="submit"><button type="submit" name="er_smtp_save" class="button button-primary">儲存 SMTP 設定</button></p>

        <hr style="margin:24px 0;" />
        <h2>寄送測試信</h2>
        <p>
          <input type="email" name="er_smtp_test_to" value="<?php echo esc_attr(er_get_opt('er_email', 'sales@everrepute.com.tw')); ?>" class="regular-text" />
          <button type="submit" name="er_smtp_test" class="button">立即寄送測試信</button>
        </p>
      </form>
    </div>
    <?php
}

/**
 * 7. SEO 防 404 與內建 XML Sitemap（相容 WordPress 5.4.1，免裝外掛）
 *    - 自動產生 /sitemap.xml（及 /wp-sitemap.xml、/sitemap_index.xml）
 *    - 自動將舊官網 .html 及找不到的 404 頁面 301 永久轉址至新版對應區塊
 */
function er_serve_xml_sitemap() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $req_path = strtolower(trim((string)parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH), '/'));
    if (!in_array($req_path, array('sitemap.xml', 'wp-sitemap.xml', 'sitemap_index.xml'), true)) {
        return;
    }

    $posts = get_posts(array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 100,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ));

    $home_lastmod = !empty($posts) ? get_post_modified_time('c', true, $posts[0]) : gmdate('c');

    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');
    header('X-Robots-Tag: noindex, follow');

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    echo "  <url>\n";
    echo '    <loc>' . esc_url(home_url('/')) . "</loc>\n";
    echo '    <lastmod>' . esc_html($home_lastmod) . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>1.0</priority>\n";
    echo "  </url>\n";

    foreach ($posts as $p) {
        if ($p->post_title === 'Hello world!' || $p->post_title === '網站第一篇文章') {
            continue;
        }
        echo "  <url>\n";
        echo '    <loc>' . esc_url(get_permalink($p)) . "</loc>\n";
        echo '    <lastmod>' . esc_html(get_post_modified_time('c', true, $p)) . "</lastmod>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        echo "  </url>\n";
    }
    echo "</urlset>\n";
    exit;
}
add_action('init', 'er_serve_xml_sitemap', 1);

function er_add_sitemap_to_robots($output, $public) {
    if ($public && stripos($output, 'Sitemap:') === false) {
        $output .= "\nSitemap: " . esc_url(home_url('/sitemap.xml')) . "\n";
    }
    return $output;
}
add_filter('robots_txt', 'er_add_sitemap_to_robots', 10, 2);

function er_redirect_legacy_404() {
    if (!is_404() || is_admin() || (function_exists('wp_doing_ajax') && wp_doing_ajax())) {
        return;
    }

    $req_uri  = isset($_SERVER['REQUEST_URI']) ? (string)wp_unslash($_SERVER['REQUEST_URI']) : '';
    $req_path = strtolower((string)parse_url($req_uri, PHP_URL_PATH));

    // 靜態資源檔維持正常 404，避免圖片或樣式表誤轉址
    if (preg_match('/\.(jpg|jpeg|png|gif|webp|svg|ico|css|js|map|woff|woff2|ttf|eot|pdf|zip|xml|txt)$/i', $req_path)) {
        return;
    }

    $target = home_url('/');
    if (preg_match('/contact/i', $req_path)) {
        $target = home_url('/#contact');
    } elseif (preg_match('/(service|product|pack|box|dgd|sds|lithium|label|imdg)/i', $req_path)) {
        $target = home_url('/#services');
    } elseif (preg_match('/(about|company|profile|history)/i', $req_path)) {
        $target = home_url('/#about');
    } elseif (preg_match('/(news|course|training|class|cbta|dgr|bulletin)/i', $req_path)) {
        $target = home_url('/#news');
    } elseif (preg_match('/solution/i', $req_path)) {
        $target = home_url('/#solutions');
    }

    wp_redirect($target, 301);
    exit;
}
add_action('template_redirect', 'er_redirect_legacy_404', 99);


