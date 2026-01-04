<?php
class Comments {
    private $conn;
    private $table_name = "comments";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "INSERT INTO " . $this->table_name . "
                    (content, username, page_id, status, created_at)
                    VALUES
                    (:content, :username, :page_id, :status, NOW())";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":content", $data['content']);
            $stmt->bindParam(":username", $data['username']);
            $stmt->bindParam(":page_id", $data['page_id']);
            $stmt->bindParam(":status", $data['status']);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error creating comment: " . $e->getMessage());
            return false;
        }
    }

    public function read($status = 'approved', $page_id = null) {
        if (!$this->conn) {
            return [];
        }

        try {
            $query = "SELECT * FROM " . $this->table_name;
            $conditions = [];
            $params = [];

            if ($status !== 'all') {
                $conditions[] = "status = :status";
                $params[':status'] = $status;
            }

            if ($page_id) {
                $conditions[] = "page_id = :page_id";
                $params[':page_id'] = $page_id;
            }

            if (!empty($conditions)) {
                $query .= " WHERE " . implode(" AND ", $conditions);
            }

            $query .= " ORDER BY created_at DESC";

            $stmt = $this->conn->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Error reading comments: " . $e->getMessage());
            return [];
        }
    }

    public function approve($id) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "UPDATE " . $this->table_name . "
                    SET status = 'approved'
                    WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error approving comment: " . $e->getMessage());
            return false;
        }
    }

    public function reject($id) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "UPDATE " . $this->table_name . "
                    SET status = 'rejected'
                    WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error rejecting comment: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "DELETE FROM " . $this->table_name . "
                    WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Error deleting comment: " . $e->getMessage());
            return false;
        }
    }
} 