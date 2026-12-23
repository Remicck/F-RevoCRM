/**
 * select2 3.x の呼び方を 4.0.x で動かすための移行用の橋渡し。
 * 呼び出し側を 4.x の書き方へ直し終えたら削除する（docs/select2-migration.md）。
 */
(function ($) {
	if (!$.fn.select2 || !$.fn.select2.amd) {
		return;
	}
	var v4 = $.fn.select2;
	var Utils = v4.amd.require('select2/utils');
	v4.defaults.set('theme', 'bootstrap');

	function toItem(value) {
		return (typeof value === 'object') ? value : {id: value, text: value};
	}

	// 3.x のテンプレートは HTML 文字列を返すため、要素にしてから渡す
	function toTemplate(format) {
		return function (data, container) {
			if (data.loading) {
				return data.text;
			}
			var result = format(data, $(container), undefined, Utils.escapeMarkup);
			return (typeof result === 'string') ? $('<span>').html(result) : result;
		};
	}

	function translateOptions($el, params) {
		var options = $.extend({}, params);
		var language = {};
		if (options.formatResult) {
			options.templateResult = toTemplate(options.formatResult);
		}
		if (options.formatSelection) {
			options.templateSelection = toTemplate(options.formatSelection);
		}
		if (options.maximumSelectionSize !== undefined) {
			options.maximumSelectionLength = options.maximumSelectionSize;
		}
		if (options.formatSelectionTooBig) {
			language.maximumSelected = function (args) {
				return options.formatSelectionTooBig(args.maximum);
			};
		}
		if (options.formatNoMatches) {
			language.noResults = options.formatNoMatches;
		}
		if (!$.isEmptyObject(language)) {
			// 指定していない文言は読み込んだ言語ファイルのものを使う
			options.language = [language, v4.defaults.defaults.language || 'en'];
		}

		if ($.isArray(options.tags)) {
			options.data = $.map(options.tags, toItem);
			options.tags = true;
			options.multiple = true;
		}
		if ('createSearchChoice' in options) {
			var create = options.createSearchChoice;
			options.createTag = function (query) {
				var term = $.trim(query.term);
				if (!create || term === '') {
					return null;
				}
				return create(term) || null;
			};
			if (create) {
				options.tags = true;
			}
		}
		if (options.data && options.data.results) {
			options.data = options.data.results;
		}
		if (options.ajax && options.ajax.results) {
			var ajax = $.extend({}, options.ajax);
			var data = ajax.data;
			var results = ajax.results;
			delete ajax.results;
			delete ajax.transport;
			ajax.data = data && function (query) {
				return data(query.term || '', query.page || 1);
			};
			ajax.processResults = function (response, query) {
				var converted = results(response, query.page || 1);
				return {results: converted.results, pagination: {more: !!converted.more}};
			};
			options.ajax = ajax;
		}

		// body 直下に出すと、モーダルのフォーカス制御で検索欄に入力できない
		// 非表示の状態で初期化すると幅が算出できないため、親の幅に合わせる
		if (!options.width && !$el[0].style.width && !$el[0].offsetWidth) {
			options.width = '100%';
		}
		var $modal = $el.closest('.modal');
		if ($modal.length && !options.dropdownParent) {
			options.dropdownParent = $modal;
		}
		return options;
	}

	function markSelection($container) {
		$container.find('.select2-selection--single').addClass('select2-choice');
		$container.find('.select2-selection--multiple .select2-selection__rendered').addClass('select2-choices');
		$container.find('.select2-selection__choice').addClass('select2-search-choice');
		$container.find('.select2-search__field').addClass('select2-input');
	}

	// 並べ替えた表示順を、送信される値の順番に反映する
	function applySortedOrder($el, instance) {
		var items = instance.$container.find('.select2-selection__choice').map(function () {
			return Utils.GetData(this, 'data');
		}).get();
		if ($el.is('select')) {
			$.each(items, function (i, item) {
				$el.append(item.element);
			});
		} else {
			setData($el, instance, items);
		}
		$el.trigger('change');
	}

	function forwardEvents($el, instance) {
		function forward(from, to, withData) {
			$el.on(from + '.v3bridge', function (e) {
				var event = $.Event(to);
				if (withData) {
					var data = e.params.args ? e.params.args.data : e.params.data;
					event.val = data.id;
					event.choice = event.object = data;
				}
				$el.trigger(event);
				if (event.isDefaultPrevented()) {
					e.preventDefault();
				}
			});
		}
		forward('select2:selecting', 'select2-selecting', true);
		forward('select2:unselect', 'select2-removed', true);
		forward('select2:opening', 'select2-opening', false);
		forward('select2:open', 'select2-open', false);
		forward('select2:close', 'select2-close', false);

		// 並べ替えできる複数選択は、3.x と同じく選んだ順に並べる
		$el.on('select2:select.v3bridge', function (e) {
			if ($el.is('select[multiple]') && instance.$container.find('.ui-sortable').length) {
				$el.append(e.params.data.element);
				$el.trigger('change');
			}
		});
		$el.on('change.v3bridge', function () {
			markSelection(instance.$container);
		});
		instance.$container.on('sortupdate', function () {
			applySortedOrder($el, instance);
		});
	}

	function init($el, params) {
		$el.off('.v3bridge');
		v4.call($el, translateOptions($el, params));
		var instance = $el.data('select2');
		if ($el.attr('id')) {
			instance.$container.attr('id', 's2id_' + $el.attr('id'));
		}
		instance.updateResults = $.noop;
		instance.$dropdown.find('.select2-dropdown').addClass('select2-drop');
		markSelection(instance.$container);
		forwardEvents($el, instance);
	}

	function isMultiple(instance) {
		return !!instance.options.get('multiple');
	}

	function getValue($el, instance) {
		var value = $el.val();
		if (!isMultiple(instance)) {
			return value;
		}
		if ($el.is('input')) {
			return value ? value.split(',') : [];
		}
		return value || [];
	}

	function setValue($el, value, triggerChange) {
		if ($el.is('input') && $.isArray(value)) {
			value = value.join(',');
		}
		$el.val(value);
		$el.trigger(triggerChange ? 'change' : 'change.select2');
		markSelection($el.data('select2').$container);
	}

	function setData($el, instance, data) {
		var items = data ? [].concat(data) : [];
		var ids = $.map(items, function (item) {
			item.id = String(item.id);
			return item.id;
		});
		if ($el.is('input')) {
			var adapter = instance.dataAdapter;
			var others = $.grep(adapter._currentData, function (item) {
				return $.inArray(String(item.id), ids) === -1;
			});
			adapter._currentData = items.concat(others);
		} else {
			$.each(items, function (i, item) {
				var exists = $el.find('option').filter(function () {
					return this.value === item.id;
				}).length;
				if (!exists) {
					$el.append(new Option(item.text, item.id));
				}
			});
		}
		setValue($el, isMultiple(instance) ? ids : (ids[0] || ''), false);
	}

	function call($el, method, args) {
		var instance = $el.data('select2');
		if (!instance) {
			return undefined;
		}
		switch (method) {
			case 'val':
				return args.length ? setValue($el, args[0], args[1]) : getValue($el, instance);
			case 'data':
				if (args.length) {
					return setData($el, instance, args[0]);
				}
				var data = instance.data();
				return isMultiple(instance) ? data : (data[0] || null);
			case 'container':
				return instance.$container;
			case 'dropdown':
				return instance.$dropdown;
			case 'enable':
				$el.prop('disabled', args[0] === false);
				return undefined;
			case 'disable':
				$el.prop('disabled', true);
				return undefined;
			case 'onSortStart':
			case 'onSortEnd':
				// 並び順は sortupdate で反映する
				return undefined;
			case 'destroy':
				$el.off('.v3bridge');
				v4.call($el, 'destroy');
				return undefined;
			default:
				v4.call($el, method);
				return undefined;
		}
	}

	var bridge = function (params) {
		if (typeof params === 'string') {
			var args = Array.prototype.slice.call(arguments, 1);
			var isGetter = (params === 'val' || params === 'data') && !args.length;
			if (isGetter || params === 'container' || params === 'dropdown') {
				var result = this.length ? call(this.first(), params, args) : undefined;
				// 3.x は対象が無くても jQuery オブジェクトを返すため、続けて呼び出せるようにする
				return (result === undefined && (params === 'container' || params === 'dropdown')) ? $() : result;
			}
			return this.each(function () {
				call($(this), params, args);
			});
		}
		return this.each(function () {
			init($(this), params);
		});
	};
	$.extend(bridge, v4);
	$.fn.select2 = bridge;
})(jQuery);
