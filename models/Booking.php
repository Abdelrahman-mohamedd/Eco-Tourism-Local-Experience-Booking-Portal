<?php
require_once __DIR__ . '/../models/BaseModel.php';

class Booking extends BaseModel {
    protected $table = 'bookings';

    public function getByUserId($userId) {
        $userId = $this->db->real_escape_string($userId);
        $sql = "SELECT b.*, e.name as experience_name, e.price, e.capacity, e.available_seats
                FROM bookings b
                JOIN experiences e ON b.experience_id = e.id
                WHERE b.user_id = $userId
                ORDER BY b.created_at DESC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getWaitlistPosition($experienceId, $userId) {
        $experienceId = $this->db->real_escape_string($experienceId);
        $userId       = $this->db->real_escape_string($userId);
        $sql = "SELECT COUNT(*) as pos FROM bookings
                WHERE experience_id = $experienceId
                  AND status = 'waitlisted'
                  AND id < (SELECT id FROM bookings
                            WHERE experience_id = $experienceId
                              AND user_id = $userId
                              AND status = 'waitlisted'
                            ORDER BY id DESC LIMIT 1)";
        $result = $this->db->query($sql);
        if (!$result) return 0;
        $row = $result->fetch_assoc();
        return (int)$row['pos'] + 1;
    }

    public function getFirstWaitlisted($experienceId) {
        $experienceId = $this->db->real_escape_string($experienceId);
        $sql = "SELECT * FROM bookings
                WHERE experience_id = $experienceId AND status = 'waitlisted'
                ORDER BY created_at ASC LIMIT 1";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }

    public function updateStatus($bookingId, $status) {
        $bookingId = $this->db->real_escape_string($bookingId);
        $status    = $this->db->real_escape_string($status);
        $sql = "UPDATE bookings SET status = '$status' WHERE id = $bookingId";
        return $this->db->query($sql);
    }
}
?>