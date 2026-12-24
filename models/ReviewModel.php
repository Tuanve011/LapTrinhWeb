<?php
require_once "lib/db.php";

class ReviewModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_reviews ORDER BY create_at DESC";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach review: " . $e->getMessage();
            return [];
        }
    }

    public function getActive()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_reviews WHERE status = 1 ORDER BY create_at DESC";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach review: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_reviews WHERE review_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin review: " . $e->getMessage();
            return null;
        }
    }

    public function getByProductId($productId)
    {
        try {
            $sql = "SELECT r.*, u.full_name
                    FROM NinhTuanVe_reviews r
                    JOIN NinhTuanVe_users u ON r.user_id = u.user_id
                    WHERE r.product_id = ? AND r.status = 1
                    ORDER BY r.create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay review theo san pham: " . $e->getMessage();
            return [];
        }
    }

    public function getByUserId($userId)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_reviews WHERE user_id = ? ORDER BY create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay review theo user: " . $e->getMessage();
            return [];
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_reviews WHERE review_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa review: " . $e->getMessage();
            return false;
        }
    }

    public function updateStatus($id, $status)
    {
        try {
            $sql = "UPDATE NinhTuanVe_reviews SET status = ? WHERE review_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat trang thai review: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_reviews SET user_id = ?, product_id = ?, rating = ?, comment = ?, status = ? WHERE review_id = ?";
            $stmt = $this->conn->prepare($sql);
            $userId = $data['user_id'];
            $productId = $data['product_id'];
            $rating = $data['rating'];
            $comment = $data['comment'] ?? null;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("iiisii", $userId, $productId, $rating, $comment, $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat review: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_reviews (user_id, product_id, rating, comment, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $userId = $data['user_id'];
            $productId = $data['product_id'];
            $rating = $data['rating'];
            $comment = $data['comment'] ?? null;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("iiisi", $userId, $productId, $rating, $comment, $status);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them review: " . $e->getMessage();
            return false;
        }
    }
}
?>
