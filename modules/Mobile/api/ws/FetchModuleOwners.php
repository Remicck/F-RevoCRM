<?php

/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */

class Mobile_WS_FetchModuleOwners extends Mobile_WS_Controller {

    /**
     * @return Mobile_API_Response
     */
    function process(Mobile_API_Request $request) {
        global $current_user;
        
        $response = new Mobile_API_Response();
        $current_user = $this->getLoggedInUser();
        
        $currentUserModel = Users_Record_Model::getInstanceFromUserObject($current_user);
        
        $moduleName = $request->get('module');
        // モジュール名は文字列で届く
        if (!is_string($moduleName)) {
            throw new Exception('Invalid module');
        }
        $users = $this->getUsers($currentUserModel, $moduleName);
        $groups = $this->getGroups($currentUserModel, $moduleName);
        
        $result = array('users' => $users, 'groups' => $groups);
        $response->setResult($result);
        
        return $response;
    }

    /**
     * @param Users_Record_Model $currentUserModel
     * @param string $moduleName
     * @return list<array{value: string, label: string}>
     */
    function getUsers($currentUserModel, $moduleName) {
        $users = $currentUserModel->getAccessibleUsersForModule($moduleName);
        $userIds = array_keys($users);
        $usersList = array();
        $usersWSId = Mobile_WS_Utils::getEntityModuleWSId('Users');
        foreach ($userIds as $userId) {
            $userRecord = Users_Record_Model::getInstanceById($userId, 'Users');
            /** @var string $lastName vtiger_users.last_name */
            $lastName = $userRecord->get("last_name");
            /** @var string $firstName vtiger_users.first_name */
            $firstName = $userRecord->get('first_name');
            $usersList[] = array(
                'value' => $usersWSId . 'x' . $userId,
                'label' => decode_html($lastName . ' ' . $firstName)
            );
        }
        return $usersList;
    }

    /**
     * @param Users_Record_Model $currentUserModel
     * @param string $moduleName
     * @return list<array{value: string, label: string}>
     */
    function getGroups($currentUserModel, $moduleName) {
        $groups = $currentUserModel->getAccessibleGroupForModule($moduleName);
        $groupIds = array_keys($groups);
        $groupsList = array();
        $groupsWSId = Mobile_WS_Utils::getEntityModuleWSId('Groups');
        foreach ($groupIds as $groupId) {
            $groupName = getGroupName($groupId);
            $groupsList[] = array(
                'value' => $groupsWSId . 'x' . $groupId,
                'label' => decode_html($groupName[0] ?? null)
            );
        }
        return $groupsList;
    }
}

