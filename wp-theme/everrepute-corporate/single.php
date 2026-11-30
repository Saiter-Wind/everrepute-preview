<?php
/**
 * Single Post Template — 顯示客服人員在後台發佈的最新公告或開課詳細內容
 */
get_header();
?>
<main class="py-16 bg-slate-50 min-h-[60vh]">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <?php while (have_posts()) : the_post(); ?>
      <div class="mb-6">
        <a href="<?php echo esc_url(home_url('/#news')); ?>" class="text-xs font-bold uppercase tracking-wider text-[#005ea8] hover:text-[#091a30]">← 返回最新資訊與開課公告</a>
      </div>
      <article class="bg-white border border-slate-200 p-8 sm:p-12 shadow-sm">
        <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
          <?php
          $cats = get_the_category();
          if (!empty($cats)) :
          ?>
            <span class="px-2.5 py-1 bg-[#091a30] text-white font-bold uppercase tracking-wider"><?php echo esc_html($cats[0]->name); ?></span>
          <?php endif; ?>
          <time class="font-mono text-slate-500"><?php echo esc_html(get_the_date('Y-m-d')); ?></time>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#091a30] leading-snug mb-6"><?php the_title(); ?></h1>
        <?php if (has_post_thumbnail()) : ?>
          <div class="mb-8 border border-slate-200 overflow-hidden">
            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto object-cover')); ?>
          </div>
        <?php endif; ?>
        <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4">
          <?php the_content(); ?>
        </div>
        <div class="mt-10 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
          <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="px-6 py-3 bg-[#005ea8] hover:bg-[#091a30] text-white text-xs font-semibold tracking-wider uppercase transition-colors">
            立即洽詢此公告／課程 →
          </a>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="text-xs font-semibold text-slate-500 hover:text-[#091a30]">返回官網首頁</a>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
