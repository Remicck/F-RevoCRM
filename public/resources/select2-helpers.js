/**
 * select2（4.x）まわりの共通処理。
 * input の置き換え、並べ替え、値の設定のように、呼び出し側に書くと繰り返しになるものをまとめる。
 */
(function ($) {
	// Bootstrap 3 のモーダルは外側の要素へのフォーカスを戻すため、body に出る検索欄に入力できなくなる
	if ($.fn.modal && $.fn.modal.Constructor) {
		$.fn.modal.Constructor.prototype.enforceFocus = function () {
			var modal = this;
			$(document).off('focusin.bs.modal').on('focusin.bs.modal', function (e) {
				if (modal.$element[0] !== e.target && !modal.$element.has(e.target).length
						&& !$(e.target).closest('.select2-container').length) {
					modal.$element.trigger('focus');
				}
			});
		};
	}

	// 4.x は元の要素の class と style を表示用の枠に引き継がない。
	// col-sm-6 や inputElement などの指定が効くように、3.x と同じく引き継ぐ
	var Core = $.fn.select2.amd.require('select2/core');
	var placeContainer = Core.prototype._placeContainer;
	Core.prototype._placeContainer = function ($container) {
		var classes = $.grep((this.$element.attr('class') || '').split(/\s+/), function (name) {
			return name && name.indexOf('select2-') !== 0;
		});
		$container.addClass(classes.join(' '));
		if (this.$element.attr('style')) {
			$container.attr('style', this.$element.attr('style'));
		}
		placeContainer.apply(this, arguments);
	};

	// 4.x は一覧を開いたまま新しい値を足すと検索欄の文字が残り、次に打った文字がつながる。3.x と同じく空にする。
	// 候補を絞り込んで選んだときは、3.x と同じく検索語を残す
	$(document).on('select2:select', 'select[multiple]', function (e) {
		var instance = $(this).data('select2');
		var $search = instance && instance.selection.$search;
		if (!$search || $.trim($search.val()) !== String(e.params.data.text)) {
			return;
		}
		// Enter キーの処理が終わってから空にする。直後の input は検索されないので印を戻す
		setTimeout(function () {
			instance.selection._keyUpPrevented = false;
			$search.val('').trigger('input');
		}, 0);
	});

	// input に対して作った select を返す。select はそのまま返す
	function selectOf($element) {
		return $element.data('vtSelect') || $element;
	}

	function instanceOf($element) {
		return selectOf($element).data('select2');
	}

	function container($element) {
		var instance = instanceOf($element);
		return instance ? instance.$container : $();
	}

	function findOption($select, value) {
		return $select.find('option').filter(function () {
			return this.value === String(value);
		});
	}

	function toItem(item) {
		return typeof item === 'object' ? item : {id: item, text: item};
	}

	// 選択中の値をカンマ区切りで input に書き戻す
	function writeBack($input) {
		var value = $input.data('vtSelect').val();
		$input.val($.isArray(value) ? value.join(',') : (value || ''));
	}

	/**
	 * 指定した項目を、指定した順で選択状態にする。change は発生しない。
	 * 項目は {id, text, ...} か、値の文字列。text 以外の属性も data() で取り出せる。
	 */
	function setSelected($element, items) {
		var $select = selectOf($element);
		var instance = $select.data('select2');
		if (!instance) {
			return;
		}
		var values = $.map(items ? [].concat(items) : [], function (item) {
			item = $.extend({}, toItem(item));
			// select2 の data() が返す内部用の属性は引き継がない
			delete item.element;
			delete item.selected;
			delete item.disabled;
			var id = String(item.id);
			findOption($select, id).remove();
			$select.append(instance.dataAdapter.option($.extend({}, item, {id: id})));
			return id;
		});
		$select.val($select.prop('multiple') ? values : (values[0] || '')).trigger('change.select2');
		if ($select !== $element) {
			writeBack($element);
		}
	}

	/**
	 * input を値の入れ物として残し、画面の部品を select にする。
	 * サーバーへ送る値の形（カンマ区切りの文字列）は変わらない。
	 */
	function makeInputSelect($input, options) {
		if ($input.data('vtSelect')) {
			$input.data('vtSelect').off().select2('destroy').remove();
			$input.off('.vtSelect').removeData('vtSelect');
		}
		var multiple = options.multiple !== false;
		var $select = $('<select class="vt-input-select"></select>')
				.prop('multiple', multiple)
				.prop('disabled', $input.prop('disabled'));
		if (!multiple) {
			$select.append(new Option('', ''));
		}
		var items = $.map([].concat(options.data || []), toItem);
		var current = $input.val() ? ($.map(multiple ? String($input.val()).split(',') : [$input.val()], toItem)) : [];
		$.each(current, function (i, item) {
			if (!$.grep(items, function (known) { return String(known.id) === String(item.id); }).length) {
				items.push(item);
			}
		});
		var settings = $.extend({}, options, {multiple: multiple});
		delete settings.data;
		if (!settings.width) {
			settings.width = $input[0].style.width || ($input[0].offsetWidth ? $input[0].offsetWidth + 'px' : '100%');
		}

		$input.after($select);
		// 入力チェックの対象に残すため、hide() ではなく画面外に置く
		$input.addClass('select2-hidden-accessible');
		$input.data('vtSelect', $select);
		$select.select2(settings);
		var instance = $select.data('select2');
		$.each(items, function (i, item) {
			$select.append(instance.dataAdapter.option($.extend({}, item, {id: String(item.id)})));
		});
		$select.val($.map(current, function (item) { return item.id; })).trigger('change.select2');
		if ($input.attr('id')) {
			instance.$container.attr('data-for', $input.attr('id'));
		}

		$select.on('change', function (e) {
			e.stopPropagation();
			writeBack($input);
			$input.trigger('change', ['vtSelect']);
		});
		$input.on('change.vtSelect', function (e, source) {
			if (source !== 'vtSelect') {
				var values = $input.val() ? String($input.val()).split(',') : [];
				$.each(values, function (i, value) {
					if (!findOption($select, value).length) {
						$select.append(new Option(value, value));
					}
				});
				$select.val(multiple ? values : (values[0] || '')).trigger('change.select2');
			}
		});
		return $select;
	}

	/**
	 * 複数選択の項目をドラッグで並べ替えられるようにする。
	 * 並び順は option の順番に反映するので、$select.val() が画面の順で返る。
	 */
	function sortable($select, options) {
		if (!$select.data('vtSortable')) {
			$select.data('vtSortable', true);
			// 後から選んだ項目は末尾に置く
			$select.on('select2:select', function (e) {
				$select.append(e.params.data.element);
				$select.trigger('change');
			});
		}
		var Utils = $.fn.select2.amd.require('select2/utils');
		var $list = container($select).find('.select2-selection__rendered');
		$list.sortable($.extend({
			items: '> .select2-selection__choice',
			// 一覧の ul はレイアウト上の箱を持たないので、外側の要素を移動範囲にする
			containment: $list.parent()
		}, options, {
			update: function (event, ui) {
				$list.children('.select2-selection__choice').each(function () {
					var data = Utils.GetData(this, 'data');
					if (data && data.element) {
						$select.append(data.element);
					}
				});
				$select.trigger('change');
				if (options && options.update) {
					options.update.call(this, event, ui);
				}
			}
		}));
	}

	// 値の順に option を並べ替えて、表示にも反映する
	function order($select, values) {
		for (var i = values.length - 1; i >= 0; i--) {
			$select.prepend(findOption($select, values[i]));
		}
		$select.trigger('change');
	}

	window.vtSelect2 = {
		makeInputSelect: makeInputSelect,
		setSelected: setSelected,
		container: container,
		sortable: sortable,
		order: order
	};
}(jQuery));
