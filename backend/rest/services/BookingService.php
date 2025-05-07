<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';

class BookingService extends BaseService {
    private $dao;

    public function __construct() {
        $this->dao = new BookingDao();
        parent::__construct($this->dao);
    }

    public function getByUserId($user_id) {
        return $this->dao->getByUserId($user_id);
    }

    public function getByClassId($class_id) {
        return $this->dao->getByClassId($class_id);
    }

    public function getByStatus($status) {
        return $this->dao->getByStatus($status);
    }
}
?>