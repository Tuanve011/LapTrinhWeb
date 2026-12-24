<?php
require_once "lib/db.php";

class SettingModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_settings";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach setting: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_settings WHERE setting_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin setting: " . $e->getMessage();
            return null;
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_settings WHERE setting_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa setting: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_settings SET site_name = ?, logo = ?, email = ?, phone = ?, address = ? WHERE setting_id = ?";
            $stmt = $this->conn->prepare($sql);
            $siteName = $data['site_name'];
            $logo = $data['logo'] ?? null;
            $email = $data['email'] ?? null;
            $phone = $data['phone'] ?? null;
            $address = $data['address'] ?? null;
            $stmt->bind_param("sssssi", $siteName, $logo, $email, $phone, $address, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat setting: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_settings (site_name, logo, email, phone, address) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $siteName = $data['site_name'];
            $logo = $data['logo'] ?? null;
            $email = $data['email'] ?? null;
            $phone = $data['phone'] ?? null;
            $address = $data['address'] ?? null;
            $stmt->bind_param("sssss", $siteName, $logo, $email, $phone, $address);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them setting: " . $e->getMessage();
            return false;
        }
    }
}
?>
