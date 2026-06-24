<?php

/* ====================================================
   子テーマの基本設定
==================================================== */

add_action('wp_enqueue_scripts', function () {
	$timestamp = date('Ymdgis', filemtime(get_stylesheet_directory() . '/style.css'));
	wp_enqueue_style('child_style', get_stylesheet_directory_uri() . '/style.css', [], $timestamp);
}, 11);


/* ====================================================
   レッスンコース機能
==================================================== */

// 投稿タイプの登録
add_action('init', function () {
	register_post_type('lesson_course', [
		'labels' => [
			'name'          => 'レッスンコース',
			'singular_name' => 'レッスンコース',
			'add_new_item'  => '新規コースを追加',
			'edit_item'     => 'コースを編集',
		],
		'public'        => true,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_position' => 5,
		'menu_icon'     => 'dashicons-clipboard',
		'supports'      => ['title', 'thumbnail'],
		'has_archive'   => true,
		'rewrite'       => ['slug' => 'lesson'],
		'show_in_rest'  => true,
	]);
});

// メタボックスの登録
add_action('add_meta_boxes', function () {
	add_meta_box('lc_details', 'コース詳細情報', 'lc_render_meta_box', 'lesson_course', 'normal', 'high');
});

// メタボックスの中身
function lc_render_meta_box($post) {
	wp_nonce_field('lc_save_meta', 'lc_meta_nonce');

	$target   = get_post_meta($post->ID, '_lc_target', true);
	$duration = get_post_meta($post->ID, '_lc_duration', true);
	$price    = get_post_meta($post->ID, '_lc_price', true);
	?>
	<p>
		<label><strong>対象</strong>（例：子供、中学・高校・大人）</label><br>
		<input type="text" name="lc_target" value="<?php echo esc_attr($target); ?>" style="width:100%;">
	</p>
	<p>
		<label><strong>レッスン時間</strong>（例：25分／40分／55分）</label><br>
		<input type="text" name="lc_duration" value="<?php echo esc_attr($duration); ?>" style="width:100%;">
	</p>
	<p>
		<label><strong>料金</strong>（例：月3回 ￥7,700）</label><br>
		<textarea name="lc_price" style="width:100%; height:80px;"><?php echo esc_textarea($price); ?></textarea>
	</p>
	<?php
}

// 保存処理
add_action('save_post', function ($post_id) {
	if (!isset($_POST['lc_meta_nonce']) || !wp_verify_nonce($_POST['lc_meta_nonce'], 'lc_save_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (isset($_POST['lc_target'])) {
		update_post_meta($post_id, '_lc_target', sanitize_text_field($_POST['lc_target']));
	}
	if (isset($_POST['lc_duration'])) {
		update_post_meta($post_id, '_lc_duration', sanitize_text_field($_POST['lc_duration']));
	}
	if (isset($_POST['lc_price'])) {
		update_post_meta($post_id, '_lc_price', sanitize_textarea_field($_POST['lc_price']));
	}
});


/* ====================================================
   イベント・ギャラリー機能
==================================================== */

// 投稿タイプの登録
add_action('init', function () {
	register_post_type('gallery_post', [
		'labels' => [
			'name'          => 'イベント・ギャラリー',
			'singular_name' => 'イベント',
			'add_new_item'  => '新規イベントを追加',
			'edit_item'     => 'イベントを編集',
		],
		'public'        => true,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_position' => 6,
		'menu_icon'     => 'dashicons-format-gallery',
		'supports'      => ['title'],
		'has_archive'   => true,
		'rewrite'       => ['slug' => 'gallery'],
		'show_in_rest'  => true,
	]);
});

// メタボックスの登録
add_action('add_meta_boxes', function () {
	add_meta_box('gallery_details', 'イベント情報・写真', 'gallery_render_meta_box', 'gallery_post', 'normal', 'high');
});

// メタボックスの中身
function gallery_render_meta_box($post) {
	wp_nonce_field('gallery_save_meta', 'gallery_meta_nonce');

	$date      = get_post_meta($post->ID, '_gallery_date', true);
	$image_ids = get_post_meta($post->ID, '_gallery_images', true);
	?>
	<p>
		<label><strong>イベント日付</strong></label><br>
		<input type="date" name="gallery_date" value="<?php echo esc_attr($date); ?>">
	</p>

	<p><strong>写真</strong></p>

	<div id="gallery-image-preview" style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
		<?php
		if ($image_ids) {
			foreach (explode(',', $image_ids) as $id) {
				$id = intval($id);
				if (!$id) continue;
				$thumb = wp_get_attachment_image_src($id, 'thumbnail');
				if ($thumb) {
					echo '<div class="gallery-image-item" data-id="' . esc_attr($id) . '" style="position:relative;">';
					echo '<img src="' . esc_url($thumb[0]) . '" style="width:80px; height:80px; object-fit:cover; border-radius:4px;">';
					echo '<button type="button" class="gallery-remove-image" style="position:absolute; top:-6px; right:-6px; background:#d63638; color:#fff; border:none; border-radius:50%; width:20px; height:20px; cursor:pointer;">×</button>';
					echo '</div>';
				}
			}
		}
		?>
	</div>

	<input type="hidden" id="gallery_image_ids" name="gallery_image_ids" value="<?php echo esc_attr($image_ids); ?>">
	<button type="button" class="button" id="gallery-select-images">写真を選択</button>
	<?php
}

// メディアライブラリ用JSの読み込み（ギャラリー編集画面のみ）
add_action('admin_enqueue_scripts', function ($hook) {
	global $post;

	if (($hook === 'post.php' || $hook === 'post-new.php') && isset($post) && $post->post_type === 'gallery_post') {
		wp_enqueue_media();
		wp_enqueue_script(
			'gallery-meta-js',
			get_stylesheet_directory_uri() . '/js/gallery-meta.js',
			['jquery', 'jquery-ui-sortable'], // 並び替え用ライブラリを追加済み
			null,
			true
		);
	}
});

// 保存処理
add_action('save_post', function ($post_id) {
	if (!isset($_POST['gallery_meta_nonce']) || !wp_verify_nonce($_POST['gallery_meta_nonce'], 'gallery_save_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (isset($_POST['gallery_date'])) {
		update_post_meta($post_id, '_gallery_date', sanitize_text_field($_POST['gallery_date']));
	}

	if (isset($_POST['gallery_image_ids'])) {
		$ids = array_filter(array_map('intval', explode(',', $_POST['gallery_image_ids'])));
		update_post_meta($post_id, '_gallery_images', implode(',', $ids));
	}
});

// 一覧の並び順を「開催日」基準にする
add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	if ($query->is_post_type_archive('gallery_post')) {
		$query->set('meta_key', '_gallery_date');
		$query->set('orderby', 'meta_value');
		$query->set('order', 'DESC');
	}
});


