<?php
/**
 * Single Post Template — 顯示客服人員在後台發佈的最新公告或開課詳細內容
 */
get_header();
?>
<main class="py-16 bg-slate-50 min-h-[60vh]">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <?php while (have_posts()) : the_post();
      $cats       = get_the_category();
      $cat_zh     = !empty($cats) ? $cats[0]->name : '最新公告';
      $cat_en     = get_post_meta(get_the_ID(), '_er_post_cat_en', true) ?: $cat_zh;
      $title_zh   = get_the_title();
      $title_en   = get_post_meta(get_the_ID(), '_er_post_title_en', true) ?: $title_zh;
      $content_en = get_post_meta(get_the_ID(), '_er_post_content_en', true);
    ?>
      <div class="mb-6">
        <a href="<?php echo esc_url(home_url('/#news')); ?>" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]" data-zh="← 返回最新資訊與開課公告" data-en="← Back to Updates &amp; Courses">← 返回最新資訊與開課公告</a>
      </div>
      <article class="bg-white border border-slate-200 p-8 sm:p-12 shadow-sm">
        <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
          <span class="px-2.5 py-1 bg-[#091a30] text-white font-bold uppercase tracking-wider" data-zh="<?php echo esc_attr($cat_zh); ?>" data-en="<?php echo esc_attr($cat_en); ?>"><?php echo esc_html($cat_zh); ?></span>
          <time class="font-mono text-slate-500"><?php echo esc_html(get_the_date('Y-m-d')); ?></time>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#091a30] leading-snug mb-6" data-zh="<?php echo esc_attr($title_zh); ?>" data-en="<?php echo esc_attr($title_en); ?>"><?php echo esc_html($title_zh); ?></h1>
        <?php if (has_post_thumbnail()) : ?>
          <div class="mb-8 border border-slate-200 overflow-hidden">
            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto object-cover')); ?>
          </div>
        <?php endif; ?>
        <div class="er-lang-zh prose max-w-none text-slate-700 leading-relaxed space-y-4">
          <?php the_content(); ?>
        </div>
        <div class="er-lang-en hidden prose max-w-none text-slate-700 leading-relaxed space-y-4">
          <?php echo $content_en ? wp_kses_post(wpautop($content_en)) : apply_filters('the_content', get_the_content()); ?>
        </div>
        <div class="mt-10 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
          <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="px-6 py-3 bg-[#005ea8] hover:bg-[#091a30] text-white text-xs font-semibold tracking-wider uppercase transition-colors" data-zh="立即洽詢此公告／課程 →" data-en="Inquire About This Course / Update →">
            立即洽詢此公告／課程 →
          </a>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="text-xs font-semibold text-slate-500 hover:text-[#091a30]" data-zh="返回官網首頁" data-en="Back to Home">返回官網首頁</a>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
