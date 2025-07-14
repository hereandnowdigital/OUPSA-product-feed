jQuery(document).ready(function ($) {
	const $categoryInput = $('#oxford-product-categories');
	const $categoryList = $('#selected-category-list');
	const $hiddenField = $('#oxford-selected-categories');

	// Autocomplete functionality for WooCommerce categories
	$categoryInput.autocomplete({
		source: function (request, response) {
			$.ajax({
				url: ajaxurl,
				method: 'POST',
				data: {
					action: 'fetch_wc_categories',
					term: request.term,
				},
				success: function (data) {
					response(data);
				},
			});
		},
		select: function (event, ui) {
			const categoryId = ui.item.id;
			const categoryName = ui.item.label;

			// Check if category is already in the list
			if ($categoryList.find(`li[data-id="${categoryId}"]`).length === 0) {
				const listItem = `
                    <li data-id="${categoryId}">
                        ${categoryName} <button type="button" class="remove-category button-link">(delete)</button>
                    </li>`;
				$categoryList.append(listItem);

				// Update hidden field
				updateHiddenField();
			}

			$categoryInput.val('');
			return false;
		},
	});

	// Remove category from the list
	$categoryList.on('click', '.remove-category', function () {
		$(this).closest('li').remove();
		updateHiddenField();
	});

	// Update the hidden field with selected categories
	function updateHiddenField() {
		const categories = {};
		$categoryList.find('li').each(function () {
			const id = $(this).data('id');
			const name = $(this).text().replace('(delete)', '').trim();
			categories[id] = name;
		});
		$hiddenField.val(JSON.stringify(categories));
	}
});

