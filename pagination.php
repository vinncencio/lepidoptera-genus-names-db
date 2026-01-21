<?php
// Конфигурация базы данных
require('db.php');

// Подключение к базе данных
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}

// Получение параметров пагинации
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Параметры поиска
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchField = isset($_GET['search_field']) ? $_GET['search_field'] : 'Genus';

// Безопасная подготовка поискового запроса
$search = trim($search);
$allowedFields = ['Genus']; // Разрешенные поля для поиска
if (!in_array($searchField, $allowedFields)) {
    $searchField = 'Genus';
}
$conn = getConnection();

// Подсчет общего количества записей
$countQuery = "SELECT COUNT(*) as total FROM genus_names";
$whereConditions = [];
if (!empty($search)) {
    $whereConditions[] = "$searchField LIKE ?";
}
if (count($whereConditions) > 0) {
    $countQuery .= " WHERE " . implode(" AND ", $whereConditions);
}
$stmt = $conn->prepare($countQuery);
if (!empty($search)) {
    $searchParam = "%{$search}%";
    $stmt->bind_param("s", $searchParam);
}
$stmt->execute();
$countResult = $stmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
$stmt->close();

// Получение данных с пагинацией
$query = "SELECT `id`, `Superfamily`, `Family`, `Subfamily`, `Genus`, `Author`, `Year`, `Status`, `Journal`, `Volume`, `Number`, `Page`, `Type_Sp_Genus`, `Type_Sp` FROM genus_names";
if (!empty($search)) {
    $query .= " WHERE $searchField LIKE ?";
}
$query .= " ORDER BY id ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
if (!empty($search)) {
    $searchParam = "%{$search}%";
    $stmt->bind_param("sii", $searchParam, $limit, $offset);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();
$conn->close();

// Подготовка ответа
$response = [
    'current_page' => $page,
    'per_page' => $limit,
    'total' => $totalRows,
    'total_pages' => $totalPages,
    'data' => $data
];
header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);
?>