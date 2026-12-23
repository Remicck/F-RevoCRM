<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

use Sabre\VObject\Component\VCalendar;
use Sabre\VObject\Reader;

/**
 * Composer 管理の sabre/vobject をバックエンドに持つ iCalendar 互換アダプタ。
 * 旧 Bennu RFC2445 実装 (iCalendar_*.php / ical-parser-class.php) を置換する。
 */
class iCalendar_component {
	/** @var string */
	public $name = '';

	/** @var array<string, list<array{value: string, params: array<string, string>}>> */
	public $properties = array();

	/** @var list<iCalendar_component> */
	public $components = array();

	/** @var array<string, array<string, mixed>> */
	public $mapping_arr = array();

	/** @var array<string, string> */
	public $field_mapping_arr = array();

	public function add_property($name, $value = null, $parameters = null) {
		$name = strtoupper((string)$name);
		if ($value === null || $value === '') {
			return false;
		}
		$params = is_array($parameters) ? $parameters : array();
		if (!isset($this->properties[$name])) {
			$this->properties[$name] = array();
		}
		$this->properties[$name][] = array(
			'value' => (string)$value,
			'params' => $params,
		);
		return true;
	}

	public function add_component($component) {
		if ($component instanceof self) {
			$this->components[] = $component;
			return true;
		}
		return false;
	}

	public function assign_values($activity) {
		if (!is_array($activity)) {
			return false;
		}
		foreach ($this->mapping_arr as $key => $components) {
			if (!is_array($components['component']) && empty($components['function'])) {
				$field = $components['component'];
				if (isset($activity[$field]) && $activity[$field] !== '') {
					$this->add_property($key, $activity[$field]);
				}
			} elseif (is_array($components['component']) && empty($components['function'])) {
				$valueParts = array();
				foreach ($components['component'] as $comp) {
					if (isset($activity[$comp]) && $activity[$comp] !== '') {
						$valueParts[] = $activity[$comp];
					}
				}
				if (!empty($valueParts)) {
					$this->add_property($key, implode(',', $valueParts));
				}
			} elseif (!empty($components['function'])) {
				$func = $components['function'];
				$this->$func($activity);
			}
		}
		return true;
	}

	/**
	 * Sabre\VObject のコンポーネントツリーへ変換する。
	 */
	protected function appendToVObject(VCalendar $vcal, \Sabre\VObject\Component $parent) {
		$comp = $vcal->createComponent($this->name);
		foreach ($this->properties as $propName => $entries) {
			foreach ($entries as $entry) {
				$comp->add($propName, $entry['value'], $entry['params']);
			}
		}
		foreach ($this->components as $child) {
			$child->appendToVObject($vcal, $comp);
		}
		$parent->add($comp);
	}

