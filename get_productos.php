<?php
include('../funciones/conn3.php');

header('Content-Type: application/json');

try {
    $search = $_GET['search'] ?? '';
    $page = $_GET['page'] ?? 1;
    $limit = 30;
    $offset = ($page - 1) * $limit;
    
    $searchTerm = '%' . $search . '%';
    
    // Consulta principal
    $sql = "SELECT codigo, nombre_producto as text 
            FROM fe_cr_gti_codigos_producto 
            WHERE activo = '1' 
            AND (codigo LIKE ? OR nombre_producto LIKE ?)
            LIMIT ? OFFSET ?";
    
    $stmt = mysqli_prepare($conn3, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $searchTerm, $searchTerm, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    
    // Consulta de conteo
    $sqlCount = "SELECT COUNT(*) as total 
                 FROM fe_cr_gti_codigos_producto 
                 WHERE activo = '1' 
                 AND (codigo LIKE ? OR nombre_producto LIKE ?)";
    $stmtCount = mysqli_prepare($conn3, $sqlCount);
    mysqli_stmt_bind_param($stmtCount, "ss", $searchTerm, $searchTerm);
    mysqli_stmt_execute($stmtCount);
    $totalCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCount))['total'];
    
    echo json_encode([
        'items' => $items,
        'total_count' => (int)$totalCount
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'trace' => $e->getTrace()
    ]);
}
?>