<?php
require_once "lib/db.php";

class ContactModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_contacts ORDER BY create_at DESC";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach contact: " . $e->getMessage();
            return [];
        }
    }

    public function getByStatus($status)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_contacts WHERE status = ? ORDER BY create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $status);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach contact theo trang thai: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_contacts WHERE contact_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin contact: " . $e->getMessage();
            return null;
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_contacts WHERE contact_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa contact: " . $e->getMessage();
            return false;
        }
    }

    public function updateStatus($id, $status)
    {
        try {
            $sql = "UPDATE NinhTuanVe_contacts SET status = ? WHERE contact_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat trang thai contact: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_contacts SET name = ?, email = ?, subject = ?, message = ?, status = ? WHERE contact_id = ?";
            $stmt = $this->conn->prepare($sql);
            $name = $data['name'];
            $email = $data['email'];
            $subject = $data['subject'] ?? null;
            $message = $data['message'];
            $status = $data['status'] ?? 0;
            $stmt->bind_param("ssssii", $name, $email, $subject, $message, $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat contact: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_contacts (name, email, subject, message, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $name = $data['name'];
            $email = $data['email'];
            $subject = $data['subject'] ?? null;
            $message = $data['message'];
            $status = $data['status'] ?? 0;
            $stmt->bind_param("ssssi", $name, $email, $subject, $message, $status);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them contact: " . $e->getMessage();
            return false;
        }
    }
}
?>