/* ====================================================
   お問い合わせフォーム機能
==================================================== */

// --- 保存用の投稿タイプ（管理画面専用、フロントには出さない） ---
add_action('init', function () {
	register_post_type('contact_entry', [
		'labels' => [
			'name'          => 'お問い合わせ一覧',
			'singular_name' => 'お問い合わせ',
		],
		'public'        => false,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_position' => 7,
		'menu_icon'     => 'dashicons-email-alt',
		'supports'      => ['title'],
		'capabilities'  => [
			'create_posts' => 'do_not_allow',
		],
		'map_meta_cap'  => true,
	]);
});

// 一覧画面に「メールアドレス」列を追加
add_filter('manage_contact_entry_posts_columns', function ($columns) {
	$columns['contact_email'] = 'メールアドレス';
	return $columns;
});

add_action('manage_contact_entry_posts_custom_column', function ($column, $post_id) {
	if ($column === 'contact_email') {
		echo esc_html(get_post_meta($post_id, '_contact_email', true));
	}
}, 10, 2);

// 詳細表示用メタボックス（閲覧専用）
add_action('add_meta_boxes', function () {
	add_meta_box('contact_entry_details', 'お問い合わせ詳細', 'contact_entry_render_meta_box', 'contact_entry', 'normal', 'high');
});

function contact_entry_render_meta_box($post) {
	$email   = get_post_meta($post->ID, '_contact_email', true);
	$message = get_post_meta($post->ID, '_contact_message', true);
	?>
	<p><strong>メールアドレス：</strong> <?php echo esc_html($email); ?></p>
	<p><strong>お問い合わせ内容：</strong></p>
	<p style="white-space:pre-wrap; background:#f7f7f7; padding:12px; border-radius:6px;">
		<?php echo esc_html($message); ?>
	</p>
	<?php
}

