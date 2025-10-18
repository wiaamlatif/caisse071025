<?php

$servername = "sql100.infinityfree.com";
$username = "if0_40174121";
$password = "Gcw8YCIVx00eqx";
$dbname = "if0_40174121_caisse0525";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT * FROM users";
        
$result = mysqli_query($conn, $sql);
            
$listUsers = mysqli_fetch_all($result, MYSQLI_ASSOC);   

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="print.css" media="print">
    <title>Document</title>
</head>
<body>

 <div class="container py-2">
       <h1>MADI CASH</h1>

        <table class="table table-striped table-sm border border-dark">    
            <thead>
                <tr><!-- table row--->           
                    <th>ID</th><!-- id Ligne Ticket--->       
                    <th>Name</th><!-- id Produit--->       
                    <th>Email</th><!-- id Category-->       
                </tr>
            </thead>

            <tbody>
                <?php foreach ($listUsers as $user ) {  ?>
                    <tr>
                        <td><?= $user['id_user'] ?></td>
                        <td><?= $user['user_name'] ?></td>
                        <td><?= $user['email'] ?></td>
                    </tr>
                <?php  }    ?>
            </tbody>
        </table>

        <div class="text-center">            
            <button onclick ="window.print();" class="btn btn-primary" id="btn-primary" >Print</button>
        </div>       
  </div>










    
</body>
</html>
