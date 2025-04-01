<?php
require_once 'BaseDao.php';

class ClassDao extends BaseDao {
    public function __construct() {
        parent::__construct("classes");
    }

    public function getByTrainerId($trainer_id) {
        $stmt = $this->connection->prepare("SELECT * FROM classes where trainer_id = :trainer_id");
        $stmt->bindParam(' :trainer_id', $trainer_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>