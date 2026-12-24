/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

var vtUtils = {

        weekDaysArray : {Sunday : 0,Monday : 1, Tuesday : 2, Wednesday : 3,Thursday : 4, Friday : 5, Saturday : 6},

    /**
	 * Function which will show the select2 element for select boxes . This will use select2 library
	 */
	showSelect2ElementView : function(selectElement, params) {
		// 表示用の枠も元の要素と同じ class を持つため、対象から外す
		selectElement = jQuery(selectElement).not('span.select2-container');

		if(typeof params == 'undefined') {
			params = {};
		}

		var data = selectElement.data();
		if(data != null) {
			params = jQuery.extend(data,params);
		}

        // Fix to eliminate flicker happening on list view load
        var ele = jQuery(selectElement);
        if(ele.hasClass("listSearchContributor")){
            ele.closest(".select2_search_div").find(".select2_input_element").remove();
            ele.show();
        }

		// Sort DOM nodes alphabetically in select box.
		if (typeof params['customSortOptGroup'] != 'undefined' && params['customSortOptGroup']) {
			jQuery('optgroup', selectElement).each(function(){
				var optgroup = jQuery(this);
				var options  = optgroup.children().toArray().sort(function(a, b){
					var aText = jQuery(a).text();
					var bText = jQuery(b).text();
					return aText < bText ? 1 : -1;
				});
				jQuery.each(options, function(i, v){
					optgroup.prepend(v);
				});
			});
			delete params['customSortOptGroup'];
		}

		//上限を超えたときの文言
		if (typeof params.maximumSelectionLength != 'undefined' && typeof params.language == 'undefined') {
			params.language = [{
				maximumSelected: function (args) {
					return app.vtranslate('JS_YOU_CAN_SELECT_ONLY') + ' ' + args.maximum + ' ' + app.vtranslate('JS_ITEMS');
				}
			}, jQuery.fn.select2.defaults.defaults.language];
		}
		if (selectElement.prop('multiple') && typeof params.closeOnSelect == 'undefined') {
			params.closeOnSelect = false;
		}

		if (selectElement.is('input')) {
			// 自由入力で選択肢を増やせるのは設定画面だけ
			var inputParams = jQuery.extend({closeOnSelect: false}, params);
			inputParams.data = params.tags || params.data;
			inputParams.tags = app.getParentModuleName() === 'Settings';
			selectElement.each(function () {
				var select = vtSelect2.makeInputSelect(jQuery(this), inputParams);
				vtSelect2.container(select).find('.select2-search__field').addClass('ignore-validation');
			});
			return selectElement;
		}

		// option の class（選択肢の色など）を候補にも付ける
		if (typeof params.templateResult == 'undefined') {
			params.templateResult = function (data, container) {
				if (data.element && data.element.className) {
					jQuery(container).addClass(data.element.className);
				}
				return data.text;
			};
		}
		selectElement.select2(params);
		//validator should not validate select2 text inputs
		vtSelect2.container(selectElement).find('.select2-search__field').addClass('ignore-validation');
		return selectElement;
	},

    /**
     * Function register datepicker for dateField elements
     * @param {jQuery} parent
     */
    registerEventForDateFields : function(parent, params) {
        var element;
		if (parent.hasClass('dateField') && !parent.hasClass('ignore-ui-registration')) {
            element = parent;
        } else {
            element = jQuery('.dateField:not(ignore-ui-registration)', parent);
        }

		if(typeof params == 'undefined') {
			params = {};
		}

        var parentDateElement = element.parent();
        jQuery('.input-group-addon',parentDateElement).on('click',function(e){
            var elem = jQuery(e.currentTarget);
            elem.parent().find('.dateField').focus();
        });

		var language = jQuery('body').data('language');
		var lang = language.split('_');

		if (language == "ja_jp" && $.fn.datepicker.dates) {
			$.fn.datepicker.dates['ja'].year = '年';
		}

        var userDateFormat = app.getDateFormat();
        var calendarType = element.data('calendarType');
        if(element.length > 0){
            jQuery(element).each(function(index, Elem){
                element = jQuery(Elem);
                 if(calendarType == "range"){
                    //Default first day of the week
                    var defaultFirstDay = jQuery('#start_day').val();
                    element.dateRangePicker({
                        startOfWeek: defaultFirstDay.toLowerCase(),
                        format: userDateFormat.toUpperCase(),
                        separator: ',',
                        showShortcuts: true,
                        autoClose : false,
                        duration : 500
                    });

					element.on('datepicker-open', function(event, element) {
						// 日付選択ボックス
						var target = element.relatedTarget;
						// 日付選択ボックスの現在の表示位置
						var offset = target.offset();
						var offsetLeft = offset.left;

						// クリックされたテキストエリアの横幅
						var inputSize = jQuery(event.currentTarget).outerWidth();
						// 日付選択ボックスの横幅
						var targetWidth = target.outerWidth();
						// ウィンドウの横幅
						var windowWidth = window.innerWidth;

						// ウィンドウの横幅が日付選択ボックスの横幅以下の場合や、現在の表示位置が画面外の場合は常に0pxを起点に日付選択ボックスを表示する
						if (windowWidth < targetWidth || offsetLeft < 0) {
							offsetLeft = 0;
						} else {
							// 日付選択ボックスの現在の表示位置 + 横幅（＝終端）がウィンドウサイズを超える場合は日付選択ボックスの表示位置をずらす
							if (offsetLeft + targetWidth > windowWidth) {
								// 基本はクリックされたテキストエリアの右端に日付選択ボックスの右端を合わせる
								// 日付選択ボックスの現在の表示位置を横幅ぶん、左にスライド→テキストエリア分、右にスライド
								offsetLeft = offsetLeft - targetWidth + inputSize;

								// クリックされたテキストエリアが見切れている場合はそれでも外に出てしまうので
								// ウィンドウの右端と日付選択ボックスの終端を合わせる（ただしマージンを考慮）
								if (offsetLeft + targetWidth > windowWidth) {
									var marginRight = 20;
									offsetLeft = windowWidth - targetWidth - marginRight;
								}

								// ただし、ずらした結果がウィンドウ外に出てしまう場合は強制的にウィンドウの左端を起点として表示する
								if (offsetLeft < 0) {
									offsetLeft = 0;
								}
							}
						}

						target.css({
							top: offset.top,
							left: offsetLeft
						});
					});	
                }else{
                    var elementDateFormat = element.data('dateFormat');
                    if(typeof elementDateFormat !== 'undefined') {
                        userDateFormat = elementDateFormat;
                    }
					var defaultPickerParams = {
                        autoclose: true,
                        todayBtn: "linked",
                        format: userDateFormat,
                        todayHighlight: true,
						clearBtn : true,
						language : lang[0],
						// bootstrap-datepicker 1.10 は閉じるときに内部の日付を入力欄へ書き戻すため、
						// キー操作を伴わずに入った値が消えたり古い日付に戻ったりする。入力値はそのまま残し、検証に任せる
						forceParse : false,
						// 1.10 の自動配置は入力欄の上に出るため、従来どおり下に出す
						orientation : 'bottom',
                    };
					jQuery.extend(defaultPickerParams, params);
					element.datepicker(defaultPickerParams);

					if(element.hasClass('input-daterange')){
						element = element.find('input');
					}
                }   
            });
        }
    },

    /**
	 * Function which will register time fields
	 * @params : container - jquery object which contains time fields with class timepicker-default or itself can be time field
	 *			 registerForAddon - boolean value to register the event for Addon or not
	 *			 params  - params for the  plugin
	 * @return : container to support chaining
	 */
	registerEventForTimeFields : function(container, registerForAddon, params) {
		if(typeof container === 'undefined') {
			container = jQuery('body');
		}
		if(typeof registerForAddon === 'undefined'){
			registerForAddon = true;
		}

		container = jQuery(container);

		if (container.hasClass('timepicker-default')) {
            var element = container;
        } else {
            var element = container.find('.timepicker-default');
        }

		if(registerForAddon === true){
			var parentTimeElem = element.closest('.time');
			jQuery('.input-group-addon',parentTimeElem).on('click',function(e){
				var elem = jQuery(e.currentTarget);
				elem.closest('.time').find('.timepicker-default').focus();
			});
		}

		if(typeof params === 'undefined') {
			params = {};
		}

		var timeFormat = element.data('format');
		if(timeFormat == '24') {
			timeFormat = 'H:i';
		} else {
			timeFormat = 'h:i A';
		}
		var defaultsTimePickerParams = {
			'timeFormat' : timeFormat,
			'className'  : 'timePicker'
		};
		var params = jQuery.extend(defaultsTimePickerParams, params);

		if (element.length) {
			element.off('.timepicker');
            element.timepicker(params);
			// timepicker 1.15 は「10:0あ」を 10:00 に直して保存してしまう。以前と同じく、
			// 全体が時刻の形をしていない入力は書き換えず、入力チェックでエラーにする
			element.each(function() {
				var picker = this.timepickerObj;
				var parse = picker.time2int;
				picker.time2int = function(value) {
					if (typeof value === 'string' && value !== 'now') {
						var time = value.toLowerCase().replace(/[\s.]/g, '').replace(/^(.*[ap])$/, '$1m');
						if (!/^([ap]m)?[0-2]?[0-9]\W?([0-5][0-9])?\W?([0-5][0-9])?([ap]m)?$/.test(time)) {
							return null;
						}
					}
					return parse.call(this, value);
				};
			});
        }

		return container;
	},

    /**
     * Function to change view of edited elements related to selected Plugin
     * @param {type} elementsContainer
     * @returns {undefined}
     */
    applyFieldElementsView : function(container){
        this.showSelect2ElementView(container.find('select.select2'));
        this.registerEventForDateFields(container.find('.dateField').not('.ignore-ui-registration'));
        this.registerEventForTimeFields(container.find('.timepicker-default'));
    },

    showQtip : function(element,message,customParams) {
        if(typeof customParams === 'undefined') {
            customParams = {};
        }
        var qtipParams =  {
            content: {
                text: message
            },
            show: {
                event: 'Vtiger.Qtip.ShowMesssage'
            },
            hide: {
                event: 'Vtiger.Qtip.HideMesssage'
            }
        };
        jQuery.extend(qtipParams,customParams);

        element.qtip(qtipParams);
        element.trigger('Vtiger.Qtip.ShowMesssage');
    },

    hideQtip : function(element) {
        element.trigger('Vtiger.Qtip.HideMesssage');
    },

	linkifyStr : function(str) {
		var options = {'TLDs':267};
		return anchorme.js(str,options);
	},

	htmlSubstring : function(content, maxlength) {
		var m, r = /<([^>\s]*)[^>]*>/g,
			stack = [],
			lasti = 0,
			result = '';

		//for each tag, while we don't have enough characters
		while ((m = r.exec(content)) && maxlength) {
			//get the text substring between the last tag and this one
			var temp = content.substring(lasti, m.index).substr(0, maxlength);
			//append to the result and count the number of characters added
			result += temp;
			maxlength -= temp.length;
			lasti = r.lastIndex;

			if (content) {
				result += m[0];
				if (m[1].indexOf('/') === 0) {
					//if this is a closing tag, then pop the stack (does not account for bad html)
					stack.pop();
				} else if (m[1].lastIndexOf('/') !== m[1].length - 1) {
					//if this is not a self closing tag then push it in the stack
					stack.push(m[1]);
				}
			}
		}

		//add the remainder of the string, if needed (there are no more tags in here)
		result += content.substr(lasti, maxlength);

		//fix the unclosed tags
		while (stack.length) {
			var unclosedtag = stack.pop();
			if(jQuery.inArray(unclosedtag,['br']) == -1){
				result += '</' + unclosedtag + '>';
			}
		}
		return result;
	},

    showValidationMessage : function(element,message,params) {
        if(element.hasClass('select2')) {
            element = app.helper.getSelect2FromSelect(element);
        }

        if(typeof params === 'undefined') {
            params = {};
        }

        var validationTooltipParams = {
            position: {
                my: 'bottom left',
                at: 'top left'
            },
            style: {
                classes: 'qtip-red qtip-shadow'
            }
        };

        jQuery.extend(validationTooltipParams,params);
        this.showQtip(element,message,validationTooltipParams);
        element.addClass('input-error');
    },

    hideValidationMessage : function(element) {
        if(element.hasClass('select2')) {
            element = app.helper.getSelect2FromSelect(element);
        }
        //should hide even message displyed by vtValidate
        element.trigger('Vtiger.Validation.Hide.Messsage');
        this.hideQtip(element);
        element.removeClass('input-error');
    },

    getMomentDateFormat : function() {
        var dateFormat = app.getDateFormat();
        return dateFormat.toUpperCase();
    },

    getMomentTimeFormat : function() {
        var hourFormat = app.getHourFormat();
        var timeFormat = 'HH:mm';
        if(hourFormat === 12) {
            timeFormat = 'hh:mm A';
        }
        return timeFormat;
    },

    getMomentCompatibleDateTimeFormat : function() {
        return this.getMomentDateFormat() + ' ' + this.getMomentTimeFormat();
    },

    convertFileSizeInToDisplayFormat : function(fileSizeInBytes) {
		 var i = -1;
		var byteUnits = [' kB', ' MB', ' GB', ' TB', 'PB', 'EB', 'ZB', 'YB'];
		do {
			fileSizeInBytes = fileSizeInBytes / 1024;
			i++;
		} while (fileSizeInBytes > 1024);

		return Math.max(fileSizeInBytes, 0.1).toFixed(1) + byteUnits[i];

	},

    enableTooltips : function(options) {
		if(typeof options == 'undefined') {
			options = {};
		}

        jQuery(function () {
            jQuery('[data-toggle="tooltip"]').tooltip(options);
        });
    },
    
    stripTags : function(string,allowed) {
        //https://stackoverflow.com/questions/5601903/jquery-almost-equivalent-of-phps-strip-tags#answer-46483672
        allowed = (((allowed || '') + '').toLowerCase().match(/<[a-z][a-z0-9]*>/g) || []).join('');
        var tags = /<\/?([a-z][a-z0-9]*)\b[^>]*>/gi;
        return string.replace(tags, function ($0, $1) {
            return allowed.indexOf('<' + $1.toLowerCase() + '>') > -1 ? $0 : '';
        });
    }
}
