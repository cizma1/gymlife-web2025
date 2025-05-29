<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';

class BookingService extends BaseService {
    public function __construct() {
        parent::__construct(new BookingDao());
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