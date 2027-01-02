<?php


class ProductModel
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = dbConnect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach product: " . $e->getMessage();
            return [];
        }
    }

    public function getActive()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE trash = 0 AND status = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach product: " . $e->getMessage();
            return [];
        }
    }

    public function getTrash()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE trash = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay danh sach product: " . $e->getMessage();
            return [];
        }
    }
public function filter($categorySlug = '', $brandSlug = '', $minPrice = '', $maxPrice = '', $searchKey = '',$page = 1)
{
    try {
        $sql = "SELECT p.* FROM NinhTuanVe_products p
                JOIN NinhTuanVe_categories c ON p.cat_id = c.cat_id
                JOIN NinhTuanVe_brands b ON p.brand_id = b.brand_id
                WHERE p.trash = 0 AND p.status = 1";
        $params = [];
        $types = '';

        // categorySlug nếu có thì nối thêm vào câu lệnh sql
        if ($categorySlug != '') {
            $sql .= " AND c.slug = ?";
            $params[] = $categorySlug;
            $types .= 's';
        }
        // brandSlug nếu có thì nối thêm vào câu lệnh sql
        if ($brandSlug != '') {
            $sql .= " AND b.slug = ?";
            $params[] = $brandSlug;
            $types .= 's';
        }
        // minPrice nếu có thì nối thêm vào câu lệnh sql
        if ($minPrice != '') {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
            $types .= 'i';
        }
        // maxPrice nếu có thì nối thêm vào câu lệnh sql
        if ($maxPrice != '') {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
            $types .= 'i';
        }
        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND p.product_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }
        // bổ sung phân trang
        $page = max(1, (int)$page);
        // Tính vị trí bắt đầu
        $offset = ($page - 1) * LIMIT;
            $sql .= " limit ? offset ?";
            $params[] = LIMIT;
            $params[] = $offset;
            $types .= 'ii';

        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        //Tính tổng số trang
        $totalProducts = $this->admincountFilterProducts(
            $categorySlug,
            $brandSlug,
            $minPrice,
            $maxPrice,
            $searchKey,
            $page,
            $status,
            $trash
        );
        $totalPages = ceil($totalProducts / LIMIT);
        return [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts
        ];
    } catch (mysqli_sql_exception $e) {
        echo "loi loc product: " . $e->getMessage();
        return [
            'products' => [],
            'currentPage' => 1,
            'totalPages' => 1,
            'totalProducts' => 0
        ];
    }
}
public function countfilter($categorySlug = '', $brandSlug = '', $minPrice = '', $maxPrice = '', $searchKey = '')
{
    try {
        $sql = "SELECT COUNT(*) as total FROM NinhTuanVe_products p
                JOIN NinhTuanVe_categories c ON p.cat_id = c.cat_id
                JOIN NinhTuanVe_brands b ON p.brand_id = b.brand_id
                WHERE p.trash = 0 AND p.status = 1";
        $params = [];
        $types = '';

        // categorySlug nếu có thì nối thêm vào câu lệnh sql
        if ($categorySlug != '') {
            $sql .= " AND c.slug = ?";
            $params[] = $categorySlug;
            $types .= 's';
        }
        // brandSlug nếu có thì nối thêm vào câu lệnh sql
        if ($brandSlug != '') {
            $sql .= " AND b.slug = ?";
            $params[] = $brandSlug;
            $types .= 's';
        }
        // minPrice nếu có thì nối thêm vào câu lệnh sql
        if ($minPrice != '') {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
            $types .= 'i';
        }
        // maxPrice nếu có thì nối thêm vào câu lệnh sql
        if ($maxPrice != '') {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
            $types .= 'i';
        }
        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND p.product_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }

        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    } catch (mysqli_sql_exception $e) {
        echo "loi dem product: " . $e->getMessage();
        return 0;
    }
}
       public function getLatest()
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE status=1 AND trash=0 ORDER BY create_at DESC limit 0,4";

            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo 'Lỗi lấy danh sách sản phẩm: ' . $e->getMessage();
            return [];
        }
    }
    public function getCategoryLastest($cat_id)
{
    try {
        $sql = "SELECT * FROM NinhTuanVe_products WHERE status=1 AND trash=0 AND cat_id=? ORDER BY create_at DESC limit 0,4";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC); // lấy về 1 mảng sản phẩm thuộc cat-id này, lấy 4 sp mới nhất
    } catch (mysqli_sql_exception $e) {
        echo 'Lỗi lấy danh sách sản phẩm: ' . $e->getMessage();
        return [];
    }
}

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            echo "loi lay thong tin product: " . $e->getMessage();
            return null;
        }
    }
 public function getSlug($slug)
{
    try {
        $sql = "SELECT * FROM NinhTuanVe_products WHERE slug = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $slug);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc(); // null nếu không tìm thấy
    } catch (mysqli_sql_exception $e) {
        echo "Lỗi lấy thông tin sản phẩm: " . $e->getMessage();
        return null;
    }
}

    public function getByCategory($catId)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE cat_id = ? AND trash = 0 AND status = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $catId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay product theo category: " . $e->getMessage();
            return [];
        }
    }

    public function getByBrand($brandId)
    {
        try {
            $sql = "SELECT * FROM NinhTuanVe_products WHERE brand_id = ? AND trash = 0 AND status = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $brandId);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            echo "loi lay product theo brand: " . $e->getMessage();
            return [];
        }
    }

    public function remove($id)
    {
        try {
            $sql = "DELETE FROM NinhTuanVe_products WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa product: " . $e->getMessage();
            return false;
        }
    }

    public function softDelete($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_products SET trash = 1 WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi xoa product: " . $e->getMessage();
            return false;
        }
    }

    public function restore($id)
    {
        try {
            $sql = "UPDATE NinhTuanVe_products SET trash = 0 WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi khoi phuc product: " . $e->getMessage();
            return false;
        }
    }

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE NinhTuanVe_products SET product_name = ?, cat_id = ?, brand_id = ?, detail = ?, summary = ?, price = ?, image = ?, trash = ?, status = ? WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $productName = $data['product_name'];
            $catId = $data['cat_id'];
            $brandId = $data['brand_id'];
            $detail = $data['detail'] ?? null;
            $summary = $data['summary'] ?? null;
            $price = $data['price'];
            $image = $data['image'] ?? null;
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("siissdsiii", $productName, $catId, $brandId, $detail, $summary, $price, $image, $trash, $status, $id);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            echo "loi cap nhat product: " . $e->getMessage();
            return false;
        }
    }

    public function insert($data)
    {
        try {
            $sql = "INSERT INTO NinhTuanVe_products (product_name, cat_id, brand_id, detail, summary, price, image, trash, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $productName = $data['product_name'];
            $catId = $data['cat_id'];
            $brandId = $data['brand_id'];
            $detail = $data['detail'] ?? null;
            $summary = $data['summary'] ?? null;
            $price = $data['price'];
            $image = $data['image'] ?? null;
            $trash = $data['trash'] ?? 0;
            $status = $data['status'] ?? 1;
            $stmt->bind_param("siissdsii", $productName, $catId, $brandId, $detail, $summary, $price, $image, $trash, $status);
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            echo "loi them product: " . $e->getMessage();
            return false;
        }
    }
    public function adminfilterproducts($categorySlug = '', $brandSlug = '', $minPrice = '', $maxPrice = '', $searchKey = '',$page = 1,$status='',$trash=0)
{
    try {
        $sql = "SELECT p.*, c.cat_name AS category_name, b.brand_name AS brand_name FROM NinhTuanVe_products p
                JOIN NinhTuanVe_categories c ON p.cat_id = c.cat_id
                JOIN NinhTuanVe_brands b ON p.brand_id = b.brand_id
                WHERE p.trash = ?";
        $params = [];
        $params[] = $trash; //mac dinh trash 0
        $types = 'i';

        // categorySlug nếu có thì nối thêm vào câu lệnh sql
        if ($categorySlug != '') {
            $sql .= " AND c.slug = ?";
            $params[] = $categorySlug;
            $types .= 's';
        }
        // brandSlug nếu có thì nối thêm vào câu lệnh sql
        if ($brandSlug != '') {
            $sql .= " AND b.slug = ?";
            $params[] = $brandSlug;
            $types .= 's';
        }
        // minPrice nếu có thì nối thêm vào câu lệnh sql
        if ($minPrice != '') {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
            $types .= 'i';
        }
        // maxPrice nếu có thì nối thêm vào câu lệnh sql
        if ($maxPrice != '') {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
            $types .= 'i';
        }
        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND p.product_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }
          // status nếu có thì nối thêm vào câu lệnh sql
        if ($status !== '' && $status !== null) {
            $sql .= " AND p.status = ?";
            $params[] = $status;
            $types .= 'i';
        }
        // bổ sung phân trang
        $page = max(1, (int)$page);
        // Tính vị trí bắt đầu
        $offset = ($page - 1) * LIMIT;
            $sql .= " ORDER BY p.product_id DESC limit ? offset ?";
            $params[] = LIMIT;
            $params[] = $offset;
            $types .= 'ii';

        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        //Tính tổng số trang
        $totalProducts = $this->admincountFilterProducts(
            $categorySlug,
            $brandSlug,
            $minPrice,
            $maxPrice,
            $searchKey,
            '',
            $status,
            $trash
        );
        $totalPages = ceil($totalProducts / LIMIT);
        return [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts
        ];
    } catch (mysqli_sql_exception $e) {
        echo "loi loc product: " . $e->getMessage();
        return [
            'products' => [],
            'currentPage' => 1,
            'totalPages' => 1,
            'totalProducts' => 0
        ];
    }
}
public function admincountFilterProducts($categorySlug = '', $brandSlug = '', $minPrice = '', $maxPrice = '', $searchKey = '',$page = 1,$status='',$trash=0)
{
    try {
        $sql = "SELECT count(*) as total FROM NinhTuanVe_products p
                JOIN NinhTuanVe_categories c ON p.cat_id = c.cat_id
                JOIN NinhTuanVe_brands b ON p.brand_id = b.brand_id
                WHERE p.trash = ?";
        $params = [];
        $params[] = $trash; //mac dinh trash 0
        $types = 'i';

        // categorySlug nếu có thì nối thêm vào câu lệnh sql
        if ($categorySlug != '') {
            $sql .= " AND c.slug = ?";
            $params[] = $categorySlug;
            $types .= 's';
        }
        // brandSlug nếu có thì nối thêm vào câu lệnh sql
        if ($brandSlug != '') {
            $sql .= " AND b.slug = ?";
            $params[] = $brandSlug;
            $types .= 's';
        }
        // minPrice nếu có thì nối thêm vào câu lệnh sql
        if ($minPrice != '') {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
            $types .= 'i';
        }
        // maxPrice nếu có thì nối thêm vào câu lệnh sql
        if ($maxPrice != '') {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
            $types .= 'i';
        }
        // searchKey nếu có thì nối thêm vào câu lệnh sql
        if ($searchKey != '') {
            $sql .= " AND p.product_name LIKE ?";
            $params[] = '%' . $searchKey . '%';
            $types .= 's';
        }
          // status nếu có thì nối thêm vào câu lệnh sql
        if ($status !== '' && $status !== null) {
            $sql .= " AND p.status = ?";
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
        echo "loi loc product: " . $e->getMessage();
        return 0;
    }
}

}


 
    ?>
