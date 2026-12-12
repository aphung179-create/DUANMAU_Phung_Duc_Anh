<?php


function connectDB() {
  
    $host = DB_HOST;
    $port = DB_PORT;
    $dbname = DB_NAME;

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", DB_USERNAME, DB_PASSWORD);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
        return $conn;
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Không thể kết nối cơ sở dữ liệu.');
    }
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(): void
{
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: ?act=login');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    if (($_SESSION['user']['role'] ?? null) !== $role) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang này.');
    }
}

function uploadFile($file, $folderSave){
    $file_upload = $file;
    $pathStorage = $folderSave . rand(10000, 99999) . $file_upload['name'];

    $tmp_file = $file_upload['tmp_name'];
    $pathSave = PATH_ROOT . $pathStorage;

    if (move_uploaded_file($tmp_file, $pathSave)) {
        return $pathStorage;
    }
    return null;
}

function deleteFile($file){
    $pathDelete = PATH_ROOT . $file;
    if (file_exists($pathDelete)) {
        unlink($pathDelete); 
    }
}

function uploadCategoryImage(array $file): ?string
{
    return uploadImageToDirectory($file, 'uploads/categories');
}

function uploadProductImage(array $file): ?string
{
    return uploadImageToDirectory($file, 'uploads/imgproduct');
}

function uploadImageToDirectory(array $file, string $directory): ?string
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Không thể tải ảnh lên. Vui lòng chọn lại tệp.');
    }

    $temporaryPath = $file['tmp_name'] ?? null;
    $size = $file['size'] ?? null;
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('Tệp tải lên không hợp lệ.');
    }
    if (!is_int($size) || $size < 1 || $size > 5 * 1024 * 1024) {
        throw new RuntimeException('Ảnh phải có dung lượng tối đa 5 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
    }

    $imageInfo = getimagesize($temporaryPath);
    if ($imageInfo === false || $imageInfo['mime'] !== $mime) {
        throw new RuntimeException('Tệp ảnh không hợp lệ.');
    }

    $directoryPath = PATH_ROOT . $directory;
    if (!is_dir($directoryPath) && !mkdir($directoryPath, 0755, true) && !is_dir($directoryPath)) {
        throw new RuntimeException('Không thể tạo thư mục lưu ảnh.');
    }

    $relativePath = $directory . '/' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($temporaryPath, PATH_ROOT . $relativePath)) {
        throw new RuntimeException('Không thể lưu ảnh. Vui lòng kiểm tra quyền ghi thư mục ' . $directory . '.');
    }

    return $relativePath;
}

function deleteProductImage(?string $imagePath): void
{
    $uploadPrefix = 'uploads/imgproduct/';
    if ($imagePath !== null && strpos($imagePath, $uploadPrefix) === 0) {
        deleteFile($imagePath);
    }
}
