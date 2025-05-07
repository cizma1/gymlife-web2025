<?php
require_once 'BaseDao.php';

class BookingDao extends BaseDao {
    public function __construct() {
        parent::__construct("bokings");
    }

    public function getByUserId($user_id) {
        $stmt = $this->connection->prepare("SELECT * FROM bookings WHERE user_id = :user_id");
        $stmt->bindParam(' :user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByClassId($class_id) {
        $stmt = $this->connection->prepare("SELECT * FROM bookings WHERE class_id = :class_id");
        $stmt->bindParam(' :class_id', $class_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByStatus($status) {
        $stmt = $this->connection->prepare("SELECT * FROM bookings WHERE status = :status");
        $stmt->bindParam(' :status', $status);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>