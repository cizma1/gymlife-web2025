<?php
require_once __DIR__ . 'BaseService.php';
require_once __DIR__ . '/../dao/ClassDao.php';

class ClassService extends BaseService {
    public function __construct() {
        parent::__construct(new ClassDao());
    }

    public function getByTrainerId($trainer_id) {
        return $this->dao->getByTrainerId($trainer_id);
    }

    public function getByClassName($class_name) {
        return $this->dao->getByClassName($class_name);
    }

    public function getBySchedule($schedule) {
        return $this->dao->getBySchedule($schedule);
    }
}
?>