<?php
require_once "lib/db.php";

class UserModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_users";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach user: " . $e->getMessage();
            return [];
        }
    }

    public function getActive()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_users WHERE trash = 0 AND status = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach user: " . $e->getMessage();
            return [];
        }
    }

    public function getTrash()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_users WHERE trash = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach user: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_users WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin user: " . $e->getMessage();
            return null;
        }
    }

    public function getByEmail($email)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_users WHERE email = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin user: " . $e->getMessage();
            return null;
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_users WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa user: " . $e->getMessage();
            return false;
        }
    }

    public function softDelete($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_users SET trash = 1 WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa user: " . $e->getMessage();
            return false;
        }
    }

    public function restore($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_users SET trash = 0 WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi khoi phuc user: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_users SET full_name = ?, trash = ?, email = ?, password = ?, status = ?, phone = ?, address = ?, role = ? WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $fullName = $data['full_name'];
            $trash = $data['trash'] ?? 0;
            $email = $data['email'];
            $password = $data['password'];
            $status = $data['status'] ?? 1;
            $phone = $data['phone'] ?? null;
            $address = $data['address'] ?? null;
            $role = $data['role'] ?? 0;
            $stmt->bind_param("sississii", $fullName, $trash, $email, $password, $status, $phone, $address, $role, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat user: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_users (full_name, trash, email, password, status, phone, address, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $fullName = $data['full_name'];
            $trash = $data['trash'] ?? 0;
            $email = $data['email'];
            $password = $data['password'];
            $status = $data['status'] ?? 1;
            $phone = $data['phone'] ?? null;
            $address = $data['address'] ?? null;
            $role = $data['role'] ?? 0;
            $stmt->bind_param("sississi", $fullName, $trash, $email, $password, $status, $phone, $address, $role);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them user: " . $e->getMessage();
            return false;
        }
    }
}
?>
