<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';

class UserService extends BaseService {
    public function __construct() {
        parent::__construct(new UserDao());
    }

    public function getByEmail($email) {
        return $this->dao->getByEmail($email);
    }

    public function createUser($data) {
        if($this->dao->getByEmail($data['email'])) {
            throw new Exception("User with this email already exists.");
        }
        return $this->dao->create($data);
    }
}
?>