	public function generateArray($ical_activity) {
		global $current_user;
		$activity = array();
		$activitytype = $ical_activity['TYPE'] ?? 'VEVENT';
		$modtype = ($activitytype === 'VEVENT') ? 'Events' : 'Calendar';
		$userId = (is_object($current_user) && isset($current_user->id)) ? $current_user->id : 1;

		foreach ($this->mapping_arr as $key => $comp) {
			$type = $comp['type'] ?? 'string';
			$component = $comp['component'];
			if (!is_array($component)) {
				if ($type !== 'user') {
					$val = $ical_activity[$key] ?? null;
					$targetField = $this->field_mapping_arr[$component] ?? $component;
					if (!function_exists('getFieldVisibilityPermission') || getFieldVisibilityPermission($modtype, $userId, $targetField) == '0') {
						$activity[$targetField] = $val;
					} else {
						$activity[$targetField] = '';
					}
				}
			} else {
				$dateTimeMap = array('DTSTART', 'DTEND', 'DTSTART;VALUE=DATE', 'DTEND;VALUE=DATE');
				if ($key === 'DTSTAMP' && array_key_exists('DTSTART;VALUE=DATE', $ical_activity)) {
					continue;
				}
				if (in_array($key, $dateTimeMap, true)) {
					if (array_key_exists($key, $ical_activity)) {
						$temp = $ical_activity[$key];
					} else {
						continue;
					}
				} else {
					$temp = $ical_activity[$key] ?? null;
				}

				$values = array();
				if ($type === 'string' && is_string($temp)) {
					$values = explode(',', $temp);
				} elseif ($type === 'datetime' && !empty($temp)) {
					$values = $this->strtodatetime($temp);
				} elseif ($type === 'date' && !empty($temp)) {
					$values = $this->strtodatetime($temp . 'T000000Z');
				}

				$count = 0;
				foreach ($component as $index) {
					if (!isset($activity[$index])) {
						$targetField = $this->field_mapping_arr[$index] ?? $index;
						$val = $values[$count] ?? null;
						if (!function_exists('getFieldVisibilityPermission') || getFieldVisibilityPermission($modtype, $userId, $targetField) == '0') {
							$activity[$targetField] = $val;
						} else {
							$activity[$targetField] = '';
						}
					}
					$count++;
				}
			}
		}

		if ($activitytype === 'VEVENT') {
			$activity['activitytype'] = 'Meeting';
			if (!empty($ical_activity['VALARM']) && !empty($ical_activity['VALARM']['TRIGGER'])) {
				$temp = str_replace(array('P', '-'), '', (string)$ical_activity['VALARM']['TRIGGER']);
				$durationTypeCharacters = array('W', 'D', 'T', 'H', 'M', 'S');
				$reminder_time = 0;
				foreach ($durationTypeCharacters as $durationType) {
					if (strpos($temp, $durationType) === false) {
						continue;
					}
					$parts = explode($durationType, $temp, 2);
					$durationValue = $parts[0];
					$temp = $parts[1] ?? '';
					$duration = (int)$durationValue;
					switch ($durationType) {
						case 'W':
							$reminder_time += 7 * 24 * 60 * $duration;
							break;
						case 'D':
							$reminder_time += 24 * 60 * $duration;
							break;
						case 'T':
							break;
						case 'H':
							$reminder_time += $duration * 60;
							break;
						case 'M':
							$reminder_time += $duration;
							break;
					}
				}
				$activity['reminder_time'] = $reminder_time;
			}
		} else {
			$activity['activitytype'] = 'Task';
		}

		return $activity;
	}

	public function strtodatetime($date) {
		$date = preg_replace('/[A-Za-z_\-\:]*/', '', (string)$date);
		$year = substr($date, 0, 4);
		$month = substr($date, 4, 2);
		$day = substr($date, 6, 2);
		$hours = substr($date, 8, 2) ?: '00';
		$minutes = substr($date, 10, 2) ?: '00';
		$seconds = substr($date, 12, 2) ?: '00';
		return array(
			$year . '-' . $month . '-' . $day,
			$hours . ':' . $minutes . ':' . $seconds,
		);
	}
}

class iCalendar extends iCalendar_component {
	public $name = 'VCALENDAR';

	public function serialize() {
		$vcal = new VCalendar(array(
			'VERSION' => '2.0',
			'PRODID' => '-//F-RevoCRM//Calendar//EN',
			'CALSCALE' => 'GREGORIAN',
		), false);
		foreach ($this->properties as $propName => $entries) {
			foreach ($entries as $entry) {
				$vcal->add($propName, $entry['value'], $entry['params']);
			}
		}
		foreach ($this->components as $child) {
			$child->appendToVObject($vcal, $vcal);
		}
		return $vcal->serialize();
	}
}

class iCalendar_timezone extends iCalendar_component {
	public $name = 'VTIMEZONE';
}

