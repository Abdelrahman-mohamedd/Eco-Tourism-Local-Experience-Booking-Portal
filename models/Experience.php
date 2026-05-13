<?php
require_once '../controller/DBController.php';

class Experience extends DBController {

    public function getAllTours($location = '', $category = '', $price = '') {
        $sql = "SELECT * FROM experiences WHERE approval_status = 'approved' AND is_active = 1";

        if (!empty($location)) {
            $sql .= " AND (name LIKE '%$location%' OR location LIKE '%$location%' OR tags LIKE '%$location%')";
        }
        if (!empty($category)) {
            $sql .= " AND category = '$category'";
        }
        if (!empty($price)) {
            $sql .= " AND price <= " . floatval($price);
        }

        $sql .= " ORDER BY id DESC";

        return $this->select($sql);
    }
}
?>