// --- フォーム送信処理 ---
function yn_handle_contact_submit() {

	if (!isset($_POST['yn_contact_nonce']) || !wp_verify_nonce($_POST['yn_contact_nonce'], 'yn_contact_submit')) {
		wp_die('不正なリクエストです。');
	}

	// ① ハニーポット
	if (!empty($_POST['website'])) {
		yn_contact_redirect('success');
	}

	// ② 入力時間チェック
	$form_time = isset($_POST['form_time']) ? intval($_POST['form_time']) : 0;
	if (time() - $form_time < 4) {
		yn_contact_redirect('error');
	}

	// ③ 簡易クイズの答え合わせ
	$answer = isset($_POST['captcha_answer']) ? intval($_POST['captcha_answer']) : null;
	$hash   = isset($_POST['captcha_hash']) ? $_POST['captcha_hash'] : '';
	if (!$answer || !hash_equals((string) $hash, hash_hmac('sha256', (string) $answer, wp_salt()))) {
		yn_contact_redirect('error');
	}

	// サニタイズ
	$name    = sanitize_text_field($_POST['contact_name'] ?? '');
	$email   = sanitize_email($_POST['contact_email'] ?? '');
	$message = sanitize_textarea_field($_POST['contact_message'] ?? '');

	// 必須チェック
	if (!$name || !is_email($email) || !$message) {
		yn_contact_redirect('error');
	}

	// DB保存
	wp_insert_post([
		'post_type'   => 'contact_entry',
		'post_title'  => $name . '様 - ' . date('Y-m-d H:i'),
		'post_status' => 'publish',
		'meta_input'  => [
			'_contact_email'   => $email,
			'_contact_message' => $message,
		],
	]);

	// メール送信
	$to      = get_option('admin_email');
	$subject = '【お問い合わせ】早瀬音楽教室サイトより';
	$body    = "お名前：{$name}\nメールアドレス：{$email}\n\nお問い合わせ内容：\n{$message}";
	$headers = ['Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>"];

}

/* ====================================================
   コンクール・実績機能
==================================================== */

// 投稿タイプの登録（タイトル＝生徒名（ダミー）として使う）
add_action('init', function () {
	register_post_type('achievement', [
		'labels' => [
			'name'          => 'コンクール実績',
			'singular_name' => '実績',
			'add_new_item'  => '新規実績を追加',
			'edit_item'     => '実績を編集',
		],
		'public'        => true,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_position' => 8,
		'menu_icon'     => 'dashicons-awards',
		'supports'      => ['title'], // タイトル＝生徒名（ダミー）として使う
		'has_archive'   => true,
		'rewrite'       => ['slug' => 'achievements'],
		'show_in_rest'  => true,
	]);
});

// メタボックスの登録
add_action('add_meta_boxes', function () {
	add_meta_box('achievement_details', '実績詳細', 'achievement_render_meta_box', 'achievement', 'normal', 'high');
});

// メタボックスの中身
function achievement_render_meta_box($post) {
	wp_nonce_field('achievement_save_meta', 'achievement_meta_nonce');

	$year     = get_post_meta($post->ID, '_achievement_year', true);
	$contest  = get_post_meta($post->ID, '_achievement_contest', true);
	$category = get_post_meta($post->ID, '_achievement_category', true);
	$result   = get_post_meta($post->ID, '_achievement_result', true);
	?>
	<p>
		<label><strong>年度</strong>（例：2025年度）</label><br>
		<input type="text" name="achievement_year" value="<?php echo esc_attr($year); ?>" style="width:100%;">
	</p>
	<p>
		<label><strong>コンクール名</strong></label><br>
		<input type="text" name="achievement_contest" value="<?php echo esc_attr($contest); ?>" style="width:100%;">
	</p>
	<p>
		<label><strong>部門</strong>（例：小学生低学年部門）</label><br>
		<input type="text" name="achievement_category" value="<?php echo esc_attr($category); ?>" style="width:100%;">
	</p>
	<p>
		<label><strong>結果</strong>（例：金賞）</label><br>
		<input type="text" name="achievement_result" value="<?php echo esc_attr($result); ?>" style="width:100%;">
	</p>
	<p style="color:#777;">※タイトル欄には生徒名（ダミー名）を入力してください</p>
	<?php
}

// 保存処理
add_action('save_post', function ($post_id) {
	if (!isset($_POST['achievement_meta_nonce']) || !wp_verify_nonce($_POST['achievement_meta_nonce'], 'achievement_save_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (isset($_POST['achievement_year'])) {
		update_post_meta($post_id, '_achievement_year', sanitize_text_field($_POST['achievement_year']));
	}
	if (isset($_POST['achievement_contest'])) {
		update_post_meta($post_id, '_achievement_contest', sanitize_text_field($_POST['achievement_contest']));
	}
	if (isset($_POST['achievement_category'])) {
		update_post_meta($post_id, '_achievement_category', sanitize_text_field($_POST['achievement_category']));
	}
	if (isset($_POST['achievement_result'])) {
		update_post_meta($post_id, '_achievement_result', sanitize_text_field($_POST['achievement_result']));
	}
});

// 一覧の並び順を「年度」の新しい順にする
add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	if ($query->is_post_type_archive('achievement')) {
		$query->set('meta_key', '_achievement_year');
		$query->set('orderby', 'meta_value');
		$query->set('order', 'DESC');
	}
});


/* ====================================================
   フッターメニュー機能
==================================================== */

add_action('after_setup_theme', function () {
	register_nav_menus([
		'footer_nav' => 'フッターメニュー',
	]);
});

add_filter('widget_custom_html_content', 'do_shortcode');

add_shortcode('yn_footer_nav', function () {
	return wp_nav_menu([
		'theme_location' => 'footer_nav',
		'container'      => false,
		'menu_class'     => 'yn-footer__nav-list',
		'fallback_cb'    => false,
		'echo'           => false,
	]);
});

add_filter('nav_menu_css_class', function ($classes, $item, $args) {

	if ($args->theme_location === 'footer_nav') {
		$classes[] = 'hover-lift';
		$classes[] = 'dot-item';
	}

	return $classes;

}, 10, 3);
