<?php
require 'db.php';

if(isset($_POST['search'])) {
    $search = $_POST['search'];

    $stmt = $conn->prepare("SELECT id, name, image, price FROM products WHERE name LIKE ? OR category LIKE ? OR description LIKE ? ORDER BY id DESC LIMIT 5");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo '
            <a href="product_detail.php?id='.$row['id'].'" class="search-result-item">
                <img src="images/'.$row['image'].'" alt="'.$row['name'].'">
                <div class="search-result-info">
                    <span class="search-result-name">'.$row['name'].'</span>
                    <span class="search-result-price">₹'.number_format($row['price']).'</span>
                </div>
            </a>
            ';
        }
        echo '
        <a href="search.php?search='.urlencode($search).'" class="view-all-link">
            View all results for "'.htmlspecialchars($search).'" <i class="fa-solid fa-arrow-right"></i>
        </a>
        ';
    } else {
        echo '<p style="text-align:center;">No products found</p>';
    }
}
?>
