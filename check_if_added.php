<?php
function check_if_added_to_cart($item_id) {
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    
    if(!isset($_SESSION['id'])) {
        return 0;
    }
    
    require 'connection.php';
    
    $user_id = $_SESSION['id'];
    $query = "SELECT id FROM users_items WHERE user_id = '$user_id' AND item_id = '$item_id' AND status = 'Added to cart'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) >= 1) {
        return 1;
    }
    return 0;
}
?>