class iCalendar_event extends iCalendar_component {
	public $name = 'VEVENT';
	public $mapping_arr = array(
		'UID'                => array('component' => 'id', 'type' => 'string'),
		'CLASS'              => array('component' => 'visibility', 'type' => 'string'),
		'DESCRIPTION'        => array('component' => 'description', 'type' => 'string'),
		'DTSTART'            => array('component' => array('date_start', 'time_start'), 'function' => 'iCalendar_event_dtstart', 'type' => 'datetime'),
		'DTEND'              => array('component' => array('due_date', 'time_end'), 'function' => 'iCalendar_event_dtend', 'type' => 'datetime'),
		'DTSTAMP'            => array('component' => array('date_start', 'time_start'), 'function' => 'iCalendar_event_dtstamp', 'type' => 'datetime'),
		'LOCATION'           => array('component' => 'location', 'type' => 'string'),
		'STATUS'             => array('component' => 'eventstatus', 'type' => 'string'),
		'SUMMARY'            => array('component' => 'subject', 'type' => 'string'),
		'PRIORITY'           => array('component' => 'priority', 'type' => 'string'),
		'ATTENDEE'           => array('component' => 'activityid', 'function' => 'iCalendar_event_attendee', 'type' => 'user'),
		'RESOURCES'          => array('component' => array('location', 'eventstatus'), 'type' => 'string'),
		'DTSTART;VALUE=DATE' => array('component' => array('date_start', 'time_start'), 'type' => 'date'),
		'DTEND;VALUE=DATE'   => array('component' => array('due_date', 'time_end'), 'type' => 'date'),
	);
	public $field_mapping_arr = array(
		'priority' => 'taskpriority',
	);

	public function iCalendar_event_dtstamp($activity) {
		$ts = strtotime(($activity['date_start'] ?? '') . ' ' . ($activity['time_start'] ?? '00:00:00'));
		if ($ts === false) {
			$ts = time();
		}
		$this->add_property('DTSTAMP', gmdate('Ymd', $ts) . 'T' . gmdate('His', $ts) . 'Z');
		return true;
	}

	public function iCalendar_event_dtstart($activity) {
		$time = str_pad(str_replace(':', '', (string)($activity['time_start'] ?? '000000')), 6, '0');
		$date = str_replace('-', '', (string)($activity['date_start'] ?? ''));
		if ($date !== '') {
			$this->add_property('DTSTART', $date . 'T' . $time . 'Z');
		}
		return true;
	}

	public function iCalendar_event_dtend($activity) {
		$time = str_pad(str_replace(':', '', (string)($activity['time_end'] ?? '000000')), 6, '0');
		$date = str_replace('-', '', (string)($activity['due_date'] ?? ''));
		if ($date !== '') {
			$this->add_property('DTEND', $date . 'T' . $time . 'Z');
		}
		return true;
	}

	public function iCalendar_event_attendee($activity) {
		global $adb;
		if (empty($activity['id']) || !is_object($adb) || !isset($adb->database) || !is_object($adb->database) || empty($adb->database->_connectionID)) {
			return true;
		}
		$users_res = $adb->pquery('SELECT inviteeid FROM vtiger_invitees WHERE activityid=?', array($activity['id']));
		if ($users_res && $adb->num_rows($users_res) > 0) {
			for ($i = 0; $i < $adb->num_rows($users_res); $i++) {
				$inviteeid = $adb->query_result($users_res, $i, 'inviteeid');
				$user_email = getUserEmail($inviteeid);
				if (!empty($user_email)) {
					$this->add_property('ATTENDEE', 'mailto:' . $user_email);
				}
			}
		}
		return true;
	}
}

class iCalendar_todo extends iCalendar_component {
	public $name = 'VTODO';
	public $mapping_arr = array(
		'DESCRIPTION' => array('component' => 'description', 'type' => 'string'),
		'DTSTAMP'     => array('component' => array('date_start', 'time_start'), 'function' => 'iCalendar_event_dtstamp', 'type' => 'datetime'),
		'DTSTART'     => array('component' => array('date_start', 'time_start'), 'function' => 'iCalendar_event_dtstart', 'type' => 'datetime'),
		'DUE'         => array('component' => array('due_date'), 'function' => 'iCalendar_event_dtend', 'type' => 'datetime'),
		'STATUS'      => array('component' => 'status', 'type' => 'string'),
		'SUMMARY'     => array('component' => 'subject', 'type' => 'string'),
		'PRIORITY'    => array('component' => 'priority', 'type' => 'string'),
		'RESOURCES'   => array('component' => array('status'), 'type' => 'string'),
	);
	public $field_mapping_arr = array(
		'status'   => 'taskstatus',
		'priority' => 'taskpriority',
	);

	public function iCalendar_event_dtstamp($activity) {
		$ts = strtotime(($activity['date_start'] ?? '') . ' ' . ($activity['time_start'] ?? '00:00:00'));
		if ($ts === false) {
			$ts = time();
		}
		$this->add_property('DTSTAMP', gmdate('Ymd', $ts) . 'T' . gmdate('His', $ts) . 'Z');
		return true;
	}

