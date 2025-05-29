<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';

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
        return $this->create($data);
    }

    public function updateUser($id, $data) {
        return $this->dao->update($id, $data);
    }

    public function deleteUser($id) {
        return $this->dao->delete($id);
    }
}
?>