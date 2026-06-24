<?php
get_header();

$num1 = wp_rand(1, 9);
$num2 = wp_rand(1, 9);
$captcha_hash = hash_hmac('sha256', (string)($num1 + $num2), wp_salt());
?>

<main class="contact-page" style="max-width: 700px; margin: 0 auto; padding: 40px 20px;">

	<h1 style="margin-bottom: 24px;">お問い合わせ</h1>

	<?php if (isset($_GET['contact']) && $_GET['contact'] === 'success') : ?>
		<p style="background:#e7f6e7; color:#2d6a2d; padding:16px; border-radius:8px;">
			お問い合わせを送信しました。ありがとうございます。
		</p>
	<?php elseif (isset($_GET['contact']) && $_GET['contact'] === 'error') : ?>
		<p style="background:#fde8e8; color:#a32a2a; padding:16px; border-radius:8px;">
			送信に失敗しました。入力内容をご確認のうえ、もう一度お試しください。
		</p>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="contact-form">

		<?php wp_nonce_field('yn_contact_submit', 'yn_contact_nonce'); ?>
		<input type="hidden" name="action" value="yn_contact_submit">
		<input type="hidden" name="form_time" value="<?php echo time(); ?>">
		<input type="hidden" name="captcha_hash" value="<?php echo esc_attr($captcha_hash); ?>">

		<div style="position:absolute; left:-9999px;" aria-hidden="true">
			<label>ウェブサイト（このフィールドは入力しないでください）</label>
			<input type="text" name="website" tabindex="-1" autocomplete="off">
		</div>

		<!-- ▼ 入力ステップ -->
		<div id="contact-input-step">

			<p>
				<label><strong>お名前</strong><span style="color:#c00;">※必須</span></label><br>
				<input type="text" name="contact_name" required style="width:100%; padding:8px;">
			</p>

			<p>
				<label><strong>メールアドレス</strong><span style="color:#c00;">※必須</span></label><br>
				<input type="email" name="contact_email" required style="width:100%; padding:8px;">
			</p>

			<p>
				<label><strong>お問い合わせ内容</strong><span style="color:#c00;">※必須</span></label><br>
				<textarea name="contact_message" required style="width:100%; height:150px; padding:8px;"></textarea>
			</p>

			<p>
				<label><strong>確認のため計算してください：</strong> <?php echo esc_html($num1); ?> ＋ <?php echo esc_html($num2); ?> = ？ <span style="color:#c00;">※必須</span></label><br>
				<input type="number" name="captcha_answer" required style="width:100px; padding:8px;">
			</p>

			<p>
				<button type="button" id="to-confirm-btn" class="button" style="padding:10px 24px;">確認画面へ</button>
			</p>

		</div>

		<!-- ▼ 確認ステップ（最初は非表示） -->
		<div id="contact-confirm-step" style="display:none;">

			<p>以下の内容で送信します。よろしいですか？</p>

			<p><strong>お名前：</strong><br><span id="confirm-name"></span></p>
			<p><strong>メールアドレス：</strong><br><span id="confirm-email"></span></p>
			<p><strong>お問い合わせ内容：</strong><br><span id="confirm-message" style="white-space:pre-wrap;"></span></p>

			<p>
				<button type="button" id="back-to-input-btn" class="button">修正する</button>
				<button type="submit" class="button" style="padding:10px 24px;">送信する</button>
			</p>

		</div>

	</form>

</main>

<?php get_footer(); ?>v