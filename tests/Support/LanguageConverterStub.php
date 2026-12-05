<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

// 文言変換ルール（Settings_LanguageConverter_Module_Model）のテスト用スタブ。
// 本物は DB（vtiger_language_rules）からルールを読むため、ルールは Tests\Support\LanguageConverterRules に
// 直接持たせる（あて方は本物の convertTranslate に合わせてある）。呼ばれたときの引数もそちらに残す。
//
// 本物の includes/runtime/LanguageHandler.php を読むテスト（プロセス分離）から require する。
// 本物と同名のクラスのため、PHPStan の解析からは外している（phpstan.neon の excludePaths）。

if (!class_exists('Settings_LanguageConverter_Module_Model', false)) {
    class Settings_LanguageConverter_Module_Model
    {
        /**
         * @param mixed $str
         * @param mixed $moduleName
         * @param string $language
         * @return string
         */
        public static function convertTranslate($str, $moduleName = null, $language = 'all')
        {
            return \Tests\Support\LanguageConverterRules::apply($str, $moduleName, (string) $language);
        }
    }
}
