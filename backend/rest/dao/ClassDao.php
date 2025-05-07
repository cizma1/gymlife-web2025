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

    public function getByClassName($class_name) {
        $stmt = $this->connection->prepare("SELECT * FROM classes where class_name = :class_name");
        $stmt->bindParam(' :class_name', $class_name);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBySchedule($schedule) {
        $stmt = $this->connection->prepare("SELECT * FROM classes where schedule = :schedule");
        $stmt->bindParam(' :schedule', $schedule);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>