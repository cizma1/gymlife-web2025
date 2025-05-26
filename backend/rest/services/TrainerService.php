<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/TrainerDao.php';

class TrainerService extends BaseService {
    public function __construct() {
        parent::__construct(new TrainerDao());
    }

    public function getByUserId($user_id) {
        return $this->dao->getByUserId($user_id);
    }

    public function getBySpecialization($specialization) {
        return $this->dao->getBySpecialization($specialization);
    }

    public function getByExperienceYears($experience_years) {
        return $this->dao->getByExperienceYears($experience_years);
    }

    public function getByAvailability($availability) {
        return $this->dao->getByAvailability($availability);
    }
}
?>