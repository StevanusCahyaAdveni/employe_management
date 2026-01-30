<?php 
function create_log($conn, $user_id, $description) {
    $query = "INSERT INTO logs (user_id, description) VALUES (?, ?)";
    $params = [$user_id, $description];
    $types = 'ss';
    executeSecure($conn, $query, $params, $types);
}
?>