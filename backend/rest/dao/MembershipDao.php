<?php
require_once 'BaseDao.php';

class MembershipDao extends BaseDao {
    public function __constructor() {
        parent::__constructor("memberships");
    }

    public function getByUserId($user_id) {
        $stmt = $this->connection->prepare("SELECT * FROM memberships WHERE user_id = :user_id");
        $stmt->bindParam(' :user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}