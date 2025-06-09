<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../utils/Roles.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class UserService extends BaseService {
    public function __construct() {
        parent::__construct(new UserDao());
    }

    public function getById($id) {
        return $this->dao->getById($id);
    }

    public function getByEmail($email) {
        return $this->dao->getByEmail($email);
    }
    
    public function createUser($data) {
        if($this->dao->getByEmail($data['email'])) {
            throw new Exception("User with this email already exists.");
        }
        // Ensure default role
        if (empty($data['role'])) {
            $data['role'] = 'member';
        }
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        // Set join_date to today
        $data['join_date'] = date('Y-m-d');
        return $this->create($data);
    }

    public function updateUser($id, $data) {
        return $this->dao->update($id, $data);
    }

    public function deleteUser($id) {
        return $this->dao->delete($id);
    }

    public function getAll() {
        error_log('UserService::getAll called');
        $result = $this->dao->getAll();
        error_log('UserService::getAll result: ' . print_r($result, true));
        return $result;
    }
}
?>