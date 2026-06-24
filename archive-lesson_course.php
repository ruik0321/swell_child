<?php get_header(); ?>

<main class="lesson-course-archive" style="max-width: 900px; margin: 0 auto; padding: 40px 20px;">

	<h1 style="text-align:center; margin-bottom: 40px;">レッスンの料金・コース案内</h1>

	<?php if (have_posts()) : ?>

		<div class="lesson-course-list">
			<?php while (have_posts()) : the_post(); ?>

				<?php
				$target   = get_post_meta(get_the_ID(), '_lc_target', true);
				$duration = get_post_meta(get_the_ID(), '_lc_duration', true);
				$price    = get_post_meta(get_the_ID(), '_lc_price', true);
				?>

				<div class="lesson-course-row" style="display:flex; gap:20px; padding:24px 0; border-bottom:1px solid #e0e0e0; align-items:flex-start;">

					<?php if (has_post_thumbnail()) : ?>
						<div style="flex-shrink:0; width:120px;">
							<?php the_post_thumbnail('thumbnail', ['style' => 'width:100%; border-radius:8px;']); ?>
						</div>
					<?php endif; ?>

					<div style="flex-grow:1;">
						<h2 style="margin:0 0 8px; font-size:1.2em;"><?php the_title(); ?></h2>

						<?php if ($target) : ?>
							<p style="margin:4px 0;"><strong>対象：</strong><?php echo esc_html($target); ?></p>
						<?php endif; ?>

						<?php if ($duration) : ?>
							<p style="margin:4px 0;"><strong>レッスン時間：</strong><?php echo esc_html($duration); ?></p>
						<?php endif; ?>

						<?php if ($price) : ?>
							<p style="margin:4px 0;"><strong>料金：</strong><br><?php echo nl2br(esc_html($price)); ?></p>
						<?php endif; ?>
					</div>

				</div>

			<?php endwhile; ?>
		</div>

	<?php else : ?>
		<p>現在登録されているコースはありません。</p>
	<?php endif; ?>

</main>

<?php get_footer(); ?>