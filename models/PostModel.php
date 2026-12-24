<?php
require_once "lib/db.php";

class PostModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach post: " . $e->getMessage();
            return [];
        }
    }

    public function getActive()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts WHERE trash = 0 AND status = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach post: " . $e->getMessage();
            return [];
        }
    }

    public function getTrash()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts WHERE trash = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach post: " . $e->getMessage();
            return [];
        }
    }

    public function getByType($type)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts WHERE type = ? AND trash = 0 AND status = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $type);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach post theo type: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin post: " . $e->getMessage();
            return null;
        }
    }

    public function getSlug($slug)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_posts WHERE slug = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $slug);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin post: " . $e->getMessage();
            return null;
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_posts WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa post: " . $e->getMessage();
            return false;
        }
    }

    public function softDelete($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_posts SET trash = 1 WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa post: " . $e->getMessage();
            return false;
        }
    }

    public function restore($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_posts SET trash = 0 WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi khoi phuc post: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_posts SET title = ?, slug = ?, summary = ?, content = ?, image = ?, type = ?, trash = ?, status = ? WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            $title = $data['title'];
            $slug = $data['slug'];
            $summary = $data['summary'] ?? null;
            $content = $data['content'];
            $image = $data['image'] ?? null;
            $type = $data['type'] ?? 'post';
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("ssssssiii", $title, $slug, $summary, $content, $image, $type, $trash, $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat post: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_posts (title, slug, summary, content, image, type, trash, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $title = $data['title'];
            $slug = $data['slug'];
            $summary = $data['summary'] ?? null;
            $content = $data['content'];
            $image = $data['image'] ?? null;
            $type = $data['type'] ?? 'post';
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("ssssssii", $title, $slug, $summary, $content, $image, $type, $trash, $status);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them post: " . $e->getMessage();
            return false;
        }
    }
}
?>
