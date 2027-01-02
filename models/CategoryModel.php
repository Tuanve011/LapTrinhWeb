<?php
require_once "lib/db.php";

class CategoryModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_categories";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach category: " . $e->getMessage();
            return [];
        }
    }

    public function getActive()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_categories WHERE trash = 0 AND status = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach category: " . $e->getMessage();
            return [];
        }
    }

    public function getTrash()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_categories WHERE trash = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach category: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_categories WHERE cat_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin category: " . $e->getMessage();
            return null;
        }
    }

    public function getSlug($slug)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_categories WHERE slug = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $slug);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin category: " . $e->getMessage();
            return null;
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_categories WHERE cat_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa category: " . $e->getMessage();
            return false;
        }
    }

    public function softDelete($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_categories SET trash = 1 WHERE cat_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa category: " . $e->getMessage();
            return false;
        }
    }

    public function restore($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_categories SET trash = 0 WHERE cat_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi khoi phuc category: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_categories SET cat_name = ?, slug = ?, trash = ?, status = ? WHERE cat_id = ?";
            $stmt = $this->conn->prepare($sql);
            $catName = $data['cat_name'];
            $slug = $data['slug'];
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("ssiii", $catName, $slug, $trash, $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat category: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_categories (cat_name, slug, trash, status) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $catName = $data['cat_name'];
            $slug = $data['slug'];
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("ssii", $catName, $slug, $trash, $status);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them category: " . $e->getMessage();
            return false;
        }
    }
        public function adminfiltercategory($searchKey = '',$page = 1,$status='',$trash=0)
{
    try {
        $sql = "SELECT * FROM NinhTuanVe_categories 
                WHERE trash = ?";
        $params = [];
        $params[] = $trash; //mac dinh trash 0
        $types = 'i';
        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND cat_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }
          // status nếu có thì nối thêm vào câu lệnh sql
        if ($status !== '' && $status !== null) {
            $sql .= " AND status = ?";
            $params[] = $status;
            $types .= 'i';
        }
        // bổ sung phân trang
        $page = max(1, (int)$page);
        // Tính vị trí bắt đầu
        $offset = ($page - 1) * LIMIT;
            $sql .= " ORDER BY cat_id DESC limit ? offset ?";
            $params[] = LIMIT;
            $params[] = $offset;
            $types .= 'ii';

        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $categories = $result->fetch_all(MYSQLI_ASSOC);
        //Tính tổng số trang
        $totalCategories = $this->admincountFilterCategories(
            $searchKey,
            '',
            $status,
            $trash
        );
        $totalPages = ceil($totalCategories / LIMIT);
        return [
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCategories' => $totalCategories
        ];
    } catch (mysqli_sql_exception $e) {
        echo "loi loc category: " . $e->getMessage();
        return [
            'categories' => [],
            'currentPage' => 1,
            'totalPages' => 1,
            'totalCategories' => 0
        ];
    }
}
public function admincountFilterCategories($searchKey = '',$page = 1,$status='',$trash=0)
{
    try {
        $sql = "SELECT count(*) as total FROM NinhTuanVe_categories 
                WHERE trash = ?";
               
        $params = [];
        $params[] = $trash; //mac dinh trash 0
        $types = 'i';

        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND cat_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }
          // status nếu có thì nối thêm vào câu lệnh sql
        if ($status !== '' && $status !== null) {
            $sql .= " AND status = ?";
            $params[] = $status;
            $types .= 'i';
        }
      


        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_assoc();
        return $rows['total'] ?? 0;
  
     
    } catch (mysqli_sql_exception $e) {
        echo "loi dem category: " . $e->getMessage();
        return 0;
    }
}
}
