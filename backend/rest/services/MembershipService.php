<?php
require_once __DIR__ . 'BaseService.php';
require_once __DIR__ . '/../dao/MembershipDao.php';

class MembershipService extends BaseService {
    private $membershipDao;

    public function __construct() {
        $this->membershipDao = new MembershipDao();
        parent::__construct($this->membershipDao);
    }

    public function getByUserId($user_id) {
        return $this->membershipDao->getByUserId($user_id);
    }

    public function getByMembershipType($membership_type) {
        return $this->membershipDao->getByMembershipType($membership_type);
    }

    public function getByStatus($status) {
        return $this->membershipDao->getByStatus($status);
    }

    public function getByPrice($price) {
        return $this->membershipDao->getByPrice($price);
    }
    
}
?>