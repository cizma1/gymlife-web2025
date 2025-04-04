<?php
require_once 'BaseDao.php';

class TrainerDao extends BaseDao {
    public function __construct() {
        parent::__construct("trainers");
    }

    public function getByUserId($user_id){
        $stmt = $this->connection->prepare("SELECT * FROM trainers WHERE user_id = :user_id");
        $stmt->bindParam(' :user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch();
    }
}