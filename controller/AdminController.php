<?php

interface GuideObserverInterface {
    public function update($guideId, $strikeCount, $db);
}

class BlacklistObserver implements GuideObserverInterface {
    public function update($guideId, $strikeCount, $db) {
        if ($strikeCount >= 3) {
            $stmt = $db->prepare("UPDATE users SET is_blocked = 1 WHERE id = ?");
            $stmt->bind_param("i", $guideId);
            $stmt->execute();
        }
    }
}

class GuideStrikeSubject {
    private $observers = [];
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function attach(GuideObserverInterface $observer) {
        $this->observers[] = $observer;
    }

    public function issueStrike($guideId) {
        $guideId = intval($guideId);

        $stmt = $this->db->prepare("UPDATE guides SET strike_count = strike_count + 1 WHERE user_id = ?");
        $stmt->bind_param("i", $guideId);
        $stmt->execute();

        $stmt2 = $this->db->prepare("SELECT strike_count FROM guides WHERE user_id = ?");
        $stmt2->bind_param("i", $guideId);
        $stmt2->execute();
        $row = $stmt2->get_result()->fetch_assoc();
        $newCount = (int)$row['strike_count'];

        foreach ($this->observers as $observer) {
            $observer->update($guideId, $newCount, $this->db);
        }

        return $newCount;
    }
}

class AdminController {
    private $db;
    private $strikeSubject;

    public function __construct($db) {
        $this->db = $db;

        $this->strikeSubject = new GuideStrikeSubject($db);
        $this->strikeSubject->attach(new BlacklistObserver());
    }

    public function getPendingTours() {
        $query = "SELECT e.id, e.name, e.location, e.price, e.sustainability_score, e.created_at,
                         u.name AS guide_name
                  FROM experiences e
                  JOIN guides g ON e.guide_id = g.user_id
                  JOIN users u ON g.user_id = u.id
                  WHERE e.approval_status = 'pending'
                  ORDER BY e.created_at ASC";
        $result = $this->db->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function updateTourStatus($id, $status) {
        $id = intval($id);
        $allowed = ['approved', 'rejected'];
        if (!in_array($status, $allowed)) return false;

        $stmt = $this->db->prepare("UPDATE experiences SET approval_status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    public function getAllUsers() {
        $query = "SELECT id, name, email, role, is_blocked, created_at 
                  FROM users 
                  WHERE role != 'admin'
                  ORDER BY created_at DESC";
        $result = $this->db->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function toggleUserBlock($id) {
        $id = intval($id);
        $stmt = $this->db->prepare("UPDATE users SET is_blocked = NOT is_blocked WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllGuides() {
        $query = "SELECT u.id, u.name, u.is_blocked, g.strike_count, g.verification_status
                  FROM users u 
                  JOIN guides g ON u.id = g.user_id 
                  WHERE u.role = 'guide'
                  ORDER BY g.strike_count DESC";
        $result = $this->db->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function issueStrike($guideId, $reason = '') {
        return $this->strikeSubject->issueStrike($guideId);
    }

    public function getSustainabilityReport() {
        $query = "SELECT 
                    COALESCE(AVG(sustainability_score), 0) AS avg_eco_score,
                    COUNT(*) AS total_experiences,
                    SUM(CASE WHEN approval_status = 'approved' THEN 1 ELSE 0 END) AS approved_count,
                    SUM(CASE WHEN approval_status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count
                  FROM experiences";
        $result = $this->db->query($query);
        return $result ? $result->fetch_assoc() : [];
    }

    public function getTotalBookings() {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM bookings");
        return $result ? (int)$result->fetch_assoc()['total'] : 0;
    }

    public function getTotalRevenue() {
        $result = $this->db->query("SELECT COALESCE(SUM(final_price), 0) AS total FROM bookings WHERE status = 'confirmed'");
        return $result ? (float)$result->fetch_assoc()['total'] : 0;
    }

    public function getTotalUsers() {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM users WHERE role != 'admin'");
        return $result ? (int)$result->fetch_assoc()['total'] : 0;
    }

    public function getAllReviews() {
        $query = "SELECT r.id, r.rating, r.eco_rating, r.comment, r.created_at,
                         u.name AS user_name,
                         e.name AS experience_name
                  FROM reviews r
                  JOIN users u ON r.user_id = u.id
                  JOIN experiences e ON r.experience_id = e.id
                  ORDER BY r.created_at DESC";
        $result = $this->db->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function deleteReview($id) {
        $id = intval($id);
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}