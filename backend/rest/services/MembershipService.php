<?php
require_once 'BaseService.php';
require_once __DIR__ . '/../dao/MembershipDao.php';

class MembershipService extends BaseService {
    public function __construct() {
        parent::__construct(new MembershipDao());
    }

    public function getByUserId($user_id) {
        return $this->dao->getByUserId($user_id);
    }

    public function getByMembershipType($membership_type) {
        return $this->dao->getByMembershipType($membership_type);
    }

    public function getByStatus($status) {
        return $this->dao->getByStatus($status);
    }

    public function getByPrice($price) {
        return $this->dao->getByPrice($price);
    }
    
    public function createMembership($data) {
        return $this->dao->create($data);
    }

    public function updateMembership($id, $data) {
        return $this->dao->update($id, $data);
    }

    public function deleteMembership($id) {
        return $this->dao->delete($id);
    }

    
}
?>