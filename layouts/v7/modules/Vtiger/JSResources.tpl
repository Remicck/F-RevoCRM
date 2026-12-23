{*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*
********************************************************************************/
-->*}
{strip}
    <script type="text/javascript" src="{vresource_url('layouts/v7/lib/jquery/purl.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/select2/select2.js')}"></script>
    {assign var=SELECT2_I18N value=$SELECT2_LOCALE|default:'ja'}
    {if $SELECT2_LOCALE eq 'zh'}{assign var=SELECT2_I18N value='zh-CN'}{/if}
    <script type="text/javascript" src="{vresource_url('vendor/select2/i18n/'|cat:$SELECT2_I18N|cat:'.js')}"></script>
    <script type="text/javascript" src="{vresource_url('resources/select2-v3-bridge.js')}"></script>
    <script type="text/javascript">jQuery.fn.select2.defaults.set('language', '{$SELECT2_I18N}');</script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/lib/jquery/jquery.class.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-ui/jquery-ui.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/popper.js/popper.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/bootstrap/js/bootstrap.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jstorage/jstorage.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-validation/jquery.validate.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-slimscroll/jquery.slimscroll.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('libraries/jquery/jquery.ba-outside-events.min.js')}"></script>
	<script type="text/javascript" src="{vresource_url('libraries/jquery/defunkt-jquery-pjax/jquery.pjax.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-multifile/jquery.MultiFile.js')}"></script>
    <script type="text/javascript" src="{vresource_url('resources/multifile-fileupload-button.js')}"></script>
    <script type="text/javascript" src="{vresource_url('resources/jquery.additions.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/bootstrap-notify/bootstrap-notify.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/lib/jquery/websockets/reconnecting-websocket.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/lib/jquery/jquery-play-sound/jquery.playSound.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-mousewheel/jquery.mousewheel.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/malihu-custom-scrollbar/jquery.mCustomScrollbar.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/perfect-scrollbar/js/perfect-scrollbar.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('resources/perfect-scrollbar.jquery-adapter.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-textcomplete/jquery.textcomplete.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/lib/jquery/jquery.qtip.custom/jquery.qtip.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-visibility/jquery-visibility.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/moment/moment.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/jquery-date-range-picker/jquery.daterangepicker.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('resources/daterangepicker-locale-ja.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/timeago/jquery.timeago.js')}"></script>
    <link rel="stylesheet" type="text/css" href="{vresource_url('vendor/jodit/jodit.fat.min.css')}">
    <script type="text/javascript" src="{vresource_url('vendor/jodit/jodit.fat.min.js')}"></script>
	<script type='text/javascript' src="{vresource_url('layouts/v7/lib/anchorme_js/anchorme.min.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Vtiger/resources/Class.js')}"></script>
    <script type='text/javascript' src="{vresource_url('layouts/v7/resources/helper.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/resources/application.js')}"></script>
	<script type="text/javascript" src="{vresource_url('layouts/v7/resources/MultiFactorAuthentication.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Vtiger/resources/Utils.js')}"></script>
    <script type='text/javascript' src="{vresource_url('layouts/v7/modules/Vtiger/resources/validation.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/bootbox/bootbox.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Vtiger/resources/Base.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Vtiger/resources/Vtiger.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Calendar/resources/TaskManagement.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Import/resources/Import.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Emails/resources/EmailPreview.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Google/resources/Settings.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Vtiger/resources/JoditEditor.js')}"></script>
    <script type="text/javascript" src="{vresource_url('layouts/v7/modules/Documents/resources/Documents.js')}"></script>
    <script type="text/javascript" src="{vresource_url('vendor/dompurify/purify.min.js')}"></script>
   
    {foreach key=index item=jsModel from=$SCRIPTS}
        <script type="{$jsModel->getType()}" src="{vresource_url($jsModel->getSrc())}"></script>
    {/foreach}

    <script type="text/javascript" src="{vresource_url('layouts/v7/resources/v7_client_compat.js')}"></script>

    <!-- Enable tracking pageload time -->
	<script type="text/javascript">
		var _REQSTARTTIME = "{$smarty.server.REQUEST_TIME}";
		{literal}jQuery(document).ready(function() { window._PAGEREADYAT = new Date(); });
		jQuery(window).on('load', function() {
			window._PAGELOADAT = new Date();
			window._PAGELOADREQSENT = false;
			// Transmit the information to server about page render time now.
			if (typeof _REQSTARTTIME != 'undefined' && typeof window._PAGEREADYAT !== 'undefined') {
				// Work with time converting it to GMT (assuming _REQSTARTTIME set by server is also in GMT)
				var _PAGEREADYTIME = window._PAGEREADYAT.getTime() / 1000.0; // seconds
				var _PAGELOADTIME = _PAGELOADAT.getTime() / 1000.0;    // seconds
				var data = { page_request: _REQSTARTTIME, page_ready: _PAGEREADYTIME, page_load: _PAGELOADTIME };
				data['page_xfer'] = (_PAGELOADTIME - _REQSTARTTIME).toFixed(3);
				data['client_tzoffset']= -1*_PAGELOADAT.getTimezoneOffset()*60;
				data['client_now'] = JSON.parse(JSON.stringify(new Date()));
				if (!window._PAGELOADREQSENT) {
					// To overcome duplicate firing on Chrome
					window._PAGELOADREQSENT = true;
				}
			}
		});{/literal}
	</script>
{/strip}
