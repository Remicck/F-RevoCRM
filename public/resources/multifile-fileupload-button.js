/**
 * jquery-multifile は file input を直接ラッパーで囲むため、装飾ボタン（.fileUploadBtn）内の
 * input では添付ファイル一覧がボタンの中に入ってしまう。
 * 初期化後にラッパーをボタンの外側へ組み替える。
 */
(function ($) {
	var original = $.fn.MultiFile;
	if (!original) {
		return;
	}

	function moveWrapperOutsideButton() {
		$('.fileUploadBtn > .MultiFile-wrap').each(function () {
			// プラグインがラッパーと一覧の参照を保持しているので、要素は作り直さず移動する
			var wrapper = $(this);
			var button = wrapper.parent();
			wrapper.children().not('.MultiFile-list').insertBefore(wrapper);
			button.before(wrapper);
			wrapper.prepend(button);
		});
	}

	$.fn.MultiFile = function () {
		var result = original.apply(this, arguments);
		moveWrapperOutsideButton();
		return result;
	};
	$.extend($.fn.MultiFile, original);
})(jQuery);
