 <?php 
$type = $_GET["type"] ?? "users"; 
$url = "https://jsonplaceholder.typicode.com/".$type; 
$response = file_get_contents($url);  
$data = json_decode($response, true);  
 ?>  
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head> 
 <body>


 <!-- developer.careerfocusplus.com/files/ -->
    <form action="index.php" method="get">
        <input type="text" name="type">
        <input type="submit" value="DISPLAY DATA">
    </form>
    <ul type="circle">
       <?php
    foreach ($data as $person) {
     echo "<li>".$person["id"]."</li>"; 
    }  
    ?> 
    </ul>
 
 </body>
 </html>
 