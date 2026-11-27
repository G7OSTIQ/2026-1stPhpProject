<?php 
include 'templates/header.php';


$surname = $_POST ['surname'];
$name = $_POST ['name'];
$age = $_POST ['age'];
$gender = $_POST ['gender'];
$news = $_POST ['news'];
$heard = $_POST ['heard'];

$submit = [$surname,$name, $age,$gender,$news,$heard]


$submit = $_POST ['submit_button']

if($_SERVER(REQUEST_METHOD) !== POST){
    DIED("you have not submitted the form")};

print_r($_POST);

if($_POST['gender']) == "male"{
    $gender = "<p>male</p>"
echo $_POST ['gender']
}else if( $_POST['gender']) == "female"{
    $gender = "<p>female</p>"
echo $_POST ['gender']
}else if( $_POST['gender']) == "no"{
    $gender = "<p>prefer not to say</p>"
echo $_POST ['gender']
};

if($_POST['heard']) == "1"{
    $heard = "<p>Social Media</p>"
echo $heard 
}else if( $_POST['heard']) == "2"{
   $heard = "<p>TV/Radio Ads</p>"
echo $heard 
}else if( $_POST['heard']) == "3"{
    $heard = "<p>Word of Mouth</p>"
echo $heard 
};

if($POST['news']) === "yes" {
    $news = "<p>Users wants to get some new</p>"
}


?>


<section class="card" style="max-width: 320px">
<div class = "card-body">
<h4 class="card_title">Name </h4>
<p class="card-text"> echo $_POST ['name']. <p>
<div class = "card-body">
$name = $_POST ['name']
echo $name"<br/>";
</div>

echo"<br/>";
echo $_POST ['name']. "br/>";
$name = $_POST ['name']
echo $name"<br/>";

</div>
</section>

<?php





?>
<?php include 'templates/user_form.php'; ?>

<div class="container">
    <div class = "row">
        <div class = "col">
            <div class = "card">
                <div class = "card-body">
                     <h4 class = "class-title"><?php echo $name . " ". $surname ?></h4>
                </div>
                <div class = "card-body">
                     <h4 class = "class-title"><?php echo $age ?></h4>
                </div>
                <div class = "card-body">
                     <h4 class = "class-title"><?php echo $gender ?></h4>
                </div>
                <div class = "card-body">
                     <h4 class = "class-title"><?php echo $heard ?></h4>
                </div>
                <div class = "card-body">
                     <h4 class = "class-title"><?php echo $news ?></h4>
            </div>
        </div>
     </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>