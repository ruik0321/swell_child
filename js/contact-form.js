document.addEventListener('DOMContentLoaded', function () {

	const form        = document.getElementById('contact-form');
	const inputStep    = document.getElementById('contact-input-step');
	const confirmStep  = document.getElementById('contact-confirm-step');
	const toConfirmBtn = document.getElementById('to-confirm-btn');
	const backBtn      = document.getElementById('back-to-input-btn');

	toConfirmBtn.addEventListener('click', function () {

		// ブラウザ標準の必須チェック・形式チェックを実行（未入力ならここで止まる）
		if (!form.reportValidity()) {
			return;
		}

		document.getElementById('confirm-name').textContent    = form.contact_name.value;
		document.getElementById('confirm-email').textContent   = form.contact_email.value;
		document.getElementById('confirm-message').textContent = form.contact_message.value;

		inputStep.style.display   = 'none';
		confirmStep.style.display = 'block';
		window.scrollTo(0, 0);
	});

	backBtn.addEventListener('click', function () {
		confirmStep.style.display = 'none';
		inputStep.style.display   = 'block';
	});

});