jQuery(function($) {

	// 表示されているサムネイルの並び順から、隠しinputの値を作り直す
	function refreshOrder() {
		const ids = [];
		$('#gallery-image-preview .gallery-image-item').each(function() {
			ids.push($(this).data('id').toString());
		});
		$('#gallery_image_ids').val(ids.join(','));
	}

	// ドラッグ&ドロップで並び替え可能にする
	$('#gallery-image-preview').sortable({
		items: '.gallery-image-item',
		cursor: 'move',
		update: function() {
			refreshOrder(); // 並び替えが終わったタイミングで再計算
		}
	});

	$('#gallery-select-images').on('click', function(e) {
		e.preventDefault();

		const frame = wp.media({
			title: '写真を選択（複数選択可）',
			button: { text: '選択した写真を使う' },
			multiple: true
		});

		frame.on('select', function() {
			const selection = frame.state().get('selection');
			const preview   = $('#gallery-image-preview');

			selection.each(function(attachment) {
				const id = attachment.id.toString();

				if ($('#gallery-image-preview .gallery-image-item[data-id="' + id + '"]').length) return;

				const thumbUrl = (attachment.attributes.sizes && attachment.attributes.sizes.thumbnail)
					? attachment.attributes.sizes.thumbnail.url
					: attachment.attributes.url;

				const item = $(
					'<div class="gallery-image-item" data-id="' + id + '" style="position:relative; cursor:move;">' +
						'<img src="' + thumbUrl + '" style="width:80px; height:80px; object-fit:cover; border-radius:4px;">' +
						'<button type="button" class="gallery-remove-image" style="position:absolute; top:-6px; right:-6px; background:#d63638; color:#fff; border:none; border-radius:50%; width:20px; height:20px; cursor:pointer;">×</button>' +
					'</div>'
				);

				preview.append(item);
			});

			refreshOrder();
		});

		frame.open();
	});

	$(document).on('click', '.gallery-remove-image', function() {
		$(this).closest('.gallery-image-item').remove();
		refreshOrder();
	});

});