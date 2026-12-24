<?php
require_once "lib/db.php";

class OrderModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_orders ORDER BY create_at DESC";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach order: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_orders WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin order: " . $e->getMessage();
            return null;
        }
    }

    public function getByUserId($userId)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_orders WHERE user_id = ? ORDER BY create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach order theo user: " . $e->getMessage();
            return [];
        }
    }

    public function getByStatus($orderStatus)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_orders WHERE order_status = ? ORDER BY create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $orderStatus);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach order theo trang thai: " . $e->getMessage();
            return [];
        }
    }

    public function getDetails($orderId)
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
            echo "loi lay chi tiet order: " . $e->getMessage();
            return [];
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_orders WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa order: " . $e->getMessage();
            return false;
        }
    }

    public function updateStatus($id, $orderStatus)
    {
        try {
            $sql = "UPDATE NinhTuanVe_orders SET order_status = ? WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $orderStatus, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat trang thai order: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_orders SET user_id = ?, receiver_name = ?, phone = ?, address = ?, note = ?, payment_method = ?, total = ?, order_status = ? WHERE order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $userId = $data['user_id'];
            $receiverName = $data['receiver_name'];
            $phone = $data['phone'];
            $address = $data['address'];
            $note = $data['note'] ?? null;
            $paymentMethod = $data['payment_method'] ?? 'cod';
            $total = $data['total'] ?? 0;
            $orderStatus = $data['order_status'] ?? 0;
            $stmt->bind_param("isssssdii", $userId, $receiverName, $phone, $address, $note, $paymentMethod, $total, $orderStatus, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat order: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_orders (user_id, receiver_name, phone, address, note, payment_method, total, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $userId = $data['user_id'];
            $receiverName = $data['receiver_name'];
            $phone = $data['phone'];
            $address = $data['address'];
            $note = $data['note'] ?? null;
            $paymentMethod = $data['payment_method'] ?? 'cod';
            $total = $data['total'] ?? 0;
            $orderStatus = $data['order_status'] ?? 0;
            $stmt->bind_param("isssssdi", $userId, $receiverName, $phone, $address, $note, $paymentMethod, $total, $orderStatus);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them order: " . $e->getMessage();
            return false;
        }
    }

    public function insertDetail($orderId, $productId, $quantity, $price)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("iiid", $orderId, $productId, $quantity, $price);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them chi tiet order: " . $e->getMessage();
            return false;
        }
    }
}
?>
