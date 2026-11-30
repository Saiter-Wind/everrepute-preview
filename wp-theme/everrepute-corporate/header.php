<?php
if (!defined('ABSPATH')) {
    exit;
}
$er_phone = er_get_opt('er_phone', '+886-3-321-2151');
$er_email = er_get_opt('er_email', 'sales@everrepute.com.tw');
$home_url = home_url('/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
  <style>
    .hero-aviation {
      background-image:
        linear-gradient(95deg, rgba(6, 19, 36, 0.94) 0%, rgba(9, 26, 48, 0.84) 46%, rgba(9, 26, 48, 0.35) 100%),
        url('<?php echo esc_url(get_template_directory_uri() . '/assets/hero-cargo.jpg'); ?>');
      background-size: cover;
      background-position: center 55%;
      position: relative;
    }
    @media (max-width: 1024px) {
      .hero-aviation {
        background-image:
          linear-gradient(180deg, rgba(6, 19, 36, 0.90) 0%, rgba(9, 26, 48, 0.84) 65%, rgba(6, 19, 36, 0.94) 100%),
          url('<?php echo esc_url(get_template_directory_uri() . '/assets/hero-cargo.jpg'); ?>');
      }
    }
  </style>
</head>
<body <?php body_class('bg-white text-slate-900 selection:bg-sky-100 selection:text-sky-950'); ?>>
<?php wp_body_open(); ?>

  <!-- TOP CORPORATE UTILITY BAR -->
  <div class="bg-[#061324] text-slate-300 text-xs border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-10 flex items-center justify-between gap-4">
      <div class="flex items-center gap-6 overflow-x-auto whitespace-nowrap">
        <span class="hidden sm:inline-flex items-center gap-1.5 text-slate-300">
          <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          <span data-i18n="top_hq">台灣桃園總部・鄰近桃園國際機場 (TPE)</span>
        </span>
        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $er_phone)); ?>" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
          <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          <span><?php echo esc_html($er_phone); ?></span>
        </a>
        <a href="mailto:<?php echo esc_attr($er_email); ?>" class="hidden md:inline-flex items-center gap-1.5 hover:text-white transition-colors">
          <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          <span><?php echo esc_html($er_email); ?></span>
        </a>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <span class="hidden lg:inline text-slate-400" data-i18n="top_cert">國際航空公司指定危險品授權處理</span>
        <span class="hidden lg:inline text-slate-600">|</span>
        <div class="flex items-center gap-1 font-medium">
          <button id="btn-zh" onclick="applyLanguage('zh')" class="px-1.5 py-0.5 text-white font-bold">繁中</button>
          <span class="text-slate-600">/</span>
          <button id="btn-en" onclick="applyLanguage('en')" class="px-1.5 py-0.5 text-slate-400 hover:text-white transition-colors">EN</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MAIN CORPORATE HEADER -->
  <header id="main-header" class="sticky top-0 z-40 bg-white border-b border-slate-200 transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Brand Mark (Supports WordPress Custom Logo upload in Customizer) -->
        <a href="<?php echo esc_url($home_url); ?>" class="flex items-center gap-3.5 group">
          <?php if (has_custom_logo()) : ?>
            <div class="max-h-12 flex items-center"><?php the_custom_logo(); ?></div>
          <?php else : ?>
            <div class="w-10 h-10 bg-[#091a30] flex items-center justify-center group-hover:bg-[#005ea8] transition-colors">
              <svg class="w-6 h-6 text-white" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <path d="M16 3L28 10V22L16 29L4 22V10L16 3Z" stroke="currentColor" stroke-width="1.8" />
                <path d="M16 3V29M4 10L28 22M28 10L4 22" stroke="#38bdf8" stroke-width="1.2" stroke-opacity="0.65" />
                <rect x="13" y="13" width="6" height="6" transform="rotate(45 16 16)" fill="#c88a1e" />
              </svg>
            </div>
            <div class="border-l border-slate-200 pl-3.5">
              <div class="flex items-baseline gap-2">
                <span class="text-lg font-bold tracking-tight text-[#091a30]" data-i18n="brand_name">乘譽國際</span>
                <span class="text-[11px] font-bold tracking-[0.18em] text-[#005ea8] uppercase">GoER</span>
              </div>
              <p class="text-[10px] text-slate-500 tracking-[0.12em] uppercase mt-0.5">EVER REPUTE Co., LTD.</p>
            </div>
          <?php endif; ?>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700" aria-label="Main Navigation">
          <a href="<?php echo esc_url($home_url . '#solutions'); ?>" class="hover:text-[#005ea8] transition-colors" data-i18n="nav_solutions">企業解決方案</a>
          <div class="relative group">
            <a href="<?php echo esc_url($home_url . '#services'); ?>" class="flex items-center gap-1 py-2 hover:text-[#005ea8] transition-colors">
              <span data-i18n="nav_services">服務項目</span>
              <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#005ea8] transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
              </svg>
            </a>
            <div class="absolute left-0 top-full pt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
              <div class="bg-white shadow-xl border border-slate-200 py-1.5">
                <a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('transport')" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#005ea8]" data-i18n="dd_transport">危險品運送與 DGD 申報</a>
                <a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('packaging')" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#005ea8]" data-i18n="dd_packaging">UN 紙箱包裝與操作標籤</a>
                <a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('transport')" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#005ea8]" data-i18n="dd_lithium">鋰電池／電動載具運輸</a>
                <a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="if(typeof filterServices==='function')filterServices('training')" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#005ea8]" data-i18n="dd_training">IATA DGR 訓練與 SDS 編寫</a>
              </div>
            </div>
          </div>
          <a href="<?php echo esc_url($home_url . '#about'); ?>" class="hover:text-[#005ea8] transition-colors" data-i18n="nav_about">關於乘譽</a>
          <a href="<?php echo esc_url($home_url . '#news'); ?>" class="hover:text-[#005ea8] transition-colors" data-i18n="nav_news">法規與開課</a>
          <a href="<?php echo esc_url($home_url . '#contact'); ?>" class="px-5 py-2.5 bg-[#091a30] hover:bg-[#005ea8] text-white text-xs font-semibold tracking-wider uppercase transition-colors" data-i18n="nav_contact">聯絡乘譽</a>
        </nav>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="md:hidden p-2 text-slate-700 hover:bg-slate-100" aria-label="Menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-1.5 shadow-lg">
      <a href="<?php echo esc_url($home_url . '#solutions'); ?>" onclick="closeMobileMenu()" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" data-i18n="nav_solutions">企業解決方案</a>
      <a href="<?php echo esc_url($home_url . '#services'); ?>" onclick="closeMobileMenu()" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" data-i18n="nav_services">服務項目</a>
      <a href="<?php echo esc_url($home_url . '#about'); ?>" onclick="closeMobileMenu()" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" data-i18n="nav_about">關於乘譽</a>
      <a href="<?php echo esc_url($home_url . '#news'); ?>" onclick="closeMobileMenu()" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" data-i18n="nav_news">法規與開課</a>
      <a href="<?php echo esc_url($home_url . '#contact'); ?>" onclick="closeMobileMenu()" class="block px-3 py-2.5 text-sm font-semibold text-center bg-[#091a30] text-white mt-2" data-i18n="nav_contact">聯絡乘譽</a>
    </div>
  </header>
