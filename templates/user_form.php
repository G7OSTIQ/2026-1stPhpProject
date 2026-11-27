<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1st PHP Project | Home </title>

    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
    <meta http-equiv="pragma" content="no-cache" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>

<body>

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



</body>