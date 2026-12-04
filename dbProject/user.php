<?php include 'templates/header.php'; ?>

<h3>User Details</h3>
<div class="container">
    <div class="row">
        
            <!-- Show details of a single user -->
             <?php
                if(isset($_GET['id'])){
                    $userId = $_GET['id'];
                }

                include 'includes/users/user.php';
             ?>
        
    </div>
</div>

<?php include 'templates/footer.php'; ?>