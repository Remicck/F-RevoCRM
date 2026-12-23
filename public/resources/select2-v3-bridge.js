/**
 * select2 3.x の呼び方を 4.x で動かすための移行用の橋渡し。
 * 4.x は input に対応しないため、input には裏で select を作り値を書き戻す。
 * 呼び出し側を 4.x の書き方へ直し終えたら削除する（docs/select2-migration.md）。
 */
(function ($) {
	if (!$.fn.select2 || !$.fn.select2.amd) {
		return;
	}
	var v4 = $.fn.select2;
	var Utils = v4.amd.require('select2/utils');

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
	function applySortedOrder($target, instance) {
		var Utils = v4.amd.require('select2/utils');
		instance.$container.find('.select2-selection__choice').each(function () {
			var data = Utils.GetData(this, 'data');
			if (data && data.element) {
				$target.append(data.element);
			}
		});
		$target.trigger('change');
	}

	// $target は select2 を適用した select、$el は呼び出し元（input の場合は別の要素）
	function forwardEvents($el, $target, instance) {
		function forward(from, to) {
			$target.on(from + '.v3bridge', function (e) {
				var data = e.params && (e.params.args ? e.params.args.data : e.params.data);
				var event = $.Event(to, {params: e.params});
				if (data) {
					event.val = data.id;
					event.choice = event.object = data;
				}
				$el.trigger(event);
				if (event.isDefaultPrevented()) {
					e.preventDefault();
				}
			});
		}
		forward('select2:selecting', 'select2-selecting');
		forward('select2:unselect', 'select2-removed');
		forward('select2:opening', 'select2-opening');
		forward('select2:open', 'select2-open');
		forward('select2:close', 'select2-close');
		if ($el[0] !== $target[0]) {
			forward('select2:select', 'select2:select');
			forward('select2:unselect', 'select2:unselect');
		}

		// 並べ替えできる複数選択は、3.x と同じく選んだ順に並べる
		$target.on('select2:select.v3bridge', function (e) {
			if ($target.is('[multiple]') && instance.$container.find('.ui-sortable').length) {
				$target.append(e.params.data.element);
				$target.trigger('change');
			}
		});
		$target.on('change.v3bridge', function () {
			markSelection(instance.$container);
		});
		instance.$container.on('sortupdate', function () {
			applySortedOrder($target, instance);
		});
	}

	function targetOf($el) {
		return $el.data('select2Proxy') || $el;
	}

	function findOption($target, value) {
		return $target.find('option').filter(function () {
			return this.value === String(value);
		});
	}

	function ensureOptions($target, values) {
		$.each(values, function (i, value) {
			if (value !== '' && value !== null && !findOption($target, value).length) {
				$target.append(new Option(value, value));
			}
		});
	}

	function splitValue(value) {
		return value ? String(value).split(',') : [];
	}

	// input の値を裏の select の選択状態に反映する
	function loadInputValue($el) {
		var $proxy = $el.data('select2Proxy');
		var multiple = $proxy.prop('multiple');
		var values = multiple ? splitValue($el.val()) : ($el.val() ? [$el.val()] : []);
		ensureOptions($proxy, values);
		$proxy.val(multiple ? values : (values[0] || ''));
		$proxy.trigger('change.select2');
	}

	function storeInputValue($el) {
		var value = $el.data('select2Proxy').val();
		$el.val($.isArray(value) ? value.join(',') : (value || ''));
	}

	function attach($el, $target) {
		var instance = $target.data('select2');
		if ($el.attr('id')) {
			instance.$container.attr('id', 's2id_' + $el.attr('id'));
		}
		instance.container = instance.$container;
		instance.updateResults = $.noop;
		instance.$dropdown.find('.select2-dropdown').addClass('select2-drop');
		markSelection(instance.$container);
		forwardEvents($el, $target, instance);
		return instance;
	}

	function initSelect($el, options) {
		v4.call($el, options);
		attach($el, $el);
	}

	function initInput($el, options) {
		var data = options.data;
		delete options.data;
		var multiple = !!(options.multiple || options.tags);
		if (!options.width) {
			options.width = $el[0].style.width || ($el[0].offsetWidth ? $el[0].offsetWidth + 'px' : '100%');
		}

		var $proxy = $('<select class="select2-proxy"></select>')
			.prop('multiple', multiple)
			.prop('disabled', $el.prop('disabled'));
		if (!multiple) {
			$proxy.append(new Option('', ''));
		}
		$el.after($proxy);
		// 入力チェックの対象に残すため、hide() ではなく画面外に置く
		$el.addClass('select2-hidden-accessible');

		v4.call($proxy, options);
		var instance = $proxy.data('select2');
		$.each(data || [], function (i, item) {
			$proxy.append(instance.dataAdapter.option(toItem(item)));
		});
		$el.data('select2', instance);
		$el.data('select2Proxy', $proxy);
		loadInputValue($el);
		attach($el, $proxy);

		$proxy.on('change.v3bridge', function (e) {
			// 裏の select の change は外に伝えず、input の change として通知する
			e.stopPropagation();
			storeInputValue($el);
			$el.trigger('change', ['select2']);
		});
		$el.on('change.v3bridge', function (e, source) {
			if (source !== 'select2') {
				loadInputValue($el);
			}
		});
	}

	function destroy($el) {
		var $proxy = $el.data('select2Proxy');
		var $target = $proxy || $el;
		$el.off('.v3bridge');
		$target.off('.v3bridge');
		v4.call($target, 'destroy');
		if ($proxy) {
			$proxy.remove();
			$el.removeClass('select2-hidden-accessible').removeData('select2').removeData('select2Proxy');
		}
	}

	function init($el, params) {
		if ($el.data('select2')) {
			destroy($el);
		}
		var options = translateOptions($el, params);
		if ($el.is('input')) {
			initInput($el, options);
		} else {
			initSelect($el, options);
		}
		if (options.dropdownCss) {
			targetOf($el).on('select2:open.v3bridge', function () {
				$el.data('select2').$dropdown.find('.select2-dropdown').css(options.dropdownCss);
			});
		}
	}

	function isMultiple(instance) {
		return !!instance.options.get('multiple');
	}

	function getValue($el, instance) {
		var value = targetOf($el).val();
		if (isMultiple(instance)) {
			return value || [];
		}
		return value;
	}

	function setValue($el, value, triggerChange) {
		var $target = targetOf($el);
		if (value !== null && value !== undefined) {
			var values = $.isArray(value) ? value
				: ($el.is('input') && $target.prop('multiple') ? splitValue(value) : [value]);
			if ($el.is('input')) {
				ensureOptions($target, values);
			}
			if ($target.prop('multiple')) {
				value = values;
			}
		}
		$target.val(value);
		$target.trigger('change.select2');
		if ($el.data('select2Proxy')) {
			storeInputValue($el);
		}
		if (triggerChange) {
			$el.trigger('change', ['select2']);
		}
		markSelection($el.data('select2').$container);
	}

	function setData($el, instance, data) {
		var $target = targetOf($el);
		var isInput = $el.is('input');
		var ids = $.map(data ? [].concat(data) : [], function (item) {
			item = toItem(item);
			var id = String(item.id);
			var $option = findOption($target, id);
			if (isInput) {
				// 指定された順に並べ直し、表示内容も差し替える
				$option.remove();
				$target.append(instance.dataAdapter.option($.extend({}, item, {id: id, selected: false})));
			} else if (!$option.length) {
				$target.append(new Option(item.text, id));
			}
			return id;
		});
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
			case 'disable':
				var disabled = (method === 'disable' || args[0] === false);
				$el.prop('disabled', disabled);
				targetOf($el).prop('disabled', disabled);
				return undefined;
			case 'onSortStart':
			case 'onSortEnd':
				// 並び順は sortupdate で反映する
				return undefined;
			case 'destroy':
				destroy($el);
				return undefined;
			default:
				v4.call(targetOf($el), method);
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
