<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/TrainerDao.php';

class TrainerService extends BaseService {
    public function __construct() {
        $dao = new TrainerDao();
        parent::__construct($dao);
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