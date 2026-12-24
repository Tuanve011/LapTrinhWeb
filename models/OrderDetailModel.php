<?php
require_once "lib/db.php";

class OrderDetailModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_order_details";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach order detail: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_order_details WHERE detail_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin order detail: " . $e->getMessage();
            return null;
        }
    }

    public function getByOrderId($orderId)
    {
        try {
            $sql = "SELECT od.*, p.product_name, p.image
                    FROM NinhTuanVe_order_details od
                    JOIN NinhTuanVe_products p ON od.product_id = p.product_id
                    WHERE od.order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $orderId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay chi tiet don hang: " . $e->getMessage();
            return [];
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_order_details WHERE detail_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa order detail: " . $e->getMessage();
            return false;
        }
    }

    public function removeByOrderId($orderId)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_order_details WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $orderId);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa chi tiet don hang: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_order_details SET order_id = ?, product_id = ?, quantity = ?, price = ? WHERE detail_id = ?";
            $stmt = $this->conn->prepare($sql);
            $orderId = $data['order_id'];
            $productId = $data['product_id'];
            $quantity = $data['quantity'] ?? 1;
            $price = $data['price'];
            $stmt->bind_param("iiidi", $orderId, $productId, $quantity, $price, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat order detail: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $orderId = $data['order_id'];
            $productId = $data['product_id'];
            $quantity = $data['quantity'] ?? 1;
            $price = $data['price'];
            $stmt->bind_param("iiid", $orderId, $productId, $quantity, $price);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them order detail: " . $e->getMessage();
            return false;
        }
    }
}
?>
