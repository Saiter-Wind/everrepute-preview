<?php
if (!defined('ABSPATH')) {
    exit;
}
$er_phone   = er_get_opt('er_phone', '+886-3-321-2151');
$er_fax     = er_get_opt('er_fax', '+886-3-321-2002');
$er_email   = er_get_opt('er_email', 'sales@everrepute.com.tw');
$er_addr_zh = er_get_opt('er_address_zh', '33859 桃園市蘆竹區南崁路一段83號12樓-4');
$home_url   = home_url('/');
?>

  <!-- ENTERPRISE FOOTER -->
  <footer class="bg-[#061324] text-slate-300 pt-16 pb-10 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-12 gap-10 pb-12 border-b border-white/10">
        <div class="md:col-span-4 space-y-4">
          <div class="flex items-center gap-3.5">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/goer-logo-white.png'); ?>" alt="GoER Ever Repute Logo" class="h-10 w-auto object-contain" />
            <div class="border-l border-white/15 pl-3.5">
              <p class="text-base font-bold text-white" data-i18n="hq_name">乘譽國際有限公司</p>
              <p class="text-[10px] text-slate-400 tracking-[0.14em] uppercase">Ever Repute Corporation</p>
            </div>
          </div>
          <p class="text-xs text-slate-400 leading-relaxed" data-i18n-html="footer_info">
            <?php echo esc_html($er_addr_zh); ?><br />
            電話：<?php echo esc_html($er_phone); ?>　傳真：<?php echo esc_html($er_fax); ?><br />
            信箱：<?php echo esc_html($er_email); ?>
          </p>
        </div>

        <div class="md:col-span-4">
          <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-white mb-4" data-i18n="footer_links">快速連結</h4>
          <ul class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-xs text-slate-400">
            <li><a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('packaging')" class="hover:text-white transition-colors" data-i18n="ql_1">UN 紙箱及包裝服務</a></li>
            <li><a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('transport')" class="hover:text-white transition-colors" data-i18n="ql_2">危險物品申報 (DGD)</a></li>
            <li><a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('transport')" class="hover:text-white transition-colors" data-i18n="ql_3">鋰電池航空運輸</a></li>
            <li><a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('training')" class="hover:text-white transition-colors" data-i18n="ql_4">IATA DGR 規則訓練</a></li>
            <li><a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('training')" class="hover:text-white transition-colors" data-i18n="ql_5">SDS 物質安全資料表</a></li>
            <li><a href="<?php echo esc_url($home_url . '#news'); ?>" class="hover:text-white transition-colors" data-i18n="ql_6">最新課程與公告</a></li>
          </ul>
        </div>

        <div class="md:col-span-4">
          <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-white mb-4" data-i18n="nl_title">訂閱法規與開課快訊</h4>
          <p class="text-xs text-slate-400 mb-3" data-i18n="nl_desc">第一時間掌握最新 IATA DGR 修訂與開課日期。</p>
          <form onsubmit="handleNewsletter(event)" class="flex relative">
            <input type="hidden" id="er-nl-ts" value="<?php echo esc_attr(time()); ?>" />
            <input id="newsletter-hp" name="nl_website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" />
            <input id="newsletter-email" type="email" required data-i18n-placeholder="p_nl" placeholder="輸入您的 Email" class="flex-1 min-w-0 px-3 py-2.5 text-xs bg-slate-900 border border-slate-700 text-white placeholder-slate-500 focus:border-sky-400 outline-none" />
            <button type="submit" class="px-4 py-2.5 bg-[#005ea8] hover:bg-[#0070c9] text-white text-xs font-semibold shrink-0 transition-colors" data-i18n="nl_btn">訂閱</button>
          </form>
          <p id="newsletter-msg" class="hidden text-xs text-emerald-400 mt-2" data-i18n="nl_success">感謝訂閱！您將收到最新的危險品法規與課程通知。</p>
        </div>
      </div>

      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
        <p>© COPYRIGHT EVER REPUTE CORPORATION. ALL RIGHTS RESERVED.</p>
        <div class="flex items-center gap-4">
          <a href="<?php echo esc_url($home_url . '#about'); ?>" class="hover:text-slate-300" data-i18n="nav_about">關於乘譽</a>
          <span>|</span>
          <a href="<?php echo esc_url($home_url . '#contact'); ?>" class="hover:text-slate-300" data-i18n="nav_contact">聯絡乘譽</a>
          <span>|</span>
          <button onclick="toggleLanguage()" class="hover:text-slate-300">繁體中文 / English</button>
        </div>
      </div>
    </div>
  </footer>

  <!-- Go to Top Floating Button -->
  <button id="go-top-btn" onclick="window.scrollTo({top:0, behavior:'smooth'})" class="fixed bottom-6 right-6 z-30 w-10 h-10 bg-[#091a30] hover:bg-[#005ea8] text-white shadow-lg flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 border border-white/15" aria-label="Go to top">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
  </button>

  <!-- Service Detail Modal -->
  <div id="service-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" onclick="if(event.target === this) closeModal()">
    <div class="bg-white max-w-xl w-full shadow-2xl border border-slate-200 overflow-hidden fade-in">
      <div class="bg-[#091a30] text-white px-7 py-5 flex items-start justify-between gap-4">
        <div>
          <span id="modal-tag" class="text-[11px] font-bold uppercase tracking-[0.18em] text-sky-300"></span>
          <h3 id="modal-title" class="text-xl font-bold mt-1"></h3>
        </div>
        <button onclick="closeModal()" class="text-slate-300 hover:text-white p-1" aria-label="Close">✕</button>
      </div>
      <div class="p-7 space-y-5">
        <img id="modal-img" src="" alt="" class="hidden w-full h-52 object-cover border border-slate-200" />
        <p id="modal-desc" class="text-sm text-slate-600 leading-relaxed"></p>
        <div id="modal-bullets-wrap" class="bg-slate-50 p-5 border border-slate-200">
          <p class="text-xs font-bold text-[#091a30] uppercase tracking-wider mb-2.5" data-i18n="modal_highlights">重點服務內容與規範</p>
          <ul id="modal-bullets" class="space-y-1.5 text-xs text-slate-700 list-disc pl-4"></ul>
        </div>
        <div class="pt-2 flex items-center justify-end gap-3">
          <button onclick="closeModal()" class="px-5 py-2.5 border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50" data-i18n="modal_close">關閉</button>
          <button id="modal-cta" class="px-6 py-2.5 bg-[#005ea8] hover:bg-[#091a30] text-white text-xs font-semibold transition-colors" data-i18n="modal_inquire">諮詢此項服務 →</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let currentLang = 'zh';
    let currentFilter = 'all';
    let currentTestimonial = 0;

    const cfg = window.ER_CONFIG || {
      ajaxUrl: '',
      addrZh: '33859 桃園市蘆竹區南崁路一段83號12樓-4',
      addrEn: '12F-4, No. 83, Sec. 1, Nankan Rd., Luzhu Dist., Taoyuan City 33859, Taiwan',
      phone: '+886-3-321-2151',
      fax: '+886-3-321-2002',
      email: 'sales@everrepute.com.tw'
    };

    const defaultServices = [
      { id: 'dg-shipping', category: 'transport', code: '01', selectKey: 'dg-shipping',
        zh: { tag: '運輸與申報', title: '危險品及化學品運送', summary: '九大類危險物品陸、海、空運合規封裝、申報與化學品登錄，確保安全送達全球目的地。', detail: '在九大類危險物品當中，常見品項如瓦斯罐、酒精、乾洗手、次氯酸水、顯影液或腐蝕性液體等，為符合危險物品運輸規則（DGR）、航空公司及內陸卡車運送之規範，事前必須依據相關規定做正確數量之封裝、申報或化學品登錄，方能安全合規運往目的地。', bullets: ['涵蓋九大類危險物品（易燃液體、氣體、腐蝕性物質、氧化劑等）', '整合陸運、海運、空運多模式客製化運輸規劃', '事前法規檢核，大幅降低退關與罰鍰風險'] },
        en: { tag: 'Transport & DGD', title: 'Dangerous Goods & Chemical Shipping', summary: 'Compliant multimodal road, ocean, and air transport solutions across all 9 UN hazard classes.', detail: 'Across all 9 classes of dangerous goods—such as aerosols, alcohol, hand sanitizers, developers, and corrosive liquids—shipments must comply with IATA DGR, airline variations, and inland transport rules prior to dispatch.', bullets: ['Full coverage of UN Classes 1–9 (flammables, gases, corrosives, oxidizers, etc.)', 'Tailored multimodal planning for air, ocean, and inland trucking', 'Pre-shipment regulatory verification to prevent customs holds and penalties'] }
      },
      { id: 'un-box', category: 'packaging', code: '02', selectKey: 'un-box',
        zh: { tag: 'UN 包裝與標籤', title: 'UN 紙箱及 UN 包裝服務', summary: '提供多款 PG I / II / III 等級 UN 認證紙箱、客製化訂做、專業封裝及乾冰／保冷袋溫控包裝。', detail: '危險物品（DG）依危險性區分為 Packing Group (PG) I、II、III 三種等級。我們提供多款形式與尺寸的 UN 紙箱／容器與溫控箱，並同步考量內包裝容器材質、裝載淨量與乾冰／保冷袋溫控需求，提供客製化訂做與現場封裝服務。', bullets: ['現貨多尺寸 UN 認證紙箱（4G）與內包裝容器', '支援客製化 UN 紙箱訂做與專業代客封裝服務', '乾冰（Dry Ice）及保冷袋（Ice Bag）冷鏈溫控方案'] },
        en: { tag: 'UN Packaging & Labels', title: 'UN Certified Boxes & Packing Service', summary: 'PG I / II / III UN-certified boxes, custom sizing, professional packing, and dry ice temperature control.', detail: 'We supply UN-certified outer boxes (4G), inner packagings, and thermal containers across PG I, II, and III, along with custom fabrication and dry ice / gel pack cold-chain packing.', bullets: ['In-stock multi-size UN certified cartons (4G) and inner containers', 'Custom UN packaging fabrication and professional on-site packing', 'Dry ice and ice-bag temperature-controlled shipping solutions'] }
      },
      { id: 'dgd', category: 'transport', code: '03', selectKey: 'dgd',
        zh: { tag: '運輸與申報', title: '危險物品申報 (DGD) 服務', summary: '精準處理各國際航空公司嚴格條款與淨量限制，出具專業合規之危險物品申報單。', detail: '特定航空公司（如 CI 華航、BR 長榮、EK 阿聯酋、UPS、FedEx）對於部分危險物品可能訂定比 ICAO、IATA 更嚴格之限定或禁止條款，我們協助精準判讀並完成 DGD 申報。', bullets: ['國際航空公司指定授權處理資格，流程精準可靠', '熟悉 CI、BR、EK、UPS、FedEx 等各航司特別規定', '文件審核、包裝檢驗與申報簽署一次到位'] },
        en: { tag: 'Transport & DGD', title: 'DG Declaration (DGD) Service', summary: 'Authoritative shipper’s declaration handling aligned with strict airline operator variations.', detail: 'Leading carriers (CI, BR, EK, UPS, FedEx) enforce operator variations stricter than ICAO/IATA standards. We review, inspect, and issue compliant Shipper’s Declarations for Dangerous Goods.', bullets: ['Authorized dangerous goods handler for major international airlines', 'Deep familiarity with CI, BR, EK, UPS, and FedEx carrier variations', 'End-to-end documentation review, inspection, and compliant signing'] }
      },
      { id: 'lithium', category: 'transport', code: '04', selectKey: 'lithium',
        zh: { tag: '運輸與申報', title: '鋰電池運輸服務', summary: '協助鋰離子、鋰金屬電池及含電池電子設備安排最適切航空服務，符合國際民航規範。', detail: '針對鋰金屬電池、鋰離子電池與相關電子設備，安排最適切之國際航空運輸服務，並確保完整符合最新 IATA DGR 與航空公司對電量（Wh）、測試摘要（UN38.3）與包裝指令要求。', bullets: ['UN3480 / UN3481 鋰離子電池與 UN3090 / UN3091 鋰金屬電池', '協助檢核 UN38.3 測試摘要與包裝指令（PI965–PI970）', '因應最新年度 DGR 鋰電池充電狀態（SoC）與新規範'] },
        en: { tag: 'Transport & DGD', title: 'Lithium Battery Air Transport', summary: 'Compliant global air freight for lithium-ion, lithium-metal batteries, and battery-powered devices.', detail: 'We arrange optimal air freight for standalone or equipment-installed lithium batteries, ensuring full compliance with IATA DGR, Wh thresholds, UN38.3 Test Summaries, and SoC rules.', bullets: ['UN3480 / UN3481 (Lithium-ion) and UN3090 / UN3091 (Lithium-metal)', 'UN38.3 Test Summary verification & Packing Instructions PI965–PI970', 'Up-to-date compliance with annual IATA DGR SoC and regulatory updates'] }
      },
      { id: 'iata-training', category: 'training', code: '05', selectKey: 'iata-training',
        zh: { tag: '訓練與法規', title: 'IATA DGR 國際空運規則訓練', summary: '針對企業產品特性提供國際航空危險品運輸教學，建立團隊正確認知與標準作業流程。', detail: '針對客戶的產品提供國際航空危險物品運輸規範教學（含 IATA CBTA 課程），為企業培訓員工了解產品危險性，建立運送處理之正確認知與實務操作能力，並協助針對新產品建立標準作業流程（SOP）。', bullets: ['2026~2027 IATA CBTA DGR 認證與年度法規更新班', '可量身規劃企業內訓專班，直接以貴司產品案例教學', '協助建立研發、倉儲與物流端跨部門合規 SOP'] },
        en: { tag: 'Training & Compliance', title: 'IATA CBTA DGR Training', summary: 'Practical air transport compliance courses and tailored corporate SOP workshops.', detail: 'We deliver IATA CBTA competency-based dangerous goods training tailored to your specific products, empowering R&D, warehouse, and logistics teams to build compliant shipping SOPs.', bullets: ['2026–2027 IATA CBTA DGR certification and annual update workshops', 'Customized corporate in-house training using your real product catalog', 'Cross-functional SOP design for R&D, warehousing, and export teams'] }
      },
      { id: 'ev-drone', category: 'transport', code: '06', selectKey: 'lithium',
        zh: { tag: '運輸與申報', title: '電動自行車及無人機運送', summary: '高容量鋰電池載具、電動自行車、空拍機與工業無人機之專案空海運合規解決方案。', detail: '電動自行車、空拍機及工業級無人機常搭載高瓦時（>100Wh）大型鋰電池模組，我們提供電池拆裝評估、UN 專屬緩衝防震包裝與合規危險品申報，協助順利出口參展、維修或海外銷售。', bullets: ['高瓦時大型電池載具專屬 UN 包裝與貨運安排', '支援海外參展、樣品寄送、售後返修與量產出口', '完整對應海空運最新電池載具 UN 編號規範'] },
        en: { tag: 'Transport & DGD', title: 'E-Bike & Drone / UAV Logistics', summary: 'Specialized air & ocean shipping for high-capacity battery vehicles, e-bikes, and industrial drones.', detail: 'We provide battery assessment, shock-absorbing UN packaging, and compliant declarations for high-Wh (>100Wh) e-bikes and industrial UAVs.', bullets: ['Dedicated UN packaging and freight routing for high-Wh battery vehicles', 'Supports international exhibitions, samples, RMA returns, and volume exports', 'Aligned with the latest UN numbers for battery-powered vehicles'] }
      },
      { id: 'sds', category: 'training', code: '07', selectKey: 'sds',
        zh: { tag: '訓練與法規', title: '物質安全資料表 (SDS) 編寫', summary: '依化學成分（CAS Number）濃度與物化特性，編寫符合歐美及各國法規之專業 SDS。', detail: '依化學成分（CAS Number）、濃度比例與物化危害特性，編寫符合 GHS 規範與目標出口國（美國、歐盟、台灣等）要求之 16 大項物質安全資料表（SDS）。', bullets: ['依成分 CAS Number 與濃度進行精確危害分類', '對應第 14 項運輸資訊（UN Number / Class / PG）一致化', '支援繁體中文、英文等多語系合規版本製作'] },
        en: { tag: 'Training & Compliance', title: 'Safety Data Sheet (SDS) Authoring', summary: 'GHS-compliant 16-section SDS authoring based on CAS numbers, concentrations, and target market rules.', detail: 'We author compliant 16-section Safety Data Sheets aligned with GHS and US/EU/Taiwan regulations based on CAS numbers and physicochemical hazards.', bullets: ['Accurate hazard classification by CAS number and ingredient concentration', 'Section 14 transport data harmonized with UN Number, Class, and Packing Group', 'Available in Traditional Chinese, English, and multilingual formats'] }
      },
      { id: 'labels', category: 'packaging', code: '08', selectKey: 'labels',
        zh: { tag: 'UN 包裝與標籤', title: '危險品標籤及操作標籤', summary: '供應符合 IATA / IMDG 規格尺寸與耐候標準之九大類危害標誌、鋰電池與各類操作標籤。', detail: '提供符合國際尺寸、色彩與黏著耐候規範之九大類危險品菱形標籤、僅限貨機（CAO）標籤、向上箭頭及鋰電池操作標籤。', bullets: ['九大類危險品標準菱形危害標籤（Hazard Labels）', 'CAO 僅限貨機、方向標籤、鋰電池專屬操作標籤', '搭配 UN 包裝採購，確保標貼位置與規範零失誤'] },
        en: { tag: 'UN Packaging & Labels', title: 'Hazard & Handling Labels', summary: 'IATA / IMDG compliant hazard diamonds, Cargo Aircraft Only (CAO), and lithium battery marks.', detail: 'We supply durable, specification-grade hazard labels across all 9 classes, plus Cargo Aircraft Only (CAO), orientation arrows, and lithium battery handling marks.', bullets: ['Standard diamond Hazard Labels for UN Classes 1–9', 'Cargo Aircraft Only (CAO), Orientation Arrows, and Lithium Battery Marks', 'One-stop supply alongside UN boxes for error-free application'] }
      },
      { id: 'imdg-code', category: 'training', code: '09', selectKey: 'iata-training',
        zh: { tag: '訓練與法規', title: 'IMDG Code 國際海運危險物品規則', summary: '協助企業於海運規劃階段建立危險物品運輸之正確法規與操作認知，確保全球海運流程全面合規。', detail: '針對出口企業與貨運承攬業者提供 IMDG Code 國際海運危險物品規則訓練與顧問服務，涵蓋危險品分類、包裝指令、標記標籤、貨櫃隔離規定及海運危險品申報文件，協助團隊合規布局全球海運市場。', bullets: ['IMDG Code 最新修正案解析與實務操作訓練', '海運危險品分類、包裝、標貼與貨櫃積載隔離規範', '協助企業與承攬業者建立合規海運危險品作業流程'] },
        en: { tag: 'Training & Compliance', title: 'International Maritime Dangerous Goods Code (IMDG Code)', summary: 'Assist enterprises in establishing proper regulations and operational awareness for the transport of dangerous goods during the planning of ocean freight, ensuring full regulatory compliance throughout the global shipping process.', detail: 'Comprehensive IMDG Code training and advisory covering ocean freight dangerous goods classification, packaging instructions, marking & labeling, container segregation, and multimodal dangerous goods declarations.', bullets: ['Latest IMDG Code amendment briefings and practical compliance workshops', 'Ocean freight classification, packaging, placarding, and container segregation rules', 'End-to-end regulatory compliance guidance for shippers and freight forwarders'] }
      }
    ];
    const services = (cfg.services && cfg.services.length) ? cfg.services : defaultServices;

    const defaultTestimonials = [
      {
        zh: { quote: '「我們出口歐美的半導體顯影液與特用化學品法規非常繁雜，乘譽團隊從 SDS 檢核、UN 紙箱配置到航空公司 DGD 申報全程把關，讓我們的急件出貨零退關、交期完全掌握。」', author: '陳經理', role: '供應鏈與出口物流主管｜台灣半導體化學材料製造商' },
        en: { quote: '"Exporting semiconductor developers and specialty chemicals to the US and EU involves complex regulations. Ever Repute handles everything from SDS verification and UN packaging to airline DGD filing—giving us zero rejections and reliable lead times."', author: 'Manager Chen', role: 'Supply Chain & Export Logistics Lead | Semiconductor Chemical Manufacturer' }
      },
      {
        zh: { quote: '「每年 IATA 鋰電池運輸規範都在更新，乘譽不僅協助我們解決高瓦時無人機電池的空運難題，更直接到廠開設企業內訓，幫助研發與包裝團隊建立完整 SOP。」', author: '林總監', role: '海外業務總監｜工業無人機與電動載具品牌' },
        en: { quote: '"With IATA lithium battery rules changing every year, Ever Repute not only solved our high-Wh drone battery air freight challenges, but also delivered on-site training to establish solid internal SOPs."', author: 'Director Lin', role: 'Global Sales Director | Industrial UAV & EV Brand' }
      },
      {
        zh: { quote: '「身為貨運承攬業者，最看重授權處理夥伴的專業度與反應速度。乘譽鄰近桃園機場且熟悉華航、長榮與各大外籍航司條款，是我們處理高難度危險品的首選夥伴。」', author: '張副理', role: '空運出口部副理｜國際貨運承攬企業' },
        en: { quote: '"As an international freight forwarder, we rely on fast, accurate authorized DG handlers. Located right next to TPE Airport and deeply versed in CI, BR, and global carrier rules, Ever Repute is our go-to partner."', author: 'Deputy Manager Chang', role: 'Air Export Department | International Freight Forwarder' }
      }
    ];
    const testimonials = (cfg.testimonials && cfg.testimonials.length) ? cfg.testimonials : defaultTestimonials;

    const i18n = {
      zh: {
        top_hq: '台灣桃園總部・鄰近桃園國際機場 (TPE)', top_cert: '國際航空公司指定危險品授權處理', brand_name: '乘譽國際',
        nav_solutions: '企業解決方案', nav_services: '服務項目', nav_about: '關於乘譽', nav_news: '法規與開課', nav_contact: '聯絡乘譽',
        dd_transport: '危險品運送與 DGD 申報', dd_packaging: 'UN 紙箱包裝與操作標籤', dd_lithium: '鋰電池／電動載具運輸', dd_training: 'IATA DGR 訓練與 SDS 編寫',
        hero_sub: 'IATA CBTA DGR & IMDG CODE Training Center', hero_desc: '國際航空運輸協會(IATA)指定之授證訓練中心，提供貨主或運輸相關業者符合全球危險物品操作之教育訓練，訓練考核通過後可獲頒 IATA 國際性訓練證書。並且提供 IMDG Code 海運規則訓練課程，協助企業及運輸業者合規布局全球市場。',
        hero_cta1: '瀏覽服務項目', hero_cta2: '預約專業顧問諮詢',
        stat1_num: '10+ 年', stat1_t: '危險品與化學品運輸顧問資歷',
        stat2_num: '2018 起', stat2_t: '國際航空公司指定授權處理資格',
        stat3_num: '9 大類', stat3_t: '全類別 UN 包裝、申報與溫控方案', stat4_num: 'IATA DGR & IMDG', stat4_t: '國際空海運法規培訓與企業內訓',
        sectors_label: '核心服務產業領域', sec_1: '半導體與特用化學', sec_2: '新能源與鋰電池', sec_3: '無人機與電動載具', sec_4: '生技醫療與冷鏈', sec_5: '國際航空與貨運承攬',
        p1_title: '國際航空授權處理與 UN 認證包裝', p1_desc: '針對各類化學品、鋰電池與溫控貨品，依據 Packing Group I、II、III 危險等級與內外包裝淨量規定，提供標準與客製化 UN 紙箱、乾冰／保冷袋溫控封裝，並精準對接各大國際航空公司特別條款完成 DGD 申報。',
        p1_b1_t: '精準航司規範判讀', p1_b1_d: '熟悉 CI 華航、BR 長榮、EK 阿聯酋、UPS 與 FedEx 之嚴格條款與淨量限制。', p1_b2_t: '桃園機場即時作業支援', p1_b2_d: '鄰近桃園國際機場貨運樞紐，快速支援現場封裝、標籤補正與緊急出貨。', p1_cta: '洽詢 UN 包裝與 DGD 申報服務',
        p2_title: 'IATA CBTA DGR Training Provider', p2_desc: '2026年9月乘譽獲得 IATA 核可授證為 CBTA Center Provider。自 2026年10月起開辦 CBTA（職能導向訓練評估）訓練課程，提供貨主及運輸相關業者取得 IATA DGR 國際認證證書。',
        p2_b1_t: '年度 DGR 與鋰電池法規更新', p2_b1_d: '即時掌握最新年度 IATA DGR 修訂、UN38.3 規範與電池充電狀態（SoC）要求。', p2_b2_t: '客製化企業出貨 SOP 建置', p2_b2_d: '直接以貴司產品特性編寫 SDS 並建立標準作業流程，降低長期合規成本。', p2_cta: '檢視 2026–2027 最新開課資訊',
        services_title: '專業服務項目', services_desc: '涵蓋危險品運輸前、中、後完整週期——點擊任一項目即可檢視詳細作業規範與服務範圍。',
        filter_all: '全部服務 (9)', filter_transport: '運輸與申報', filter_packaging: 'UN 包裝與標籤', filter_training: '訓練與法規', card_more: '檢視詳細規範',
        about_desc: '乘譽國際（Ever Repute, GoER）企業總部位於台灣桃園，鄰近桃園國際機場航空物流樞紐。我們結合實務包裝技術、航空公司規範判讀與國際法規教學能量，協助台灣與全球企業在嚴格的跨國法規下，實現運輸安全最佳化。',
        ms1_t: '成立乘譽國際有限公司', ms1_d: '深耕台灣桃園，專注為全球客戶提供化學品及危險物品於陸、海、空運運輸模式中的客製化專業顧問與安全包裝服務。',
        ms2_t: '獲國際航空公司指定授權處理資格', ms2_d: '陸續受託成為全球知名國際級航空公司指定之危險物品授權處理公司，針對各航空公司之專業級客戶提供精確、即時的服務支援。',
        ms3_year: '2019–今', ms3_t: 'IATA DGR & IMDG 法規訓練及危險物品運輸顧問', ms3_d: '因應美國、歐盟及主要工業國家對危險品及化學品法規日趨嚴謹，提供空運及海運危險物品運送法規訓練，及企業全方位危險物品運輸顧問服務。',
        news_title: '即時資訊與開課公告', news_cta_all: '索取最新課程簡章與報名表', read_more_post: '閱讀詳情 →',
        news1_tag: '最新法規', news1_t: '報名表：2027 最新鋰電池規定 & DGR 更新', news1_d: '針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。',
        news2_tag: '證照課程', news2_t: '2026~2027 IATA CBTA DGR 課程開始報名！', news2_d: '依據國際航空運輸協會 CBTA（職能導向訓練評估）架構開辦，適合託運人、包裝人員、貨運承攬與供應鏈法規專員參與。',
        news3_tag: '企業專班', news3_t: '賴老師開課啦！危險品運輸實務與企業內訓', news3_d: '結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。',
        news_register: '立即洽詢報名 →', news_inhouse_cta: '洽詢企業內訓 →', testi_title: '合作迴響',
        contact_title: '聯絡乘譽', contact_desc: '無論是 UN 紙箱訂購、危險品申報諮詢、鋰電池出貨評估或企業內訓規劃，歡迎隨時與我們聯繫，專人將於工作日盡速回覆。',
        hq_name: '乘譽國際有限公司', lbl_address: '公司地址', val_address: cfg.addrZh, open_map: '在 Google 地圖中檢視 ↗',
        lbl_phone_fax: '聯絡電話 / 傳真', lbl_email: '電子信箱', lbl_social: '即時線上聯繫管道', btn_line: '加入乘譽 LINE@', btn_fb: 'Facebook 粉絲團',
        form_title: '線上諮詢與報價表單', form_sub: '標示 <span class="text-red-600 font-bold">*</span> 為必填欄位，提交後將由專屬顧問與您聯繫。',
        f_name: '您的大名 <span class="text-red-600">*</span>', f_company: '公司／單位名稱', f_phone: '聯絡電話／手機 <span class="text-red-600 font-bold">*</span>', f_email: '電子信箱 <span class="text-red-600">*</span>',
        f_service: '諮詢服務類別', f_msg: '您想諮詢的貨品資訊、運輸需求或建議 <span class="text-red-600">*</span>',
        f_privacy: '送出即代表同意本網站使用您的聯繫資訊以回覆本次諮詢。', f_submit: '送出諮詢表單',
        p_name: '請輸入您的姓名', p_company: '請輸入公司名稱', p_phone: '例如：03-321-2151 或 0912-345-678',
        p_msg: '建議提供：貨品名稱／UN 編號（若已知）、起運地與目的地、預計出貨方式（空運／海運／快遞）或預計參訓人數...', p_nl: '輸入您的 Email',
        opt_unbox: 'UN 紙箱及 UN 包裝服務（含客製化／溫控）', opt_dgd: '危險物品申報 (DGD) 服務', opt_shipping: '危險品及化學品陸海空運送',
        opt_lithium: '鋰電池／電動自行車／無人機運送', opt_training: 'IATA CBTA DGR 訓練課程', opt_sds: 'SDS 物質安全資料表編寫',
        opt_labels: '危險品標籤及操作標籤訂購', opt_other: '其他諮詢事項',
        success_t: '已收到您的諮詢訊息，感謝您的聯繫！', success_d: `我們的專屬顧問將於工作日盡速與您聯繫；若為急件，歡迎直接致電 <span class="font-mono">${cfg.phone}</span>。`,
        footer_info: `${cfg.addrZh}<br />電話：${cfg.phone}　傳真：${cfg.fax}<br />信箱：${cfg.email}`,
        footer_links: '快速連結', ql_1: 'UN 紙箱及包裝服務', ql_2: '危險物品申報 (DGD)', ql_3: '鋰電池航空運輸', ql_4: 'IATA DGR 規則訓練', ql_5: 'SDS 物質安全資料表', ql_6: '最新課程與公告',
        nl_title: '訂閱法規與開課快訊', nl_desc: '第一時間掌握最新 IATA DGR 修訂與開課日期。', nl_btn: '訂閱', nl_success: '感謝訂閱！您將收到最新的危險品法規與課程通知。',
        modal_highlights: '重點服務內容與規範', modal_close: '關閉', modal_inquire: '諮詢此項服務 →'
      },
      en: {
        top_hq: 'Taoyuan HQ, Taiwan · Adjacent to TPE Airport', top_cert: 'Airline-Authorized DG Handler', brand_name: 'Ever Repute',
        nav_solutions: 'Solutions', nav_services: 'Services', nav_about: 'About Us', nav_news: 'Updates & Courses', nav_contact: 'Contact Us',
        dd_transport: 'DG Shipping & DGD Filing', dd_packaging: 'UN Boxes & Handling Labels', dd_lithium: 'Lithium Battery & EV Logistics', dd_training: 'IATA DGR Training & SDS Authoring',
        hero_sub: 'IATA CBTA DGR & IMDG CODE Training Center', hero_desc: 'As an IATA CBTA training center, we provide various training courses for shippers and operators on the global handling of dangerous goods. Participants will be awarded an IATA training certificate. We also offer the International Maritime Dangerous Goods Code (IMDG Code) training courses to assist enterprises and freight forwarders in compliance as they expand into global markets.',
        hero_cta1: 'Explore Services', hero_cta2: 'Request Consultation',
        stat1_num: '10+ years', stat1_t: 'DG & Chemical Advisory Experience',
        stat2_num: 'Since 2018', stat2_t: 'Airline-Authorized DG Handler',
        stat3_num: '9 UN HAZARD CLASSES', stat3_t: 'Full UN Packaging, DGD & Cold Chain', stat4_num: 'IATA DGR & IMDG', stat4_t: 'operate dangerous goods to worldwide by air & sea',
        sectors_label: 'KEY INDUSTRIES SERVED', sec_1: 'Semiconductor & Specialty Chemicals', sec_2: 'New Energy & Lithium Batteries', sec_3: 'UAV / Drones & E-Mobility', sec_4: 'Biotech & Cold Chain', sec_5: 'Airlines & Global Freight Forwarders',
        p1_title: 'Airline-Authorized Handling & UN Certified Packaging', p1_desc: 'From Packing Group I, II, and III hazard classification to custom UN cartons, dry ice / gel pack cold-chain packing, and strict airline DGD compliance—we engineer every shipment for zero rejection.',
        p1_b1_t: 'Precision Carrier Variation Mastery', p1_b1_d: 'Deep operational alignment with China Airlines (CI), EVA Air (BR), Emirates (EK), UPS, and FedEx.', p1_b2_t: 'Rapid TPE Airport Cargo Support', p1_b2_d: 'Strategically positioned near Taoyuan International Airport for urgent on-site packing and compliance.', p1_cta: 'Inquire UN Packaging & DGD Services',
        p2_title: 'IATA CBTA DGR Training Provider', p2_desc: 'In September 2026, Ever Repute was accredited by IATA as a CBTA Center Provider. Since October 2026, we have delivered Competency-Based Training and Assessment (CBTA) courses for shippers and operators to earn internationally recognized IATA DGR certificates.',
        p2_b1_t: 'Annual DGR & Lithium Battery Updates', p2_b1_d: 'Stay ahead of yearly IATA DGR amendments, UN38.3 mandates, and State of Charge (SoC) rules.', p2_b2_t: 'Tailored Enterprise Shipping SOPs', p2_b2_d: 'Custom SDS authoring and internal compliance SOPs built around your exact product portfolio.', p2_cta: 'View 2026–2027 Training Schedule',
        services_title: 'Professional Services', services_desc: 'Covering every stage of dangerous goods logistics—click any service for detailed specifications and compliance scope.',
        filter_all: 'All Services (9)', filter_transport: 'Transport & DGD', filter_packaging: 'UN Packaging & Labels', filter_training: 'Training & Compliance', card_more: 'View Specifications',
        about_desc: 'Headquartered in Taoyuan, Taiwan—minutes from Taoyuan International Airport (TPE)—Ever Repute (GoER) combines hands-on packaging expertise, airline variation mastery, and international regulatory training to optimize shipping safety worldwide.',
        ms1_t: 'Ever Repute Corporation Founded', ms1_d: 'Established in Taoyuan, Taiwan to provide customized chemical and dangerous goods advisory and safe packaging across road, ocean, and air transport.',
        ms2_t: 'Appointed Airline-Authorized DG Handler', ms2_d: 'Entrusted by globally renowned international airlines as an authorized dangerous goods handling company supporting specialized corporate shippers.',
        ms3_year: '2019–Now', ms3_t: 'IATA DGR & IMDG Training & Transport dangerous goods consultant', ms3_d: 'Launched comprehensive IATA DGR & IMDG training and consulting programs to help clients meet tightening US, EU, and global compliance standards.',
        news_title: 'Latest Updates & Courses', news_cta_all: 'Request Course Brochure & Registration', read_more_post: 'Read More →',
        news1_tag: 'Regulation', news1_t: 'Registration: 2027 Lithium Battery Rules & DGR Update', news1_d: 'In-depth briefing on the 2027 IATA DGR amendments and updated lithium-ion / lithium-metal air transport requirements.',
        news2_tag: 'Certification', news2_t: '2026–2027 IATA CBTA DGR Courses Now Open!', news2_d: 'Structured under IATA’s Competency-Based Training and Assessment (CBTA) framework for shippers, packers, forwarders, and compliance teams.',
        news3_tag: 'In-House', news3_t: 'Corporate DG Workshops & Tailored In-House Training', news3_d: 'Hands-on case studies and new-product SOP workshops customized around your company’s exact chemicals, batteries, or devices.',
        news_register: 'Inquire & Register →', news_inhouse_cta: 'Inquire In-House Training →', testi_title: 'Client Testimonials',
        contact_title: 'Contact Ever Repute', contact_desc: 'Whether you need UN boxes, DGD filing, lithium battery air freight assessment, or corporate training, our specialists will respond promptly on business days.',
        hq_name: 'Ever Repute Corporation', lbl_address: 'Headquarters Address', val_address: cfg.addrEn, open_map: 'View on Google Maps ↗',
        lbl_phone_fax: 'Phone / Fax', lbl_email: 'Email', lbl_social: 'Direct Messaging Channels', btn_line: 'Add Official LINE@', btn_fb: 'Facebook Page',
        form_title: 'Online Inquiry & Quote Form', form_sub: 'Fields marked with <span class="text-red-600 font-bold">*</span> are required. Our dedicated specialist will follow up shortly.',
        f_name: 'Your Name <span class="text-red-600">*</span>', f_company: 'Company / Organization', f_phone: 'Phone / Mobile <span class="text-red-600 font-bold">*</span>', f_email: 'Email Address <span class="text-red-600">*</span>',
        f_service: 'Service Category', f_msg: 'Cargo Details, Shipping Requirements or Inquiry <span class="text-red-600">*</span>',
        f_privacy: 'By submitting, you agree to let us use your contact details to respond to this inquiry.', f_submit: 'Submit Inquiry',
        p_name: 'Enter your full name', p_company: 'Enter your company name', p_phone: 'e.g. +886-3-321-2151',
        p_msg: 'Helpful info: Product name / UN number (if known), origin & destination, transport mode (Air / Ocean / Express), or number of trainees...', p_nl: 'Enter your email',
        opt_unbox: 'UN Boxes & UN Packaging Service (incl. Custom / Cold Chain)', opt_dgd: 'Dangerous Goods Declaration (DGD) Service', opt_shipping: 'Dangerous Goods & Chemical Multimodal Shipping',
        opt_lithium: 'Lithium Battery / E-Bike / Drone Transport', opt_training: 'IATA CBTA DGR Training Course', opt_sds: 'Safety Data Sheet (SDS) Authoring',
        opt_labels: 'Hazard Labels & Handling Labels', opt_other: 'Other Inquiries',
        success_t: 'Thank you! Your inquiry has been received.', success_d: `Our specialist will contact you on the next business day. For urgent shipments, please call <span class="font-mono">${cfg.phone}</span>.`,
        footer_info: `${cfg.addrEn}<br />TEL: ${cfg.phone} &nbsp;|&nbsp; FAX: ${cfg.fax}<br />Email: ${cfg.email}`,
        footer_links: 'Quick Links', ql_1: 'UN Boxes & Packing', ql_2: 'DG Declaration (DGD)', ql_3: 'Lithium Battery Freight', ql_4: 'IATA DGR Training', ql_5: 'SDS Authoring', ql_6: 'Updates & Courses',
        nl_title: 'Regulatory & Course Alerts', nl_desc: 'Stay ahead of annual IATA DGR revisions and upcoming course dates.', nl_btn: 'Subscribe', nl_success: 'Subscribed! You will receive our latest DG regulatory and course updates.',
        modal_highlights: 'Key Scope & Compliance Highlights', modal_close: 'Close', modal_inquire: 'Inquire About This Service →'
      }
    };

    function renderServices(filter = currentFilter) {
      const grid = document.getElementById('services-grid');
      if (!grid) return;
      currentFilter = filter;
      const filtered = filter === 'all' ? services : services.filter(s => s.category === filter);
      const moreLabel = i18n[currentLang].card_more;
      grid.innerHTML = filtered.map(s => {
        const t = s[currentLang];
        const imgHtml = s.image
          ? `<div class="mb-4 -mx-2 -mt-2 overflow-hidden border border-slate-200 bg-slate-100"><img src="${s.image}" alt="${t.title}" class="w-full h-36 object-cover" /></div>`
          : '';
        return `
          <div onclick="openServiceModal('${s.id}')" class="matrix-cell cursor-pointer border-r border-b border-slate-200 p-7 flex flex-col justify-between fade-in">
            <div>
              ${imgHtml}
              <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-mono font-bold text-[#005ea8]">${s.code}</span>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">${t.tag}</span>
              </div>
              <h3 class="text-base sm:text-lg font-bold text-[#091a30] leading-snug mb-3">${t.title}</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">${t.summary}</p>
            </div>
            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#005ea8]">
              <span>${moreLabel}</span>
              <span>→</span>
            </div>
          </div>
        `;
      }).join('');
    }

    function filterServices(cat) {
      document.querySelectorAll('.filter-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.filter === cat);
      });
      renderServices(cat);
    }

    function openServiceModal(id) {
      const s = services.find(item => item.id === id);
      if (!s) return;
      const t = s[currentLang];
      document.getElementById('modal-tag').textContent = t.tag;
      document.getElementById('modal-title').textContent = t.title;
      const imgEl = document.getElementById('modal-img');
      if (s.image) {
        imgEl.src = s.image;
        imgEl.alt = t.title;
        imgEl.classList.remove('hidden');
      } else {
        imgEl.classList.add('hidden');
      }
      document.getElementById('modal-desc').textContent = t.detail;
      const bulletsWrap = document.getElementById('modal-bullets-wrap');
      if (t.bullets && t.bullets.length) {
        document.getElementById('modal-bullets').innerHTML = t.bullets.map(b => `<li>${b}</li>`).join('');
        bulletsWrap.classList.remove('hidden');
      } else {
        bulletsWrap.classList.add('hidden');
      }
      document.getElementById('modal-cta').onclick = () => { closeModal(); prefillInquiry(s.selectKey || t.title); };
      const modal = document.getElementById('service-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal() {
      const modal = document.getElementById('service-modal');
      if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
    }

    function prefillInquiry(key) {
      const select = document.getElementById('service-type');
      const msg = document.getElementById('message');
      if (!select || !msg) return;
      const courseMessages = {
        course_2027: { zh: '您好，我想洽詢「2027 最新鋰電池規定 & DGR 更新」課程報名資訊。', en: 'Hello, I would like to inquire about registering for the 2027 Lithium Battery Rules & DGR Update course.' },
        course_cbta: { zh: '您好，我想洽詢「2026~2027 IATA CBTA DGR 課程」簡章與報名方式。', en: 'Hello, I would like to request the brochure and registration details for the 2026–2027 IATA CBTA DGR course.' },
        course_inhouse: { zh: '您好，我們想洽詢企業內訓專班規劃，請與我們聯繫。', en: 'Hello, we would like to inquire about scheduling a tailored corporate in-house DG training workshop.' }
      };
      if (courseMessages[key]) {
        select.value = 'iata-training';
        msg.value = courseMessages[key][currentLang];
      } else if (Array.from(select.options).some(o => o.value === key)) {
        select.value = key;
      } else {
        const matched = Array.from(select.options).find(o => o.text.includes(key) || key.includes(o.text.slice(0, 4)));
        if (matched) {
          select.value = matched.value;
        } else {
          select.value = 'other';
          msg.value = currentLang === 'en' ? `Inquiry regarding: ${key}\n` : `您好，我想諮詢「${key}」相關服務：\n`;
        }
      }
      document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });
      setTimeout(() => document.getElementById('name').focus(), 500);
    }

    function renderTestimonial() {
      const box = document.getElementById('testimonial-content');
      if (!box) return;
      const t = testimonials[currentTestimonial][currentLang];
      box.classList.remove('fade-in');
      void box.offsetWidth;
      box.classList.add('fade-in');
      box.innerHTML = `<blockquote class="text-base sm:text-lg text-slate-700 leading-relaxed font-medium">${t.quote}</blockquote><div class="mt-6"><p class="text-base font-bold text-[#091a30]">${t.author}</p><p class="text-xs text-slate-500 mt-0.5">${t.role}</p></div>`;
      document.getElementById('testimonial-dots').innerHTML = testimonials.map((_, i) => `<button onclick="goTestimonial(${i})" class="h-1.5 transition-all ${i === currentTestimonial ? 'w-8 bg-[#005ea8]' : 'w-3 bg-slate-300 hover:bg-slate-400'}" aria-label="Slide ${i+1}"></button>`).join('');
    }
    function nextTestimonial() { currentTestimonial = (currentTestimonial + 1) % testimonials.length; renderTestimonial(); }
    function prevTestimonial() { currentTestimonial = (currentTestimonial - 1 + testimonials.length) % testimonials.length; renderTestimonial(); }
    function goTestimonial(idx) { currentTestimonial = idx; renderTestimonial(); }

    async function handleContactSubmit(e) {
      e.preventDefault();
      const btn = document.getElementById('submit-btn');
      const errBox = document.getElementById('form-error');
      const okBox = document.getElementById('form-success');
      errBox.classList.add('hidden');
      okBox.classList.add('hidden');

      const fd = new FormData();
      fd.append('action', 'er_submit_inquiry');
      fd.append('nonce', document.getElementById('er-nonce').value);
      fd.append('form_ts', (document.getElementById('er-form-ts') || {}).value || '');
      fd.append('website_url', (document.getElementById('er-hp-url') || {}).value || '');
      fd.append('name', document.getElementById('name').value);
      fd.append('company', document.getElementById('company').value);
      fd.append('phone', document.getElementById('phone').value);
      fd.append('email', document.getElementById('email').value);
      const sel = document.getElementById('service-type');
      fd.append('service', sel.options[sel.selectedIndex].text);
      fd.append('message', document.getElementById('message').value);

      btn.disabled = true;
      btn.style.opacity = '0.6';
      try {
        const res = await fetch(cfg.ajaxUrl, { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          okBox.classList.remove('hidden');
          e.target.reset();
        } else {
          errBox.textContent = (json.data && json.data.msg) ? json.data.msg : '送出失敗，請稍後再試。';
          errBox.classList.remove('hidden');
        }
      } catch (err) {
        errBox.textContent = '連線異常，請直接致電或來信聯繫。';
        errBox.classList.remove('hidden');
      } finally {
        btn.disabled = false;
        btn.style.opacity = '1';
      }
    }

    async function handleNewsletter(e) {
      e.preventDefault();
      const emailInput = document.getElementById('newsletter-email');
      const nonceEl = document.getElementById('er-nonce');
      if (cfg.ajaxUrl && nonceEl) {
        const fd = new FormData();
        fd.append('action', 'er_subscribe_newsletter');
        fd.append('nonce', nonceEl.value);
        fd.append('nl_ts', (document.getElementById('er-nl-ts') || {}).value || '');
        fd.append('nl_website', (document.getElementById('newsletter-hp') || {}).value || '');
        fd.append('email', emailInput.value);
        try {
          await fetch(cfg.ajaxUrl, { method: 'POST', body: fd });
        } catch (err) {}
      }
      document.getElementById('newsletter-msg').classList.remove('hidden');
      e.target.reset();
    }
    function toggleMobileMenu() { document.getElementById('mobile-menu').classList.toggle('hidden'); }
    function closeMobileMenu() { document.getElementById('mobile-menu').classList.add('hidden'); }

    const boxes = (cfg.boxes && cfg.boxes.length) ? cfg.boxes : [];
    function renderBoxes() {
      const grid = document.getElementById('un-boxes-grid');
      if (!grid || !boxes.length) return;
      const inLabel = currentLang === 'en' ? 'Inner Size' : '內徑';
      const outLabel = currentLang === 'en' ? 'Outer Size' : '外徑';
      const capLabel = currentLang === 'en' ? 'Capacity' : '容量';
      grid.innerHTML = boxes.map(b => {
        const title = currentLang === 'en' ? (b.codeEn || b.code) : b.code;
        const isCap = /L$/i.test((b.dim || '').trim()) || !b.outerDim;
        const specHtml = isCap
          ? `<p class="text-xs sm:text-sm text-slate-600 mt-2 pt-2 border-t border-slate-200">${capLabel}：${b.dim}</p>`
          : `<div class="text-xs sm:text-sm text-slate-600 mt-2 pt-2 border-t border-slate-200 space-y-1">
               <p>${inLabel}：${b.dim}</p>
               <p class="text-slate-500">${outLabel}：${b.outerDim}</p>
             </div>`;
        return `
          <div onclick="prefillInquiry('${title}')" class="cursor-pointer bg-white border border-slate-200 hover:border-[#005ea8] hover:shadow-md transition-all flex flex-col">
            <div class="p-6 flex items-center justify-center bg-white h-60">
              <img src="${b.image}" alt="${title}" class="max-h-full max-w-full object-contain" loading="lazy" />
            </div>
            <div class="px-5 pt-2 pb-4 border-t border-slate-100">
              <p class="text-2xl font-bold text-[#091a30] tracking-tight">${title}</p>
              ${specHtml}
            </div>
          </div>
        `;
      }).join('');
    }

    if (cfg.zhOverrides) { Object.assign(i18n.zh, cfg.zhOverrides); }
    Object.assign(i18n.zh, {
      boxes_title: 'UN 紙箱包裝',
      boxes_desc: '我們提供 UN 危險品紙箱以及危險品專業代包裝，包裝箱（4G）與 UN 容器尺寸可供選擇如下：'
    });
    Object.assign(i18n.en, {
      boxes_title: 'Various UN Box & Packaging',
      boxes_desc: 'We supply UN-certified cartons (4G) and UN packaging in the following standard sizes:'
    });

    function applyLanguage(lang) {
      currentLang = lang;
      try { localStorage.setItem('er_lang', lang); } catch (e) {}
      const dict = i18n[lang];
      document.documentElement.lang = lang === 'en' ? 'en' : 'zh-Hant';
      document.querySelectorAll('[data-i18n]').forEach(el => { const k = el.getAttribute('data-i18n'); if (dict[k] !== undefined) el.textContent = dict[k]; });
      document.querySelectorAll('[data-i18n-html]').forEach(el => { const k = el.getAttribute('data-i18n-html'); if (dict[k] !== undefined) el.innerHTML = dict[k]; });
      document.querySelectorAll('[data-i18n-placeholder]').forEach(el => { const k = el.getAttribute('data-i18n-placeholder'); if (dict[k] !== undefined) el.setAttribute('placeholder', dict[k]); });
      document.querySelectorAll('[data-zh][data-en]').forEach(el => { el.textContent = el.getAttribute(lang === 'en' ? 'data-en' : 'data-zh'); });
      document.querySelectorAll('.er-lang-zh').forEach(el => el.classList.toggle('hidden', lang === 'en'));
      document.querySelectorAll('.er-lang-en').forEach(el => el.classList.toggle('hidden', lang !== 'en'));

      const btnZh = document.getElementById('btn-zh');
      const btnEn = document.getElementById('btn-en');
      if (btnZh && btnEn) {
        btnZh.className = lang === 'zh' ? 'px-1.5 py-0.5 text-white font-bold' : 'px-1.5 py-0.5 text-slate-400 hover:text-white transition-colors';
        btnEn.className = lang === 'en' ? 'px-1.5 py-0.5 text-white font-bold' : 'px-1.5 py-0.5 text-slate-400 hover:text-white transition-colors';
      }
      renderServices(currentFilter);
      renderBoxes();
      renderTestimonial();
    }
    function toggleLanguage() { applyLanguage(currentLang === 'zh' ? 'en' : 'zh'); }

    window.addEventListener('scroll', () => {
      const header = document.getElementById('main-header');
      const topBtn = document.getElementById('go-top-btn');
      if (header) header.classList.toggle('nav-scrolled', window.scrollY > 40);
      if (topBtn) {
        if (window.scrollY > 400) topBtn.classList.remove('opacity-0', 'pointer-events-none');
        else topBtn.classList.add('opacity-0', 'pointer-events-none');
      }
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
    (function(){
      let saved = 'zh';
      try { saved = localStorage.getItem('er_lang') || 'zh'; } catch (e) {}
      applyLanguage(saved === 'en' ? 'en' : 'zh');
    })();
  </script>
  <?php wp_footer(); ?>
</body>
</html>
