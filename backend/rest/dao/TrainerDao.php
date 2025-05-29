<?php
require_once __DIR__ . '/BaseDao.php';

class TrainerDao extends BaseDao {
    public function __construct() {
        parent::__construct("trainers");
    }

    public function getByUserId($user_id){
        $stmt = $this->connection->prepare("SELECT * FROM trainers WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getBySpecialization($specialization) {
        $stmt = $this->connection->prepare("SELECT * FROM trainers WHERE specialization = :specialization");
        $stmt->bindParam(':specialization', $specialization);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByExperienceYears($experience_years) {
        $stmt = $this->connection->prepare("SELECT * FROM trainers WHERE experience_years = :experience_years");
        $stmt->bindParam(':experience_years', $experience_years);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByAvailability($availability) {
        $stmt = $this->connection->prepare("SELECT * FROM trainers WHERE availability = :availability");
        $stmt->bindParam(':availability', $availability);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}