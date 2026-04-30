(function ($) {
	var rowCount = $('.ch-sponsor-row').length;

	function reindexRows() {
		$('#ch-sponsor-rows .ch-sponsor-row').each(function (i) {
			$(this).find('[name]').each(function () {
				$(this).attr('name', $(this).attr('name').replace(/\[\d+\]/, '[' + i + ']'));
			});
		});
	}

	function buildRowHtml(idx) {
		return '<div class="ch-sponsor-row" style="display:flex;gap:16px;align-items:flex-start;margin-bottom:12px;padding:16px;background:#f9f9f9;border:1px solid #ddd;border-radius:4px;">' +
			'<div class="ch-sponsor-handle" style="flex-shrink:0;display:flex;align-items:center;align-self:center;cursor:grab;color:#bbb;font-size:22px;line-height:1;user-select:none;" title="Drag to reorder">&#8942;</div>' +
			'<div class="ch-sponsor-thumb" style="flex-shrink:0;width:130px;height:60px;background:#1a1a1a;display:flex;align-items:center;justify-content:center;border-radius:4px;overflow:hidden;">' +
			'<img class="ch-sponsor-preview" src="" style="max-width:100%;max-height:100%;object-fit:contain;display:none;"></div>' +
			'<div style="display:flex;flex-direction:column;gap:8px;">' +
			'<input type="hidden" class="ch-sponsor-logo-id"  name="ch_sponsor[' + idx + '][logo_id]"  value="">' +
			'<input type="hidden" class="ch-sponsor-logo-url" name="ch_sponsor[' + idx + '][logo_url]" value="">' +
			'<button type="button" class="button ch-sponsor-upload-btn">Choose Logo</button>' +
			'<input type="url"  name="ch_sponsor[' + idx + '][link_url]" value="" placeholder="Sponsor website URL (optional)" style="width:300px;">' +
			'<input type="text" name="ch_sponsor[' + idx + '][name]"     value="" placeholder="Sponsor name (used as alt text)" style="width:300px;">' +
			'</div>' +
			'<button type="button" class="button ch-sponsor-remove-btn" style="margin-left:auto;color:#b00;">&#10005; Remove</button>' +
			'</div>';
	}

	function bindRow($row) {
		$row.find('.ch-sponsor-upload-btn').on('click', function () {
			var $wrap = $(this).closest('.ch-sponsor-row');
			var frame = wp.media({
				title:    'Choose Sponsor Logo',
				button:   { text: 'Use Logo' },
				multiple: false
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				$wrap.find('.ch-sponsor-logo-id').val(att.id);
				$wrap.find('.ch-sponsor-logo-url').val(att.url);
				$wrap.find('.ch-sponsor-preview').attr('src', att.url).show();
			});
			frame.open();
		});

		$row.find('.ch-sponsor-remove-btn').on('click', function () {
			$(this).closest('.ch-sponsor-row').remove();
			reindexRows();
		});
	}

	$('.ch-sponsor-row').each(function () { bindRow($(this)); });

	$('#ch-sponsor-rows').sortable({
		handle: '.ch-sponsor-handle',
		axis: 'y',
		placeholder: 'ch-sponsor-placeholder',
		stop: function () { reindexRows(); }
	});

	$('#ch-add-sponsor').on('click', function () {
		var $row = $(buildRowHtml(rowCount++));
		$('#ch-sponsor-rows').append($row);
		bindRow($row);
		reindexRows();
	});
})(jQuery);
