<?php get_header(); ?>

<main class="achievement-archive" style="max-width: 1000px; margin: 0 auto; padding: 40px 20px;">

	<h1 style="text-align:center; margin-bottom: 40px;">コンクール・伴奏者実績</h1>

	<?php if (have_posts()) : ?>

		<div class="achievement-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap:16px;">

			<?php while (have_posts()) : the_post(); ?>
				<?php
				$year     = get_post_meta(get_the_ID(), '_achievement_year', true);
				$contest  = get_post_meta(get_the_ID(), '_achievement_contest', true);
				$category = get_post_meta(get_the_ID(), '_achievement_category', true);
				$result   = get_post_meta(get_the_ID(), '_achievement_result', true);
				?>

				<div class="achievement-card" style="border:1px solid #e0e0e0; border-radius:10px; padding:18px; background:#fff;">
					<p style="color:#999; font-size:0.85em; margin:0 0 6px;"><?php echo esc_html($year); ?></p>
					<h2 style="margin:0 0 8px; font-size:1.1em;"><?php the_title(); ?></h2>
					<p style="margin:4px 0;"><?php echo esc_html($contest); ?></p>
					<p style="margin:4px 0; color:#555;"><?php echo esc_html($category); ?></p>
					<p style="margin:8px 0 0; font-weight:bold; color:#b8860b;"><?php echo esc_html($result); ?></p>
				</div>

			<?php endwhile; ?>

		</div>

	<?php else : ?>
		<p>現在登録されている実績はありません。</p>
	<?php endif; ?>

</main>

<?php get_footer(); ?>