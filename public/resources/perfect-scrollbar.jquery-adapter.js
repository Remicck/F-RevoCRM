/**
 * perfect-scrollbar 1.x は jQuery プラグインを持たないため、
 * 既存の $(el).perfectScrollbar(options | 'update' | 'destroy') の呼び方を提供する。
 */
(function ($) {
	var DATA_KEY = 'perfectScrollbarInstance';

	$.fn.perfectScrollbar = function (command) {
		return this.each(function () {
			var instance = $.data(this, DATA_KEY);
			if (typeof command === 'string') {
				if (!instance) {
					return;
				}
				instance[command]();
				if (command === 'destroy') {
					$.removeData(this, DATA_KEY);
				}
			} else if (!instance) {
				$.data(this, DATA_KEY, new PerfectScrollbar(this, command || {}));
			}
		});
	};
})(jQuery);
