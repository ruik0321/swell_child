<?php get_header(); ?>

<main class="gallery-archive" style="max-width: 1100px; margin: 0 auto; padding: 40px 20px;">

	<h1 style="text-align:center; margin-bottom: 40px;">発表会・イベントの写真</h1>

	<?php if (have_posts()) : ?>

		<?php while (have_posts()) : the_post(); ?>

			<?php
			$date      = get_post_meta(get_the_ID(), '_gallery_date', true);
			$image_ids = get_post_meta(get_the_ID(), '_gallery_images', true);
			$ids       = $image_ids ? explode(',', $image_ids) : [];
			?>

			<section class="gallery-event" style="margin-bottom: 56px;">

				<h2 style="margin-bottom:4px;"><?php the_title(); ?></h2>

				<?php if ($date) : ?>
					<p style="color:#777; margin-bottom:16px;">
						<?php echo esc_html(date_i18n('Y年n月j日', strtotime($date))); ?>
					</p>
				<?php endif; ?>

				<?php if ($ids) : ?>
					<div class="gallery-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap:12px;">
						<?php foreach ($ids as $id) :
							$id = intval($id);
							if (!$id) continue;
							$full  = wp_get_attachment_image_src($id, 'large');
							$thumb = wp_get_attachment_image_src($id, 'medium');
							if (!$thumb) continue;
						?>
							<a href="<?php echo esc_url($full[0]); ?>" target="_blank" rel="noopener" style="display:block; overflow:hidden; border-radius:8px;">
								<img src="<?php echo esc_url($thumb[0]); ?>" alt="" style="width:100%; height:160px; object-fit:cover; display:block;">
							</a>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p>写真が登録されていません。</p>
				<?php endif; ?>

			</section>

		<?php endwhile; ?>

	<?php else : ?>
		<p>現在登録されているイベントはありません。</p>
	<?php endif; ?>

</main>

<?php get_footer(); ?>