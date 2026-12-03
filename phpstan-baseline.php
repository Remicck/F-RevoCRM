<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
	'message' => '#^Variable \\$assigned_user might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/cron/intimateTaskStatus.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addAddress\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addReplyTo\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PHPMailer\\:\\:\\$From \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PHPMailer\\:\\:\\$FromName \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PHPMailer\\:\\:\\$Host \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PHPMailer\\:\\:\\$Username \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/cron/send_mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$assigned_user_id on an unknown class UsersLastImport\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$bean_id on an unknown class UsersLastImport\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$bean_type on an unknown class UsersLastImport\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<mixed\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\.\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'tmp\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:create_list_query\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:get_where\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function method_exists\\(\\) with CRMEntity and \'initialize\' will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method save\\(\\) on an unknown class UsersLastImport\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class UsersLastImport not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between string and \'delete\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between string and \'update\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CRMEntity\\:\\:getOrderBy\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CRMEntity\\:\\:getSequnceNumber\\(\\) should return numeric\\-string but returns non\\-empty\\-string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CRMEntity\\:\\:getSortOrder\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CRMEntity\\:\\:get_comments\\(\\) should return string\\|false but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CRMEntity\\:\\:process_list_query\\(\\) should return array\\{list\\: list\\<static\\(CRMEntity\\)\\>, row_count\\: int, next_offset\\: int, previous_offset\\: int\\} but returns array\\{list\\: list\\<static\\(CRMEntity\\)\\>, row_count\\: int\\|null, next_offset\\: \\(float\\|int\\), previous_offset\\: \\(float\\|int\\)\\}\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fieldname\' does not exist on string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_diff_assoc expects an array of values castable to string, array\\<string, array\\<string, string\\>\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fields of method QueryGenerator\\:\\:setFields\\(\\) expects array\\<int, string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strripos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strripos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, list\\<string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityField expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function isPermitted expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_isModuleActive expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_setup_modulevars expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 9,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module_name of method CRMEntity\\:\\:save\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method PearDatabase\\:\\:sql_escape_string\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rtrim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtoupper expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtoupper expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function vtlib_getModuleNameById expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of static method VTCacheUtils\\:\\:updateFieldInfo\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$table of method ReportRunQueryDependencyMatrix\\:\\:addDependency\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function vtlib_tosingular expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function getValidDBInsertDateTimeValue expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToDBFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, int\\|string\\>\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$arrays of function array_diff_assoc expects an array of values castable to string, array\\<string, array\\<string, string\\>\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function array_search expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$keyColumns of method ReportRunQueryPlanner\\:\\:registerTempTable\\(\\) expects list\\<string\\>\\|string, array\\{string, mixed, mixed\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$needle of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$relatedmodule of function GetRelatedList expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$sourceModule of function relateEntities expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class EnhancedQueryGenerator constructor expects Users, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, int\\|string\\>\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$focus of function GetRelatedList expects CRMEntity, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$sourceRecordId of function relateEntities expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_ireplace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$file_details \\(array\\{name\\: string, type\\: string, tmp_name\\: string, error\\: int, size\\: int, original_name\\?\\: string\\|null\\}\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fldvalue \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$prifieldname \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 9,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$pritablename \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 7,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$rel_tab_index \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$rel_tab_name \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$secfieldname \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 5,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$sectablename \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 6,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$transferEntityIds \\(list\\<int\\|string\\>\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$customFieldTable \\(array\\<int, string\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$currentModule$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$current_user_groups$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$current_user_parent_role_seq$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$defaultOrgSharingPermission$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$fileindex$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$insertion_mode$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$is_admin$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$profileGlobalPermission$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fields might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fldvalue might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$joinKey might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$modulecftable in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$rel_tab_name might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectedColumns in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tables might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/data/Tracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Tracker\\:\\:get_recently_viewed\\(\\) should return list\\<array\\<string, mixed\\>\\>\\|null but returns list\\<non\\-empty\\-array\\<int\\|string, string\\|null\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/Tracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function isPermitted expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/Tracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$record_id of function isPermitted expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/Tracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\{oldValue\\: mixed, currentValue\\: mixed\\} will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, \'decode_html\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:computeDelta\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:fetchEntity\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$list_link_field\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$table_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between 0\\|string\\|null and 1\\.1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between 100 and string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between non\\-falsy\\-string and 5 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method EntityMeta\\:\\:retrieveMeta\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method factory\\(\\) on an unknown class Image_Canvas\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method factory\\(\\) on an unknown class Image_Graph\\.$#',
	'identifier' => 'class.notFound',
	'count' => 14,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method getAdvanceSearchCondition\\(\\) on an unknown class CustomReportUtils\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method getEntityTypeFromName\\(\\) on an unknown class CustomReportUtils\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method getXAxisDateFieldValue\\(\\) on an unknown class CustomReportUtils\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method vertical\\(\\) on an unknown class Image_Graph\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on int\\|list\\<float\\|int\\>\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on int\\|list\\<float\\|int\\>\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_AXIS_X not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_AXIS_Y not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_GRAD_HORIZONTAL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_GRAD_HORIZONTAL_MIRRORED not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_GRAD_VERTICAL_MIRRORED not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant IMAGE_GRAPH_VALUE_Y not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'targetLink\' might not exist on array\\{error\\?\\: string, xaxisData\\?\\: array\\<int, string\\|null\\>, yaxisData\\?\\: array\\<int, string\\|null\\>, targetLink\\?\\: list\\<string\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'xaxisData\' might not exist on array\\{error\\?\\: string, xaxisData\\?\\: array\\<int, string\\|null\\>, yaxisData\\?\\: array\\<int, string\\|null\\>, targetLink\\?\\: list\\<string\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'yaxisData\' might not exist on array\\{error\\?\\: string, xaxisData\\?\\: array\\<int, string\\|null\\>, yaxisData\\?\\: array\\<int, string\\|null\\>, targetLink\\?\\: list\\<string\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in include_once\\(\\) "Image/Canvas\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'includeOnce.fileNotFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in include_once\\(\\) "Image/Graph\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'includeOnce.fileNotFound',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "modules/Reports/CustomReportUtils\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$criteria might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$dateField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldname might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 13,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$module might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 8,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$module_field might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$single might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ChartUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Entering…\' and array\\<string, string\\> results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ComboUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 4,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between numeric\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between \\(array\\|float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between \\(float\\|int\\) and int\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between \'0\\.00\'\\|float and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between float and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between non\\-falsy\\-string and int results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-\\=" between mixed and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between int\\<0, max\\> and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'adjustment\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discountTotal_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_amount_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_percentage_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_type_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'grandTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hdnSubTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'percentage\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'preTaxTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sh_taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'shipping_handling_charge\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'shtax_totalamount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tax_totalamount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxinfo_invoice\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxtype\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$column_fields on CRMEntity\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_InventoryPDFController\\:\\:getChildReferenceRecordCountWithConditions\\(\\) never returns null so it can be removed from the return type\\.$#',
	'identifier' => 'return.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_InventoryPDFController\\:\\:getChildReferenceRecordIdForAggrFunction\\(\\) should return array\\<int, string\\|null\\> but returns array\\<int, int\\|string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_InventoryPDFController\\:\\:getChildReferenceRecordIdForPDF\\(\\) should return array\\<int, string\\|null\\> but returns array\\<int, int\\|string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_InventoryPDFController\\:\\:getChildReferenceRecordIdWithConditions\\(\\) should return array\\<int, string\\|null\\> but returns array\\<int, int\\|string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_PDF_Model\\:\\:set\\(\\) invoked with 3 parameters, 2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 8,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\<int, array\\<string, mixed\\>\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$description of function getMergedDescription expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$info of static method Vtiger_InventoryPDFController\\:\\:getPDFDisplayValuefortax\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function nl2br expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of class CurrencyField constructor expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method Vtiger_InventoryPDFController\\:\\:formatPrice\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 8,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arg1 of function max expects non\\-empty\\-array, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arg1 of function min expects non\\-empty\\-array, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function getMergedDescription expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replacement of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match_all expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$discountPercentage \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$discount_final_percent \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$andor might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$childModuleName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$childModuleReferenceColumn might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$modelColumnLeft might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentModuleName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$currency_id\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$roleid\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$isNameField\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$moduleName\\.$#',
	'identifier' => 'property.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$referenceFieldName\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between string and 1024 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between string and 1048576 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<int\\|string, string\\|null\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getAllPickListValues invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'due_date\' and \'due_date\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 3 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<min, \\-1\\>\\|int\\<1, max\\> does not exist on array\\<string, string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$field_val of function textlength_check expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 13,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$idList of function getOwnerNameList expects array\\<int\\|string\\>\\|int\\|string, list\\<string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getProductBaseCurrency expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function getRoleName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function decimalFormat expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function getInventoryCurrencyInfo expects int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fileicon might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$outgoingCallPermission might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentReferenceFieldName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$referenceFieldName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-\\=" between mixed and 1 results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:getOrderByForFolder\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:getSortOrderForFolder\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-list will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'viewname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 6,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use \\+\\+ on mixed\\.$#',
	'identifier' => 'postInc.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$viewId of static method ListViewSession\\:\\:getCurrentPage\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordNavigationInfo might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$searchKey might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Function isPresentRelatedLists not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Entering…\' and array\\<int\\|string, string\\> results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/PopulateComboValues.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$isNameField\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$moduleName\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$parentReferenceField\\.$#',
	'identifier' => 'property.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$referenceFieldLabel\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$referenceFieldName\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int, array\\<string, mixed\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:buildWhereClauseConditionForCalendar\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getTableName\\(\\) on WebserviceField\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'eventstatus\' and \'eventstatus\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'comparator\' might not exist on \'\'\\|array\\{comparator\\: string, date\\: array\\{string, string\\}\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'condition\' might not exist on array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'date\' might not exist on \'\'\\|array\\{comparator\\: string, date\\: array\\{string, string\\}\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'relationTable\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' does not exist on array\\{name\\: string, value\\: mixed, operator\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 6,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 6,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 6,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 3 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 6,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 11,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$moduleName of static method Vtiger_Functions\\:\\:isUserSpecificFieldTable\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method QueryGenerator\\:\\:fixDateTimeValue\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always true\\.$#',
	'identifier' => 'booleanOr.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Ternary operator condition is always true\\.$#',
	'identifier' => 'ternary.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$field in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$ownerField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int, array\\<string, mixed\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:buildWhereClauseConditionForCalendar\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to sprintf contains 0 placeholders, 1 value given\\.$#',
	'identifier' => 'argument.sprintf',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFieldName\\(\\) on WebserviceField\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getTableName\\(\\) on WebserviceField\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getAdvancedSearchCriteriaList not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'birthday\' and \'birthday\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'eventstatus\' and \'eventstatus\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'columnname\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'condition\' might not exist on array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'enddate\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'relationTable\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'startdate\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' does not exist on array\\{name\\: string, value\\: mixed, operator\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 8,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, \'trim\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dateFilterRow of method CustomView\\:\\:resolveDateFilterValue\\(\\) expects array\\<int\\|string, string\\|null\\>, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldname of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$glue of method QueryGenerator\\:\\:addConditionGlue\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method PearDatabase\\:\\:sql_escape_string\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of class CurrencyField constructor expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function getValidDBInsertDateTimeValue expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToDBFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:getCustomViewQueryById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$moduleName of static method Vtiger_Functions\\:\\:isUserSpecificFieldTable\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 15,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method QueryGenerator\\:\\:fixDateTimeValue\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$operator of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$string of function iconv expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$value of method QueryGenerator\\:\\:addRelatedModuleCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Property QueryGenerator\\:\\:\\$meta \\(VtigerCRMObjectMeta\\) does not accept EntityMeta\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always true\\.$#',
	'identifier' => 'booleanOr.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between bool and 10 will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Ternary operator condition is always true\\.$#',
	'identifier' => 'ternary.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$value$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$field in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldObject in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$otherField in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$ownerField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$sqlOperator might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'PriceBooks\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'Products\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getPricesForProducts expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$lv_array of function setSessionVar expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$start of function VT_getSimpleNavigationValues expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$recordid of function getRelatedTableHeaderNavigation expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$related of function setSessionVar expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/RelatedListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/AddRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method Vtiger_Relation_Model\\:\\:getInstance\\(\\) invoked with 4 parameters, 2\\-3 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/AddRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'Accounts\' might not exist on array\\{\\}\\|array\\{Accounts\\?\\: string, Contacts\\?\\: string, Potentials\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'Contacts\' might not exist on array\\{\\}\\|array\\{Accounts\\?\\: string, Contacts\\?\\: string, Potentials\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'imageAttachmentId\' might not exist on array\\{leadId\\: string, assignedTo\\: string, transferRelatedRecordsTo\\: non\\-falsy\\-string, imageAttachmentId\\?\\: mixed, entities\\: array\\<string, array\\<string, mixed\\>\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset non\\-falsy\\-string might not exist on array\\{\\}\\|array\\{Accounts\\?\\: string, Contacts\\?\\: string, Potentials\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on non\\-empty\\-array\\<string, WebserviceField\\> in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$potentialId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on non\\-empty\\-array\\<string, WebserviceField\\> in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$module of function vtws_validateConvertEntityMandatoryValues expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Function vtws_create\\(\\) should return array\\<string, mixed\\> but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on array\\{\\} in isset\\(\\) does not exist\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerWebserviceId of method EntityMeta\\:\\:hasAssignPrivilege\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Create.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VtigerActorOperation\\:\\:retrieve\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Custom/VtigerCompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$logoname of function vtws_getCompanyEncodedImage expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Custom/VtigerCompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'@\\-1\\|\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and 3600 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and 60 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and 86400 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to int\\.$#',
	'identifier' => 'cast.int',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$amount of static method CurrencyField\\:\\:convertToDollar\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_flip expects array\\<int\\|string\\>, array\\<string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of static method Vtiger_Functions\\:\\:getAttachmentIds\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getModuleHandlerFromId expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$meta of function getEmailFieldId expects VtigerCRMObjectMeta, EntityMeta given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerId of function vtws_getOwnerType expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method EntityMeta\\:\\:exists\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string1 of function strcmp expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$WsEntityId of static method Vtiger_Functions\\:\\:getAttachmentIds\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$conversionRate of static method CurrencyField\\:\\:convertToDollar\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of function getEmailFieldId expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fieldId \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/DataTransform.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ExtendSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/FileRetrieve.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/FileRetrieve.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_object\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between \\*NEVER\\* and Users will always evaluate to false\\.$#',
	'identifier' => 'instanceof.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between non\\-empty\\-string and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fields of method QueryGenerator\\:\\:setFields\\(\\) expects array\\<int, string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method GetUserGroups\\:\\:getAllUserGroups\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of function getSelectClauseFields expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$elementType in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/GetUpdates.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of function vtws_history_entityIdHelper expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$modulename of static method ModTracker\\:\\:isTrackingEnabledForModule\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$wsrecordid of static method Mobile_WS_Utils\\:\\:detectModulenameFromRecordId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_history_entityIdHelper expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property CRMEntity\\:\\:\\$newDelta\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 4,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between float and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'%%\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<int\\|string, mixed\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'charges\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'percent\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'productid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'quantity\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 6,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function abs expects float\\|int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentId of method VtigerLineItemOperation\\:\\:getParentById\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function array_key_exists expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$moduleName of function getCompoundTaxesInfoForInventoryRecord expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$cTaxId \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$taxId \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 5,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$firstActiveCharge$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$not_null\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$primary_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$unique_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 5,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and float results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string\\|null and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between mixed and \\(float\\|int\\) results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between float\\|int\\|null and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-\\=" between float and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\{label\\?\\: mixed, percentage\\: mixed\\} will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'charges\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'deleted\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'parent_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 9,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'parent_id\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$createdElement of method VtigerLineItemOperation\\:\\:updateParent\\(\\) expects array\\<mixed\\>, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of method VtigerLineItemOperation\\:\\:initTax\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 14,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entity of function updateInventoryProductRel expects VTEntityData, VTWorkflowEntity given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getModuleHandlerFromId expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentId of method VtigerLineItemOperation\\:\\:cleanLineItemList\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentId of method VtigerLineItemOperation\\:\\:getParentById\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentId of method VtigerLineItemOperation\\:\\:resetInventoryStockById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentId of method VtigerLineItemOperation\\:\\:setParent\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method PearDatabase\\:\\:num_rows\\(\\) expects \'\'\\|ADORecordSet\\|ADORecordSet_empty\\|false\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:filterAndSanitize\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, list\\<int\\|string\\>\\|string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string1 of function strcasecmp expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, list\\<int\\|string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function updateStk expects float\\|int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$result of class SqlResultIterator constructor expects ADORecordSet\\|ADORecordSet_empty\\|false, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 5,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerLineItemOperation\\:\\:\\$Group is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerLineItemOperation\\:\\:\\$newId is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerLineItemOperation\\:\\:\\$lineItemCache is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$createdElement might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$field might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parent might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerProductTaxesOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerProductTaxesOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$primary_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMActorMeta\\:\\:getReferenceList\\(\\) invoked with 1 parameter, 2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'_formula\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, numeric\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|string might not exist on array\\<string, array\\<string, string\\|null\\>\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VtigerActorOperation\\:\\:retrieve\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of function vtws_getActiveToken expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of function vtws_getUserAccessKey expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$sessionName in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Logout.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$language of function return_app_list_strings_language expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ModuleTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$language of function return_application_language expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ModuleTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ModuleTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$callduration\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$first_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$hour_format\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$last_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$othereventduration\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'handler_method\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'handler_path\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'operationid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'prelogin\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method OperationManager\\:\\:encode\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Non\\-static access to static property Zend_Json\\:\\:\\$useBuiltinEncoderDecoder\\.$#',
	'identifier' => 'staticProperty.nonStaticAccess',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func expects callable\\(\\)\\: mixed, array\\{object, string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$handlerMethod \\(callable\\-string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$handlerPath \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$operationId \\(int\\|string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$operationId \\(int\\|string\\) is never assigned int so it can be removed from the property type\\.$#',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$operationMeta is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$operationName \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$operationParams \\(list\\<array\\<string, string\\>\\>\\) does not accept non\\-empty\\-list\\<non\\-empty\\-array\\<string, string\\|null\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$preLogin \\(int\\|string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$preLogin \\(int\\|string\\) is never assigned int so it can be removed from the property type\\.$#',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property OperationManager\\:\\:\\$type \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/OperationManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<mixed\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/PreserveGlobal.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/PreserveGlobal.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$vtws_create_cache in isset\\(\\) is never defined\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$yymajor of method VTQL_Parser\\:\\:doParse\\(\\) expects int, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_relatedtypes expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method WebserviceEntityOperation\\:\\:relatedIds\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$webserviceId of method EntityMeta\\:\\:getObjectEntityName\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityName of static method VtigerWebserviceObject\\:\\:fromName\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$relatedModule of method WebserviceEntityOperation\\:\\:relatedIds\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_relatedtypes expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/QueryRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Revise.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Revise.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerWebserviceId of method EntityMeta\\:\\:hasAssignPrivilege\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Revise.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Revise.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of static method HTTP_Session2\\:\\:start\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/SessionManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SessionManager\\:\\:\\$error is never written, only read\\.$#',
	'identifier' => 'property.onlyRead',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/SessionManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between int\\<1, max\\> and 0 will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/SessionManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Update.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Update.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerWebserviceId of method EntityMeta\\:\\:hasAssignPrivilege\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Update.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Update.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<int\\|string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_object\\(\\) with ADORecordSet will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'roundrobin_userid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'task\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'task_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'workflow_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function vtws_getActorEntityNameById\\(\\) should return array\\<int\\|string, string\\> but returns array\\<string, string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function vtws_getName\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, \'addslashes\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function unserialize expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupid of method GetGroupUsers\\:\\:getAllUsersInGroup\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function get_current_user_access_groups expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function addslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$webserviceId of method EntityMeta\\:\\:getName\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method VTQL_Lexer\\:\\:yy_r1_0\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method VTQL_Lexer\\:\\:yy_r1_2\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method VTQL_Lexer\\:\\:yy_r1_3\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0\\|1\\|2\\|3\\|4 might not exist on array\\{1\\: 2, 4\\: 0\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|string\\|null might not exist on array\\{1\\: "/\\^\\(\\[ \\\\t\\\\r\\\\n\\]\\+\\)/", 4\\: \'\'\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function array_filter expects \\(callable\\(non\\-empty\\-string\\)\\: bool\\)\\|null, \'strlen\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function array_filter expects \\(callable\\(string\\)\\: bool\\)\\|null, \'strlen\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTQL_Lexer\\:\\:\\$_yy_state \\(int\\) does not accept int\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Trying to invoke non\\-falsy\\-string but it might not be a callable\\.$#',
	'identifier' => 'callable.nonCallable',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VTQL_Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$major on VTQL_ParseryyStackEntry\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$minor on VTQL_ParseryyStackEntry\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\>\\=" between int\\<99, max\\> and 0 is always true\\.$#',
	'identifier' => 'greaterOrEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between int\\<min, 26\\>\\|int\\<28, max\\> and 27 will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VTQL_Parser\\:\\:__construct\\(\\) has parameter \\$out with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VTQL_Parser\\:\\:buildSelectStmt\\(\\) has parameter \\$sqlDump with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VTQL_Parser\\:\\:getTables\\(\\) has parameter \\$columns with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VTQL_Parser\\:\\:getTables\\(\\) has parameter \\$sqlDump with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<min, \\-1\\>\\|int\\<1, max\\> might not exist on list\\<string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, array\\{\\$this\\(VTQL_Parser\\), \'getOwner\'\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, array\\{\\$this\\(VTQL_Parser\\), \'getReferenceValue\'\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string1 of function strcmp expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tableName of static method Vtiger_Functions\\:\\:isUserSpecificFieldTable\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTQL_Parser\\:\\:\\$out has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VTQL_Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, mixed\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'table_name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'webservice_entity_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string\\|null on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerActorOperation\\:\\:getDescribeFieldArray\\(\\) should return array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\<string, mixed\\>, nullable\\: bool, editable\\: bool, default\\?\\: mixed\\} but returns array\\{name\\: string, label\\: mixed, mandatory\\: bool, type\\: non\\-empty\\-array\\<string, mixed\\>, nullable\\: bool, editable\\: bool, default\\?\\: mixed\\}\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerActorOperation\\:\\:getNextId\\(\\) should return int but returns int\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$label of method WebserviceEntityOperation\\:\\:getIdField\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method PearDatabase\\:\\:num_rows\\(\\) expects \'\'\\|ADORecordSet\\|ADORecordSet_empty\\|false\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:filterAndSanitize\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:sanitizeDataWithColumn\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string2 of function strcasecmp expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$webserviceId of method EntityMeta\\:\\:hasPermission\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerActorOperation\\:\\:\\$element \\(array\\<string, mixed\\>\\|null\\) does not accept array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$element in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$not_null\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$primary_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$unique_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'field_name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldtype\' on \'null\'\\|array\\<int\\|string, int\\|string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldtypeid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'table_name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMActorMeta\\:\\:getFieldType\\(\\) should return string\\|null but returns int\\|string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMActorMeta\\:\\:getNameFields\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMActorMeta\\:\\:getReferenceList\\(\\) should return list\\<string\\> but returns list\\<string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fieldtypeid\' might not exist on \'null\'\\|array\\{fieldtypeid\\: int\\|string, table_name\\: string, field_name\\: string, fieldtype\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerCRMActorMeta\\:\\:\\$fieldTypeMapping \\(array\\<string, array\\<string, \'null\'\\|array\\{fieldtypeid\\: int\\|string, table_name\\: string, field_name\\: string, fieldtype\\: string\\}\\>\\>\\) does not accept non\\-empty\\-array\\<string, array\\<\'null\'\\|array\\<int\\|string, int\\|string\\|null\\>\\|false\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerCRMActorMeta\\:\\:\\$fieldTypeMapping \\(array\\<string, array\\<string, \'null\'\\|array\\{fieldtypeid\\: int\\|string, table_name\\: string, field_name\\: string, fieldtype\\: string\\}\\>\\>\\) does not accept non\\-empty\\-array\\<string, array\\<string, \'null\'\\|array\\<int\\|string, int\\|string\\|null\\>\\|false\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerCRMActorMeta\\:\\:\\$referenceTypeMapping \\(array\\<int\\|string, list\\<string\\>\\>\\) does not accept non\\-empty\\-array\\<int\\|string, list\\<string\\|null\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$webserviceId$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMActorMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMObject\\:\\:getFields\\(\\) should return array\\<string, mixed\\> but returns array\\<string, mixed\\>\\|TrackableObject\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMObject\\:\\:titleCase\\(\\) is unused\\.$#',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VtigerCRMObject\\:\\:read\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$objectName of method VtigerCRMObject\\:\\:getObjectTypeId\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$return_id of function DeleteEntity expects int\\|string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerCRMObject\\:\\:\\$instance \\(CRMEntity\\) does not accept null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerCRMObject\\:\\:\\$moduleName \\(string\\) does not accept int\\|string\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerCRMObject\\:\\:\\$moduleName \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between numeric\\-string\\|null and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$theme\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between non\\-empty\\-string and \'\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMObjectMeta\\:\\:getNameFields\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getUsersInTheSameGroup expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityFieldNames expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleId of function vtws_getUserAccessibleGroups expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$assigned_user of function get_user_array expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObjectMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string\\|null on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fileData of function vtws_filedetails expects array\\<string, string\\|null\\>\\|false\\|null, non\\-empty\\-array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VtigerCRMObject\\:\\:read\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$label of method WebserviceEntityOperation\\:\\:getIdField\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:sanitizeDataWithColumn\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$webserviceId of method EntityMeta\\:\\:hasPermission\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VtigerModuleOperation\\:\\:\\$tabId \\(int\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerModuleOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToDBFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityName of method VtigerProductOperation\\:\\:retrieveTaxesAndCurrency\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$currencyId \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/VtigerProductOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerWebserviceObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerWebserviceObject\\:\\:VtigerWebserviceObject\\(\\) is unused\\.$#',
	'identifier' => 'method.unused',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerWebserviceObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerWebserviceObject\\:\\:\\$_fromIdCache \\(array\\<int\\|string, array\\{id\\: int\\|string, name\\: string, handler_path\\: string, handler_class\\: string\\}\\|false\\>\\) does not accept non\\-empty\\-array\\<int\\|string, array\\<int\\|string, int\\|string\\|null\\>\\|false\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerWebserviceObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property VtigerWebserviceObject\\:\\:\\$_fromNameCache \\(array\\<string, array\\{id\\: int\\|string, name\\: string, handler_path\\: string, handler_class\\: string\\}\\|false\\>\\) does not accept non\\-empty\\-array\\<string, array\\<int\\|string, int\\|string\\|null\\>\\|false\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerWebserviceObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$default_value\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$has_default\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property ADOFieldObject\\:\\:\\$not_null\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldtypeid\' on array\\{fieldtypeid\\: int\\|string, uitype\\: int\\|string, fieldtype\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$roleid on mixed\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method MetaColumns\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WebserviceField\\:\\:getFieldDataType\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WebserviceField\\:\\:getReferenceList\\(\\) should return list\\<string\\> but returns list\\<string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$blockid of function getBlockName expects int, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_isModuleActive expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method PearDatabase\\:\\:query_result_rowdata\\(\\) expects \'\'\\|ADORecordSet\\|ADORecordSet_empty\\|false\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$row of class WebserviceField constructor expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Property WebserviceField\\:\\:\\$editable is unused\\.$#',
	'identifier' => 'property.unused',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Property WebserviceField\\:\\:\\$referenceList \\(list\\<string\\>\\|null\\) does not accept list\\<string\\|null\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property WebserviceField\\:\\:\\$fieldTypeMapping \\(array\\<int\\|string, array\\{fieldtypeid\\: int\\|string, uitype\\: int\\|string, fieldtype\\: string\\}\\|false\\>\\) does not accept non\\-empty\\-array\\<int\\|string, non\\-empty\\-array\\<int\\|string, int\\|string\\|null\\>\\|false\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/WebserviceField.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property adoSchema\\:\\:\\$XMLS_DEBUG\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, string\\|null\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method ADORecordSet\\|ADORecordSet_empty\\:\\:FetchField\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method ADORecordSet\\|ADORecordSet_empty\\:\\:Move\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<min, \\-1\\>\\|int\\<1, max\\>\\|non\\-falsy\\-string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|non\\-empty\\-string on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on non\\-empty\\-array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$EOF on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$EOF on ADORecordSet\\|bool\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$_connectionID on ADOConnection\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$_connectionID on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$clientFlags on ADOConnection\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$debug on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$optionFlags on ADOConnection\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method AddColumnSQL\\(\\) on ADODB_DataDict\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method Affected_Rows\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method CreateTableSQL\\(\\) on ADODB_DataDict\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method DBTimeStamp\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method DropColumnSQL\\(\\) on ADODB_DataDict\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ErrorMsg\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ErrorNo\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method Execute\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 9,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ExecuteSQLArray\\(\\) on ADODB_DataDict\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method FetchRow\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method FetchRow\\(\\) on ADORecordSet\\|bool\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method FieldCount\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method GenID\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method GetOne\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method GetRowAssoc\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method HasFailedTrans\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method Insert_ID\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method LogSQL\\(\\) on ADOConnection\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method MetaColumns\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method MetaTables\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method Move\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method MoveNext\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method PConnect\\(\\) on ADOConnection\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method Quote\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method SQLDate\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method SelectLimit\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method UpdateBlob\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method UpdateBlobFile\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method disconnect\\(\\) on ADOConnection\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method error\\(\\) on Logger\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method errorMsg\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method qstr\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method query\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method setOption\\(\\) on ADOConnection\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mysql_close not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mysql_real_escape_string not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'file\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'line\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_shift expects array, array\\<int\\|string, string\\|null\\>\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$conn of function newDataDictionary expects ADOConnection, ADOConnection\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$db of class adoSchema constructor expects object, ADOConnection\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stristr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mysql of function mysqli_close expects mysqli, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mysql of function mysqli_real_escape_string expects mysqli, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Property adoSchema\\:\\:\\$debug \\(long\\) does not accept true\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Unable to resolve the template type T in call to method PearDatabase\\:\\:println\\(\\)$#',
	'identifier' => 'argument.templateType',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$argv$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$callerfunc might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$colNames might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$last_insert_id might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$r might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$result in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$result_data might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$rows might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$sqlarray might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type int\\|list\\<ADOFieldObject\\> supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/events/SqlResultIterator.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/events/SqlResultIterator.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEntityData.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/events/VTEntityData.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/events/VTEntityData.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEntityData.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/events/VTEntityData.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$fieldname\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method VTEntityType\\:\\:getFieldType\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$name on list\\<string\\|null\\>\\|string\\|VTEventConditionSymbol\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventCondition.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventCondition.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property RecognizerSharedState\\:\\:\\$channel\\.$#',
	'identifier' => 'property.notFound',
	'count' => 11,
	'path' => __DIR__ . '/include/events/VTEventConditionParserLexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property RecognizerSharedState\\:\\:\\$type\\.$#',
	'identifier' => 'property.notFound',
	'count' => 11,
	'path' => __DIR__ . '/include/events/VTEventConditionParserLexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method AntlrLexer\\:\\:recover\\(\\) invoked with 1 parameter, 2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 7,
	'path' => __DIR__ . '/include/events/VTEventConditionParserLexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property RecognizerSharedState\\:\\:\\$_fsp\\.$#',
	'identifier' => 'property.notFound',
	'count' => 10,
	'path' => __DIR__ . '/include/events/VTEventConditionParserParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property RecognizerSharedState\\:\\:\\$backtracking\\.$#',
	'identifier' => 'property.notFound',
	'count' => 7,
	'path' => __DIR__ . '/include/events/VTEventConditionParserParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property RecognizerSharedState\\:\\:\\$failed\\.$#',
	'identifier' => 'property.notFound',
	'count' => 8,
	'path' => __DIR__ . '/include/events/VTEventConditionParserParser.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always false\\.$#',
	'identifier' => 'if.alwaysFalse',
	'count' => 8,
	'path' => __DIR__ . '/include/events/VTEventConditionParserParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$cond\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$dependent_on\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$event_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$handler_class\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$handler_path\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, string\\|null\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of static method VTEventTrigger\\:\\:isCached\\(\\) expects string\\|false, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$name of static method VTEventTrigger\\:\\:getActiveEventInfos\\(\\) expects list\\<string\\>\\|string\\|false, non\\-empty\\-list\\<non\\-empty\\-list\\<string\\>\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type list\\<string\\>\\|string\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Static property VTEventTrigger\\:\\:\\$cache \\(array\\<string, list\\<array\\{condition\\: string\\|null, handler_class\\: string\\|null, handler_path\\: string\\|null, dependent_on\\: string\\|null\\}\\>\\|null\\>\\) does not accept array\\<int\\<0, max\\>\\|string, array\\<\'condition\'\\|\'dependent_on\'\\|\'handler_class\'\\|\'handler_path\'\\|int\\<0, max\\>, array\\{condition\\: string\\|null, handler_class\\: string\\|null, handler_path\\: string\\|null, dependent_on\\: string\\|null\\}\\|string\\|null\\>\\>\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$forname$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventTrigger.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$cond\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventsManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$event_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventsManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$handler_class\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/events/VTEventsManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$handler_path\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventsManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$is_active\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTEventsManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'picklistValues\' might not exist on array\\{name\\: \'picklist\', refersTo\\?\\: list\\<string\\>, picklistValues\\?\\: list\\<array\\<string, mixed\\>\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTWSEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'refersTo\' might not exist on array\\{name\\: \'reference\', refersTo\\?\\: list\\<string\\>, picklistValues\\?\\: list\\<array\\<string, mixed\\>\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTWSEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, VTWSFieldType\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTWSEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTWSEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$currency_decimal_separator\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$currency_grouping_separator\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always true\\.$#',
	'identifier' => 'booleanNot.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function number_format expects float, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$separator of function explode expects non\\-empty\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$separator of function implode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rtrim expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$currencySymbolPlacement of static method CurrencyField\\:\\:appendCurrencySymbol\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$decimalSeparator \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CurrencyField\\:\\:\\$conversionRate \\(float\\|int\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CurrencyField\\:\\:\\$currencySymbol \\(string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$number$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/CurrencyField.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Entering…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 6,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DateTimeField\\:\\:__convertToUserFormat\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DateTimeField\\:\\:getDisplayDate\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method DateTimeField\\:\\:convertToDBFormat\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$timezone of class DateTimeZone constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/include/fields/DateTimeField.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'day_type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'holiday_date\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'holiday_name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'holiday_type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Method FR_BusinessDay\\:\\:getRegisteredType\\(\\) should return string\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method FR_BusinessDay\\:\\:isWeeklyHoliday\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/BusinessDay.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/CronDispatcher.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/CronDispatcher.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$column_fields\\.$#',
	'identifier' => 'property.notFound',
	'count' => 16,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$id\\.$#',
	'identifier' => 'property.notFound',
	'count' => 8,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$mode\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property object\\:\\:\\$object_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between \\(float\\|int\\) and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between \\(float\\|int\\) and float\\|int\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'list\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$keys of function array_fill_keys expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function number_format expects float, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$taxname of function getInventorySHTaxPercent expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$taxName of function getInventoryProductTaxValue expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$params might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$query might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$currency_id\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string\\|false might not exist on array\\<string, string\\|null\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$column of method SqlResultIteratorRow\\:\\:get\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getProductBaseCurrency expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$currencySymbol of static method CurrencyField\\:\\:appendCurrencySymbol\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match_all expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between mixed and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$currencyId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/EmailTemplate.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method assign\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 11,
	'path' => __DIR__ . '/include/utils/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method display\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class vtigerCRM_Smarty not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "Smarty_setup\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupid of method GetParentGroups\\:\\:getAllParentGroups\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/GetUserGroups.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getParentRole expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/GetUserGroups.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property CRMEntity\\:\\:\\$update_product_array\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between numeric\\-string\\|null and float\\|int\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' LIMIT \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between 1 and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getCompoundTaxesInfoForInventoryRecord\\(\\) should return array\\<int\\|string, mixed\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset mixed might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of method VtigerInventoryOperation\\:\\:create\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupId of function getDefaultAssigneeEmailIds expects int\\|string, array\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCurrencySymbolandCRate expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getOwnerName expects int\\|string, array\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productId of function addToProductDemand expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productId of function deductFromProductDemand expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$product_id of function updateStk expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getTaxDetailsForProduct expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function nl2br expects string, array\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rtrim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserEmail expects int\\|string, array\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method Import_Reference_Model\\:\\:parse\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityName of static method VtigerWebserviceObject\\:\\:fromName\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function addToProductDemand expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function deductFromProductDemand expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function updateStk expects float\\|int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, float\\|int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class VtigerInventoryOperation constructor expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$cache of method Import_Data_Action\\:\\:transformForImport\\(\\) expects array\\<string, list\\<array\\<string, string\\|null\\>\\>\\>\\|null, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$cache of static method Import_Reference_Model\\:\\:resolve\\(\\) expects array\\<string, list\\<array\\<string, string\\|null\\>\\>\\>\\|null, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of function isRecordExistInDB expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$id of function getAllTaxes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 7,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Unary operation "\\-" on mixed results in an error\\.$#',
	'identifier' => 'unaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$compoundTaxesInfo might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$count might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$description might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$eventName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$keyLabel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$notification_table might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$quan_name might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$statusFieldName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$statusFieldValue might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$where might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/JapaneseHolidays.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:getListQuery\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset non\\-empty\\-string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getEntityId\\(\\) should return int but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getEntityIdByColumns\\(\\) should return int but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function mb_substr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$columns of static method Import_Reference_Model\\:\\:resolveByColumns\\(\\) expects array\\<string, string\\>, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$cache of static method Import_Reference_Model\\:\\:resolveByColumns\\(\\) expects array\\<string, list\\<array\\<string, string\\|null\\>\\>\\>\\|null, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$cache of static method Import_Reference_Model\\:\\:resolveByLabel\\(\\) expects array\\<string, list\\<array\\<string, string\\|null\\>\\>\\>\\|null, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$currentModule$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/ListViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between 0\\|0\\.0\\|string\\|false\\|null and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between int\\|string\\|null and \\(float\\|int\\) results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between int\\|string\\|null and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 5,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between 7 and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between int\\|string and string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between int\\|string\\|null and 7 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between string\\|null and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between string\\|null and int\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:RecurringType\\(\\) has parameter \\$repeat_arr with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:__construct\\(\\) has parameter \\$repeat_arr with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:fromDBRequest\\(\\) has parameter \\$resultRow with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:fromUserRequest\\(\\) has parameter \\$requestArray with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:getDisplayRecurringInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:getRecurringFrequency\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:getRecurringType\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Method RecurringType\\:\\:getUserRecurringInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$index of method vt_DateTime\\:\\:getThismonthDaysbyIndex\\(\\) expects int, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$dayofweek_to_rpt has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$recur_freq has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$recur_type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$reminder has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$repeat_monthby has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$rptmonth_datevalue has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$rptmonth_daytype has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$date might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/RecurringType.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\<" between int\\<1, max\\> and 1 is always false\\.$#',
	'identifier' => 'smaller.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between int\\<min, \\-1\\>\\|int\\<1, max\\> and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between int and \'\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, array\\<int, int\\>\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$action of function getActionid expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerId of function vtws_getOwnerType expects int\\|string, int\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of static method VTCacheUtils\\:\\:lookupFieldInfoByColumn\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Users_Record_Model\\:\\:getInstanceFromPreferenceFile\\(\\) expects int\\|string, int\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$tabid of function isReadPermittedBySharing expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$tabid of function isReadWritePermittedBySharing expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_user_groups might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 14,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_user_parent_role_seq might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 13,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$result might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/UserInfoUtil.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on list\\<array\\<string, mixed\\>\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VTCacheUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method object\\:\\:getWidget\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$data of function hash expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$IsCustomModule \\(bool\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$customFieldTable \\(array\\<int, string\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$popup_fields \\(list\\<string\\>\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$related_tables \\(array\\<string, array\\<int, string\\>\\>\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$table_index \\(string\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$table_name \\(string\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/VtlibUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$table_index on CRMEntity\\|int\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$table_name on CRMEntity\\|int\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method create_export_query\\(\\) on CRMEntity\\|int\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getOrderBy\\(\\) on CRMEntity\\|int\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSortOrder\\(\\) on CRMEntity\\|int\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method transform_export_value\\(\\) on CRMEntity\\|int\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Function setCurrentLanguage not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) invoked with 2 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$cvid of method CustomView\\:\\:getCVAdvFilterSQL\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$cvid of method CustomView\\:\\:getCVStdFilterSQL\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function isPermitted expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tableName of function getAssignedPicklistValues expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function export expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function decimalFormat expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of function getTranslatedString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$roleid of function getAssignedPicklistValues expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$viewId of static method ListViewSession\\:\\:getCurrentPage\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$viewid of function getExportRecordIds expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$excludedRecords of function getSelectedRecords expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$order_by in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$where might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/export.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\#@@\\#\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getFromEmailAddress\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getReplyToEmail\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on string\\|Users_Record_Model\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on string\\|Users_Record_Model\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method isAdminUser\\(\\) on string\\|Users_Record_Model\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function addToCallHistory\\(\\) should return int\\|null but returns int\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getWhereCondition not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addAddress\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_diff expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCampaignAccountIds expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCampaignContactIds expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCampaignLeadIds expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, list\\<string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getTabid expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Users_Record_Model\\:\\:getInstanceFromPreferenceFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewid of method CustomView\\:\\:getModifiedCvListQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ids_list of function getEntityName expects array\\<int\\|string\\>\\|int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, int\\|string\\>\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fieldValue \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$siteURL \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Trying to invoke non\\-falsy\\-string but it might not be a callable\\.$#',
	'identifier' => 'callable.nonCallable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$callerName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_user_parent_role_seq might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$db_status might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldlists might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$mulselresult might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parent_roles might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$receiver might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$result might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$where in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/Accounts.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function array_merge\\(\\) on a separate line has no effect\\.$#',
	'identifier' => 'function.resultUnused',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/actions/TransferOwnership.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/actions/TransferOwnership.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Users_Privileges_Model\\:\\:isPermitted\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/actions/TransferOwnership.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectedIds in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/actions/TransferOwnership.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, string, string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Accounts/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Accounts/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Assets/Assets.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getOwnerName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Assets/Assets.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Assets/Assets.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, array\\{oldValue\\: mixed, currentValue\\: mixed\\}\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'count\\(\\*\\)\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Activity\\:\\:process_list_query1\\(\\) should return array\\{list\\: list\\<array\\<string, mixed\\>\\>, row_count\\: int, next_offset\\: null, previous_offset\\: null\\} but returns array\\{list\\: list\\<non\\-empty\\-array\\<string, string\\>\\>, row_count\\: int\\|null, next_offset\\: null, previous_offset\\: null\\}\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function isPermitted expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_setup_modulevars expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Users\\:\\:retrieve_entity_info\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of function return_name expects array\\<string, string\\|null\\>, array\\<int\\|string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function vtlib_tosingular expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getEntityDelta\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$relatedmodule of function GetRelatedList expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Activity\\:\\:\\$invitee_array \\(array\\<int, int\\|string\\>\\|null\\) does not accept array\\<int, int\\|string\\|null\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 3,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Activity\\:\\:\\$invitee_array \\(array\\<int, int\\|string\\>\\|null\\) does not accept list\\<int\\|string\\|null\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Activity\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, array\\<int\\|string, string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property RecurringType\\:\\:\\$recurringenddate \\(vt_DateTime\\) in empty\\(\\) is not falsy\\.$#',
	'identifier' => 'empty.property',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property vt_DateTime\\:\\:\\$min\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between 24 and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between string and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\:\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$ts on vt_DateTime\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 4,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getCalendarViewSecurityParameter not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$end_timestamp might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$start_timestamp might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/modules/Calendar/Appointment.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset mixed might not exist on array\\<string, Layout\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 8,
	'path' => __DIR__ . '/modules/Calendar/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Appointment\\:\\:readAppointment\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 12,
	'path' => __DIR__ . '/modules/Calendar/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Calendar\\:\\:\\$slices \\(array\\<int\\|string, string\\>\\) does not accept array\\<int\\|string, string\\|null\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Static call to instance method Appointment\\:\\:readAppointment\\(\\)\\.$#',
	'identifier' => 'method.staticCall',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/CalendarCommon.php',
];
$ignoreErrors[] = [
	'message' => '#^Method vt_DateTime\\:\\:get_formatted_date\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/Date.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string and float results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RenderRelatedListUI.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/RenderRelatedListUI.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between int\\<1, max\\> and int\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getRecurringRecordsList\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$recur_freq on RecurringType\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$recur_type on RecurringType\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$recurringdates on RecurringType\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recurObj of static method Calendar_RepeatEvents\\:\\:createRecurringEvents\\(\\) expects RecurringType, RecurringType\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$is_allday \\(bool\\|int\\|string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/RepeatEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/CalendarActions.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getUserNameList\\(\\) on Settings_Groups_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/CalendarUserActions.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getUserNameList\\(\\) on Settings_Roles_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/CalendarUserActions.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/DragDropAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/DragDropAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of method Calendar_SaveAjax_Action\\:\\:getFormattedDateTime\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 13,
	'path' => __DIR__ . '/modules/Calendar/actions/DragDropAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$time of method Calendar_SaveAjax_Action\\:\\:getFormattedDateTime\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 13,
	'path' => __DIR__ . '/modules/Calendar/actions/DragDropAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$result of method Calendar_ExportData_Action\\:\\:outputIcal\\(\\) expects ADORecordSet, ADORecordSet\\|ADORecordSet_empty\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on Settings_Groups_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Calendar_Feed_Action\\:\\:getInviteeNames\\(\\) should return array\\<int\\|string, string\\> but returns array\\<string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Calendar_Feed_Action\\:\\:queryForRecords\\(\\) should return list\\<array\\<string, mixed\\>\\> but returns list\\<array\\<string, mixed\\>\\>\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$activityid of method Calendar_Feed_Action\\:\\:getInviteeNames\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:sanitizeDataWithColumn\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method DateTimeField\\:\\:getDisplayDateTimeValue\\(\\) expects Users\\|null, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Calendar/actions/Feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method DateTimeField\\:\\:getDisplayDateTimeValue\\(\\) expects Users\\|null, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchAgendaEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchAgendaEvents.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date_start\' on array\\<int\\|string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date_start\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'enddate\' on array\\<int\\|string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'endtime\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'recurringenddate\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'time_start\' on array\\<int\\|string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to int\\.$#',
	'identifier' => 'cast.int',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:getNextRecurringDates\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_flip expects array\\<int\\|string\\>, array\\<int, int\\|string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupId of method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:getGroupUsers\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupId of method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:getGroupUsers\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:isUsersGroup\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:isUsersGroup\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of method Calendar_FetchOverlapEventsBeforeSave_Action\\:\\:getUserGroups\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type bool\\|float\\|int\\|string\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'index\\.php\\?module…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currentUserId of method Calendar_Module_Model\\:\\:getSharedType\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getCaledarSharedUsers\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currentUserId of static method Calendar_Module_Model\\:\\:getSharedType\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function ucfirst expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\[Followup\\] \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveFollowupAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveFollowupAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveFollowupAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of method Calendar_SaveAjax_Action\\:\\:getFormattedDateTime\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveFollowupAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$time of method Calendar_SaveAjax_Action\\:\\:getFormattedDateTime\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/SaveFollowupAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getOwnerName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/apis/GetActivities.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Calendar/apis/GetActivities.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentRecordModel in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/apis/GetActivities.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/apis/GetRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:activity_reminder\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method assign\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 27,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method display\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class vtigerCRM_Smarty not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method iCalLastImport\\:\\:setFields\\(\\) expects array\\<string, int\\|string\\>, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of function move_uploaded_file expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "Smarty_setup\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$image_path might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$import_mod_strings might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$last_imported might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$smarty might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$theme might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/iCalImport.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property WebserviceField\\:\\:\\$parentReferenceField\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'activitytype\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'smownerid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'visibility\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getQueryByModuleField\\(\\) on class\\-string\\|object\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Calendar_ListView_Model\\:\\:getQuery\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$advFilterList of method QueryGenerator\\:\\:parseAdvFilterList\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$viewid of static method ListViewSession\\:\\:setSessionQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Record_Model\\:\\:\\$rawData\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'activityid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getBasicLinks\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fields of method QueryGenerator\\:\\:setFields\\(\\) expects array\\<int, string\\>, array\\<int, int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupid of method GetGroupUsers\\:\\:getAllUsersInGroup\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$valueArray of method Calendar_Module_Model\\:\\:getRecordFromArray\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$invitee_array \\(array\\<int, int\\|string\\>\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$invitee_parentid \\(int\\|string\\|false\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$is_allday \\(bool\\|int\\|string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$is_not_invitees_update \\(bool\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$mode \\(string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$reminder_time of method Activity\\:\\:activity_reminder\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$currentModule$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recurringEndDate in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/uitypes/Picklist.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getWebserviceFieldObject\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/uitypes/Time.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getCalendarViewTypes\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/views/ActivityTypeViews.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Calendar_Module_Model\\:\\:getCalendarViewTypesToAdd\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/ActivityTypeViews.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Calendar_Module_Model\\:\\:getVisibleCalendarViewTypes\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/ActivityTypeViews.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currentUserId of static method Calendar_Module_Model\\:\\:getSharedType\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getCaledarSharedUsers\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between Events_Record_Model and Events_Record_Model will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of method Calendar_Edit_View\\:\\:getOverlayHeaderScripts\\(\\) \\(void\\) is used\\.$#',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'eventstatus\' on non\\-empty\\-array\\<string, float\\|int\\|string\\> in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$format of function date expects string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of method Vtiger_Base_Model\\:\\:get\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/SharedCalendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getSharedCalendarGroupsList\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/views/UserCalendarViews.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getCalendarViewTypes\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/ViewTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Calendar_Module_Model\\:\\:getSharedCalendarGroupsList\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/ViewTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Calendar_Module_Model\\:\\:getCalendarViewTypesToAdd\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/ViewTypes.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<mixed\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<div onmouseover\\=…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewid of method CustomView\\:\\:getCustomViewCombo\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$key \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 4,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method PearDatabase\\:\\:pquery\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class EnhancedQueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/modules/Campaigns/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tableName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Campaigns/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabId of method Users_Privileges_Model\\:\\:hasModulePermission\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Contacts/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Users\\:\\:retrieve_entity_info\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Contacts/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Contacts/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$description of function getMergedDescription expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Contacts/ContactsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$to_email of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Contacts/ContactsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'viewname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on 0\\|0\\.0\\|\'\'\\|\'0\'\\|array\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModuleFields\\(\\) on EntityMeta\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\>" between non\\-empty\\-array\\<int, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\|null\\}\\>, condition\\: string\\|null\\}\\> and int results in an error\\.$#',
	'identifier' => 'greater.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getUItype not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between non\\-empty\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between null and \'\' will always evaluate to false\\.$#',
	'identifier' => 'notEqual.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_STATUS_PUBLIC_APPROVE\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_STATUS_PUBLIC_DENY\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 3 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string, non\\-empty\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset mixed might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, list\\<int\\|string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record_id of method CustomView\\:\\:isPermittedCustomView\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getParentRole expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentRolelist in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$stdfilterlist in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$viewname in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class CustomView constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class QueryGenerator constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getListQuery expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewid of method CustomView\\:\\:getModifiedCvListQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$module of method CustomView\\:\\:getModifiedCvListQuery\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "include/ListView/ListView\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$display_empty_home_blocks might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$metriclists in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/ListViewTop.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$moduleModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/actions/Approve.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-array\\<int\\|string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'entitytype\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'viewname\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between int\\<min, 0\\>\\|int\\<2, max\\> and 1 will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CustomView_Record_Model\\:\\:getInstanceById\\(\\) should return CustomView_Record_Model but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CustomView_Record_Model\\:\\:getSortConditions\\(\\) should return list\\<array\\{field\\: string, order\\: \'ASC\'\\|\'DESC\'\\}\\> but returns array\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'enddate\' might not exist on array\\{columnname\\: string\\|null, stdfilter\\: string\\|null, startdate\\?\\: string, enddate\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'startdate\' might not exist on array\\{columnname\\: string\\|null, stdfilter\\: string\\|null, startdate\\?\\: string, enddate\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<0, max\\> might not exist on list\\<string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<0, max\\> on array\\<string, array\\{columns\\: array\\<int\\<0, max\\>, array\\{columnname\\: string, comparator\\: string\\|null, value\\: mixed, column_condition\\: string\\|null\\}\\>, condition\\: string\\|null\\}\\> in empty\\(\\) does not exist\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$cvId of static method CustomView_Record_Model\\:\\:getInstanceById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method CustomView_Record_Model\\:\\:setModule\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getParentRole expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sortConditions of method CustomView_Record_Model\\:\\:filterSortConditionsBySelectableFields\\(\\) expects list\\<array\\{field\\: string, order\\: \'ASC\'\\|\'DESC\'\\}\\>, array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method PearDatabase\\:\\:pquery\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ids_list of function getEntityName expects array\\<int\\|string\\>\\|int\\|string, array\\<int, int\\|string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$filterValue might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentRolelist in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectedFields in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$skipRecords in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users\\:\\:\\$language\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Operation not found…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method emitJSON\\(\\) on CustomerPortal_API_Response\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of method CustomerPortal_API_Abstract\\:\\:authenticatePortalUser\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of class CustomerPortal_API_Request constructor expects array\\<mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$password of method CustomerPortal_API_Abstract\\:\\:authenticatePortalUser\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between CustomerPortal_API_Response\\|null and false will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'account_id\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'faqstatus\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method WebserviceEntityOperation\\:\\:relatedIds\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$current_user of static method CustomerPortal_Utils\\:\\:getAllRecordIds\\(\\) expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of static method VtigerWebserviceObject\\:\\:fromId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of method WebserviceEntityOperation\\:\\:relatedIds\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$support_end_date$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AbstractApi.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'assigned_user_id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'comment_added_from_portal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'commentcontent\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'customer\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'from_portal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'related_to\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isFaqPublished\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function nl2br expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$element of function vtws_create expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of static method VtigerWebserviceObject\\:\\:fromId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/AddComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ChangePassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$username on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ChangePassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$password of method CustomerPortal_API_Abstract\\:\\:authenticatePortalUser\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ChangePassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'default\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'editable\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'label\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'picklistValues\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DescribeModule.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method CustomerPortal_API_Abstract\\:\\:relatedRecordIds\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isFaqPublished\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function base64_encode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$parentModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' is not accessible\\.\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\=\\\\\'\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\<string\\>\\|string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and 100 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'count\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$search of static method CustomerPortal_Utils\\:\\:str_replace_last\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\|string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ExportRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mime\' on array\\{0\\: int\\<0, max\\>, 1\\: int\\<0, max\\>, 2\\: int, 3\\: string, mime\\: string, channels\\?\\: int, bits\\?\\: int\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchCompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and int results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'current\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 6,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'previous\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to int\\.$#',
	'identifier' => 'cast.int',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of static method CustomerPortal_Utils\\:\\:isOwnerType\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of static method CustomerPortal_Utils\\:\\:isReferenceType\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method CustomerPortal_FetchHistory\\:\\:fetchLabelForUserId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method CustomerPortal_API_Abstract\\:\\:relatedRecordIds\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of function vtws_history_entityIdHelper expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$modulename of static method ModTracker\\:\\:isTrackingEnabledForModule\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerId of function vtws_getOwnerType expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_getWebserviceEntityId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CustomerPortal_FetchHistory\\:\\:resolveReferences\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_getName expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchLabelFields.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'imagedata\' might not exist on array\\{imagetype\\: string, imagedata\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'imagetype\' might not exist on array\\{imagetype\\: string, imagedata\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_retrieve expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of static method CustomerPortal_Utils\\:\\:getImageDetails\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'widgets\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'description\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'ticketstatus\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function sizeof expects array\\|Countable, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'array.invalidKey',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecentRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Method CustomerPortal_FetchRecord\\:\\:processRetrieve\\(\\) should return array\\<string, mixed\\> but returns array\\<string, mixed\\>\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\|string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of static method VtigerWebserviceObject\\:\\:fromId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' is not accessible\\.\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\=\\\\\'\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\<string\\>\\|string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'count\' might not exist on array\\<string, mixed\\>\\|non\\-empty\\-string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$search of static method CustomerPortal_Utils\\:\\:str_replace_last\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtoupper expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\|string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 9,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$orderBy \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'label\' might not exist on array\\{\\}\\|array\\{label\\: non\\-falsy\\-string, id\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedModule of static method CustomerPortal_Utils\\:\\:getRelatedModuleLabel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isFaqPublished\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\|string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of static method VtigerWebserviceObject\\:\\:fromId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$prentModule$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$relatedEmailIds$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$attachmentIds in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchShortcuts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchShortcuts.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'array.invalidKey',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchShortcuts.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' LIMIT \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' ORDER BY \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Settings_Utils\\:\\:getDefaultMode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\|string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_query_related expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$relatedLabel of function vtws_query_related expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$user of function vtws_query_related expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FilterRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ForgotPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$password might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/ForgotPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with array\\{code\\: int\\|string, message\\: string\\}\\|null will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:insertintonotesrel\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'refersTo\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'serviceid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'size\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_update expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, non\\-empty\\-array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_create expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_retrieve expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:getActiveFields\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleActive\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleRecordCreatable\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CustomerPortal_Utils\\:\\:isModuleRecordEditable\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function vtws_recordExists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method CustomerPortal_API_Abstract\\:\\:isRecordAccessible\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method Contacts\\:\\:save_related_module\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityId of static method VtigerWebserviceObject\\:\\:fromId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CRMEntity\\:\\:uploadAndSaveFile\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$file_details of method CRMEntity\\:\\:uploadAndSaveFile\\(\\) expects array\\{name\\: string, type\\: string, tmp_name\\: string, error\\: int, size\\: int, original_name\\?\\: string\\|null\\}, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$attachmentType of method CRMEntity\\:\\:uploadAndSaveFile\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function htmlspecialchars_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SearchFaqs.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldname of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SearchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stripos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SearchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SearchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/SearchRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Contacts\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/UpdateLoginDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with array\\{code\\: int\\|string, message\\: string\\}\\|null will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\|false\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<int\\|string, mixed\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on list\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mandatory\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on array\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of static method CustomerPortal_Utils\\:\\:isViewable\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function base64_encode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_getName expects Users, Users\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between string\\|null and 4 will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in include_once\\(\\) "libraries/Smarty/libs/sysplugins/smarty_security\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'includeOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/include.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ts of method vt_DateTime\\:\\:setDateTime\\(\\) expects int\\|string\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Dailyreports/Dailyreports.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Dailyreports\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Dailyreports/Dailyreports.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$name$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Dailyreports/DailyreportsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ts of method vt_DateTime\\:\\:setDateTime\\(\\) expects int\\|string\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/Dailyreports/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Dailyreports/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and list\\<string\\>\\|false results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$notesId of static method Documents_AuditLogger\\:\\:logCreate\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$notesId of static method Documents_AuditLogger\\:\\:logFileReplace\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$notesId of static method Documents_FileHasher\\:\\:computeAndSave\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of static method Documents_TextExtractor\\:\\:indexRecord\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/Documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/actions/DownloadVersion.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/apis/FolderAPI.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, array\\|float\\|int\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/EditRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method Documents_Folder_Model\\:\\:getInstanceByArray\\(\\) expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$dbconfig might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/schema/reindex_documents.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/utils/ComplianceChecker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, \'strval\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/utils/ComplianceChecker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int\\<0, max\\>, int\\|string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/views/EditAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<\\-1023, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/views/FilePreview.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$encoding of function html_entity_decode expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/views/FilePreview.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Module_Model\\:\\:getTemplateData\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/EmailTemplates/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$att_details on an unknown class Webmails\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$mbox on an unknown class MailBox\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method loadMail\\(\\) on an unknown class Webmails\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class MailBox not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class Webmails not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fileName of function sanitizeUploadFileName expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function imap_base64 expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function imap_qprint expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$message_num of function imap_fetchbody expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$section of function imap_fetchbody expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$file_details \\(array\\<string, mixed\\>\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "modules/Webmails/MailBox\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "modules/Webmails/MailParse\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "modules/Webmails/Webmails\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between string and \\-1 will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$insertion_mode$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$insertion_mode might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/Emails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fread expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/actions/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<\\-1023, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/actions/DownloadFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Email ids are…\' and list results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$first_email might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$from_email_field might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$idname might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$method might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$password might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$second_email might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$server might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tablename might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$username might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/models/Mailer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$fieldValues of function getEntityFieldNameDisplay expects array\\<string, mixed\\>, array\\<int\\|string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$imap of function imap_append expects IMAP\\\\Connection, IMAP\\\\Connection\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$parent_type of function getMergedDescription expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Emails/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 9,
	'path' => __DIR__ . '/modules/Emails/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/views/MassSaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$accessToken of method Google_Client\\:\\:setAccessToken\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$scopes of method Google_Client\\:\\:setScopes\\(\\) expects array, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Connector\\:\\:getGoogleEventCalendarMap\\(\\) expects Users_Record_Model, Users_Record_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of method Google_Calendar_Connector\\:\\:putGoogleEventCalendarMap\\(\\) expects Users_Record_Model, Users_Record_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$entry on SimpleXMLElement\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method registerXPathNamespace\\(\\) on SimpleXMLElement\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function simplexml_load_string expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$data of function xml_parse_into_struct expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'host\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method fetch_array\\(\\) on PearDatabase\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method pquery\\(\\) on PearDatabase\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$code of method Google_Oauth2_Connector\\:\\:exchangeCodeForToken\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$token of method Google_Oauth2_Connector\\:\\:setToken\\(\\) expects array\\{access_token\\: array\\{access_token\\: string, token_type\\: string, expires_in\\: int, created\\: int, scope\\?\\: string, id_token\\?\\: string\\}\\|null, refresh_token\\: string\\}, array\\{access_token\\: non\\-empty\\-array\\<string, mixed\\>, refresh_token\\: non\\-empty\\-string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$token of method Google_Oauth2_Connector\\:\\:storeToken\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Oauth2.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to private property \\$assignToChangedRecords of parent class vtigerCRMHandler\\.$#',
	'identifier' => 'property.private',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/handlers/Vtiger.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Google_Vtiger_Handler\\:\\:getGroupIds\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/handlers/Vtiger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$groupIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/handlers/Vtiger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/handlers/Vtiger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Google/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Google_Oauth2_Connector\\:\\:getHttpClient\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on string\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on string\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userObject of static method Users_Record_Model\\:\\:getInstanceFromUserObject\\(\\) expects Users, Users\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/views/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$focusId of method ServiceContracts\\:\\:updateHelpDeskRelatedTo\\(\\) expects int\\|string, int\\|list\\<int\\|string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$focusId of method ServiceContracts\\:\\:updateServiceContractState\\(\\) expects int\\|string, int\\|list\\<int\\|string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ticketid of function getTicketComments expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(array\\{list\\: list\\<array\\<string, string\\|null\\>\\>, row_count\\: int\\|null, next_offset\\: null, previous_offset\\: null\\}\\) of method HelpDesk\\:\\:process_list_query\\(\\) should be compatible with return type \\(array\\{list\\: list\\<static\\(CRMEntity\\)\\>, row_count\\: int, next_offset\\: int, previous_offset\\: int\\}\\) of method CRMEntity\\:\\:process_list_query\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{0\\?\\: string, 1\\?\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDeskHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$to_email of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDeskHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$from_name of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDeskHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$from_email of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDeskHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function escapeSlashes expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/dashboards/OpenTickets.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and 0\\|0\\.0\\|array\\{\\}\\|string\\|false\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isToDoPermittedBySharing expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Home/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Class Vtiger_Dashboard_View referenced with incorrect case\\: Vtiger_DashBoard_View\\.$#',
	'identifier' => 'class.nameCase',
	'count' => 1,
	'path' => __DIR__ . '/modules/Home/views/DashBoard.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:importRecord\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'status\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'userid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 8,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string\\|null on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Expression "\\$fieldData\\[\'eventstatus\'\\] \\=\\= \\$fieldData\\[\'taskstatus\'\\]" on a separate line does not do anything\\.$#',
	'identifier' => 'expr.resultUnused',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Expression "\\$fieldData\\[\'taskstatus\'\\] \\=\\= \\$fieldData\\[\'eventstatus\'\\]" on a separate line does not do anything\\.$#',
	'identifier' => 'expr.resultUnused',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Import_Data_Action\\:\\:getDefaultFieldValues\\(\\) should return array\\<mixed\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset mixed might not exist on array\\<mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_slice expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_revise expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, non\\-empty\\-array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_update expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, non\\-empty\\-array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_create expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldname of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$lockInfo of static method Import_Utils_Helper\\:\\:showImportLockedError\\(\\) expects array\\<int\\|string, string\\|null\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class CustomView constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class QueryGenerator constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityFieldNames expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getTabid expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method CRMEntity\\:\\:updateMissingSeqNumber\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method Import_Lock_Action\\:\\:isLockedForModule\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method PearDatabase\\:\\:pquery\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabId of method Users_Privileges_Model\\:\\:hasModuleActionPermission\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Users_Privileges_Model\\:\\:getInstanceById\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function getValidDBInsertDateTimeValue expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<VTEntityData\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$assignToUserId of static method Import_Utils_Helper\\:\\:hasAssignPrivilege\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldValues of function getFullNameFromArray expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CustomView\\:\\:getViewIdByName\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of static method Import_Lock_Action\\:\\:lock\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects Users\\|null, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, html given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 9,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$column_fields \\(array\\<string, mixed\\>\\|TrackableObject\\) does not accept array\\<mixed\\>\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Import_Data_Action\\:\\:\\$entitydata \\(list\\<VTEntityData\\>\\|null\\) does not accept array\\<mixed, mixed\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$picklistDetails might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of static method Import_Utils_Helper\\:\\:getDbTableName\\(\\) expects Users\\|Users_Record_Model, Vtiger_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/ExportHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function array_key_exists expects array, array\\<int\\|string, string\\|null\\>\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/ExportHistory.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between string and 10\\|\\(non\\-falsy\\-string&numeric\\-string\\) results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'importid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rowData of static method Import_Queue_Action\\:\\:getImportInfoFromResult\\(\\) expects array\\<int\\|string, string\\|null\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Users\\:\\:\\$id \\(int\\|string\\|null\\) does not accept int\\|string\\|Users\\|Users_Record_Model\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Queue.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'size\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'id\' might not exist on array\\{id\\: string, module\\: string\\|null, field_mapping\\: mixed, default_values\\: mixed, merge_type\\: string\\|null, merge_fields\\: mixed, user_id\\: string, status\\: string\\|null, \\.\\.\\.\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$error_code of static method Import_Utils_Helper\\:\\:fileUploadErrorMessage\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function is_uploaded_file expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of function move_uploaded_file expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fgetcsv expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fputcsv expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$uploadedFileName of static method Import_Utils_Helper\\:\\:neutralizeAndMoveFile\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$current_user$#',
	'identifier' => 'variable.undefined',
	'count' => 8,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Import_HistoryView_Model\\:\\:getImportStatusCount\\(\\) should return array\\<string, int\\> but returns array\\<string, int\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/HistoryView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$moduleName of static method Import_HistoryView_Model\\:\\:getImportStatusCount\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/HistoryView.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$advFilterList of method EnhancedQueryGenerator\\:\\:parseAdvFilterList\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method EnhancedQueryGenerator\\:\\:getOrderByColumn\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method QueryGenerator\\:\\:addWhereField\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method PearDatabase\\:\\:pquery\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class EnhancedQueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class ListViewController constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, string\\|null\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Map.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\>" between int\\<1, max\\> and 0 is always true\\.$#',
	'identifier' => 'greater.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Map.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method PearDatabase\\:\\:sql_escape_string\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/models/Map.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$data of method PearDatabase\\:\\:updateBlob\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Map.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Map.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, string\\|null\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Import_Reference_Model\\:\\:getCacheColumns\\(\\) should return array\\<string, list\\<string\\>\\> but returns array\\<non\\-empty\\-array\\<mixed\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$fieldGroups of static method Import_Reference_Model\\:\\:matchLabel\\(\\) expects list\\<list\\<string\\>\\>, array\\{non\\-empty\\-array\\<mixed\\>\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$fieldGroups of static method Import_Reference_Model\\:\\:matchLabel\\(\\) expects list\\<list\\<string\\>\\>, non\\-empty\\-list\\<array\\{mixed\\}\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$entityIdField \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$tableName \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/models/Reference.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between 1 and 1 will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fgetcsv expects resource, bool\\|resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method Import_CSVReader_Reader\\:\\:cleanUpCsvValue\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always true\\.$#',
	'identifier' => 'booleanOr.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/CSVReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function htmlspecialchars_decode expects string, bool\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function mb_convert_encoding expects array\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$string of function iconv expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$newField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/readers/FileReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match_all expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Import/readers/VCardReader.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(void\\) of method Import_List_View\\:\\:getPageCount\\(\\) should be compatible with return type \\(total\\) of method Vtiger_Popup_View\\:\\:getPageCount\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined static method Import_Map_Model\\:\\:updateMap\\(\\)\\.$#',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method deleteFile\\(\\) on Import_FileReader_Reader\\|Import_ICSReader_Reader\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getErrorMessage\\(\\) on Import_FileReader_Reader\\|Import_ICSReader_Reader\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getNumberOfRecordsRead\\(\\) on Import_FileReader_Reader\\|Import_ICSReader_Reader\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getStatus\\(\\) on Import_FileReader_Reader\\|Import_ICSReader_Reader\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method read\\(\\) on Import_FileReader_Reader\\|Import_ICSReader_Reader\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'id\' might not exist on array\\{id\\: string, module\\: string\\|null, field_mapping\\: mixed, default_values\\: mixed, merge_type\\: string\\|null, merge_fields\\: mixed, user_id\\: string, status\\: string\\|null, \\.\\.\\.\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'module\' might not exist on array\\{id\\: string, module\\: string\\|null, field_mapping\\: mixed, default_values\\: mixed, merge_type\\: string\\|null, merge_fields\\: mixed, user_id\\: string, status\\: string\\|null, \\.\\.\\.\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\<int\\|string, bool\\|string\\>\\|bool\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$importInfo of class Import_Data_Action constructor expects array\\{id\\: string, module\\: string\\|null, field_mapping\\: mixed, default_values\\: mixed, merge_type\\: string\\|null, merge_fields\\: mixed, user_id\\: string, status\\: string\\|null, \\.\\.\\.\\}, array\\{id\\: string, module\\: string\\|null, field_mapping\\: mixed, default_values\\: mixed, merge_type\\: string\\|null, merge_fields\\: mixed, user_id\\: string, status\\: string\\|null, \\.\\.\\.\\}\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$saveMapping might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property VTEmailTask\\:\\:\\$methodName\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Workflow\\:\\:\\$summary\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method SetFetchMode\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$profileid of function insertProfile2field expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserPrivilegesfile expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserSharingPrivilegesfile expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$workflowId of method VTTaskManager\\:\\:createTask\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Install/models/InitSchema.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \\-\\> \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method fetchRow\\(\\) on ADORecordSet\\|true\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\<" between \'output_buffering\' and \'4096\' is always false\\.$#',
	'identifier' => 'smaller.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dir_handle of function readdir expects resource\\|null, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stripos expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$option of function ini_get expects string, false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtoupper expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$version1 of function version_compare expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$mysql_server_version might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\:\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between \'\' and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between string and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'authentication_key\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'currency_code\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'currency_symbol\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'default_language\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'password\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'root_directory\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'site_URL\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/actions/GetTaxes.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$info might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/actions/GetTaxes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function number_format expects float, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Charges.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$chargeRecordModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Charges.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset 0 to list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 5,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between float and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and float results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between mixed and float results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'_percentage\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<int\\|string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 3,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'amount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'chargesAndItsTaxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'compoundon\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'deductTaxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'deductTaxesTotalAmount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discountTotal_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_amount_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_percentage_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'discount_type_final\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hdnSubTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'key\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'list\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'percentage\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'preTaxTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sh_taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'shipping_handling_charge\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'shtax_totalamount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tax_totalamount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxtype\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'totalAfterDiscount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 17,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getPricesForProducts expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCurrencySymbolandCRate expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of method Vtiger_Base_Model\\:\\:get\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of method Vtiger_Base_Model\\:\\:set\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$keys of function array_fill_keys expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getTaxDetailsForProduct expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordIdsList of static method Products_Record_Model\\:\\:getProductsImageDetails\\(\\) expects list\\<int\\|string\\>\\|false, non\\-empty\\-list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$decimals of function number_format expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$product_ids of function getPricesForProducts expects array\\<int\\|string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$col of method PearDatabase\\:\\:query_result\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$fieldname of function getFieldVisibilityPermission expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$mode of function getAllTaxes expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 27,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array\\{hdnSubTotal\\: numeric\\-string, discount_type_final\\: mixed\\} and \'amount\' will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Unary operation "\\-" on string results in an error\\.$#',
	'identifier' => 'unaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$purchaseCost$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$taxType might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$totalAfterDiscount might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/TaxRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/TaxRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/TaxRegion.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$regionModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/models/TaxRegion.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between mixed and float results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 4,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'deductTaxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxtype\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$parentRecordModel of method Inventory_Record_Model\\:\\:setParentRecordData\\(\\) expects Accounts_Record_Model\\|Contacts_Record_Model\\|Potentials_Record_Model\\|Vendors_Record_Model, Vtiger_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$productRecordModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/ProductsPopup.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' AND crmid \\= \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Inventory_Record_Model\\:\\:getPDFFileName\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fields of method QueryGenerator\\:\\:setFields\\(\\) expects array\\<int, string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SubProductsPopup.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(void\\) of method Inventory_SubProductsPopup_View\\:\\:getPageCount\\(\\) should be compatible with return type \\(total\\) of method Vtiger_Popup_View\\:\\:getPageCount\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SubProductsPopup.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'test/product/\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Vtiger_InventoryPDFController\\:\\:loadRecord\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of function getModuleSequenceNumber expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$_REQUEST in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/Invoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/Invoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between \\(float\\|int\\) and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/InvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/InvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/InvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getCurrentValue\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/InvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getOldValue\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Invoice/InvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/Leads.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and 0\\|0\\.0\\|array\\{\\}\\|string\\|false\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'count\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'industryvalue\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'leadsourcevalue\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'leadstatusvalue\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'time\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_convertlead expects array\\{leadId\\: string, assignedTo\\?\\: string, transferRelatedRecordsTo\\?\\: string, imageAttachmentId\\?\\: mixed, entities\\: array\\<string, array\\<string, mixed\\>\\>\\}, array\\{transferRelatedRecordsTo\\: mixed, assignedTo\\: string, leadId\\: string, imageAttachmentId\\: mixed, entities\\?\\: non\\-empty\\-array\\{Accounts\\?\\: non\\-empty\\-array, Contacts\\?\\: non\\-empty\\-array, Potentials\\?\\: non\\-empty\\-array\\}\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/views/SaveConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Leads/views/SaveConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/views/SaveConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#7 \\$user of function vtws_convertlead expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/views/SaveConvertLead.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/MailManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$mailuid$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/MailManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$referenceModuleEntityFieldsArray might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/MailManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Constructor of class MailManager_Relate_Action has an unused parameter \\$foractionid\\.$#',
	'identifier' => 'constructor.unusedParameter',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ids_list of function getEntityName expects array\\<int\\|string\\>\\|int\\|string, array\\<int, int\\|string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$sourceModule of function relateEntities expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$recordModel \\(Vtiger_Record_Model\\) of method MailManager_Relate_Action\\:\\:__SaveAttachements\\(\\) should be compatible with parameter \\$basefocus \\(CRMEntity\\) of method Vtiger_MailScannerAction\\:\\:__SaveAttachements\\(\\)$#',
	'identifier' => 'method.childParameterType',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Upload.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of function move_uploaded_file expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Upload.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$currentModule$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/actions/Upload.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/connectors/Connector.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' LIKE \\\\\'%%\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between string and 1024 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between string and 1048576 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, mixed\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset \'attachments\' to list\\<array\\<string, mixed\\>\\>\\|string\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function round expects float\\|int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$fromEmail$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$message of method Encryption\\:\\:decrypt\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Mailbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method free\\(\\) on ADORecordSet\\|ADORecordSet_empty\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fread expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Message.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:close\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Abstract.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$folder of static method MailManager_Connector_Connector\\:\\:connectorWithModel\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Abstract.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'basefield\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'field\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'field_value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'module_id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'record\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'record_label\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of method Vtiger_Base_Model\\:\\:get\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$moduleLabel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:folderMails\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:getFolderList\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:searchMails\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Mailer\\:\\:\\$Signature\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:markMailRead\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:markMailUnread\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:moveMail\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:openMail\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:updateFolder\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on array\\<int, array\\{filename\\: string\\|null, data\\: string\\|false\\|null, size\\?\\: string, path\\?\\: string, attachid\\?\\: string\\|null\\}\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$mUsername on MailManager_Mailbox_Model\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$name of method PHPMailer\\:\\:addAttachment\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$parent_type of function getMergedDescription expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$body might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$relateto might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 5,
	'path' => __DIR__ . '/modules/MailManager/views/Mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$params of method PearDatabase\\:\\:pquery\\(\\) expects array\\<mixed\\>\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$emailFields might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$emailFieldsInfo might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recipientPrefModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recipientPrefs might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method MailManager_Connector_Connector\\|MailManager_Draft_Model\\:\\:openMail\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Empty array passed to foreach\\.$#',
	'identifier' => 'foreach.emptyArray',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'module\' might not exist on array\\{record\\: int\\|string\\|null, module\\: string\\|null, label\\: string\\|null, detailviewlink\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 9,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_flip expects array\\<int\\|string\\>, array\\<string, string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of method Vtiger_Base_Model\\:\\:set\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$wsId of method MailManager_Relation_View\\:\\:lookupRelModuleRecords\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$minutes \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$companyName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$mail might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$name might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$searchFields might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$currentVersion might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string\\|null and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$description on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$executionCondition on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$filtersavedinnew on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 4,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$moduleName on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$test on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 4,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always true\\.$#',
	'identifier' => 'booleanNot.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'0\' on array\\{array\\{array\\{columnname\\: \'vtiger_email_track…\', comparator\\: \'n\', value\\: \'\'\\}\\}\\} in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method VTWorkflowManager\\:\\:newWorkflow\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object of function get_object_vars expects object, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getBlockId expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of static method ModTrackerUtils\\:\\:modTrac_changeModuleVisibility\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskId of method VTTaskManager\\:\\:deleteTask\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskId of method VTTaskManager\\:\\:retrieveTask\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$workflow of method VTWorkflowManager\\:\\:save\\(\\) expects Workflow, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$workflowId of method VTTaskManager\\:\\:createTask\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$active \\(bool\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$executeImmediately \\(bool\\) does not accept int\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$id \\(int\\|string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$summary \\(string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$workflowId \\(int\\|string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/540_to_600RC.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, string\\|null\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\(\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'groupid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'joincondition\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'operation\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$description on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$filtersavedinnew on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$moduleName on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$test on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of static method PBXManager_Record_Model\\:\\:lookUpRelatedWithNumber\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method VTWorkflowManager\\:\\:newWorkflow\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object of function get_object_vars expects object, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getBlockId expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskId of method VTTaskManager\\:\\:deleteTask\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$workflow of method VTWorkflowManager\\:\\:save\\(\\) expects Workflow, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$active \\(bool\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$executeImmediately \\(bool\\) does not accept int\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$id \\(int\\|string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$summary \\(string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Property VTEmailTask\\:\\:\\$workflowId \\(int\\|string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$actionId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$activityIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$callstatus might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$incominglinkLabel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$moduleName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$userId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/600_to_610.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'synctrackerid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/610_to_620.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addPickListValues\\(\\) on Settings_Picklist_Module_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/620_to_630.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method updateSequence\\(\\) on Settings_Picklist_Module_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/620_to_630.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/650_to_660.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string\\|null and 11 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_Vtiger_Module_Model\\:\\:getModulesList\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'columnindex\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'cvid\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'include\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tag\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tag_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tagger_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'userid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$description on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$name on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$test on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method save\\(\\) on Settings_LayoutEditor_Field_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_LayoutEditor_Field_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 4 does not exist on array\\{\'description\', \'description\', 1\\}\\|array\\{\'potentialname\', \'projectname\', 0\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$cvId of static method CustomView_Record_Model\\:\\:getInstanceById\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Vtiger_Functions\\:\\:getUserSpecificTableName\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getBlockId expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$workflow of method VTWorkflowManager\\:\\:save\\(\\) expects Workflow, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 44,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$emailFieldIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$otherBlockId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectedFieldKeys might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pop is passed by reference, so it expects variables only\\.$#',
	'identifier' => 'argument.byRef',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function arsort expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function asort expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Settings_MenuEditor_Module_Model\\:\\:addModuleToApp\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$arrays of function array_merge expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/710_to_711.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/711_to_720.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/720_to_730.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserPrivilegesfile expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/720_to_730.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserSharingPrivilegesfile expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/720_to_730.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$columnname_old might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/735_to_736.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tablename_old might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/735_to_736.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/736_to_737.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/736_to_737.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/736_to_7381.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/736_to_7381.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/738_to_7381.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/738_to_7381.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$deletedparentId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Migration/schema/739_to_740.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\(\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'fieldname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'groupid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'joincondition\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'operation\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/views/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/Mobile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/Mobile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stripos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of class Mobile_API_Request constructor expects array\\<mixed\\>\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'error\' might not exist on array\\{success\\: false, result\\?\\: mixed, error\\?\\: array\\{code\\: int\\|string, message\\: string\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api.test.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'result\' might not exist on array\\{success\\: true, result\\?\\: mixed, error\\?\\: array\\{code\\: int\\|string, message\\: string\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api.test.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mobile_API_TestController\\:\\:\\$URL is never written, only read\\.$#',
	'identifier' => 'property.onlyRead',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.test.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Operation not found…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.v1.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sessionid of static method Mobile_API_Session\\:\\:init\\(\\) expects string\\|false\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.v1.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/modules/Mobile/api.v1.php',
];
$ignoreErrors[] = [
	'message' => '#^Unsafe usage of new static\\(\\)\\.$#',
	'identifier' => 'new.static',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api.v1.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with array\\{code\\: int\\|string, message\\: string\\}\\|null will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/Response.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of static method HTTP_Session\\:\\:start\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/Session.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method HTTP_Session\\:\\:destroy\\(\\) invoked with 1 parameter, 0 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/Session.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'assigned_user_id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/AddRecordComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/AddRecordComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/AddRecordComment.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$alertid of method Mobile_WS_AlertDetailsWithMessage\\:\\:getAlertDetails\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/AlertDetailsWithMessage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$alertid of static method Mobile_WS_AlertModel\\:\\:modelWithId\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/AlertDetailsWithMessage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Controller.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$defvalue$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Controller.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/DeleteRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/DeleteRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/DeleteRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Describe.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'default\' might not exist on array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\: non\\-empty\\-array\\<\'groups\'\\|\'users\'\\|int\\<0, max\\>, array\\<int\\|string, string\\>\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Describe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Describe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Describe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method CustomView_Record_Model\\:\\:getAllByGroup\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleFilters.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleFilters.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_user might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleFilters.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{0\\?\\: string, 1\\?\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userObject of static method Users_Record_Model\\:\\:getInstanceFromUserObject\\(\\) expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$moduleName of method Mobile_WS_FetchModuleOwners\\:\\:getGroups\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$moduleName of method Mobile_WS_FetchModuleOwners\\:\\:getUsers\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModuleOwners.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Mobile_WS_LoginAndFetchModules\\:\\:getListing\\(\\) expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_retrieve expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Mobile_WS_FetchRecord\\:\\:fetchRecordLabelForId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method Mobile_WS_Utils\\:\\:detectFieldnamesToResolve\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Mobile_WS_FetchRecord\\:\\:resolveRecordValues\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordid of method Mobile_WS_FetchRecord\\:\\:detectModuleName\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_getWebserviceEntityId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$method of function method_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_getName expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_retrieve expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method Vtiger_RelationListView_Model\\:\\:getInstance\\(\\) invoked with 4 parameters, 2\\-3 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'labelFields\' on array\\{label\\: string, name\\: string, createable\\: bool, updateable\\: bool, deleteable\\: bool, retrieveable\\: bool, fields\\: array\\<int, array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\>, idPrefix\\: string, \\.\\.\\.\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'record\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$column_fields on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'default\' might not exist on array\\{name\\: string, value\\: mixed, label\\: string, uitype\\: int\\|string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'type\' might not exist on array\\{name\\: string, value\\: mixed, label\\: string, uitype\\: int\\|string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, \\.\\.\\.\\}\\|array\\{name\\: string, value\\: mixed, label\\: string, uitype\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'type\' on array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\} in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method Mobile_WS_Utils\\:\\:fixDescribeFieldInfo\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordid of method Mobile_WS_FetchRecord\\:\\:detectModuleName\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$resultRecord of method Mobile_WS_FetchRecordWithGrouping\\:\\:transformRecordWithGrouping\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method Mobile_WS_FetchRecordWithGrouping\\:\\:transformRecordWithGrouping\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method setUser\\(\\) on Mobile_WS_AlertModel\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$alertid of static method Mobile_WS_AlertModel\\:\\:modelWithId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method Mobile_WS_FetchRecordsWithGrouping\\:\\:fetchAlertRecords\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method Mobile_WS_FetchRecordsWithGrouping\\:\\:fetchRecordsWithId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Mobile_WS_Utils\\:\\:getEntityModuleWSId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$alert of method Mobile_WS_FetchRecordsWithGrouping\\:\\:fetchAlertRecords\\(\\) expects Mobile_WS_AlertModel, Mobile_WS_AlertModel\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$idlist of method Mobile_WS_FetchRecordsWithGrouping\\:\\:fetchRecordsWithId\\(\\) expects list\\<string\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between array\\<mixed\\>\\|null and false will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, mixed\\>\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'label\' might not exist on array\\{\\}\\|array\\{label\\: non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/FetchReferenceRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Mobile_WS_FetchRecord\\:\\:fetchRecordLabelForId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Mobile_WS_History\\:\\:fetchResolvedValueForId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items of method Mobile_WS_History\\:\\:resolveReferences\\(\\) expects array\\<int\\|string, array\\<string, mixed\\>\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_history expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pop expects array, list\\<array\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class CustomView constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method CustomView\\:\\:getViewId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$start of static method Mobile_WS_PagingModel\\:\\:modelWithPageStart\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|SqlResultIterator\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$criterias of static method Mobile_WS_SearchFilterModel\\:\\:modelWithCriterias\\(\\) expects array\\<string, mixed\\>\\|false, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|SqlResultIterator\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user_name of method Users\\:\\:retrieve_user_id\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user_password of method Users\\:\\:doLogin\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'modules\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/LoginAndFetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pop expects array, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$query of function vtws_query expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rtrim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Query.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/QueryWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'query\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, array\\{CRMEntity, non\\-falsy\\-string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stripos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getTabid expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getTabid expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sourceModule of static method Mobile_WS_Utils\\:\\:getRelatedFunctionHandler\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$wsrecordid of static method Mobile_WS_Utils\\:\\:detectModulenameFromRecordId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$offset of function substr expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$targetModule of static method Mobile_WS_Utils\\:\\:getRelatedFunctionHandler\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/RelatedRecordsWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_update expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, non\\-empty\\-array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_create expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_retrieve expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function vtws_recordExists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_retrieve expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_update expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of function vtws_create expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SaveRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pop expects array, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_describe expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method Mobile_WS_FetchRecordWithGrouping\\:\\:cachedEntityFieldnames\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method Mobile_WS_Utils\\:\\:querySecurityFromSuffix\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string1 of function strcasecmp expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$current_user of static method Mobile_WS_Utils\\:\\:querySecurityFromSuffix\\(\\) expects Users, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method Mobile_WS_FetchRecordWithGrouping\\:\\:transformRecordWithGrouping\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<array\\<string, mixed\\>\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Mobile/api/ws/SyncModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mobile_WS_TaxByType\\:\\:getCharges\\(\\) should return array\\<mixed\\>\\|false but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/TaxByType.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method Mobile_WS_TaxByType\\:\\:getCharges\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/TaxByType.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taxType of method Mobile_WS_TaxByType\\:\\:getTaxDetails\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/TaxByType.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$callduration on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$date_format on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$email1 on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$first_name on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$hour_format on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$is_admin on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$last_name on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$othereventduration on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$time_zone on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$user_name on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/UserInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:create_list_query\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mobile_WS_Utils\\:\\:salutationValues\\(\\) should return list\\<array\\{value\\: string, label\\: string\\}\\> but returns list\\<array\\{value\\: string\\|null, label\\: string\\|null\\}\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'picklistValues\' might not exist on array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'uitype\' might not exist on array\\{name\\: \'salutationtype\', label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'uitype\' might not exist on array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\|string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$uitype of static method Mobile_WS_Utils\\:\\:fixUIType\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$describeInfo by\\-ref type of method Mobile_WS_Utils\\:\\:fixDescribeFieldInfo\\(\\) expects array\\{label\\: string, name\\: string, createable\\: bool, updateable\\: bool, deleteable\\: bool, retrieveable\\: bool, fields\\: array\\<int, array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\>, idPrefix\\: string, \\.\\.\\.\\}, array\\{label\\: string, name\\: string, createable\\: bool, updateable\\: bool, deleteable\\: bool, retrieveable\\: bool, fields\\: non\\-empty\\-array\\<int, array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\<string, string\\>\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\}\\>, idPrefix\\: string, \\.\\.\\.\\} given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewid of method CustomView\\:\\:getModifiedCvListQuery\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/Filter.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between int\\<1, max\\>\\|non\\-falsy\\-string and int results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/Paging.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between int\\|string and int results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/Paging.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between int\\|string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/Paging.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between int\\<1, max\\>\\|string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/Paging.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/alerts/EventsOfMineToday.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/alerts/PendingTicketsOfMine.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/alerts/ProjectTasksOfMine.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$id on Users\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/ws/models/alerts/Projects.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getError\\(\\) on Mobile_API_Response\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getResult\\(\\) on Mobile_API_Response\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method hasError\\(\\) on Mobile_API_Response\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'code\' might not exist on array\\{code\\: int\\|string, message\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'message\' might not exist on array\\{code\\: int\\|string, message\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$errCode of class WebServiceException constructor expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/api/wsapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between array\\|string and \'/\'\\|\'\\\\\\\\\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/html/Viewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/modules/Mobile/html/Viewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mobile_HTML_Viewer\\:\\:assign\\(\\) should return Smarty_Internal_Data but return statement is missing\\.$#',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/html/Viewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/html/Viewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between non\\-falsy\\-string and 60 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_object\\(\\) with DateTime will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mobile_ICAL\\:\\:generate\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of method Mobile_ICAL\\:\\:formatDateTime\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of static method Mobile_ICAL\\:\\:process\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method Mobile_ICAL\\:\\:formatDateTimestamp\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method Mobile_ICAL\\:\\:formatValue\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$time of method Mobile_ICAL\\:\\:formatDateTime\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/ical.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method Mobile_HTML_Viewer\\:\\:process\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$view of method Mobile_HTML_Viewer\\:\\:process\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Static call to instance method HTTP_Session\\:\\:detectID\\(\\)\\.$#',
	'identifier' => 'method.staticCall',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/ui/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'record\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Mobile/ui/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$newId of method Mobile_UI_ModuleRecordModel\\:\\:setId\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordData of static method Mobile_UI_ModuleRecordModel\\:\\:buildModelFromResponse\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of method Mobile_UI_FetchRecordWithGrouping\\:\\:cachedModuleLookupWithRecordId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/FetchRecordWithGrouping.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'module\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'records\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$limit of method Mobile_WS_PagingModel\\:\\:setLimit\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method Mobile_UI_ListModuleRecords\\:\\:cachedModule\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$records of static method Mobile_UI_ModuleRecordModel\\:\\:buildModelsFromResponse\\(\\) expects iterable\\<array\\<string, mixed\\>\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$start of static method Mobile_WS_PagingModel\\:\\:modelWithPageStart\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/ListModuleRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'modules\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/LoginAndFetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$modules of static method Mobile_UI_ModuleModel\\:\\:buildModelsFromResponse\\(\\) expects iterable\\<array\\{id\\: string, name\\: string, label\\: string, \\.\\.\\.\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/LoginAndFetchModules.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method HTTP_Session2\\:\\:destroy\\(\\) invoked with 1 parameter, 0 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/Logout.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'record\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/SearchConfig.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on Mobile_UI_ModuleModel\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/SearchConfig.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method name\\(\\) on Mobile_UI_ModuleModel\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Mobile/ui/SearchConfig.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method Mobile_UI_SearchConfig\\:\\:cachedModule\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/SearchConfig.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordData of static method Mobile_UI_ModuleRecordModel\\:\\:buildModelFromResponse\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/SearchConfig.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mobile_UI_Viewer\\:\\:assign\\(\\) should return Smarty_Internal_Data but return statement is missing\\.$#',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/Viewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'uitype\' might not exist on array\\{name\\: string, value\\: mixed, label\\: string, uitype\\?\\: int\\|string, type\\?\\: array\\<string, mixed\\>, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$blocks of static method Mobile_UI_BlockModel\\:\\:buildModelsFromResponse\\(\\) expects iterable\\<array\\{label\\: string, fields\\?\\: iterable\\<array\\{name\\: string, value\\: mixed, label\\: string, uitype\\?\\: int\\|string, type\\?\\: array\\<string, mixed\\>, \\.\\.\\.\\}\\>, \\.\\.\\.\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/ModuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mobile_UI_ModuleRecordModel\\:\\:\\$_id is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/ModuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'search\' on array\\<string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method currentCount\\(\\) on Vtiger_Paging_Model\\|true\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method limit\\(\\) on Vtiger_Paging_Model\\|true\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldData of method Mobile_UI_FieldModel\\:\\:initData\\(\\) expects array\\{name\\: string, value\\: mixed, label\\: string, uitype\\?\\: int\\|string, type\\?\\: array\\<string, mixed\\>, \\.\\.\\.\\}, array\\{name\\: string, label\\: string, mandatory\\: bool, type\\: array\\{name\\: string, picklistValues\\?\\: list\\<array\\{label\\: string, value\\: string\\}\\>, defaultValue\\?\\: string, \\.\\.\\.\\}, isunique\\: bool, nullable\\: bool, editable\\: bool, default\\?\\: mixed, \\.\\.\\.\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_describe expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_query expects Users\\|Users_Record_Model, Users\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$searchString \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Mobile/ui/models/SearchFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class ModComments_DetailViewBlockCommentWidget not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModComments.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Property ModCommentsCore\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method CRMEntity\\:\\:trackLinkedInfo\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$to_email of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$from_email of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$with_crmid of method CRMEntity\\:\\:trackLinkedInfo\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:getWidget\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsWidgetHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on Vtiger_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<\\-1023, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/views/FilePreview.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, array\\{oldValue\\: mixed, currentValue\\: mixed\\}\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModTracker/ModTrackerHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Record_Model\\:\\:\\$id\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModTracker/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined static method ModTracker_Record_Model\\:\\:getRecentActivities\\(\\)\\.$#',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModTracker/views/ListAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PBXManager\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, array\\<int, string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users_Record_Model\\:\\:\\$phone_crm_extension\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/actions/IncomingCallPoll.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users_Record_Model\\:\\:\\$phone_crm_extension\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/actions/OutgoingCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users_Record_Model\\:\\:\\$phone_crm_extension\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\{id\\: string\\|null, name\\: string\\|null, setype\\: string\\}\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'id\' might not exist on array\\{id\\: string\\|null, name\\: string\\|null, setype\\: string\\|null, fieldname\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'setype\' might not exist on array\\{id\\: string\\|null, name\\: string\\|null, setype\\: string\\|null, fieldname\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function urlencode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method PBXManager_Record_Model\\:\\:updateAssignedUser\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PBXManager/connectors/PBXManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getQueryByModuleField\\(\\) on class\\-string\\|object\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$viewid of static method ListViewSession\\:\\:setSessionQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fieldname\' does not exist on string\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PBXManager/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<int\\|string\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/PDFTemplates/actions/MassDelete.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Module_Model\\:\\:getTemplateData\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PDFTemplates/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Portal_List_View\\:\\:getQuery\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Portal/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(void\\) of method Portal_ListAjax_View\\:\\:getPageCount\\(\\) should be compatible with return type \\(total\\) of method Vtiger_List_View\\:\\:getPageCount\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Portal/views/ListAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/Potentials.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/Potentials.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$with_crmid of method CRMEntity\\:\\:trackLinkedInfo\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$with_crmid of method CRMEntity\\:\\:trackLinkedInfo\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{0\\?\\: string, 1\\?\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/dashboards/GroupedBySalesStage.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'amount\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'count\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'groupname\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'last_name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'link\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sales_stage\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$data might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/views/SaveConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/views/SaveConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityvalues of function vtws_convertPotential expects array\\{potentialId\\: string, assignedTo\\?\\: string, transferRelatedRecordsTo\\?\\: string, entities\\: array\\<string, array\\{create\\: bool, name\\: string, source\\?\\: string\\}\\>\\}, array\\{assignedTo\\: string, potentialId\\: string, entities\\?\\: array\\{Project\\: non\\-empty\\-array\\}\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/views/SaveConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_convertPotential expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/views/SaveConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCurrencySymbolandCRate expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityFieldNames expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$relatedRecordId of method PriceBooks_Record_Model\\:\\:updateListPrice\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method Import_Reference_Model\\:\\:parse\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$element of function vtws_create expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$price of method PriceBooks_Record_Model\\:\\:updateListPrice\\(\\) expects int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$productList of method PriceBooks\\:\\:importRecord\\(\\) expects list\\<array\\{relatedto\\: string\\|null, listprice\\: string\\|null\\}\\>, array\\<int\\<0, max\\>, array\\{relatedto\\: mixed, listprice\\: mixed\\}\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$label might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$modulecftable in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/PriceBooks.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getEntityName expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ids_list of function getEntityName expects array\\<int\\|string\\>\\|int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$listPrice$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$price of method PriceBooks_Record_Model\\:\\:updateListPrice\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'src_record\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<1, max\\> on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getQueryByModuleField\\(\\) on class\\-string\\|object\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$advFilterList of method QueryGenerator\\:\\:parseAdvFilterList\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$viewid of static method ListViewSession\\:\\:setSessionQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset 0 to list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getBasicLinks\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$basicListViewLinks might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$condition might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$links might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$method of function method_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$newQuery might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectColumnSql might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, string\\|null\\>\\|false\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method PriceBooks_RelationListView_Model\\:\\:getReferenceFieldJoinClause\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'listprice\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$encode of method PearDatabase\\:\\:fetch_row\\(\\) expects bool, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function split expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class EnhancedQueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$operator of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$orderBy \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$sortOrder \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/views/Popup.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/PriceBooks/views/ProductPriceBookPopup.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getBaseConversionRateForProduct expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getTaxId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getTaxPercentage expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToDBFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$mode of function getBaseConversionRateForProduct expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/Products.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'list\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$keys of function array_fill_keys expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getProductTaxPercentage expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$productid of function getProductTaxPercentage expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call abstract method Vtiger_Controller\\:\\:process\\(\\)\\.$#',
	'identifier' => 'method.callToAbstract',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/Mass.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$uiType$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/MassSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'cur_\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'curname\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$price of method PriceBooks_Record_Model\\:\\:updateListPrice\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldValue might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldValue of static method Settings_Picklist_Module_Model\\:\\:getPicklistColorByValue\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'start\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<1, max\\> on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset 0 to list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getQueryByModuleField\\(\\) on class\\-string\\|object\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$advFilterList of method QueryGenerator\\:\\:parseAdvFilterList\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int\\|string, array\\<string, mixed\\>\\>, condition\\?\\: string\\|null\\}\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$viewid of static method ListViewSession\\:\\:setSessionQuery\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$productId \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'setype\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset 0 to list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Users_Privileges_Model\\:\\:isPermitted\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$record of static method Users_Privileges_Model\\:\\:isPermitted\\(\\) expects int\\|string\\|false, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between float and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'amount\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crmid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'grandTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hdnSubTotal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'list\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'percentage\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'setype\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'regions\' might not exist on array\\{percentage\\: mixed, check_name\\: non\\-falsy\\-string, check_value\\: 0\\|1\\}\\|array\\{productid\\: string\\|null, taxid\\: string\\|null, taxname\\: string\\|null, taxlabel\\: string\\|null, percentage\\: mixed, deleted\\: string\\|null, method\\: string\\|null, type\\: string\\|null, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'taxname\' might not exist on array\\{percentage\\: mixed, check_name\\: non\\-falsy\\-string, check_value\\: 0\\}\\|array\\{productid\\: string\\|null, taxid\\: string\\|null, taxname\\: string\\|null, taxlabel\\: string\\|null, percentage\\: mixed, deleted\\: string\\|null, method\\: string\\|null, type\\: string\\|null, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'taxname\' might not exist on array\\{percentage\\: mixed\\}\\|array\\{productid\\: string\\|null, taxid\\: string\\|null, taxname\\: string\\|null, taxlabel\\: string\\|null, percentage\\: mixed, deleted\\: string\\|null, method\\: string\\|null, type\\: string\\|null, \\.\\.\\.\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_intersect expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyId of method Products_Module_Model\\:\\:getPricesForProducts\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCurrencySymbolandCRate expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$keys of function array_fill_keys expects an array of values castable to string, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of static method Users_Privileges_Model\\:\\:isPermitted\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function number_format expects float, float\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordIdsList of static method Leads_Module_Model\\:\\:getConvertedInfo\\(\\) expects list\\<int\\|string\\>, list\\<string\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getProductTaxPercentage expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getTaxPercentage expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$arrays of function array_intersect expects an array of values castable to string, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$decimals of function number_format expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$productIdsList of method Products_Module_Model\\:\\:getPricesForProducts\\(\\) expects array\\<int\\|string\\>, array\\<int, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects Users\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$record of static method Users_Privileges_Model\\:\\:isPermitted\\(\\) expects int\\|string\\|false, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Products/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$method of function method_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$currencyId of method Products_Record_Model\\:\\:updateListPrice\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<1, max\\> on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$taxPercentage might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/Products/views/InRelation.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/MassActionAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/MoreCurrenciesList.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$baseCurrencyConversionRate might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/MoreCurrenciesList.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/PriceBookProductPopup.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'curname\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/views/QuickCreateAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method addMilestone\\(\\) on an unknown class BURAK_Gantt\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method addTask\\(\\) on an unknown class BURAK_Gantt\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method outputGantt\\(\\) on an unknown class BURAK_Gantt\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method setColor\\(\\) on an unknown class BURAK_Gantt\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method setGrid\\(\\) on an unknown class BURAK_Gantt\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on array\\{0\\: int\\<0, max\\>, 1\\: int\\<0, max\\>, 2\\: int, 3\\: string, mime\\: string, channels\\?\\: int, bits\\?\\: int\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on array\\{0\\: int\\<0, max\\>, 1\\: int\\<0, max\\>, 2\\: int, 3\\: string, mime\\: string, channels\\?\\: int, bits\\?\\: int\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class BURAK_Gantt not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagedestroy expects GdImage, GdImage\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:delete_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$height of function imagecreate expects int\\<1, max\\>, float\\|int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$src_image of function imagecopyresized expects GdImage, GdImage\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#8 \\$dst_height of function imagecopyresized expects int, float\\|int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "BURAK_Gantt\\.class\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Project\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectMilestone/ProjectMilestone.php',
];
$ignoreErrors[] = [
	'message' => '#^Property ProjectMilestone\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, array\\<int, string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectMilestone/ProjectMilestone.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$usewhere$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectMilestone/ProjectMilestone.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ProjectMilestone/ProjectMilestone.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectTask/ProjectTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Property ProjectTask\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectTask/ProjectTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$usewhere$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/ProjectTask/ProjectTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ProjectTask/ProjectTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_diff expects an array of values castable to string, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$arrays of function array_diff expects an array of values castable to string, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$arrays of function array_intersect expects an array of values castable to string, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrderHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function floatval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrderHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getCurrentValue\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrderHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getOldValue\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrderHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/CompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/CompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/CompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/CompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between string\\|null and float results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/GetTaxes.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 2,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/GetTaxes.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$info might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/actions/GetTaxes.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string\\|null and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'test/product/\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Quotes/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Vtiger_InventoryPDFController\\:\\:loadRecord\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Quotes/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of function getModuleSequenceNumber expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Quotes/CreatePDF.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Quotes/Quotes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stripos expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/RecycleBin/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method PearDatabase\\:\\:pquery\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/RecycleBin/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$viewId of method QueryGenerator\\:\\:initForCustomViewById\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/RecycleBin/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_split expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/RecycleBin/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/RecycleBin/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 4 might not exist on \'All\'\\|non\\-empty\\-list\\<string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getPrimaryColumns_AdvFilterHTML expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getSecondaryColumns_AdvFilterHTML expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of class Reports constructor expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of method Reports\\:\\:getAdvancedFilterList\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$report_std_filter might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 6,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selected in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/AdvancedFilter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertAdvFilter expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertReportModules expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertReports expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertSelectColumns expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertSortColumns expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$queryid of function insertStdFilter expects int\\|string, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/PopulateReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_PDF_TCPDF\\:\\:\\$columnlength\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\{value\\: string, type\\: string\\|null\\}\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, mixed\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$table_name on CRMEntity\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Method ReportRun\\:\\:sGetSQLforReport\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'comparator\' might not exist on \'\'\\|array\\{comparator\\: string, date\\: array\\{string, string\\}\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'date\' might not exist on \'\'\\|array\\{comparator\\: string, date\\: array\\{string, string\\}\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'tablename\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'typeofdata\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'uitype\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 11,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 4 on non\\-empty\\-list\\<string\\> in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|null might not exist on array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\}\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$advfilterlist of method ReportRun\\:\\:generateAdvFilterSql\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\>, array\\<int\\|string, array\\{columns\\: non\\-empty\\-list\\<array\\{columnname\\: string, comparator\\: string, value\\: float\\|int\\|string\\|null, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\<string, string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\<string, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects int\\|string, array\\<string, string\\|null\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method DateTimeField\\:\\:convertToDBFormat\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pColumn of method PHPExcel_Worksheet\\:\\:setCellValueExplicitByColumnAndRow\\(\\) expects string, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$date of static method EnhancedQueryGenerator\\:\\:getSpecialDateConditionQuery\\(\\) expects string, list\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldInfo of method ReportRun\\:\\:getReferenceFieldColumnList\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pRow of method PHPExcel_Worksheet\\:\\:setCellValueExplicitByColumnAndRow\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pRow of method PHPExcel_Worksheet\\:\\:setCellValueExplicitByColumnAndRow\\(\\) expects string, int\\<2, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pRow of method PHPExcel_Worksheet\\:\\:setCellValueExplicitByColumnAndRow\\(\\) expects string, int\\<3, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of static method EnhancedQueryGenerator\\:\\:getSpecialDateConditionValue\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$pDataType of method PHPExcel_Worksheet\\:\\:setCellValueExplicitByColumnAndRow\\(\\) expects string, true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fieldvalue \\(array\\{value\\: string, type\\: string\\|null\\}\\|string\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$l$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$foc might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method assign\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 12,
	'path' => __DIR__ . '/modules/Reports/ReportSharing.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method display\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportSharing.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class vtigerCRM_Smarty not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportSharing.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_language might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportSharing.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordid might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportSharing.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method assign\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/Reports/ReportType.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method display\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportType.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class vtigerCRM_Smarty not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportType.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of class Reports constructor expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportType.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_language might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportType.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getReportFieldValue\\(\\) should return array\\{value\\: string, type\\: string\\|null\\}\\|string but returns float\\|int\\|string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getReportFieldValue\\(\\) should return array\\{value\\: string, type\\: string\\|null\\}\\|string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function transformAdvFilterListToDBFormat\\(\\) should return array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\> but returns array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: mixed, column_condition\\: string\\}\\|array\\{value\\: mixed\\}\\>, condition\\?\\: string\\}\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'uitype\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\<int\\|string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, array\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function htmlentities expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of class CurrencyField constructor expects float\\|int\\|string\\|null, float\\|int\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function decimalFormat expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$currencySymbol of static method CurrencyField\\:\\:appendCurrencySymbol\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$id of function getSingleFieldValue expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, array\\<string, string\\>\\|null\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, array\\<string, string\\>\\|null\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, string\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'Emails\' might not exist on array\\<string, array\\<string, array\\<string, string\\>\\|null\\>\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'groupcondition\' might not exist on array\\{groupcondition\\?\\: string, conditionexpression\\: non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$blockid of function getBlockName expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, list\\<int\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, list\\<string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$items_list of function generateQuestionMarks expects array\\<mixed\\>\\|string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getParentRole expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<int\\<0, max\\>, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, list\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 6,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_user_parent_role_seq might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$is_admin might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$module in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentRolelist in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$selectedfields might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/Reports.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{0\\?\\: string, 1\\?\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addAddress\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of static method ReportRun\\:\\:getInstance\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function getRoleName expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserEmail expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of static method VTCacheUtils\\:\\:lookupReport_ScheduledInfo\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of static method VTCacheUtils\\:\\:updateReport_ScheduledInfo\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$name of method PHPMailer\\:\\:addAddress\\(\\) expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ScheduledReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Reports_Record_Model\\:\\:\\$report \\(Vtiger_Report_Model\\) does not accept Reports\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/actions/ChartSave.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Reports_Record_Model\\:\\:\\$report \\(Vtiger_Report_Model\\) does not accept Reports\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/dashboards/ChartReportWidget.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/dashboards/ChartReportWidget.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<Vtiger_Field_Model\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on Vtiger_Field_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFieldDataType\\(\\) on Vtiger_Field_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on Vtiger_Field_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'comparator\' might not exist on array\\{columnname\\: string, comparator\\: string, value\\: mixed, column_condition\\: string\\}\\|array\\{columnname\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'value\' might not exist on array\\{columnname\\: string, comparator\\: string, value\\: mixed, column_condition\\: string\\}\\|array\\{columnname\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 5 might not exist on non\\-empty\\-list\\<string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset mixed might not exist on non\\-empty\\-array\\<array\\<int\\|string, string\\>\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method VerticalbarChart\\:\\:sortReportByMonth\\(\\) expects array\\{labels\\: array\\<int, string\\>, values\\: array\\<int, mixed\\>, links\\: array\\<int, string\\>\\}, array\\{labels\\: non\\-empty\\-list\\<string\\>\\|null, values\\: array\\<int\\<0, max\\>, non\\-empty\\-list\\<float\\|int\\>\\>, links\\: list\\<string\\>, type\\: \'multiBar\'\\|\'singleBar\', data_labels\\: list\\<string\\>, data_type\\: list\\<string\\>, graph_label\\: string\\|null\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Reports_Chart_Model\\:\\:setId\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of method ReportRun\\:\\:getAdvFilterList\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of method ReportRun\\:\\:sGetSQLforReport\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of static method ReportRun\\:\\:getInstance\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$conversionRate of static method CurrencyField\\:\\:convertFromDollar\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int\\|string, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/models/Chart.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$folderId of method Reports_Folder_Model\\:\\:getListViewQuery\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$filterId of function getReportSearchCondition expects int\\|string\\|false, int\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$params of method PearDatabase\\:\\:pquery\\(\\) expects array\\<mixed\\>\\|null, list\\<int\\|string\\>\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Folder.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$moduleModel$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Reports_Module_Model\\:\\:getRecentRecords\\(\\) should return array\\<int\\|string, Reports_Record_Model\\> but returns array\\<string, Vtiger_Record_Model\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportId of static method Vtiger_Widget_Model\\:\\:deleteChartReportWidgets\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\<string\\>\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string, array\\<string, string\\>\\|null\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function method_exists\\(\\) with CRMEntity and \'setRelationTables\' will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Reports_Record_Model\\:\\:getRecordsListFromRequest\\(\\) should return array\\<int, int\\|string\\> but returns array\\<int, int\\|string\\>\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'Events\' might not exist on array\\{\\}\\|array\\{Events\\: mixed\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<0, max\\> might not exist on array\\<int, array\\{id\\: int\\|string, type\\: string\\}\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, array\\<string, array\\<string, string\\>\\|null\\>\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, array\\<string, array\\<string, string\\>\\|null\\>\\|null\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of static method Reports_ScheduleReports_Model\\:\\:getInstanceById\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportId of static method Vtiger_Report_Model\\:\\:getInstance\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of method ReportRun\\:\\:sGetSQLforReport\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of method Reports\\:\\:getAdvancedFilterList\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$reportid of static method ReportRun\\:\\:getInstance\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method GetUserGroups\\:\\:getAllUserGroups\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, list\\<string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Report.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addAddress\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserEmail expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function getUserFullName expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ScheduleReports.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/ChartDetail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/ChartDetail.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of method Reports_ChartDetail_View\\:\\:getReport\\(\\) \\(void\\) is used\\.$#',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/ChartDetail.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/ChartSaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/ChartSaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of method Reports_Detail_View\\:\\:getReport\\(\\) \\(void\\) is used\\.$#',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$module might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, array\\<string, array\\<string, string\\>\\|null\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<string, array\\<string, string\\>\\|null\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$modules of method Reports_Record_Model\\:\\:setSecondaryModule\\(\\) expects string, array\\|float\\|int\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$secondaryModuleRecordStructures might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'count\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method delete\\(\\) on Rss_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/actions/DeleteAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on Rss_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/actions/MakeDefaultAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method makeDefault\\(\\) on Rss_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/actions/MakeDefaultAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Feed\\:\\:\\$item\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Feed\\:\\:\\$link\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Feed\\:\\:\\$title\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Settings_Webforms_Field_Model\\:\\:\\$module \\(Settings_Webforms_Module_Model\\) does not accept string\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Rss/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int\\|string, array\\<string, mixed\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method query\\(\\) on SMSNotifier_ISMSProvider_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method setAuthParameters\\(\\) on SMSNotifier_ISMSProvider_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method setParameter\\(\\) on SMSNotifier_ISMSProvider_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$sourceRecordId of function relateEntities expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$v \\(array\\{name\\: string, label\\: string, type\\: string, picklistvalues\\?\\: array\\<int\\|string, string\\>, value\\?\\: string, helpText\\?\\: string\\}\\|string\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type array\\<string, array\\<int\\|string, string\\>\\|string\\>\\|string\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifier.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SMSNotifierBase\\:\\:getOrderBy\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SMSNotifierBase\\:\\:getSortOrder\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getListViewSecurityParameter expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getPermittedFieldsQuery expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_setup_modulevars expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifierBase\\:\\:\\$customFieldTable \\(array\\<int, string\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifierBase\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$select_cols in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/SMSNotifierBase.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 7,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$email of method TextAnywhere\\:\\:validEmail\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function urlencode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function split expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/ext/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATell.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'accepted\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'apiMessageId\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'messages\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'status\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'statusmessage\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'to\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/ClickATellNew.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/IndiaSms.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/IndiaSms.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \\*NEVER\\* and \'Failed\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/IndiaSms.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SMSNotifier_IndiaSms_Provider\\:\\:prepareParameters\\(\\) should return array\\<string, string\\|false\\> but returns non\\-empty\\-array\\<string, 2\\|string\\|false\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/IndiaSms.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$i might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/IndiaSms.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MobileMessenger.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SMSNotifier_MobileMessenger_Provider\\:\\:prepareParameters\\(\\) should return array\\<string, string\\|false\\> but returns non\\-empty\\-array\\<string, string\\|false\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MobileMessenger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MobileMessenger.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$matches$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MobileMessenger.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MyProvider.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$i might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MyProvider.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SMSNotifier_SMS99_Provider\\:\\:prepareParameters\\(\\) should return array\\<string, string\\|false\\> but returns non\\-empty\\-array\\<string, string\\|false\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SMS99.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'0\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'data\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'message\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'status\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifier_SolutionsInfini_Provider\\:\\:\\$password is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifier_SolutionsInfini_Provider\\:\\:\\$username is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/SolutionsInfini.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 7,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$email of method SMSNotifier_TextAnywhere_Provider\\:\\:validEmail\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function urlencode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function split expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/TextAnywhere.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$Message on SimpleXMLElement\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$RestException on SimpleXMLElement\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$SMSMessage on SimpleXMLElement\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifier_Twilio_Provider\\:\\:\\$password is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SMSNotifier_Twilio_Provider\\:\\:\\$userName is never read, only written\\.$#',
	'identifier' => 'property.onlyWritten',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/Twilio.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function br2nl expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/workflow/VTSMSTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/workflow/VTSMSTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/SMSNotifier/workflow/VTSMSTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace_callback expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/workflow/VTSMSTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method DateTimeField\\:\\:convertToDBFormat\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/RecurringInvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/RecurringInvoiceHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SalesOrder\\:\\:\\$customFieldTable \\(array\\<int, string\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$query$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on array\\<int\\|string, int\\|string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrderPDFHeaderViewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrderPDFHeaderViewer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between non\\-falsy\\-string and 100 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\>" between 3 and 0 is always true\\.$#',
	'identifier' => 'greater.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function decimalFormat expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:delete_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Property ServiceContracts\\:\\:\\$list_fields \\(array\\<string, array\\<string, string\\>\\>\\) does not accept default value of type array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContracts.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$focusId of method ServiceContracts\\:\\:updateServiceContractState\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContractsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/ServiceContracts/ServiceContractsHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Services\\:\\:ismember_check\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'PriceBooks\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'Services\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_LIST_SERVICE_NAME\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_PB_LIST_PRICE\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_SERVICE_UNIT_PRICE\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset numeric\\-string\\|null might not exist on array\\<int, int\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getPricesForProducts expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$lv_array of function setSessionVar expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$productid of function getBaseConversionRateForProduct expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$start of function VT_getSimpleNavigationValues expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getTaxId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of function getTaxPercentage expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToDBFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$mode of function getBaseConversionRateForProduct expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$recordid of function getRelatedTableHeaderNavigation expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$related of function setSessionVar expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Services\\:\\:\\$customFieldTable \\(array\\<int, string\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$query$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entityIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$entries_list might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$return_modules might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_Response\\:\\:setError\\(\\) invoked with 0 parameters, 1\\-3 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/CronTasks/actions/UpdateSequence.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_CronTasks_Record_Model\\:\\:getRunOnWeekdays\\(\\) should return list\\<int\\> but returns array\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/CronTasks/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$weekdays of static method Vtiger_Cron\\:\\:parseWeekdays\\(\\) expects array\\|string, array\\<int\\|string, int\\|string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/CronTasks/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Static call to instance method Settings_EmailTemplates_Module_Model\\:\\:getAll\\(\\)\\.$#',
	'identifier' => 'method.staticCall',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/EmailTemplates/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_ExtensionStore_Extension_Model\\:\\:unsetPassword\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/ExtensionStore/views/ExtensionStore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_Holidays_Record_Model\\:\\:getDisplayValue\\(\\) should return int\\|string\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Holidays/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-falsy\\-string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/LayoutEditor/actions/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to private property \\$moduleInstance of parent class Vtiger_ExportData_Action\\.$#',
	'identifier' => 'property.private',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/LoginHistory/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$imap of class Vtiger_MailRecord constructor expects IMAP\\\\Connection, IMAP\\\\Connection\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailBox.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$imap of function imap_expunge expects IMAP\\\\Connection, IMAP\\\\Connection\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailBox.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Caching Account \\[\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Caching Contact \\[\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Caching Lead \\[\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Caching Ticket \\[\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Reusing Cached Lead…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Reusing Cached…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\<string, array\\<string, string\\|null\\>\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$imap of method Vtiger_MailRecord\\:\\:fetchBody\\(\\) expects IMAP\\\\Connection, IMAP\\\\Connection\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScanner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerId of function vtws_getOwnerType expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerAction.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerAction.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerAction.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$subjectOrId of method Vtiger_MailScanner\\:\\:GetTicketRecord\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerAction.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerAction.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$method_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerEntityMethodManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Trying to invoke string\\|null but it might not be a callable\\.$#',
	'identifier' => 'callable.nonCallable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerEntityMethodManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$scannerid on Vtiger_MailScannerAction\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerRule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method update\\(\\) on Vtiger_MailScannerAction\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailScannerRule.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'scannerid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$scannername of class Vtiger_MailScannerInfo constructor expects string\\|false\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$enabled \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$method_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$module_name\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ruleid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'scannerid\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function reset expects array\\|object, array\\<string, Vtiger_MailScannerAction\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Vtiger_MailScannerRule\\:\\:\\$bcc \\(string\\|false\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Vtiger_MailScannerRule\\:\\:\\$cc \\(string\\|false\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/RuleRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/ModuleManager/models/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_Roles_Record_Model\\:\\:getListViewEditUrl\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Roles/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getEditableFields\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on SMSNotifier_ISMSProvider_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method save\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$provider of static method Settings_SMSNotifier_ProviderField_Model\\:\\:getInstanceByProvider\\(\\) expects SMSNotifier_ISMSProvider_Model, SMSNotifier_ISMSProvider_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on SMSNotifier_ISMSProvider_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_SMSNotifier_ProviderField_Model\\:\\:getInstanceByProvider\\(\\) should return list\\<array\\{name\\: string, label\\: string, type\\: string, picklistvalues\\?\\: array\\<int\\|string, string\\>, value\\?\\: string, helpText\\?\\: string\\}\\> but returns non\\-empty\\-list\\<array\\{name\\: array\\{name\\: string, label\\: string, type\\: string, picklistvalues\\?\\: array\\<int\\|string, string\\>, value\\?\\: string, helpText\\?\\: string\\}\\|string, label\\: string, type\\: \'text\'\\}\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_SMSNotifier_ProviderField_Model\\:\\:getInstanceByProvider\\(\\) should return list\\<array\\{name\\: string, label\\: string, type\\: string, picklistvalues\\?\\: array\\<int\\|string, string\\>, value\\?\\: string, helpText\\?\\: string\\}\\> but returns non\\-empty\\-list\\<array\\{name\\: string, label\\: string, type\\: string, picklistvalues\\?\\: array\\<int\\|string, string\\>, value\\?\\: string, helpText\\?\\: string\\}\\|string\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object_or_class of function method_exists expects object\\|string, SMSNotifier_ISMSProvider_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$provider of static method Settings_SMSNotifier_ProviderField_Model\\:\\:getInstanceByProvider\\(\\) expects SMSNotifier_ISMSProvider_Model, SMSNotifier_ISMSProvider_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function ucfirst expects string, array\\<string, array\\<int\\|string, string\\>\\|string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/ProviderField.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_SMSNotifier_Record_Model\\:\\:getDisplayValue\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getEditableFields\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_SMSNotifier_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$provider of static method Settings_SMSNotifier_ProviderField_Model\\:\\:getFieldInstanceByProvider\\(\\) expects SMSNotifier_ISMSProvider_Model, SMSNotifier_ISMSProvider_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SMSNotifier/views/EditAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_SharingAccess_Rule_Model\\:\\:getIdComponents\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SharingAccess/models/Rule.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined static property Settings_SharingAccess_RuleMember_Model\\:\\:\\$ruleTypeLabel\\.$#',
	'identifier' => 'staticProperty.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SharingAccess/models/RuleMember.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/SharingAccess/models/RuleMember.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method Settings_Vtiger_TermsAndConditions_Model\\:\\:getInstance\\(\\) invoked with 0 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Vtiger/actions/TermsAndConditionsSaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Settings_Vtiger_CompanyDetails_Model\\:\\:\\$listFields \\(array\\<string, string\\>\\) does not accept default value of type array\\<int, string\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Vtiger/models/CompanyDetails.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$remoteip of function recaptcha_check_answer expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/CheckCaptcha.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$challenge of function recaptcha_check_answer expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/CheckCaptcha.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$response of function recaptcha_check_answer expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/CheckCaptcha.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method checkDuplicate\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/CheckDuplicate.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/CheckDuplicate.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method delete\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Delete.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Delete.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method checkDuplicate\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getDetailViewUrl\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method save\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 4,
	'path' => __DIR__ . '/modules/Settings/Webforms/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of static method Settings_Webforms_Record_Model\\:\\:isCustomField\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityName of static method VtigerWebserviceObject\\:\\:fromName\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getDetailViewLinks\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileFields\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSelectedFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getCurrencySymbolandCRate expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getAllFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileFields\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSelectedFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/GetSourceModuleFields.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getAllFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/GetSourceModuleFields.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileFields\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/GetSourceModuleFields.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSelectedFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/GetSourceModuleFields.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileFields\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/ShowForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/ShowForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSelectedFieldsList\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Webforms/views/ShowForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_Vtiger_Module_Model\\:\\:getDefaultUrl\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/actions/SaveWorkflow.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\<int, array\\<string, string\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/actions/TaskAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getName\\(\\) on Settings_Groups_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/actions/TaskAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/actions/TaskAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getTaskType\\(\\) on Settings_Workflows_TaskRecord_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_Workflows_EditTaskRecordStructure_Model\\:\\:getStructure\\(\\) should return array\\<string, array\\<string, Vtiger_Field_Model\\>\\> but returns array\\<array\\<object\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between \'Events\' and \'Calendar\' will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between \'Events\' and \'Events\' will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$moduleName might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/EditTaskRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field_Model\\:\\:\\$fieldDataType\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method object\\:\\:set\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/FilterRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_Workflows_FilterRecordStructure_Model\\:\\:getStructure\\(\\) should return array\\<string, array\\<string, Vtiger_Field_Model\\>\\> but returns array\\<array\\<object\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/FilterRecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$moduleModel$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-array\\<int, array\\{fieldname\\: string, operation\\: string, value\\: string, valuetype\\: string, joincondition\\: string, groupid\\: string, groupjoin\\?\\: string\\}\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-list\\<array\\{columnname\\: string, comparator\\: string, value\\: string, valuetype\\: string, column_condition\\: string, groupid\\: string\\}\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{0\\?\\: string, 1\\?\\: int\\|string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTWorkflowManager\\:\\:delete\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method Settings_Workflows_Record_Model\\:\\:setModule\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$wf of static method Settings_Workflows_Record_Model\\:\\:getInstanceFromWorkflowObject\\(\\) expects Workflow, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_Workflows_RecordStructure_Model\\:\\:getTaskRecordModel\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/RecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Settings_Workflows_RecordStructure_Model\\:\\:getStructure\\(\\) should return array\\<string, array\\<string, Vtiger_Field_Model\\>\\> but returns array\\<array\\<object\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/RecordStructure.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskId of method VTTaskManager\\:\\:deleteTask\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/TaskRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$workflowId of method VTTaskManager\\:\\:createTask\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/TaskRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of static method VTTaskType\\:\\:getInstance\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/TaskType.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_Workflows_RecordStructure_Model\\:\\:setTaskRecordModel\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/views/CreateEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getId\\(\\) on Settings_Groups_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/views/EditTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/views/EditTask.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getId\\(\\) on Settings_Groups_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/views/EditV7Task.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/views/EditV7Task.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Location\\: index\\.php\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method user_login\\(\\) on an unknown class LoginHistory\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class LoginHistory not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Users\\:\\:retrieve_entity_info\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user_password of method Users\\:\\:load_user\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserPrivilegesfile expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "modules/Users/LoginHistory\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Authenticate.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getRelatedModuleSharingArray\\(\\) should return array\\{read\\: array\\{ROLE\\: array\\<string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>\\}, write\\: array\\{ROLE\\: array\\<string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>\\}\\} but returns array\\{read\\: array\\{ROLE\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\|null\\>\\>\\}, write\\: array\\{ROLE\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\|null\\>\\>\\}\\}\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getUserModuleSharingObjects\\(\\) should return array\\{read\\: array\\{ROLE\\: array\\<string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>\\}, write\\: array\\{ROLE\\: array\\<string, array\\<int\\|string, int\\|string\\>\\>, GROUP\\: array\\<int\\|string, array\\<int\\|string, int\\|string\\>\\>\\}, sharingrules\\: array\\<int\\|string, array\\<string, array\\<int, int\\|string\\>\\>\\>\\} but returns array\\{read\\: array\\{ROLE\\: array\\<list\\<string\\>\\>, GROUP\\: array\\<list\\<int\\|string\\|null\\>\\>\\}, write\\: array\\{ROLE\\: array\\<list\\<string\\>\\>, GROUP\\: array\\<list\\<int\\|string\\|null\\>\\>\\}, sharingrules\\: array\\<array\\{GROUP\\: non\\-empty\\-list\\}\\|array\\{ROLE\\: non\\-empty\\-list\\}\\>\\}\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getParentRole expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getRoleSubordinates expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getRoleUserIds expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleId of function getSubordinateRoleAndUsers expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function getRoleInformation expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function escape_single_quotes expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function sizeof expects array\\|Countable, array\\<int\\|string, int\\|string\\|null\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function sizeof expects array\\|Countable, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$module of function populateRelatedSharingPrivileges expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$relmodule of function populateRelatedSharingPrivileges expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$groupList in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/CreateUserPrivilegeFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getFieldid expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldname of function getFieldid expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$handlerFilePath of function vtws_addWebserviceOperation expects string, list\\<string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DefaultDataPopulator\\:\\:\\$new_schema has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$currencies might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$vtiger_current_version might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property SqlResultIteratorRow\\:\\:\\$id\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+\\=" between mixed and 1 results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'SECURITY\\: \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'crypt_type\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'status\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user_name\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user_password\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user_preferences\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ErrorMsg\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ErrorNo\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getId\\(\\) on Settings_Currency_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'true\'\\|true and \'true\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users\\:\\:getOrderBy\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users\\:\\:getSortOrder\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users\\:\\:get_user_crypt_type\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$columname of method Users\\:\\:get_column_value\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function substr_count expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Users\\:\\:retrieve_entity_info\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method PearDatabase\\:\\:fetchByAssoc\\(\\) expects ADORecordSet\\|ADORecordSet_empty\\|false, \'\'\\|ADORecordSet\\|ADORecordSet_empty\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function updateUser2RoleMapping expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method PearDatabase\\:\\:sql_escape_string\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function md5 expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function stripslashes expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 14,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of function is_admin expects Users\\|Users_Record_Model, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user_password of method Users\\:\\:encrypt_password\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserPrivilegesfile expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of function createUserSharingPrivilegesfile expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<VTEntityData\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crypt_type of method Users\\:\\:encrypt_password\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$hash of function password_verify expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$salt of function crypt expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$fieldname of method Users\\:\\:get_column_value\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$file_details of method Users\\:\\:uploadAndSaveFile\\(\\) expects array\\{name\\: string, type\\: string, tmp_name\\: string, error\\: int, size\\: int, original_name\\?\\: string\\|null\\}, array\\{name\\: non\\-empty\\-string, type\\: string, tmp_name\\: string, error\\: int, size\\: int\\<1, max\\>, original_name\\: mixed\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$uitype of method Users\\:\\:get_column_value\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$file_details \\(array\\{name\\: string, type\\: string, tmp_name\\: string, error\\: int, size\\: int, original_name\\?\\: string\\|null\\}\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$row \\(array\\<int\\|string, string\\|null\\>\\|false\\|null\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$usr_name \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 4,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$column_fields \\(array\\<string, mixed\\>\\|TrackableObject\\) does not accept array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Import_Data_Action\\:\\:\\$entitydata \\(list\\<VTEntityData\\>\\|null\\) does not accept array\\<mixed, mixed\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Users\\:\\:\\$id \\(int\\|string\\|null\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(void\\) of method Users\\:\\:uploadAndSaveFile\\(\\) should be compatible with return type \\(int\\|false\\) of method CRMEntity\\:\\:uploadAndSaveFile\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$new_password in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/Users.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of function vtws_deleteUser expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/DeleteAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between true and true will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/DeleteAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to private property \\$focus of parent class Vtiger_ExportData_Action\\.$#',
	'identifier' => 'property.private',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to private property \\$moduleInstance of parent class Vtiger_ExportData_Action\\.$#',
	'identifier' => 'property.private',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_ExportData_Action\\:\\:getExportQuery\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of class QueryGenerator constructor expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$request of static method Users_ForgotPassword_Action\\:\\:run\\(\\) expects Vtiger_Request, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/ForgotPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Users_Record_Model\\:\\:\\$leftpanelhide\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/IndexAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getHomePageComponents\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/Save.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:createAccessKey\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:transferOwnership\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getHomePageComponents\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'message\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function purifyHtmlEventAttributes expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$key of function array_key_exists expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveCalendarSettings.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$calendarViewName \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/SaveCalendarSettings.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'&action\\=\' and non\\-empty\\-array\\<mixed\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/UI5.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'&mode\\=\' and non\\-empty\\-array\\<mixed\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/UI5.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'&module\\=\' and non\\-empty\\-array\\<mixed\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/UI5.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'&record\\=\' and non\\-empty\\-array\\<mixed\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/actions/UI5.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/handlers/ForgotPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$requireResidentKey of class Webauthn\\\\AuthenticatorSelectionCriteria constructor expects bool\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/helpers/MultiFactorAuthentication.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$secret of method PragmaRX\\\\Google2FA\\\\Google2FA\\:\\:getQRCodeUrl\\(\\) expects string, bool\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/helpers/MultiFactorAuthentication.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabId of method Users_Privileges_Model\\:\\:hasModulePermission\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method QueryGenerator\\:\\:getOrderByColumn\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_ListView_Model\\:\\:getQuery\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Module_Model\\:\\:getBaseCurrencyName\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Module_Model\\:\\:searchRecord\\(\\) should return array\\<string, array\\<int\\|string, Users_Record_Model\\>\\>\\|null but returns array\\<string, array\\<string, Vtiger_Record_Model\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$mode \\(string\\|null\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Privileges_Model\\:\\:getInstanceById\\(\\) should return Users_Privileges_Model but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Privileges.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Users_Privileges_Model\\:\\:getInstanceById\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Privileges.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$record_id of function isPermitted expects int\\|string, int\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Privileges.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\{name\\: \'My Dashboard\', app\\: \'\', module\\: \'\'\\} will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get\\(\\) on Settings_Roles_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getAllChildren\\(\\) on Settings_Roles_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getSameLevelRoles\\(\\) on Settings_Roles_Record_Model\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Record_Model\\:\\:getAccessibleGroupUsers\\(\\) should return array\\<int, int\\|string\\> but returns list\\<int\\|string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Record_Model\\:\\:getAllUsersOnRoles\\(\\) should return array\\<int\\|string, string\\> but returns array\\<string, string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Record_Model\\:\\:getCount\\(\\) should return int but returns int\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Record_Model\\:\\:getInstanceFromUserObject\\(\\) should return Users_Record_Model but returns Vtiger_Record_Model\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|string might not exist on array\\<int\\|string, list\\<string\\>\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string\\|null might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method Users\\:\\:retrieve_entity_info\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method PearDatabase\\:\\:query_result\\(\\) is passed by reference, so it expects variables only\\.$#',
	'identifier' => 'argument.byRef',
	'count' => 2,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$values of method Vtiger_Base_Model\\:\\:setData\\(\\) expects array\\<int\\|string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Settings_Vtiger_Menu_Model\\:\\:getInstanceById\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Users_ChangePassword_View\\:\\:getUI5EmbedURL\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/ChangePassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Settings_Vtiger_Menu_Model\\:\\:getInstanceById\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Settings_Vtiger_Menu_Model\\:\\:getInstanceById\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of static method Users_MultiFactorAuthentication_Helper\\:\\:getQRcodeUrl\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/EditAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of static method Users_MultiFactorAuthentication_Helper\\:\\:getQRcodeUrl\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/ForceAddMultiFactorAuthentication.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of static method Users_Record_Model\\:\\:deleteUserPermanently\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$user of function vtws_deleteUser expects Users, Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$listViewSessionKey$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$channel on mixed\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Login_View\\:\\:getPageTitle\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$totp_secret of static method Users_MultiFactorAuthentication_Helper\\:\\:totpVerifyKey\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/MultiFactorAuthLogin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Settings_Vtiger_Menu_Model\\:\\:getInstanceById\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/PreferenceDetail.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/PreferenceDetail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:getTagCloudStatus\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/PreferenceEdit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Settings_Vtiger_Menu_Model\\:\\:getInstanceById\\(\\) expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/PreferenceEdit.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/PreferenceEdit.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of static method Users_CRMSetup\\:\\:insertEntryIntoCRMSetup\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/SystemSetup.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of method Users_Record_Model\\:\\:isFirstTimeLogin\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/SystemSetup.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userId of method Users_Record_Model\\:\\:isFirstTimeLogin\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/UserSetup.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'/test…\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Utilities/Merge.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Utilities/Merge.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Utilities/Merge.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 2,
	'path' => __DIR__ . '/modules/Utilities/Merge.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "include/Ajax/CommonAjax\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Utilities/UtilitiesAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$crmid of method CRMEntity\\:\\:save_related_module\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Vendors/Vendors.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' might not exist on array\\{mode\\: \'create\', clientid\\: int\\|string, values\\?\\: array\\{serverid\\: mixed, modifiedtime\\: mixed, _modifiedtime\\: mixed\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' might not exist on array\\{mode\\: \'update\', clientid\\: int\\|string, values\\?\\: array\\{serverid\\: mixed, modifiedtime\\: mixed, _modifiedtime\\: mixed\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method DateTimeField\\:\\:getDisplayDateTimeValue\\(\\) expects Users\\|null, Users\\|Users_Record_Model given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to private property \\$assignToChangedRecords of parent class vtigerCRMHandler\\.$#',
	'identifier' => 'property.private',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookVtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_revise expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookVtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementType of function vtws_create expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookVtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method GetUserGroups\\:\\:getAllUserGroups\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookVtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/OutlookVtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method vtigerCRMHandler\\:\\:getGroupIds\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'id\' might not exist on array\\{module\\: string, \\.\\.\\.\\<string, mixed\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'modifiedtime\' might not exist on array\\{module\\: string, \\.\\.\\.\\<string, mixed\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_revise expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, array\\<string, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$modifiedTime of function vtws_sync expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$groupIds might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/Handlers/vtigerCRMHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' might not exist on array\\{id\\: string\\|null, crmid\\?\\: string, mode\\: string, module\\: string, values\\?\\: array\\<string, mixed\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/WSAPP/OutlookSyncServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|string might not exist on array\\<non\\-falsy\\-string, mixed\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 5,
	'path' => __DIR__ . '/modules/WSAPP/OutlookSyncServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'values\' might not exist on array\\{id\\: string\\|null, mode\\: string, module\\: string, values\\?\\: array\\<string, mixed\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/WSAPP/SyncServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$element in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/SyncServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Path in require_once\\(\\) "include/Ajax/CommonAjax\\.php" is not a file or it does not exist\\.$#',
	'identifier' => 'requireOnce.fileNotFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/WSAPPAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function vtws_getCalendarEntityType expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/WorkFlowHandlers/WSAPPAssignToTracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$newRow of static method DataTransform\\:\\:sanitizeData\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/WorkFlowHandlers/WSAPPAssignToTracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getNewEntity\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/WorkFlowHandlers/WSAPPAssignToTracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:hasChanged\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/WorkFlowHandlers/WSAPPAssignToTracker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of method SyncHandler\\:\\:get\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/api/ws/Get.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'_id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/synclib/connectors/VtigerConnector.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'_serverid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/synclib/connectors/VtigerConnector.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method WSAPP_VtigerConnector\\:\\:getRecordModelFromData\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/synclib/connectors/VtigerConnector.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/modules/WSAPP/synclib/connectors/VtigerConnector.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'_syncidentificationkey\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/WSAPP/synclib/handlers/VtigerSyncEventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/modules/WSAPP/synclib/handlers/VtigerSyncEventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on non\\-empty\\-array\\<string, string\\> in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsFieldModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsFieldModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between float and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'label\' on array\\<string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileFields\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getModule\\(\\) on Settings_Webforms_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getDescription\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getEnabled\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getId\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getOwnerId\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getPublicId\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getReturnUrl\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getRoundrobin\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getRoundrobinOwnerId\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Webforms_Model\\:\\:getTargetModule\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method DateTimeField\\:\\:convertToDBFormat\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldNames of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<int\\|string, string\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sourceRecordId of function vtws_add_related expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldlabel of method Webforms_Field_Model\\:\\:setNeutralizedField\\(\\) expects string\\|false, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$required of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<string\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$value of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'emailoptout\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEmailRecipientsTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTWorkflowEntity\\:\\:getId\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'id\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$element of function vtws_update expects array\\{id\\: string, \\.\\.\\.\\<string, mixed\\>\\}, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method VTEntityDelta\\:\\:getOldEntity\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
];
$ignoreErrors[] = [
	'message' => '#^Trying to invoke string but it might not be a callable\\.$#',
	'identifier' => 'callable.nonCallable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityMethodManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\+\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 6,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\-\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 6,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \'\\:00\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTJsonCondition\\:\\:evaluate\\(\\) should return bool but returns bool\\|int\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LineItems\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'date_start\'\\|\'due_date\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset non\\-empty\\-string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function round expects float\\|int, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pattern of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method VTJsonCondition\\:\\:endsWith\\(\\) expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method VTJsonCondition\\:\\:startsWith\\(\\) expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function getValidDBInsertDateValue expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method VTJsonCondition\\:\\:getPicklistArray\\(\\) expects string\\|null, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method VTJsonCondition\\:\\:getPicklistArray\\(\\) expects string\\|null, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method VTJsonCondition\\:\\:getPicklistArray\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function array_key_exists expects array, array\\<string, mixed\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of function vtws_getWebserviceEntityId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$needle of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subStr of method VTJsonCondition\\:\\:endsWith\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subStr of method VTJsonCondition\\:\\:startsWith\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$fieldValue of method VTEntityDelta\\:\\:hasChanged\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTJsonCondition.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined static method Settings_Vtiger_CompanyDetails_Model\\:\\:getSetting\\(\\)\\.$#',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'modifiedby\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset non\\-empty\\-string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function decimalFormat expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$currencySymbol of static method CurrencyField\\:\\:appendCurrencySymbol\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace_callback expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Property VTSimpleTemplate\\:\\:\\$parent \\(VTWorkflowEntity\\) in empty\\(\\) is not falsy\\.$#',
	'identifier' => 'empty.property',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'task\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTTaskManager\\:\\:retrieveTask\\(\\) should return VTTask but returns VTTask\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method VTTaskManager\\:\\:unserializeTask\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Property VTTask\\:\\:\\$id \\(int\\|string\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$excludeModules in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTTaskManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$workflowId on VTTask\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'emailoptout\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<min, \\-1\\>\\|int\\<1, max\\>\\|non\\-falsy\\-string might not exist on array\\{1\\: \'Monday\', 2\\: \'Tuesday\', 3\\: \'Wednesday\', 4\\: \'Thursday\', 5\\: \'Friday\', 6\\: \'Saturday\', 7\\: \'Sunday\'\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of method Workflow\\:\\:setup\\(\\) expects array\\<int\\|string, string\\|null\\>, array\\<int\\|string, string\\|null\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$task of method VTTaskManager\\:\\:saveTask\\(\\) expects VTTask, VTTask\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$type of method VTWorkflowManager\\:\\:getWorkflowInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of function in_array expects array, array\\<int, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Property Workflow\\:\\:\\$id \\(int\\|string\\|null\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTWorkflowTemplateManager\\:\\:saveTemplate\\(\\) should return int\\|string but returns int\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowTemplateManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of method VTWorkflowTemplateManager\\:\\:getTemplatesForResult\\(\\) expects ADORecordSet\\|false, ADORecordSet\\|ADORecordSet_empty\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowTemplateManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method VTWorkflowManager\\:\\:deserializeWorkflow\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowTemplateManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Property VTWorkflowTemplate\\:\\:\\$id \\(int\\|string\\|null\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowTemplateManager.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTWorkflowUtils\\:\\:vtGetModules\\(\\) should return list\\<string\\> but returns list\\<string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getActivityType expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTWorkflowUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, int\\|string\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WorkFlowScheduler\\:\\:getWorkflowQuery\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'emailoptout\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<0, max\\> might not exist on non\\-empty\\-list\\<array\\{fieldname\\: string, operation\\: string, value\\: string, valuetype\\: string, joincondition\\: string, groupid\\: int\\|string, groupjoin\\?\\: string\\}\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of class EnhancedQueryGenerator constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkFlowScheduler.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_isModuleActive expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabid of function getTabModuleName expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$module of function getTranslatedString expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$request of function vtJsonDependentModules expects array\\<string, string\\>, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$request of function vtJsonFields expects array\\<string, string\\>, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/WorkflowComponents.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method assign\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 27,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method display\\(\\) on an unknown class vtigerCRM_Smarty\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class vtigerCRM_Smarty not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_EDIT_TASK\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_EDIT_TASK_TITLE\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_ERROR_NOT_ADMIN\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_ERROR_NO_TASK\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'LBL_ERROR_NO_WORKFLOW\' might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityTypeName of static method VTWSEntityType\\:\\:usingGlobalCurrentUser\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function vtlib_purifyForSql expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskId of method VTTaskManager\\:\\:retrieveTask\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskType of method VTTaskManager\\:\\:createTask\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$taskType of static method VTTaskType\\:\\:getInstanceFromTaskType\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, array\\<string, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$workflowId of method VTTaskManager\\:\\:createTask\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, array\\<string, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$arrays of function array_merge expects array, array\\<string, string\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$db_timezone$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$adb might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$app_strings might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$current_language might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/edittask.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and 24 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' 00\\:00\\:00\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between int\\|string and 86400 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between mixed and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function implode expects array\\<string\\>, array\\<int, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strrchr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 8,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function pow expects float\\|int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcadd expects numeric\\-string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcsub expects numeric\\-string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 8,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$timezoneId of function date_default_timezone_set expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$exponent of function pow expects float\\|int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$num2 of function bcadd expects numeric\\-string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$num2 of function bcsub expects numeric\\-string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$minutes \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always false\\.$#',
	'identifier' => 'booleanOr.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Unary operation "\\-" on mixed results in an error\\.$#',
	'identifier' => 'unaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$time_operand1 in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$time_operand2 in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$value on float\\|int\\|string\\|VTExpressionSymbol\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\!\\=" between float\\|int\\|string\\|VTExpressionSymbol\\|null and VTExpressionSymbol results in an error\\.$#',
	'identifier' => 'notEqual.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\=\\=" between float\\|int\\|string\\|VTExpressionSymbol\\|null and VTExpressionSymbol results in an error\\.$#',
	'identifier' => 'equal.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTExpressionParser\\:\\:atom\\(\\) should return float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode but returns float\\|int\\|string\\|VTExpressionSymbol\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 4,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTExpressionTreeNode\\:\\:getName\\(\\) should return VTExpressionSymbol but returns float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$arr of class VTExpressionTreeNode constructor expects non\\-empty\\-list\\<float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\>, array\\{float\\|int\\|string\\|VTExpressionSymbol\\|null, float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode, float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$arr of class VTExpressionTreeNode constructor expects non\\-empty\\-list\\<float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\>, array\\{float\\|int\\|string\\|VTExpressionSymbol\\|null, float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$arr of class VTExpressionTreeNode constructor expects non\\-empty\\-list\\<float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\>, non\\-empty\\-list\\<float\\|int\\|string\\|VTExpressionSymbol\\|VTExpressionTreeNode\\|null\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTParser.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$workflowname on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'\' and \'fieldname\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects int\\|string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getCurrencyName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupname of function getGrpId expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function vtlib_isModuleActive expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function getRoleName expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:sanitizeDateFieldsForInsert\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of function getUserId_Ol expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldData of function sendMailToUserOnDuplicationPrevention expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$destinationRecordIds of function relateEntities expects array\\<int\\|string\\>\\|int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fieldInstance in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEntityTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between int\\|non\\-empty\\-string and 24 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'19x\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$workflowname on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'refersTo\' might not exist on array\\{name\\: string, refersTo\\?\\: list\\<string\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 3 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, numeric\\-string, numeric\\-string, \'am\'\\|\'pm\'\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method VTWorkflowEntity\\:\\:get\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function ucfirst expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentIdField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between non\\-empty\\-string and 24 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'19x\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$workflowname on Workflow\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'refersTo\' might not exist on array\\{name\\: string, refersTo\\?\\: list\\<string\\>\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 3 might not exist on array\\{\\}\\|array\\{non\\-falsy\\-string, numeric\\-string, numeric\\-string, \'am\'\\|\'pm\'\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$elementid of function vtws_getIdComponents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method VTWorkflowEntity\\:\\:get\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$parentIdField might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:retrieveCurrentUserInfoFromFile\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:setEmailAccessCountValue\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:convertUrlsToTrackUrls\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'attachmentsid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'email\' on true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFileDetails\\(\\) on ModComments_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on ModComments_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method uploadAndSaveFile\\(\\) on ModComments_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'bccEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'ccEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'content\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fromEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fromName\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'replyTo\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'subject\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string\\|null, ccEmail\\: string\\|null, bccEmail\\: string\\|null, subject\\: string\\|null, content\\: string\\|null\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$address of method PHPMailer\\:\\:addReplyTo\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$content of static method Emails_Mailer_Model\\:\\:getProcessedContent\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$description of function getMergedDescription expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of method CRMEntity\\:\\:trash\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$name of method PHPMailer\\:\\:addBCC\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$name of method PHPMailer\\:\\:addCC\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$destinationRecordIds of function relateEntities expects array\\<int\\|string\\>\\|int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$modcommentsRecordModel might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method CRMEntity\\:\\:setEmailAccessCountValue\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTSendNotificationTask\\:\\:getContents\\(\\) should return string\\|false but returns non\\-empty\\-array\\<string, mixed\\>\\|string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'bccEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'ccEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'content\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fromEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'fromName\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'subject\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'toEmail\' might not exist on array\\{fromEmail\\: string, fromName\\: string\\|null, replyTo\\: string\\|null, toEmail\\: string, ccEmail\\: string, bccEmail\\: string, subject\\: string, content\\: string\\}\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$encodedValue of static method Zend_Json\\:\\:decode\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method DateTimeField\\:\\:getDisplayDate\\(\\) expects Users\\|null, CRMEntity given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method DateTimeField\\:\\:getDisplayTime\\(\\) expects Users\\|null, CRMEntity given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of method CRMEntity\\:\\:trash\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$from_name of function send_mail expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\|string on array\\<int\\|string, array\\<int\\|string, array\\<string, list\\<string\\>\\>\\>\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getChanged\\(\\) on array\\<string, string\\>\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFieldDataType\\(\\) on WebserviceField\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getReferenceList\\(\\) on WebserviceField\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method pauseTracking\\(\\) on array\\<string, mixed\\>\\|TrackableObject\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method resumeTracking\\(\\) on array\\<string, mixed\\>\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getCurrencyName expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityName of function vtws_getWebserviceEntityId expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method VTWorkflowEntity\\:\\:get\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldName of method VTWorkflowEntity\\:\\:set\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$groupname of function getGrpId expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ownerId of function vtws_getOwnerType expects int\\|string, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of method CRMEntity\\:\\:retrieve_entity_info\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$recordId of function isRecordExists expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$roleid of function getRoleName expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$row of static method DataTransform\\:\\:sanitizeDateFieldsForInsert\\(\\) expects array\\<string, mixed\\>, array\\<string, mixed\\>\\|TrackableObject given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$username of function getUserId_Ol expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function getValidDBInsertDateTimeValue expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, float\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$entityName of static method VtigerWebserviceObject\\:\\:fromName\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getOldEntity\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:setEntityDelta\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:setNewEntity\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$entityDelta of method VTEntityDelta\\:\\:setEntityDelta\\(\\) expects array\\<string, array\\{oldValue\\: mixed, currentValue\\: mixed\\}\\>, array\\<string, array\\{oldValue\\?\\: mixed, currentValue\\: mixed\\}\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$referenceRecordId of method VTUpdateFieldsTask\\:\\:getReferenceFieldFocus\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$vtEntityDelta might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 6,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatchTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getDisplayValue\\(\\) on Settings_CronTasks_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getRuntimeState\\(\\) on Settings_CronTasks_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object of method Tests\\\\Integration\\\\Cron\\\\DispatcherHelpersTest\\:\\:invokeProtectedString\\(\\) expects object, Settings_CronTasks_Record_Model\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringContainsString\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringNotContainsString\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringStartsWith\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of method FR_CronDispatcher\\:\\:releaseLock\\(\\) \\(void\\) is used\\.$#',
	'identifier' => 'method.void',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/DispatcherHelpersTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method save\\(\\) on Settings_CronTasks_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method set\\(\\) on Settings_CronTasks_Record_Model\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Tests\\\\Integration\\\\Cron\\\\SettingsScreenTest\\:\\:record\\(\\) should return Settings_CronTasks_Record_Model but returns Settings_CronTasks_Record_Model\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringContainsString\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 15,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$haystack of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringNotContainsString\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertStringStartsWith\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Cron/SettingsScreenTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method FR_BusinessDay\\:\\:isHoliday\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/BusinessDayTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/BusinessDayTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'compliance_checked_at\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/ComplianceOnSaveTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'compliance_notes\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/ComplianceOnSaveTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'compliance_status\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/ComplianceOnSaveTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 2,
	'path' => __DIR__ . '/tests/Integration/Documents/ComplianceOnSaveTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Tests\\\\Integration\\\\Documents\\\\DownloadAuditLogTest\\:\\:\\$attachmentIds \\(array\\<int, int\\>\\) does not accept array\\<int, bool\\|int\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Documents/DownloadAuditLogTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Tests\\\\Integration\\\\Migration\\\\CronSchedulerStabilityDatabaseTest\\:\\:fetchTask\\(\\) should return array\\<string, mixed\\> but returns array\\<int\\|string, string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/CronSchedulerStabilityDatabaseTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method execute\\(\\) on an unknown class Migration20260917072813_ConvertAllTablesToUtf8mb4\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method process\\(\\) on an unknown class Migration20260917072813_ConvertAllTablesToUtf8mb4\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$_transOK on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method CompleteTrans\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method StartTrans\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Class Migration20260917072813_ConvertAllTablesToUtf8mb4 not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class Migration20260917072813_ConvertAllTablesToUtf8mb4 not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 5,
	'path' => __DIR__ . '/tests/Integration/Migration/Utf8mb4ConversionTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to int\\.$#',
	'identifier' => 'cast.int',
	'count' => 2,
	'path' => __DIR__ . '/tests/Integration/ModTracker/RecentActivitiesOrderTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'permission_type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'target_id\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'target_type\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'value\' on array\\<int\\|string, string\\|null\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Tests\\\\Support\\\\DocumentsTestCase\\:\\:backupDocumentsSettings\\(\\) should return array\\<string, string\\> but returns array\\<string, string\\|null\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Tests\\\\Support\\\\DocumentsTestCase\\:\\:\\$savedSettings type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Tests\\\\Support\\\\DocumentsTestCase\\:\\:\\$savedWeeklyHolidays type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/DocumentsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method ErrorMsg\\(\\) on ADOConnection\\|false\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/ReportsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Tests\\\\Support\\\\ReportsTestCase\\:\\:fetchAll\\(\\) should return list\\<array\\<string, mixed\\>\\> but returns list\\<non\\-empty\\-array\\<int\\|string, string\\|null\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/ReportsTestCase.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(array\\<mixed\\>\\) of method UsersModuleTestDatabase\\:\\:pquery\\(\\) should be compatible with return type \\(ADORecordSet\\|ADORecordSet_empty\\|false\\) of method PearDatabase\\:\\:pquery\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/UsersModuleTestStubs.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 2 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 3 on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$taskName \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/claim_worker.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_slice expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/cron/run_vtigercron.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$record of method Users_Module_Model\\:\\:getQueryByModuleField\\(\\) expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/tests/Unit/Users/Models/ModuleTest.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
