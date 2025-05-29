<?php
require_once __DIR__ . '/BaseDao.php';

class MembershipDao extends BaseDao {
    public function __construct() {
        parent::__construct("memberships");
    }

    public function getByUserId($user_id) {
        $stmt = $this->connection->prepare("SELECT * FROM memberships WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByMembershipType($membership_type) {
        $stmt = $this->connection->prepare("SELECT * FROM memberships WHERE membership_type = :membership_type");
        $stmt->bindParam(':membership_type', $membership_type);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByStatus($status) {
        $stmt = $this->connection->prepare("SELECT * FROM memberships WHERE status = :status");
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByPrice($price) {
        $stmt = $this->connection->prepare("SELECT * FROM memberships WHERE price = :price");
        $stmt->bindParam(':price', $price);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}