	public function iCalendar_event_dtstart($activity) {
		$time = str_pad(str_replace(':', '', (string)($activity['time_start'] ?? '000000')), 6, '0');
		$date = str_replace('-', '', (string)($activity['date_start'] ?? ''));
		if ($date !== '') {
			$this->add_property('DTSTART', $date . 'T' . $time . 'Z');
		}
		return true;
	}

	public function iCalendar_event_dtend($activity) {
		$date = str_replace('-', '', (string)($activity['due_date'] ?? ''));
		if ($date !== '') {
			$this->add_property('DUE', $date . 'T000000Z');
		}
		return true;
	}
}

class iCalendar_alarm extends iCalendar_component {
	public $name = 'VALARM';
	public $mapping_arr = array(
		'TRIGGER' => array('component' => 'reminder_time', 'function' => 'iCalendar_event_trigger'),
	);

	public function iCalendar_event_trigger($activity) {
		$reminder_time = (int)($activity['reminder_time'] ?? 0);
		if ($reminder_time > 60) {
			$reminder = round($reminder_time / 60) . 'H';
		} else {
			$reminder = $reminder_time . 'M';
		}
		$this->add_property('ACTION', 'DISPLAY');
		$this->add_property('TRIGGER', 'PT' . $reminder);
		$this->add_property('DESCRIPTION', 'Reminder');
		return true;
	}
}

/**
 * sabre/vobject を使った ICS ファイルパーサ (旧 iCal クラス互換)。
 */
class iCal {
	/** @var string */
	public $folders = 'cache/import/';

	public function __construct() {
		$this->folders = 'cache/import/';
	}

	/**
	 * @param string $filename
	 * @param string $root_directory
	 * @return list<array<string, mixed>>
	 */
	public function iCalReader($filename, $root_directory = '') {
		return $this->iCalDecoder($filename, $root_directory);
	}

	/**
	 * @param string $file
	 * @param string $root_directory
	 * @return list<array<string, mixed>>
	 */
	public function iCalDecoder($file, $root_directory = '') {
		$path = $root_directory . $this->folders . $file;
		if (!is_file($path)) {
			return array();
		}
		$content = file_get_contents($path);
		if ($content === false || trim($content) === '') {
			return array();
		}
		return $this->parseString($content);
	}

	/**
	 * ICS 文字列をパースして既存 Calendar_Import_View 互換の配列リストへ変換する。
	 *
	 * @param string $content
	 * @return list<array<string, mixed>>
	 */
	public function parseString($content) {
		$vcalendar = Reader::read($content, Reader::OPTION_FORGIVING);
		$activities = array();

		if (isset($vcalendar->VEVENT)) {
			foreach ($vcalendar->VEVENT as $event) {
				$activities[] = $this->componentToArray('VEVENT', $event);
			}
		}
		if (isset($vcalendar->VTODO)) {
			foreach ($vcalendar->VTODO as $todo) {
				$activities[] = $this->componentToArray('VTODO', $todo);
			}
		}

		return $activities;
	}

	/**
	 * @param string $type
	 * @param \Sabre\VObject\Component $component
	 * @return array<string, mixed>
	 */
	private function componentToArray($type, \Sabre\VObject\Component $component) {
		$entry = array('TYPE' => $type);
		foreach ($component->children() as $child) {
			if ($child instanceof \Sabre\VObject\Component) {
				$subName = strtoupper($child->name);
				$subArray = array();
				foreach ($child->children() as $subChild) {
					if ($subChild instanceof \Sabre\VObject\Property) {
						$subArray[strtoupper($subChild->name)] = $subChild->getValue();
					}
				}
				$entry[$subName] = $subArray;
			} elseif ($child instanceof \Sabre\VObject\Property) {
				$propName = strtoupper($child->name);
				$valueType = isset($child['VALUE']) ? strtoupper((string)$child['VALUE']) : '';
				if (($propName === 'DTSTART' || $propName === 'DTEND') && $valueType === 'DATE') {
					$entry[$propName . ';VALUE=DATE'] = $child->getValue();
				} else {
					$entry[$propName] = $child->getValue();
				}
			}
		}
		return $entry;
	}
}
