<?php
require_once __DIR__ . '/../utils/Roles.php';

class DashboardService {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }

    public function getStats($user) {
        $stats = [];
        
        switch($user->role) {
            case Roles::ADMIN:
                $stats = [
                    'total_members' => $this->getTotalMembers(),
                    'total_trainers' => $this->getTotalTrainers(),
                    'recent_registrations' => $this->getRecentRegistrations(),
                    'active_members' => $this->getActiveMembers()
                ];
                break;
            case Roles::TRAINER:
                $stats = [
                    'assigned_members' => $this->getAssignedMembers($user->id),
                    'upcoming_sessions' => $this->getUpcomingSessions($user->id),
                    'member_progress' => $this->getMemberProgress($user->id)
                ];
                break;
            case Roles::USER:
                $stats = [
                    'membership_status' => $this->getMembershipStatus($user->id),
                    'upcoming_sessions' => $this->getUserSessions($user->id),
                    'progress' => $this->getUserProgress($user->id)
                ];
                break;
        }
        
        return $stats;
    }

    public function getMembers() {
        $query = "SELECT id, name, email, phone, membership_status, created_at 
                 FROM users 
                 WHERE role = ? 
                 ORDER BY created_at DESC";
        return $this->db->fetchAll($query, [Roles::USER]);
    }

    public function getTrainers() {
        $query = "SELECT id, name, email, phone, specialization, created_at 
                 FROM users 
                 WHERE role = ? 
                 ORDER BY created_at DESC";
        return $this->db->fetchAll($query, [Roles::TRAINER]);
    }

    public function getProfile($userId) {
        $query = "SELECT id, first_name, last_name, email, phone_number, role, join_date FROM users WHERE id = ?";
        return $this->db->fetchRow($query, [$userId]);
    }

    public function updateProfile($userId, $data) {
        $allowedFields = ['first_name', 'last_name', 'email', 'phone_number'];
        $updates = [];
        $params = [];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $updates[] = "$key = ?";
                $params[] = $value;
            }
        }

        if (empty($updates)) {
            throw new Exception("No valid fields to update");
        }

        $params[] = $userId;
        $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
        return $this->db->execute($query, $params);
    }

    private function getTotalMembers() {
        $query = "SELECT COUNT(*) as count FROM users WHERE role = ?";
        return $this->db->fetchRow($query, [Roles::USER])['count'];
    }

    private function getTotalTrainers() {
        $query = "SELECT COUNT(*) as count FROM users WHERE role = ?";
        return $this->db->fetchRow($query, [Roles::TRAINER])['count'];
    }

    private function getRecentRegistrations() {
        $query = "SELECT id, name, email, created_at 
                 FROM users 
                 WHERE role = ? 
                 ORDER BY created_at DESC 
                 LIMIT 5";
        return $this->db->fetchAll($query, [Roles::USER]);
    }

    private function getActiveMembers() {
        $query = "SELECT COUNT(*) as count 
                 FROM users 
                 WHERE role = ? AND membership_status = 'active'";
        return $this->db->fetchRow($query, [Roles::USER])['count'];
    }

    private function getAssignedMembers($trainerId) {
        $query = "SELECT u.id, u.name, u.email, u.membership_status 
                 FROM users u 
                 JOIN trainer_members tm ON u.id = tm.member_id 
                 WHERE tm.trainer_id = ?";
        return $this->db->fetchAll($query, [$trainerId]);
    }

    private function getUpcomingSessions($trainerId) {
        $query = "SELECT s.*, u.name as member_name 
                 FROM sessions s 
                 JOIN users u ON s.member_id = u.id 
                 WHERE s.trainer_id = ? AND s.date >= CURDATE() 
                 ORDER BY s.date ASC 
                 LIMIT 5";
        return $this->db->fetchAll($query, [$trainerId]);
    }

    private function getMemberProgress($trainerId) {
        $query = "SELECT u.id, u.name, 
                        COUNT(s.id) as total_sessions,
                        AVG(s.rating) as avg_rating
                 FROM users u 
                 JOIN trainer_members tm ON u.id = tm.member_id 
                 LEFT JOIN sessions s ON u.id = s.member_id 
                 WHERE tm.trainer_id = ? 
                 GROUP BY u.id";
        return $this->db->fetchAll($query, [$trainerId]);
    }

    private function getMembershipStatus($userId) {
        $query = "SELECT membership_status, membership_expiry 
                 FROM users 
                 WHERE id = ?";
        return $this->db->fetchRow($query, [$userId]);
    }

    private function getUserSessions($userId) {
        $query = "SELECT s.*, u.name as trainer_name 
                 FROM sessions s 
                 JOIN users u ON s.trainer_id = u.id 
                 WHERE s.member_id = ? AND s.date >= CURDATE() 
                 ORDER BY s.date ASC 
                 LIMIT 5";
        return $this->db->fetchAll($query, [$userId]);
    }

    private function getUserProgress($userId) {
        $query = "SELECT COUNT(*) as total_sessions,
                        AVG(rating) as avg_rating,
                        MAX(date) as last_session
                 FROM sessions 
                 WHERE member_id = ?";
        return $this->db->fetchRow($query, [$userId]);
    }
}
?> 