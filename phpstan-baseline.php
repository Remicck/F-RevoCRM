<?php declare(strict_types = 1);

$ignoreErrors = [];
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
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and list\\<string\\>\\|string results in an error\\.$#',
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
	'message' => '#^Call to an undefined method CRMEntity\\:\\:save_module\\(\\)\\.$#',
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
	'message' => '#^Instantiated class UsersLastImport not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 4,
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
	'message' => '#^Method CRMEntity\\:\\:getSequnceNumber\\(\\) should return numeric\\-string but returns non\\-empty\\-string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\|string might not exist on array\\<string, string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_diff_assoc expects an array of values castable to string, array\\<string, array\\<int\\|string, string\\>\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module_name of method CRMEntity\\:\\:save\\(\\) expects string, string\\|null given\\.$#',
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
	'message' => '#^Parameter \\#2 \\$keyColumns of method ReportRunQueryPlanner\\:\\:registerTempTable\\(\\) expects list\\<string\\>\\|string, array\\{string, list\\<string\\>\\|string, string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$file_details of method CRMEntity\\:\\:uploadAndSaveFile\\(\\) expects array\\{name\\: string, type\\: string, tmp_name\\: string, error\\: int, size\\: int, original_name\\?\\: string\\|null\\}, array\\{name\\: non\\-empty\\-string, type\\: string, tmp_name\\: string, error\\: 0, size\\: int\\<1, max\\>, original_name\\: array\\<string\\>\\|string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fldvalue \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/data/CRMEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property CRMEntity\\:\\:\\$list_fields \\(array\\<string, array\\<int\\|string, string\\>\\>\\) in isset\\(\\) is not nullable\\.$#',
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
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/data/VTEntityDelta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_PDF_Model\\:\\:set\\(\\) invoked with 3 parameters, 2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/InventoryPDFController.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<mixed, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/ListViewController.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
];
$ignoreErrors[] = [
	'message' => '#^Function isPresentRelatedLists not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/ListView/RelatedListViewSession.php',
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
	'message' => '#^Offset string might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$comparator of static method EnhancedQueryGenerator\\:\\:getSpecialDateConditionValue\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$operator of method QueryGenerator\\:\\:addCondition\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$date \\(list\\<string\\>\\|string\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 4,
	'path' => __DIR__ . '/include/QueryGenerator/EnhancedQueryGenerator.php',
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
	'message' => '#^Function getAdvancedSearchCriteriaList not found\\.$#',
	'identifier' => 'function.notFound',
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
	'message' => '#^Parameter \\#1 \\$datetime of class DateTime constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Strict comparison using \\!\\=\\= between bool and 10 will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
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
	'message' => '#^Variable \\$value in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$value might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/include/QueryGenerator/QueryGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method Vtiger_Relation_Model\\:\\:getInstance\\(\\) invoked with 4 parameters, 2\\-3 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/AddRelated.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/ConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$recordId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/FileRetrieve.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/History.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'taxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset string on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$firstActiveCharge$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerInventoryOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property \\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool, default_value\\: string\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool\\}\\)\\:\\:\\$unique_key\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'parent_id\' might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array \\(list\\<non\\-empty\\-array\\<string, mixed\\>\\>\\) of array_values is already a list, call has no effect\\.$#',
	'identifier' => 'arrayValues.list',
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
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Variable \\$field might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerLineItemOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Method VtigerCRMActorMeta\\:\\:getReferenceList\\(\\) invoked with 1 parameter, 2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/LineItem/VtigerTaxMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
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
	'message' => '#^Property SessionManager\\:\\:\\$error is never written, only read\\.$#',
	'identifier' => 'property.onlyRead',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/SessionManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$row of method PearDatabase\\:\\:query_result\\(\\) expects int\\|numeric\\-string, \'allowduplicates\' given\\.$#',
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
	'message' => '#^Offset int\\|string might not exist on array\\<string, string\\|null\\>\\.$#',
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
	'message' => '#^Parameter \\#1 \\$name of function vtws_getModuleHandlerFromName expects string\\|false\\|null, mixed given\\.$#',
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
	'message' => '#^Variable \\$element in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/Webservices/VtigerActorOperation.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property \\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool, default_value\\: string\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool\\}\\)\\:\\:\\$unique_key\\.$#',
	'identifier' => 'property.notFound',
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
	'message' => '#^Loose comparison using \\=\\= between CRMEntity and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 3,
	'path' => __DIR__ . '/include/Webservices/VtigerCRMObject.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$moduleName of method VtigerCRMObject\\:\\:getModuleClassInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Access to an undefined property adoSchema\\:\\:\\$XMLS_DEBUG\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method ADOConnection\\:\\:setOption\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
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
	'message' => '#^Comparison operation "\\<" between int\\<1, max\\> and int\\<2, max\\> is always true\\.$#',
	'identifier' => 'smaller.alwaysTrue',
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
	'message' => '#^Parameter \\#3 \\$val of method ADOConnection\\:\\:updateBlob\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Variable \\$result_data might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/include/database/PearDatabase.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<array\\<string, string\\|null\\>\\>\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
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
	'message' => '#^Offset string might not exist on array\\<string, VTWSFieldType\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/events/VTWSEntityType.inc',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between non\\-falsy\\-string and \'\' will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/CronDispatcher.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 2,
	'path' => __DIR__ . '/include/utils/EditViewUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, array\\<mixed\\> given\\.$#',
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
	'message' => '#^Parameter \\#1 \\$column of method SqlResultIteratorRow\\:\\:get\\(\\) expects int\\|string, string\\|null given\\.$#',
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
	'message' => '#^Loose comparison using \\=\\= between float and \'\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string might not exist on array\\<string, mixed\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_unique expects an array of values castable to string, array\\<mixed\\> given\\.$#',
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
	'message' => '#^Parameter \\#1 \\$module of static method CRMEntity\\:\\:getInstance\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of static method Import_Reference_Model\\:\\:parse\\(\\) expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function addToProductDemand expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$qty of function deductFromProductDemand expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$fieldName of method VTEntityDelta\\:\\:hasChanged\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Variable \\$lineItemDetails in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/InventoryUtils.php',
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
	'message' => '#^Property CRMEntity\\:\\:\\$IsCustomModule \\(bool\\) does not accept array\\<int\\|string, list\\<string\\>\\|string\\>\\|bool\\|string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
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
	'message' => '#^Cannot use array destructuring on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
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
	'message' => '#^Loose comparison using \\!\\= between array\\{15, 16, 52, 53, 54, 55, 59, 62, \\.\\.\\.\\}\\|array\\{5, 6, 23, 70\\}\\|array\\{52\\} and null will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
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
	'message' => '#^Part \\$fieldValue \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 3,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$where in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/include/utils/utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 13,
	'path' => __DIR__ . '/modules/Accounts/Accounts.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Assets/Assets.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/Calendar/Activity.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$recordId of method VTEntityDelta\\:\\:getEntityDelta\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Parameter \\#1 \\$userid of method Appointment\\:\\:readAppointment\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Call to an undefined method ADORecordSet\\|ADORecordSet_empty\\:\\:MoveNext\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/actions/ExportData.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'function\' on array\\{component\\: list\\<string\\>\\|string, type\\?\\: string, function\\: non\\-falsy\\-string\\} in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/iCal/iCalendar_components.php',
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
	'message' => '#^Parameter \\#1 \\$format of function date expects string, float\\|int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Calendar/views/Import.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 5,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'header\' does not exist on array\\{query\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 3,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$related_list of method Campaigns\\:\\:add_status_popup\\(\\) expects array\\{header\\: list\\<string\\>, entries\\: array\\<int\\|string, array\\<int, string\\>\\>\\}, array\\{query\\: string\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Campaigns/Campaigns.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tabId of method Users_Privileges_Model\\:\\:hasModulePermission\\(\\) expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Campaigns/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 11,
	'path' => __DIR__ . '/modules/Contacts/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Contacts/Contacts.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<1, max\\> on 0\\|0\\.0\\|array\\<int\\<1, max\\>, mixed\\>\\|string\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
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
	'message' => '#^Loose comparison using \\=\\= between int\\|string\\|false and mixed will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 2,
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
	'message' => '#^Offset mixed might not exist on array\\<string, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomView/CustomView.php',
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
	'message' => '#^Offset int\\<0, max\\> on array\\<string, array\\{columns\\: non\\-empty\\-array\\<int\\<\\-1, max\\>, array\\{columnname\\: string, comparator\\: string\\|null, value\\: mixed, column_condition\\: string\\|null\\}\\>, condition\\: string\\|null\\}\\> in empty\\(\\) does not exist\\.$#',
	'identifier' => 'empty.offset',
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
	'message' => '#^Call to function is_array\\(\\) with list\\<non\\-empty\\-array\\<string, mixed\\>\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/apis/FetchRelatedRecords.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of function vtws_getName expects Users\\|Users_Record_Model, Users\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between string\\|null and 4 will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/CustomerPortal/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Dailyreports/Dailyreports.php',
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
	'message' => '#^Return type \\(array\\<int\\|string, string\\|null\\>\\) of method Documents_Record_Model\\:\\:getFileDetails\\(\\) should be compatible with return type \\(list\\<array\\<int\\|string, string\\|null\\>\\>\\) of method Vtiger_Record_Model\\:\\:getFileDetails\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Documents/models/Record.php',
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
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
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
	'message' => '#^Binary operation "\\." between \'Email ids are…\' and list results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/mail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$row of method PearDatabase\\:\\:query_result\\(\\) expects int\\|numeric\\-string, \'messageid\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/models/Mailer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$row of method PearDatabase\\:\\:query_result\\(\\) expects int\\|numeric\\-string, \'refids\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Emails/models/Mailer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dateTime of method Google\\\\Service\\\\Calendar\\\\EventDateTime\\:\\:setDateTime\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method Google\\\\Service\\\\Calendar\\\\Event\\:\\:setId\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/connectors/Calendar.php',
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
	'message' => '#^Call to function is_array\\(\\) with array\\<Google\\\\Service\\\\Calendar\\\\EventAttendee\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/models/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$when in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 4,
	'path' => __DIR__ . '/modules/Google/models/Calendar.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Google_Oauth2_Connector\\:\\:getHttpClient\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Google/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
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
	'message' => '#^Return type \\(array\\{list\\: list\\<array\\<string, string\\|null\\>\\>, row_count\\: int\\|null, next_offset\\: null, previous_offset\\: null\\}\\) of method HelpDesk\\:\\:process_list_query\\(\\) should be compatible with return type \\(array\\{list\\: list\\<static\\(CRMEntity\\)\\>, row_count\\: int\\|null, next_offset\\: int, previous_offset\\: int\\}\\) of method CRMEntity\\:\\:process_list_query\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/HelpDesk/HelpDesk.php',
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
	'message' => '#^Argument of an invalid type array\\<string, string\\>\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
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
	'message' => '#^Loose comparison using \\!\\= between Vtiger_Field_Model\\|WebserviceField and null will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/actions/Data.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between mixed and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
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
	'message' => '#^Undefined variable\\: \\$current_user$#',
	'identifier' => 'variable.undefined',
	'count' => 8,
	'path' => __DIR__ . '/modules/Import/helpers/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between 1 and 1 will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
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
	'message' => '#^Call to an undefined method Import_FileReader_Reader\\|Import_ICSReader_Reader\\:\\:deleteFile\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Import_FileReader_Reader\\|Import_ICSReader_Reader\\:\\:getErrorMessage\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Import_FileReader_Reader\\|Import_ICSReader_Reader\\:\\:getNumberOfRecordsRead\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Import_FileReader_Reader\\|Import_ICSReader_Reader\\:\\:getStatus\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Import_FileReader_Reader\\|Import_ICSReader_Reader\\:\\:read\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Import/views/Main.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined static method Import_Map_Model\\:\\:updateMap\\(\\)\\.$#',
	'identifier' => 'staticMethod.notFound',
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
	'message' => '#^Binary operation "\\." between mixed and \'\\:\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Install/models/Utils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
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
	'message' => '#^Parameter \\#1 \\$option of function ini_get expects string, false given\\.$#',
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
	'message' => '#^Strict comparison using \\=\\=\\= between array\\{hdnSubTotal\\: numeric\\-string, discount_type_final\\: mixed\\} and \'amount\' will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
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
	'message' => '#^Cannot access offset \'chargesAndItsTaxes\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/Detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Inventory_Record_Model\\:\\:getPDFFileName\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Inventory/views/SendEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Invoice/Invoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 5,
	'path' => __DIR__ . '/modules/Leads/Leads.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between mixed~\\(\'account_id\'\\|\'assigned_user_id\'\\|true\\) and \'account_id\' will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Leads/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$mailuid$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/MailManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$recordModel \\(Vtiger_Record_Model\\) of method MailManager_Relate_Action\\:\\:__SaveAttachements\\(\\) should be compatible with parameter \\$basefocus \\(CRMEntity\\) of method Vtiger_MailScannerAction\\:\\:__SaveAttachements\\(\\)$#',
	'identifier' => 'method.childParameterType',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/actions/Relate.php',
];
$ignoreErrors[] = [
	'message' => '#^Method MailManager_Draft_Model\\:\\:getDrafts\\(\\) should return list\\<array\\<string, mixed\\>\\>\\|string\\|false but returns array\\|ArrayAccess\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mails of method MailManager_Folder_Model\\:\\:setMails\\(\\) expects list\\<array\\<string, mixed\\>\\|MailManager_Message_Model\\>, array\\|ArrayAccess\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/models/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/MailManager/views/ComposeEmail.php',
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
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Call to function is_array\\(\\) with array\\<string, string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 4 does not exist on array\\{\'description\', \'description\', 1\\}\\|array\\{\'potentialname\', \'projectname\', 0\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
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
	'message' => '#^Variable \\$fieldId might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/660_to_700.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\<int, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\<int, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/701_to_710.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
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
	'message' => '#^Access to an undefined property Vtiger_Field\\:\\:\\$diplaytype\\.$#',
	'identifier' => 'property.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Migration/schema/738_to_7381.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class ModComments_DetailViewBlockCommentWidget not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/ModComments/ModComments.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ModComments/ModCommentsCore.php',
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
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 6,
	'path' => __DIR__ . '/modules/Potentials/Potentials.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entityvalues of function vtws_convertPotential expects array\\{potentialId\\: string, assignedTo\\?\\: string, transferRelatedRecordsTo\\?\\: string, entities\\: array\\<string, array\\{create\\: bool, name\\: string, source\\?\\: string\\}\\>\\}, array\\{assignedTo\\: string, potentialId\\: string, entities\\?\\: array\\{Project\\: non\\-empty\\-array\\}\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Potentials/views/SaveConvertPotential.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{header\\: list\\<string\\>, entries\\: list\\<list\\<float\\|int\\|string\\|null\\>\\>\\|null, navigation\\: list\\<mixed\\>\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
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
	'message' => '#^Undefined variable\\: \\$listPrice$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/actions/RelationAjax.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$newQuery might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/Relation.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method PriceBooks_RelationListView_Model\\:\\:getReferenceFieldJoinClause\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/PriceBooks/models/RelationListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 11,
	'path' => __DIR__ . '/modules/Products/Products.php',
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
	'message' => '#^Parameter \\#1 \\$num of function number_format expects float, float\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$row of method PearDatabase\\:\\:query_result\\(\\) expects int\\|numeric\\-string, \'discontinued\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Products/models/Record.php',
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
	'message' => '#^Parameter \\#1 \\$image of function imagedestroy expects GdImage, GdImage\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$height of function imagecreate expects int\\<1, max\\>, float\\<0\\.0, max\\>\\|int\\<0, max\\> given\\.$#',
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
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/Project/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ProjectMilestone/ProjectMilestone.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$thismodule might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/modules/ProjectTask/ProjectTask.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/PurchaseOrder/PurchaseOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/Quotes/Quotes.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'\'\\|\'0\'\\|\'1\'\\|\'2\'\\|\'3\' might not exist on array\\{array\\{array\\{columnname\\: \'vtiger_leaddetails…\', sortorder\\: \'Ascending\'\\}\\}, array\\{array\\{columnname\\: \'vtiger_leaddetails…\', sortorder\\: \'Ascending\'\\}\\}, array\\{array\\{columnname\\: \'vtiger_potential…\', sortorder\\: \'Ascending\'\\}\\}, array\\{array\\{columnname\\: \'vtiger…\', sortorder\\: \'Ascending\'\\}\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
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
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\{value\\: string, type\\: string\\|null\\}\\|string\\|null results in an error\\.$#',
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
	'message' => '#^Offset 4 on non\\-empty\\-list\\<string\\> in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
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
	'message' => '#^Parameter \\#1 \\$advfilterlist of method ReportRun\\:\\:generateAdvFilterSql\\(\\) expects array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\>, array\\<int\\|string, array\\{columns\\: non\\-empty\\-list\\<array\\{columnname\\: string, comparator\\: string, value\\: float\\|int\\|string\\|null, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$crmid of function getSalesEntityType expects float\\|int\\|string\\|null, array\\<string, string\\|null\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$reportid of method CRMEntity\\:\\:generateReportsSecQuery\\(\\) expects bool\\|int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$fieldvalue \\(array\\{value\\: string, type\\: string\\|null\\}\\|string\\|null\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportRun.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between WebserviceField and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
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
	'message' => '#^Function transformAdvFilterListToDBFormat\\(\\) should return array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: string, column_condition\\: string\\}\\>, condition\\?\\: string\\}\\> but returns array\\<int\\|string, array\\{columns\\: array\\<int, array\\{columnname\\: string, comparator\\: string, value\\: mixed, column_condition\\: string\\}\\|array\\{value\\: mixed\\}\\>, condition\\?\\: string\\}\\>\\.$#',
	'identifier' => 'return.type',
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
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects bool\\|float\\|int\\|string\\|null, array\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/ReportUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between WebserviceField and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 4,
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
	'message' => '#^Loose comparison using \\=\\= between non\\-empty\\-array\\<int\\|string, string\\|null\\> and \'Calendar\' will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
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
	'message' => '#^Strict comparison using \\!\\=\\= between WebserviceField and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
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
	'message' => '#^Offset 5 might not exist on non\\-empty\\-list\\<string\\>\\|null\\.$#',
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
	'message' => '#^Undefined variable\\: \\$moduleModel$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and array\\<string\\>\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between WebserviceField and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/models/Record.php',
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
	'message' => '#^Variable \\$module might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Reports/views/Detail.php',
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
	'message' => '#^Parameter \\#1 \\$moduleName of method Vtiger_Record_Model\\:\\:setModule\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Undefined variable\\: \\$matches$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/SMSNotifier/providers/MobileMessenger.php',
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
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/modules/SalesOrder/SalesOrder.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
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
	'message' => '#^Comparison operation "\\>" between 3 and 0 is always true\\.$#',
	'identifier' => 'greater.alwaysTrue',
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
	'message' => '#^Call to an undefined method Services\\:\\:ismember_check\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/Services.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 6,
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
	'message' => '#^Parameter \\#2 \\$row of method PearDatabase\\:\\:query_result\\(\\) expects int\\|numeric\\-string, \'discontinued\' given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Services/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Vtiger_Response\\:\\:setError\\(\\) invoked with 0 parameters, 1\\-3 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/CronTasks/actions/UpdateSequence.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$module of function getTabid expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/CustomerPortal/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Static call to instance method Settings_EmailTemplates_Module_Model\\:\\:getAll\\(\\)\\.$#',
	'identifier' => 'method.staticCall',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/EmailTemplates/views/List.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'password\' on array\\<int\\|string, string\\|null\\>\\|false\\|null\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/ExtensionStore/connectors/ExtnStore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of method Michelf\\\\Markdown\\:\\:transform\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/ExtensionStore/models/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Settings_ExtensionStore_Extension_Model\\:\\:unsetPassword\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/ExtensionStore/views/ExtensionStore.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 might not exist on array\\<int, string\\>\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/LayoutEditor/models/Field.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(array\\<string, array\\<int\\|string, Settings_Leads_Field_Model\\>\\>\\) of method Settings_Leads_Module_Model\\:\\:getFields\\(\\) should be compatible with return type \\(array\\<string, Vtiger_Field_Model\\>\\) of method Vtiger_Module_Model\\:\\:getFields\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Leads/models/Module.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between DOMElement and null will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/modules/Settings/MailConverter/handlers/MailParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$enabled \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/MailConverter/models/Record.php',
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
	'message' => '#^Undefined variable\\: \\$moduleModel$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$wf of static method Settings_Workflows_Record_Model\\:\\:getInstanceFromWorkflowObject\\(\\) expects Workflow, Workflow\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/Record.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access property \\$workflowId on VTTask\\|false\\.$#',
	'identifier' => 'property.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/TaskRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$task of static method Settings_Workflows_TaskRecord_Model\\:\\:getInstanceFromTaskObject\\(\\) expects VTTask, VTTask\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Settings/Workflows/models/TaskRecord.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$operationId of function vtws_addWebserviceOperationParam expects int\\|string, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$handlerFilePath of function vtws_addWebserviceOperation expects string, list\\<string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/DefaultDataPopulator.php',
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
	'message' => '#^Method Users_ListView_Model\\:\\:getQuery\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/ListView.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Users_Privileges_Model\\:\\:getInstanceById\\(\\) should return Users_Privileges_Model but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/models/Privileges.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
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
	'message' => '#^Call to an undefined method Users_ChangePassword_View\\:\\:getUI5EmbedURL\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/modules/Users/views/ChangePassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between array\\{query\\: string\\} and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 4,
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
	'message' => '#^Access to private property \\$assignToChangedRecords of parent class vtigerCRMHandler\\.$#',
	'identifier' => 'property.private',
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
	'count' => 1,
	'path' => __DIR__ . '/modules/WSAPP/synclib/connectors/VtigerConnector.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on non\\-empty\\-array\\<string, string\\> in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/capture.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$values of function sprintf expects bool\\|float\\|int\\|string\\|null, array\\<mixed\\>\\|string given\\.$#',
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
	'message' => '#^Binary operation "\\+" between float\\<0\\.0, max\\> and string results in an error\\.$#',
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
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\<string, mixed\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of static method DateTimeField\\:\\:convertToDBFormat\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fieldNames of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<int\\|string, string\\>, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fieldlabel of method Webforms_Field_Model\\:\\:setNeutralizedField\\(\\) expects string\\|false, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$required of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<string\\>, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$value of method Webforms_Model\\:\\:setFields\\(\\) expects array\\<string, mixed\\>, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/Webforms/model/WebformsModel.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between VTWorkflowEntity and null will always evaluate to false\\.$#',
	'identifier' => 'equal.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTEntityCache.inc',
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
	'message' => '#^Parameter \\#1 \\$str of function decode_html expects bool\\|float\\|int\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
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
	'message' => '#^Parameter \\#1 \\$userid of method Users\\:\\:retrieveCurrentUserInfoFromFile\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between \'Events\' and \'Events\' will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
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
	'message' => '#^Binary operation "\\*" between bool\\|float\\|int\\|string\\|null and 24 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\*" between bool\\|float\\|int\\|string\\|null and bool\\|float\\|int\\|string\\|null results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between bool\\|float\\|int\\|string\\|null and float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|non\\-falsy\\-string\\|true results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between int\\|string and 86400 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function pow expects float\\|int, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$exponent of function pow expects float\\|int, float\\|int\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
];
$ignoreErrors[] = [
	'message' => '#^Unary operation "\\-" on bool\\|float\\|int\\|string\\|null results in an error\\.$#',
	'identifier' => 'unaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/expression_engine/VTExpressionEvaluater.inc',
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
	'message' => '#^Offset 1 on array\\{non\\-falsy\\-string, numeric\\-string, numeric\\-string, \'am\'\\} on left side of \\?\\? always exists and is not nullable\\.$#',
	'identifier' => 'nullCoalesce.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateEventTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 on array\\{non\\-falsy\\-string, numeric\\-string, numeric\\-string, \'am\'\\} on left side of \\?\\? always exists and is not nullable\\.$#',
	'identifier' => 'nullCoalesce.offset',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTCreateTodoTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method VTEntityCache\\:\\:forId\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$attachmentId of method ModComments_Record_Model\\:\\:uploadAndSaveFile\\(\\) expects int\\|string, string\\|null given\\.$#',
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
	'message' => '#^Parameter \\#5 \\$destinationRecordIds of function relateEntities expects array\\<int\\|string\\>\\|int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Property PHPMailer\\:\\:\\$From \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between ModComments_Record_Model and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$fileDetails in empty\\(\\) always exists and is not falsy\\.$#',
	'identifier' => 'empty.variable',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTEmailTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Method VTSendNotificationTask\\:\\:getContents\\(\\) should return string\\|false but returns non\\-empty\\-array\\<string, mixed\\>\\|string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$id of method CRMEntity\\:\\:trash\\(\\) expects int\\|string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$currencyid of function getCurrencyName expects int\\|string, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ids of static method Vtiger_Functions\\:\\:getOwnerRecordLabels\\(\\) expects array\\<int\\|string\\|null\\>\\|int\\|string\\|null, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true given\\.$#',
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
	'message' => '#^Parameter \\#1 \\$value of static method CurrencyField\\:\\:convertToUserFormat\\(\\) expects float\\|int\\|string\\|null, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/modules/com_vtiger_workflow/tasks/VTUpdateFieldsTask.inc',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$elemId of function vtws_getId expects int\\|string\\|null, float\\|int\\|string given\\.$#',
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
	'message' => '#^Parameter \\#3 \\$entityDelta of method VTEntityDelta\\:\\:setEntityDelta\\(\\) expects array\\<string, array\\{oldValue\\: mixed, currentValue\\: mixed\\}\\>, array\\<string, array\\{oldValue\\: mixed, currentValue\\: mixed\\}\\|array\\{oldValue\\?\\: mixed, currentValue\\: string\\}\\> given\\.$#',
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
	'message' => '#^Possibly invalid array key type float\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string\\|true\\.$#',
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
	'message' => '#^Argument of an invalid type array\\<int\\|string, \\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool, default_value\\: string\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool\\}\\)\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Database/PearDatabaseAdodbTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertIsObject\\(\\) with \\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: false, has_default\\: true, default_value\\: string\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: false, has_default\\: false\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: true\\}\\) will always evaluate to true\\.$#',
	'identifier' => 'staticMethod.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Database/PearDatabaseAdodbTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\<int\\|string, \\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool, default_value\\: string\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool, has_default\\: bool\\}\\)\\|\\(ADOFieldObject&object\\{not_null\\: bool, primary_key\\: bool, auto_increment\\: bool, unsigned\\: bool, zerofill\\: bool, binary\\: bool\\}\\)\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Database/PearDatabaseAdodbTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$t of method ADORecordSet\\:\\:metaType\\(\\) expects ADOFieldObject\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Database/PearDatabaseAdodbTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Tests\\\\Integration\\\\Migration\\\\RemoveMobileModuleTest\\:\\:\\$savedRows \\(array\\<string, list\\<array\\<string, mixed\\>\\>\\>\\) does not accept non\\-empty\\-array\\<string, list\\<array\\<int\\|string, mixed\\>\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Migration/RemoveMobileModuleTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:passkeyRegisterUserCredential\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Modules/Users/PasskeyCredentialStorageTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'modifieduser\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Webservices/HistoryTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'values\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Webservices/HistoryTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, Closure\\(array\\)\\: mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Integration/Webservices/HistoryTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(PasskeyTestResult\\) of method PasskeyTestDatabase\\:\\:pquery\\(\\) should be compatible with return type \\(ADORecordSet\\|ADORecordSet_empty\\|false\\) of method PearDatabase\\:\\:pquery\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Support/PasskeyTestStubs.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined static property Google_Utils_Helper\\:\\:\\$selectedCalendar\\.$#',
	'identifier' => 'staticProperty.notFound',
	'count' => 4,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined static property Google_Utils_Helper\\:\\:\\$syncTime\\.$#',
	'identifier' => 'staticProperty.notFound',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined static property Google_Utils_Helper\\:\\:\\$updatedSyncTimes\\.$#',
	'identifier' => 'staticProperty.notFound',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined static method Google_Utils_Helper\\:\\:reset\\(\\)\\.$#',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function assert\\(\\) with true will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertNull\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'staticMethod.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between Google\\\\Client and Google\\\\Client will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$SyncState of method Google_Calendar_Connector\\:\\:getCalendar\\(\\) expects WSAPP_SyncStateModel, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$SyncState of method Google_Calendar_Connector\\:\\:pull\\(\\) expects WSAPP_SyncStateModel, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$oauth2Connection of method Google_Calendar_Connector\\:\\:__construct\\(\\) expects Google_Oauth2_Connector\\|null, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$syncController of method WSAPP_BaseConnector\\:\\:setSynchronizeController\\(\\) expects WSAPP_SynchronizeController, class@anonymous/tests/Unit/Google/CalendarConnectorTest\\.php\\:626 given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Model\\:\\:getEndDate\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Model\\:\\:getEndTimeUTC\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Model\\:\\:getStartDate\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Model\\:\\:getStartTimeUTC\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method Google_Calendar_Model\\:\\:getVisibility\\(\\) expects Users_Record_Model, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of method Google_Calendar_Connector\\:\\:getCalendar\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of method Google_Calendar_Connector\\:\\:pull\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of method Google_Calendar_Connector\\:\\:push\\(\\) expects Users_Record_Model, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of method Google_Calendar_Connector\\:\\:transformToTargetRecord\\(\\) expects Users_Record_Model\\|false, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/tests/Unit/Google/CalendarConnectorTest.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Vtiger_Record_Model\\:\\:passkeyRegisterUserCredential\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/tests/Unit/Users/Helpers/MultiFactorAuthenticationPasskeyTest.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
