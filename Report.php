<?php
class Report {
    private $conn;
    private $table = 'reports';

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. Get All Reports (with Ad Title and Reporter Name)
    public function getAllReports() {
        // We join 3 tables: Reports, Advertisements, and Users
        $query = "SELECT 
                    r.report_id, 
                    r.reason, 
                    r.report_date, 
                    a.ad_id,
                    a.title AS ad_title, 
                    u.username AS reporter_name 
                  FROM " . $this->table . " r
                  JOIN advertisements a ON r.ad_id = a.ad_id
                  JOIN users u ON r.reported_by = u.id
                  ORDER BY r.report_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // 2. Delete the Advertisement (If the report is true)
    // Note: Because we used 'ON DELETE CASCADE' in the database, 
    // deleting the Ad automatically deletes the Report too.
    public function deleteAd($ad_id) {
        $query = "DELETE FROM advertisements WHERE ad_id = :ad_id";
        $stmt = $this->conn->prepare($query);
        
        $ad_id = htmlspecialchars(strip_tags($ad_id));
        $stmt->bindParam(':ad_id', $ad_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 3. Dismiss Report (If the report is false/fake)
    // This only deletes the report, but keeps the Ad.
    public function dismissReport($report_id) {
        $query = "DELETE FROM " . $this->table . " WHERE report_id = :report_id";
        $stmt = $this->conn->prepare($query);
        
        $report_id = htmlspecialchars(strip_tags($report_id));
        $stmt->bindParam(':report_id', $report_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>