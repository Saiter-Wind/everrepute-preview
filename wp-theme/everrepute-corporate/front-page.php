<?php
/**
 * Front Page Template — 乘譽國際企業官網首頁
 * 整合：WordPress 後台文章自動同步（開課公告）、企業資訊自訂欄位、真實 AJAX 寄信與後台諮詢紀錄。
 */
get_header();

$theme_uri    = get_template_directory_uri();
$er_phone     = er_get_opt('er_phone', '+886-3-321-2151');
$er_fax       = er_get_opt('er_fax', '+886-3-321-2002');
$er_email     = er_get_opt('er_email', 'sales@everrepute.com.tw');
$er_addr_zh   = er_get_opt('er_address_zh', '33859 桃園市蘆竹區南崁路一段83號12樓-4');
$er_addr_en   = er_get_opt('er_address_en', '12F-4, No. 83, Sec. 1, Nankan Rd., Luzhu Dist., Taoyuan City 33859, Taiwan');
$er_line_url  = er_get_opt('er_line_url', 'https://www.everrepute.com.tw/contact.html');
$er_fb_url    = er_get_opt('er_fb_url', 'https://www.everrepute.com.tw/contact.html');
?>

<main id="top">
  <!-- FULL-BLEED EDITORIAL AVIATION HERO -->
  <section class="hero-aviation text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-20 lg:pt-28 lg:pb-24">
      <div class="max-w-2xl space-y-6">
        <div class="flex items-center gap-3">
          <span class="w-8 h-[2px] bg-[#c88a1e]"></span>
          <p class="text-xs font-semibold tracking-[0.22em] text-slate-200 uppercase">
            <?php echo esc_html(er_get_opt('er_hero_eyebrow', 'EVER REPUTE CORPORATION — EST. 2015')); ?>
          </p>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold tracking-tight leading-[1.08] text-white">
          <?php echo esc_html(er_get_opt('er_hero_h1_1', 'SAFE LOGISTICS.')); ?><br />
          <?php echo esc_html(er_get_opt('er_hero_h1_2', 'GLOBAL COMPLIANCE.')); ?>
        </h1>
        <p class="text-xl sm:text-2xl font-medium text-sky-200 leading-snug" data-i18n="hero_sub">
          <?php echo esc_html(er_get_opt('er_hero_sub', 'IATA CBTA DGR & IMDG CODE Training Center')); ?>
        </p>
        <p class="text-sm sm:text-base text-slate-200/90 leading-relaxed max-w-xl" data-i18n="hero_desc">
          <?php echo esc_html(er_get_opt('er_hero_desc', '國際航空運輸協會(IATA)指定之授證訓練中心，提供貨主或運輸相關業者符合全球危險物品操作之教育訓練，訓練考核通過後可獲頒 IATA 國際性訓練證書。並且提供 IMDG Code 海運規則訓練課程，協助企業及運輸業者合規布局全球市場。')); ?>
        </p>

        <div class="flex flex-wrap items-center gap-4 pt-3">
          <a href="#contact" class="inline-flex items-center gap-2.5 px-7 py-3.5 bg-[#005ea8] hover:bg-[#0070c9] text-white font-semibold text-sm tracking-wide transition-colors">
            <span data-i18n="hero_cta2">預約專業顧問諮詢</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </a>
          <a href="#services" class="inline-flex items-center gap-2 px-7 py-3.5 border border-white/40 hover:border-white hover:bg-white/10 text-white font-semibold text-sm tracking-wide transition-colors">
            <span data-i18n="hero_cta1">瀏覽服務項目</span>
          </a>
        </div>
      </div>
    </div>

    <!-- ANCHORED CORPORATE KPI BAR -->
    <div class="bg-[#061324]/90 backdrop-blur-md border-t border-white/15">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/10">
          <div class="py-6 pr-6">
            <p class="text-2xl sm:text-3xl font-bold text-white tracking-tight" data-i18n="stat1_num"><?php echo esc_html(er_get_opt('er_stat1_num', '10+ 年')); ?></p>
            <p class="text-xs text-slate-300 mt-1 font-medium" data-i18n="stat1_t"><?php echo esc_html(er_get_opt('er_stat1_t', '危險品與化學品運輸顧問資歷')); ?></p>
          </div>
          <div class="py-6 lg:px-8">
            <p class="text-2xl sm:text-3xl font-bold text-white tracking-tight" data-i18n="stat2_num"><?php echo esc_html(er_get_opt('er_stat2_num', '2018 起')); ?></p>
            <p class="text-xs text-slate-300 mt-1 font-medium" data-i18n="stat2_t"><?php echo esc_html(er_get_opt('er_stat2_t', '國際航空公司指定授權處理資格')); ?></p>
          </div>
          <div class="py-6 pr-6 lg:px-8">
            <p class="text-2xl sm:text-3xl font-bold text-white tracking-tight" data-i18n="stat3_num"><?php echo esc_html(er_get_opt('er_stat3_num', '9 大類')); ?></p>
            <p class="text-xs text-slate-300 mt-1 font-medium" data-i18n="stat3_t"><?php echo esc_html(er_get_opt('er_stat3_t', '全類別 UN 包裝、申報與溫控方案')); ?></p>
          </div>
          <div class="py-6 lg:pl-8">
            <p class="text-2xl sm:text-3xl font-bold text-white tracking-tight" data-i18n="stat4_num"><?php echo esc_html(er_get_opt('er_stat4_num', 'IATA DGR & IMDG')); ?></p>
            <p class="text-xs text-slate-300 mt-1 font-medium" data-i18n="stat4_t"><?php echo esc_html(er_get_opt('er_stat4_t', '國際空海運法規培訓與企業內訓')); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- INDUSTRY SECTORS SERVED STRIP -->
  <section class="bg-slate-50 border-b border-slate-200 py-7">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <p class="text-xs font-bold tracking-[0.18em] text-slate-500 uppercase shrink-0" data-i18n="sectors_label">核心服務產業領域</p>
        <div class="flex flex-wrap items-center gap-x-8 gap-y-2 text-xs sm:text-sm font-semibold text-[#091a30]">
          <span data-i18n="sec_1"><?php echo esc_html(er_get_opt('er_sec_1', '半導體與特用化學')); ?></span>
          <span class="text-slate-300 hidden sm:inline">/</span>
          <span data-i18n="sec_2"><?php echo esc_html(er_get_opt('er_sec_2', '新能源與鋰電池')); ?></span>
          <span class="text-slate-300 hidden sm:inline">/</span>
          <span data-i18n="sec_3"><?php echo esc_html(er_get_opt('er_sec_3', '無人機與電動載具')); ?></span>
          <span class="text-slate-300 hidden sm:inline">/</span>
          <span data-i18n="sec_4"><?php echo esc_html(er_get_opt('er_sec_4', '生技醫療與冷鏈')); ?></span>
          <span class="text-slate-300 hidden sm:inline">/</span>
          <span data-i18n="sec_5"><?php echo esc_html(er_get_opt('er_sec_5', '國際航空與貨運承攬')); ?></span>
        </div>
      </div>
    </div>
  </section>

  <!-- EDITORIAL ENTERPRISE SOLUTIONS -->
  <section id="solutions" class="py-24 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
      <!-- Pillar 2 (Top): IATA CBTA DGR Training Provider -->
      <div class="grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 order-2 lg:order-1 space-y-6">
          <div class="flex items-center gap-3">
            <span class="w-6 h-[2px] bg-[#005ea8]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">REGULATORY &amp; ADVISORY</p>
          </div>
          <div class="flex items-center gap-4">
            <img src="<?php echo esc_url($theme_uri . '/assets/iata-cbta-badge.png'); ?>" alt="IATA CBTA Center Provider" class="w-20 h-20 sm:w-24 sm:h-24 object-contain shrink-0" />
            <h2 class="text-3xl sm:text-4xl font-bold text-[#091a30] leading-tight" data-i18n="p2_title"><?php echo esc_html(er_get_opt('er_p2_title', 'IATA CBTA DGR Training Provider')); ?></h2>
          </div>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed" data-i18n="p2_desc">
            <?php echo esc_html(er_get_opt('er_p2_desc', '2026年9月乘譽獲得 IATA 核可授證為 CBTA Center Provider。自 2026年10月起開辦 CBTA（職能導向訓練評估）訓練課程，提供貨主及運輸相關業者取得 IATA DGR 國際認證證書。')); ?>
          </p>
          <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
            <div class="pt-3">
              <p class="text-sm font-bold text-[#091a30]" data-i18n="p2_b1_t"><?php echo esc_html(er_get_opt('er_p2_b1_t', '年度 DGR 與鋰電池法規更新')); ?></p>
              <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-i18n="p2_b1_d"><?php echo esc_html(er_get_opt('er_p2_b1_d', '即時掌握最新年度 IATA DGR 修訂、UN38.3 規範與電池充電狀態（SoC）要求。')); ?></p>
            </div>
            <div class="pt-3">
              <p class="text-sm font-bold text-[#091a30]" data-i18n="p2_b2_t"><?php echo esc_html(er_get_opt('er_p2_b2_t', '客製化企業出貨 SOP 建置')); ?></p>
              <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-i18n="p2_b2_d"><?php echo esc_html(er_get_opt('er_p2_b2_d', '直接以貴司產品特性編寫 SDS 並建立標準作業流程，降低長期合規成本。')); ?></p>
            </div>
          </div>
          <div class="pt-2">
            <a href="#news" class="inline-flex items-center gap-2 text-sm font-bold text-[#005ea8] hover:text-[#091a30] transition-colors">
              <span data-i18n="p2_cta">檢視 2026–2027 最新開課資訊</span>
              <span>→</span>
            </a>
          </div>
        </div>
        <div class="lg:col-span-6 order-1 lg:order-2">
          <div class="relative border border-slate-200 bg-slate-100 overflow-hidden">
            <img src="<?php echo esc_url(er_get_opt('er_p2_img', $theme_uri . '/assets/advisory-team.jpg')); ?>" alt="IATA Compliance Advisory Team" class="w-full h-[360px] sm:h-[420px] object-cover object-left" />
            <div class="absolute bottom-0 right-0 bg-[#091a30] text-white px-5 py-3 text-xs font-semibold tracking-wider uppercase">
              <?php echo esc_html(er_get_opt('er_p2_badge', 'IATA CBTA • GHS / SDS ADVISORY')); ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Pillar 1 (Bottom): Airline-Authorized Handling & UN Packaging -->
      <div class="grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6">
          <div class="relative border border-slate-200 bg-white overflow-hidden h-[360px] sm:h-[420px]">
            <img id="p1-slide-0" src="<?php echo esc_url(er_get_opt('er_p1_img', $theme_uri . '/assets/un-packaging.jpg')); ?>" alt="UN Certified Packaging and Inspection Facility" class="p1-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-100" />
            <img id="p1-slide-1" src="<?php echo esc_url($theme_uri . '/assets/boxes/all-boxes.jpg'); ?>" alt="Ever Repute UN Certified Boxes Collection" class="p1-slide absolute inset-0 w-full h-full object-contain bg-white p-4 transition-opacity duration-700 opacity-0" />
            <div class="absolute bottom-0 left-0 bg-[#091a30] text-white px-5 py-3 text-xs font-semibold tracking-wider uppercase z-10">
              <?php echo esc_html(er_get_opt('er_p1_badge', 'PG I / II / III • UN 4G CERTIFIED')); ?>
            </div>
            <div class="absolute bottom-3.5 right-4 flex items-center gap-2 z-10">
              <button type="button" onclick="setP1Slide(0)" class="p1-dot w-6 h-1.5 bg-[#005ea8] transition-all" aria-label="Slide 1"></button>
              <button type="button" onclick="setP1Slide(1)" class="p1-dot w-2.5 h-1.5 bg-slate-300 transition-all" aria-label="Slide 2"></button>
            </div>
          </div>
          <script>
            (function(){
              let idx = 0;
              window.setP1Slide = function(n) {
                idx = n;
                document.querySelectorAll('.p1-slide').forEach((el, i) => {
                  el.classList.toggle('opacity-100', i === n);
                  el.classList.toggle('opacity-0', i !== n);
                });
                document.querySelectorAll('.p1-dot').forEach((d, i) => {
                  d.classList.toggle('w-6', i === n);
                  d.classList.toggle('bg-[#005ea8]', i === n);
                  d.classList.toggle('w-2.5', i !== n);
                  d.classList.toggle('bg-slate-300', i !== n);
                });
              };
              setInterval(() => window.setP1Slide((idx + 1) % 2), 4000);
            })();
          </script>
        </div>
        <div class="lg:col-span-6 space-y-6">
          <div class="flex items-center gap-3">
            <span class="w-6 h-[2px] bg-[#005ea8]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">OPERATIONAL EXCELLENCE</p>
          </div>
          <h2 class="text-3xl sm:text-4xl font-bold text-[#091a30] leading-tight" data-i18n="p1_title"><?php echo esc_html(er_get_opt('er_p1_title', '國際航空授權處理與 UN 認證包裝')); ?></h2>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed" data-i18n="p1_desc">
            <?php echo esc_html(er_get_opt('er_p1_desc', '針對各類化學品、鋰電池與溫控貨品，依據 Packing Group I、II、III 危險等級與內外包裝淨量規定，提供標準與客製化 UN 紙箱、乾冰／保冷袋溫控封裝，並精準對接各大國際航空公司特別條款完成 DGD 申報。')); ?>
          </p>
          <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
            <div class="pt-3">
              <p class="text-sm font-bold text-[#091a30]" data-i18n="p1_b1_t"><?php echo esc_html(er_get_opt('er_p1_b1_t', '精準航司規範判讀')); ?></p>
              <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-i18n="p1_b1_d"><?php echo esc_html(er_get_opt('er_p1_b1_d', '熟悉 CI 華航、BR 長榮、EK 阿聯酋、UPS 與 FedEx 之嚴格條款與淨量限制。')); ?></p>
            </div>
            <div class="pt-3">
              <p class="text-sm font-bold text-[#091a30]" data-i18n="p1_b2_t"><?php echo esc_html(er_get_opt('er_p1_b2_t', '桃園機場即時作業支援')); ?></p>
              <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-i18n="p1_b2_d"><?php echo esc_html(er_get_opt('er_p1_b2_d', '鄰近桃園國際機場貨運樞紐，快速支援現場封裝、標籤補正與緊急出貨。')); ?></p>
            </div>
          </div>
          <div class="pt-2">
            <a href="#contact" onclick="prefillInquiry('un-box')" class="inline-flex items-center gap-2 text-sm font-bold text-[#005ea8] hover:text-[#091a30] transition-colors">
              <span data-i18n="p1_cta">洽詢 UN 包裝與 DGD 申報服務</span>
              <span>→</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- STRUCTURED 8-SERVICE ARCHITECTURAL MATRIX -->
  <section id="services" class="py-24 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-6 h-[2px] bg-[#005ea8]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">SERVICE PORTFOLIO</p>
          </div>
          <h2 class="text-3xl sm:text-4xl font-bold text-[#091a30]" data-i18n="services_title">專業服務項目</h2>
          <p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl" data-i18n="services_desc">
            涵蓋危險品運輸前、中、後完整週期——點擊任一項目即可檢視詳細作業規範與服務範圍。
          </p>
        </div>

        <div class="flex flex-wrap gap-6 border-b border-slate-300" role="tablist">
          <button onclick="filterServices('all')" data-filter="all" class="filter-tab active pb-3 text-xs sm:text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-[#091a30] transition-colors" data-i18n="filter_all">全部服務 (9)</button>
          <button onclick="filterServices('transport')" data-filter="transport" class="filter-tab pb-3 text-xs sm:text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-[#091a30] transition-colors" data-i18n="filter_transport">運輸與申報</button>
          <button onclick="filterServices('packaging')" data-filter="packaging" class="filter-tab pb-3 text-xs sm:text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-[#091a30] transition-colors" data-i18n="filter_packaging">UN 包裝與標籤</button>
          <button onclick="filterServices('training')" data-filter="training" class="filter-tab pb-3 text-xs sm:text-sm font-medium text-slate-500 border-b-2 border-transparent hover:text-[#091a30] transition-colors" data-i18n="filter_training">訓練與法規</button>
        </div>
      </div>

      <div id="services-grid" class="grid sm:grid-cols-2 lg:grid-cols-4 bg-white border-t border-l border-slate-200 shadow-sm"></div>

      <!-- UN BOXES PACKAGING CATALOG (Inside Services Section) -->
      <div id="un-boxes" class="mt-20 pt-16 border-t border-slate-200 scroll-mt-24">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <h3 class="text-2xl sm:text-3xl font-bold text-[#091a30]" data-i18n="boxes_title">UN 紙箱包裝</h3>
          <p class="text-sm sm:text-base text-slate-600 mt-3" data-i18n="boxes_desc">
            我們提供 UN 危險品紙箱以及危險品專業代包裝，包裝箱（4G）與 UN 容器尺寸可供選擇如下：
          </p>
        </div>

        <div id="un-boxes-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
      </div>
    </div>
  </section>

  <!-- CORPORATE HERITAGE & MILESTONES -->
  <section id="about" class="bg-[#091a30] text-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-12 gap-12 items-end pb-14 border-b border-white/15">
        <div class="lg:col-span-6 space-y-4">
          <div class="flex items-center gap-3">
            <span class="w-6 h-[2px] bg-[#c88a1e]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-sky-300 uppercase">CORPORATE PROFILE</p>
          </div>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight">
            Be Compliant.<br />Ship with Confidence.
          </h2>
        </div>
        <div class="lg:col-span-6">
          <p class="text-slate-300 text-sm sm:text-base leading-relaxed" data-i18n="about_desc">
            <?php echo esc_html(er_get_opt('er_about_desc', '乘譽國際（Ever Repute, GoER）企業總部位於台灣桃園，鄰近桃園國際機場航空物流樞紐。我們結合實務包裝技術、航空公司規範判讀與國際法規教學能量，協助台灣與全球企業在嚴格的跨國法規下，實現運輸安全最佳化。')); ?>
          </p>
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-10 pt-14">
        <div class="space-y-3 border-t-2 border-[#c88a1e] pt-6">
          <p class="text-2xl font-extrabold font-mono text-white"><?php echo esc_html(er_get_opt('er_ms1_year', '2015')); ?></p>
          <h3 class="text-lg font-bold text-white" data-i18n="ms1_t"><?php echo esc_html(er_get_opt('er_ms1_t', '成立乘譽國際有限公司')); ?></h3>
          <p class="text-sm text-slate-300 leading-relaxed" data-i18n="ms1_d"><?php echo esc_html(er_get_opt('er_ms1_d', '深耕台灣桃園，專注為全球客戶提供化學品及危險物品於陸、海、空運運輸模式中的客製化專業顧問與安全包裝服務。')); ?></p>
        </div>
        <div class="space-y-3 border-t-2 border-[#0077c8] pt-6">
          <p class="text-2xl font-extrabold font-mono text-white"><?php echo esc_html(er_get_opt('er_ms2_year', '2018')); ?></p>
          <h3 class="text-lg font-bold text-white" data-i18n="ms2_t"><?php echo esc_html(er_get_opt('er_ms2_t', '獲國際航空公司指定授權處理資格')); ?></h3>
          <p class="text-sm text-slate-300 leading-relaxed" data-i18n="ms2_d"><?php echo esc_html(er_get_opt('er_ms2_d', '陸續受託成為全球知名國際級航空公司指定之危險物品授權處理公司，針對各航空公司之專業級客戶提供精確、即時的服務支援。')); ?></p>
        </div>
        <div class="space-y-3 border-t-2 border-sky-400 pt-6">
          <p class="text-2xl font-extrabold font-mono text-white" data-i18n="ms3_year"><?php echo esc_html(er_get_opt('er_ms3_year', '2019–今')); ?></p>
          <h3 class="text-lg font-bold text-white" data-i18n="ms3_t"><?php echo esc_html(er_get_opt('er_ms3_t', 'IATA DGR & IMDG 法規訓練及危險物品運輸顧問')); ?></h3>
          <p class="text-sm text-slate-300 leading-relaxed" data-i18n="ms3_d"><?php echo esc_html(er_get_opt('er_ms3_d', '因應美國、歐盟及主要工業國家對危險品及化學品法規日趨嚴謹，提供空運及海運危險物品運送法規訓練，及企業全方位危險物品運輸顧問服務。')); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- CORPORATE BULLETIN: DYNAMIC WORDPRESS POSTS (客服後台「文章」發佈即自動顯示於此！) -->
  <section id="news" class="py-24 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-6 h-[2px] bg-[#005ea8]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">BULLETIN &amp; TRAINING</p>
          </div>
          <h2 class="text-3xl font-bold text-[#091a30]" data-i18n="news_title">即時資訊與開課公告</h2>
        </div>
        <a href="#contact" onclick="prefillInquiry('iata-training')" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#005ea8] hover:text-[#091a30] transition-colors">
          <span data-i18n="news_cta_all">索取最新課程簡章與報名表</span>
          <span>→</span>
        </a>
      </div>

      <?php
      $news_query = new WP_Query(array(
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => 5,
      ));
      $has_custom_posts = false;
      if ($news_query->have_posts()) {
          // 排除剛裝好 WordPress 時預設的 "Hello world!" 測試文章
          $valid_posts = array();
          while ($news_query->have_posts()) {
              $news_query->the_post();
              if (get_the_title() !== 'Hello world!' && get_the_title() !== '網站第一篇文章') {
                  $valid_posts[] = get_post();
              }
          }
          wp_reset_postdata();
          $has_custom_posts = count($valid_posts) > 0;
      }
      ?>

      <div class="divide-y divide-slate-200 border-t border-b border-slate-200">
        <?php if ($has_custom_posts) : ?>
          <?php foreach ($valid_posts as $post_item) :
              setup_postdata($post_item);
              $cats = get_the_category($post_item->ID);
              $cat_name    = !empty($cats) ? $cats[0]->name : '最新公告';
              $title_zh    = get_the_title($post_item);
              $excerpt_zh  = wp_trim_words(get_the_excerpt($post_item), 45, '...');
              $cat_en      = get_post_meta($post_item->ID, '_er_post_cat_en', true) ?: $cat_name;
              $title_en    = get_post_meta($post_item->ID, '_er_post_title_en', true) ?: $title_zh;
              $excerpt_en  = get_post_meta($post_item->ID, '_er_post_excerpt_en', true) ?: $excerpt_zh;
          ?>
            <article class="py-7 grid md:grid-cols-12 gap-4 items-center hover:bg-slate-50/80 transition-colors px-2">
              <div class="md:col-span-2">
                <time class="font-mono text-sm font-semibold text-slate-500"><?php echo esc_html(get_the_date('Y-m-d', $post_item)); ?></time>
              </div>
              <div class="md:col-span-2">
                <span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-[#091a30] text-white" data-zh="<?php echo esc_attr($cat_name); ?>" data-en="<?php echo esc_attr($cat_en); ?>"><?php echo esc_html($cat_name); ?></span>
              </div>
              <div class="md:col-span-6">
                <h3 class="text-base sm:text-lg font-bold text-[#091a30]">
                  <a href="<?php echo esc_url(get_permalink($post_item)); ?>" class="hover:text-[#005ea8] transition-colors" data-zh="<?php echo esc_attr($title_zh); ?>" data-en="<?php echo esc_attr($title_en); ?>"><?php echo esc_html($title_zh); ?></a>
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed" data-zh="<?php echo esc_attr($excerpt_zh); ?>" data-en="<?php echo esc_attr($excerpt_en); ?>"><?php echo esc_html($excerpt_zh); ?></p>
              </div>
              <div class="md:col-span-2 md:text-right">
                <a href="<?php echo esc_url(get_permalink($post_item)); ?>" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]" data-i18n="read_more_post">閱讀詳情 →</a>
              </div>
            </article>
          <?php endforeach; wp_reset_postdata(); ?>
        <?php else : ?>
          <!-- 預設顯示乘譽真實 2026–2027 課程公告；客服在後台「文章 → 新增文章」發佈後即自動切換為後台內容 -->
          <article class="py-7 grid md:grid-cols-12 gap-4 items-center hover:bg-slate-50/80 transition-colors px-2">
            <div class="md:col-span-2"><time class="font-mono text-sm font-semibold text-slate-500">2026-11-13</time></div>
            <div class="md:col-span-2"><span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-[#091a30] text-white" data-i18n="news1_tag">最新法規</span></div>
            <div class="md:col-span-6">
              <h3 class="text-base sm:text-lg font-bold text-[#091a30]" data-i18n="news1_t">報名表：2027 最新鋰電池規定 &amp; DGR 更新</h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed" data-i18n="news1_d">針對 2027 年度 IATA DGR 危險物品規則修訂與最新鋰離子／鋰金屬電池航空運輸要求進行深度解析，協助出口企業提前因應。</p>
            </div>
            <div class="md:col-span-2 md:text-right">
              <a href="#contact" onclick="prefillInquiry('course_2027')" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]" data-i18n="news_register">立即洽詢報名 →</a>
            </div>
          </article>
          <article class="py-7 grid md:grid-cols-12 gap-4 items-center hover:bg-slate-50/80 transition-colors px-2">
            <div class="md:col-span-2"><time class="font-mono text-sm font-semibold text-slate-500">2026-09-14</time></div>
            <div class="md:col-span-2"><span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-[#005ea8] text-white" data-i18n="news2_tag">證照課程</span></div>
            <div class="md:col-span-6">
              <h3 class="text-base sm:text-lg font-bold text-[#091a30]" data-i18n="news2_t">2026~2027 IATA CBTA DGR 課程開始報名！</h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed" data-i18n="news2_d">依據國際航空運輸協會 CBTA（職能導向訓練評估）架構開辦，適合託運人、包裝人員、貨運承攬與供應鏈法規專員參與。</p>
            </div>
            <div class="md:col-span-2 md:text-right">
              <a href="#contact" onclick="prefillInquiry('course_cbta')" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]" data-i18n="news_register">立即洽詢報名 →</a>
            </div>
          </article>
          <article class="py-7 grid md:grid-cols-12 gap-4 items-center hover:bg-slate-50/80 transition-colors px-2">
            <div class="md:col-span-2"><time class="font-mono text-sm font-semibold text-slate-500">2026-09-14</time></div>
            <div class="md:col-span-2"><span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-slate-700 text-white" data-i18n="news3_tag">企業專班</span></div>
            <div class="md:col-span-6">
              <h3 class="text-base sm:text-lg font-bold text-[#091a30]" data-i18n="news3_t">賴老師開課啦！危險品運輸實務與企業內訓</h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed" data-i18n="news3_d">結合實務案例與新產品出貨 SOP 建立，可針對貴公司專屬化學品、電池或電子載具量身規劃企業包班教學。</p>
            </div>
            <div class="md:col-span-2 md:text-right">
              <a href="#contact" onclick="prefillInquiry('course_inhouse')" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]" data-i18n="news_inhouse_cta">洽詢企業內訓 →</a>
            </div>
          </article>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if (get_theme_mod('er_show_testimonials', false)) : ?>
  <!-- CLIENT TESTIMONIALS -->
  <section id="testimonials" class="py-20 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-6 h-[2px] bg-[#005ea8]"></span>
            <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">CLIENT FEEDBACK</p>
          </div>
          <h2 class="text-3xl font-bold text-[#091a30]" data-i18n="testi_title">合作迴響</h2>
        </div>
        <div class="flex items-center gap-2">
          <button onclick="prevTestimonial()" class="w-10 h-10 border border-slate-300 bg-white hover:border-[#091a30] hover:bg-[#091a30] hover:text-white flex items-center justify-center transition-colors" aria-label="Previous">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
          </button>
          <button onclick="nextTestimonial()" class="w-10 h-10 border border-slate-300 bg-white hover:border-[#091a30] hover:bg-[#091a30] hover:text-white flex items-center justify-center transition-colors" aria-label="Next">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>

      <div class="bg-white border border-slate-200 border-l-4 border-l-[#005ea8] p-8 sm:p-12 shadow-sm">
        <div id="testimonial-content" class="min-h-[120px] fade-in"></div>
        <div id="testimonial-dots" class="flex items-center gap-2 mt-8 pt-6 border-t border-slate-100"></div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- EXECUTIVE CONTACT & HEADQUARTERS SECTION -->
  <section id="contact" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-6 h-[2px] bg-[#005ea8]"></span>
          <p class="text-xs font-bold tracking-[0.2em] text-[#005ea8] uppercase">CONTACT &amp; INQUIRY</p>
        </div>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#091a30]" data-i18n="contact_title">聯絡乘譽</h2>
        <p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl" data-i18n="contact_desc">
          無論是 UN 紙箱訂購、危險品申報諮詢、鋰電池出貨評估或企業內訓規劃，歡迎隨時與我們聯繫，專人將於工作日盡速回覆。
        </p>
      </div>

      <div class="grid lg:grid-cols-12 border border-slate-200 shadow-sm">
        <!-- Left: Corporate HQ Dossier (Dynamic from WordPress Customizer) -->
        <div class="lg:col-span-5 bg-[#091a30] text-white p-8 sm:p-10 flex flex-col justify-between space-y-8">
          <div class="space-y-6">
            <div class="pb-5 border-b border-white/15">
              <p class="text-[11px] font-bold tracking-[0.2em] text-sky-300 uppercase">TAIWAN HEADQUARTERS</p>
              <h3 class="text-xl font-bold mt-1.5" data-i18n="hq_name">乘譽國際有限公司</h3>
              <p class="text-xs text-slate-300 tracking-wider uppercase mt-0.5">Ever Repute Corporation</p>
            </div>

            <dl class="space-y-5 text-sm">
              <div>
                <dt class="text-[11px] uppercase tracking-wider text-slate-400" data-i18n="lbl_address">公司地址</dt>
                <dd class="text-white font-medium mt-1" data-i18n="val_address"><?php echo esc_html($er_addr_zh); ?></dd>
                <a href="https://maps.google.com/?q=<?php echo rawurlencode($er_addr_zh); ?>" target="_blank" rel="noopener noreferrer" class="inline-block text-xs text-sky-300 hover:text-white underline underline-offset-4 mt-1.5" data-i18n="open_map">在 Google 地圖中檢視 ↗</a>
              </div>

              <div>
                <dt class="text-[11px] uppercase tracking-wider text-slate-400" data-i18n="lbl_phone_fax">聯絡電話 / 傳真</dt>
                <dd class="text-white font-medium mt-1 font-mono">TEL: <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $er_phone)); ?>" class="hover:text-sky-300"><?php echo esc_html($er_phone); ?></a></dd>
                <dd class="text-slate-300 text-xs mt-1 font-mono">FAX: <?php echo esc_html($er_fax); ?></dd>
              </div>

              <div>
                <dt class="text-[11px] uppercase tracking-wider text-slate-400" data-i18n="lbl_email">電子信箱</dt>
                <dd class="text-white font-medium mt-1 font-mono"><a href="mailto:<?php echo esc_attr($er_email); ?>" class="hover:text-sky-300"><?php echo esc_html($er_email); ?></a></dd>
              </div>
            </dl>
          </div>

          <div class="pt-6 border-t border-white/15 space-y-3">
            <p class="text-[11px] uppercase tracking-wider text-slate-400" data-i18n="lbl_social">即時線上聯繫管道</p>
            <div class="grid grid-cols-2 gap-3">
              <a href="<?php echo esc_url($er_line_url); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center py-2.5 px-3 bg-[#06C755] hover:bg-[#05b34c] text-white text-xs font-bold tracking-wide transition-colors">
                <span data-i18n="btn_line">加入乘譽 LINE@</span>
              </a>
              <a href="<?php echo esc_url($er_fb_url); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center py-2.5 px-3 bg-[#1877F2] hover:bg-[#1466d2] text-white text-xs font-bold tracking-wide transition-colors">
                <span data-i18n="btn_fb">Facebook 粉絲團</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Right: Working WordPress AJAX Contact Form -->
        <div class="lg:col-span-7 bg-white p-8 sm:p-10">
          <div class="pb-5 mb-6 border-b border-slate-200">
            <h3 class="text-xl font-bold text-[#091a30]" data-i18n="form_title">線上諮詢與報價表單</h3>
            <p class="text-xs text-slate-500 mt-1" data-i18n-html="form_sub">標示 <span class="text-red-600 font-bold">*</span> 為必填欄位，提交後將由專屬顧問與您聯繫。</p>
          </div>

          <form id="contact-form" onsubmit="handleContactSubmit(event)" class="space-y-5">
            <input type="hidden" id="er-nonce" value="<?php echo esc_attr(wp_create_nonce('er_contact_nonce')); ?>" />
            <input type="hidden" id="er-form-ts" value="<?php echo esc_attr(time()); ?>" />
            <div style="position:absolute;left:-9999px;opacity:0;height:0;width:0;overflow:hidden;" aria-hidden="true">
              <label for="er-hp-url">Website</label>
              <input id="er-hp-url" name="website_url" type="text" tabindex="-1" autocomplete="off" />
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n-html="f_name">您的大名 <span class="text-red-600">*</span></label>
                <input id="name" name="name" type="text" required data-i18n-placeholder="p_name" placeholder="請輸入您的姓名" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition" />
              </div>
              <div>
                <label for="company" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n="f_company">公司／單位名稱</label>
                <input id="company" name="company" type="text" data-i18n-placeholder="p_company" placeholder="請輸入公司名稱" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition" />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n-html="f_phone">聯絡電話／手機 <span class="text-red-600 font-bold">*</span></label>
                <input id="phone" name="phone" type="tel" required data-i18n-placeholder="p_phone" placeholder="例如：03-321-2151 或 0912-345-678" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition" />
              </div>
              <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n-html="f_email">電子信箱 <span class="text-red-600">*</span></label>
                <input id="email" name="email" type="email" required placeholder="name@company.com" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition" />
              </div>
            </div>

            <div>
              <label for="service-type" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n="f_service">諮詢服務類別</label>
              <select id="service-type" name="service-type" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 bg-white focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition">
                <option value="un-box" data-i18n="opt_unbox">UN 紙箱及 UN 包裝服務（含客製化／溫控）</option>
                <option value="dgd" data-i18n="opt_dgd">危險物品申報 (DGD) 服務</option>
                <option value="dg-shipping" data-i18n="opt_shipping">危險品及化學品陸海空運送</option>
                <option value="lithium" data-i18n="opt_lithium">鋰電池／電動自行車／無人機運送</option>
                <option value="iata-training" data-i18n="opt_training">IATA CBTA DGR 訓練課程</option>
                <option value="sds" data-i18n="opt_sds">SDS 物質安全資料表編寫</option>
                <option value="labels" data-i18n="opt_labels">危險品標籤及操作標籤訂購</option>
                <option value="other" data-i18n="opt_other">其他諮詢事項</option>
              </select>
            </div>

            <div>
              <label for="message" class="block text-xs font-bold text-slate-700 mb-1.5" data-i18n-html="f_msg">您想諮詢的貨品資訊、運輸需求或建議 <span class="text-red-600">*</span></label>
              <textarea id="message" name="message" rows="4" required data-i18n-placeholder="p_msg" placeholder="建議提供：貨品名稱／UN 編號（若已知）、起運地與目的地、預計出貨方式（空運／海運／快遞）或預計參訓人數..." class="w-full px-3.5 py-2.5 text-sm border border-slate-300 focus:border-[#005ea8] focus:ring-1 focus:ring-[#005ea8] outline-none transition resize-y"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
              <p class="text-xs text-slate-500" data-i18n="f_privacy">送出即代表同意本網站使用您的聯繫資訊以回覆本次諮詢。</p>
              <button id="submit-btn" type="submit" class="px-8 py-3 bg-[#091a30] hover:bg-[#005ea8] text-white font-semibold text-sm tracking-wide transition-colors shrink-0" data-i18n="f_submit">
                送出諮詢表單
              </button>
            </div>
          </form>

          <div id="form-success" class="hidden mt-5 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-950 text-sm flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
            <div>
              <p class="font-bold" data-i18n="success_t">已收到您的諮詢訊息，感謝您的聯繫！</p>
              <p class="text-xs text-emerald-800 mt-0.5" data-i18n-html="success_d">我們的專屬顧問將於工作日盡速與您聯繫；若為急件，歡迎直接致電 <span class="font-mono"><?php echo esc_html($er_phone); ?></span>。</p>
            </div>
          </div>
          <div id="form-error" class="hidden mt-5 p-4 bg-red-50 border-l-4 border-red-600 text-red-900 text-xs"></div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  window.ER_CONFIG = {
    ajaxUrl: <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
    addrZh: <?php echo wp_json_encode($er_addr_zh); ?>,
    addrEn: <?php echo wp_json_encode($er_addr_en); ?>,
    phone: <?php echo wp_json_encode($er_phone); ?>,
    fax: <?php echo wp_json_encode($er_fax); ?>,
    email: <?php echo wp_json_encode($er_email); ?>,
    services: <?php echo wp_json_encode(er_get_services_for_js()); ?>,
    boxes: <?php echo wp_json_encode(er_get_boxes_for_js()); ?>,
    testimonials: <?php echo wp_json_encode(er_get_testimonials_for_js()); ?>,
    zhOverrides: <?php echo wp_json_encode(er_get_zh_overrides_for_js()); ?>
  };
</script>

<?php get_footer(); ?>
