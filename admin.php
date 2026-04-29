 <?php
 
session_start();
if(!isset($_SESSION["access_admin"]) || $_SESSION["access_admin"] != true)
    { 
     header("Location: form.html");
    exit;
    }   
if(isset($_GET["submit"])){
        if($_GET['submit'] == "savestudent"){
  $fullname = $_GET["uname"]??"";
$class = $_GET["class"]??"";
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");
$insert = "INSERT INTO students (fullname,class) values (?,?)";
$stmt = $pdo->prepare($insert);
$stmt->execute([$fullname,$class]);
header("Location: admin.php");
exit; 
 //   }
  //   if($_GET['submit'] == "savesteacher"){
$fullname = $_GET["uname"];
$subject = $_GET["subject"];
$class = $_GET["class"];
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");


$insert = "INSERT INTO teacher (fullname,subject,class) values (?,?,?)";
$stmt = $pdo->prepare($insert);
$stmt->execute([$fullname,$subject,$class]);
header("Location: admin.php");
exit;
    }
}
?>
<?php  
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");

$select = "SELECT * FROM teacher";
$stmt = $pdo->prepare($select);
$stmt->execute();

$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD</title>
    <style>
        body{ 
            display: flex;
            width: 100%;
        }
   
   #teacher-part{
        display: none;
    }
    #student-part, #teacher-part{
        text-align: center;
        margin: auto;

    }
    table{
        margin-top: 50px;
        text-align: center;
        justify-content: center;
        width: 100%;
        margin-left: 5%;
    }
    form{ 
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
        margin-top: 20px;
        margin: auto; 
        width: 50%;
    }
    button{
        background-color: red;
        padding: 10px;
        border-radius: 5px;
        margin: 5px;
        outline: none;
        
    }
    input
    {
        margin-bottom: 20px;
        padding: 10px;
        border-radius: 10px;
        width: 90%;
        }
        input[type="submit"]{
            width: 95%;
            background-color: blue;
            color: white;
            font-weight: bolder;
            font-size: 20px;
        }
        .btn{
        background: lightblue;
          cursor: pointer;
          border: none;
          width: 50%;

        } 
        header{
           width: 20%; 
           
        }
        main{
           width: 70%; 
           padding: 20px;
           border-left: 2px solid  black;
        }
        .form{
            max-height:40vh;
            overflow-y:auto; 
            scrollbar-width: none;
        } 
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    display:flex;
    min-height:100vh;
    background:#f4f6f9;
}

/* SIDEBAR */
header{
    width:220px;
    background:#1e293b;
    color:white;
    padding:20px;
}

header h2{
    margin-bottom:20px;
    text-align:center;
}

.btn{
    display:block;
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border:none;
    border-radius:6px;
    background:#3b82f6;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#2563eb;
}

/* MAIN */
main{
    flex:1;
    padding:20px;
}

/* CARD */
.container{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h3{
    margin-bottom:15px;
}

/* FORM */
form{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:20px;
}

input{
    flex:1;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

input[type="submit"]{
    background:#10b981;
    color:white;
    border:none;
    cursor:pointer;
    flex:100%;
}

input[type="submit"]:hover{
    background:#059669;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

table th, table td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

table th{
    background:#f1f5f9;
}

/* ACTION BUTTONS */
.action-btn{
    padding:6px 10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.delete{
    background:#ef4444;
    color:white;
}

.delete:hover{
    background:#dc2626;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{
        flex-direction:column;
    }

    header{
        width:100%;
        display:flex;
        justify-content:space-around;
    }

    .btn{
        width:auto;
        flex:1;
        margin:5px;
    }

    form{
        flex-direction:column;
    }
} 
a{
    text-decoration: none;
    color: white;
}
</style>
</head>
<body> 
    <header>
   
     <div id="btn">
        <button onclick="showStudents()"  class="btn">Students</button>
        <button onclick="showTeachers()" class="btn">Teachers</button>
        <button  class="btn"><a href="api.php">weather app</a></button>
        <button  class="btn"><a href="logout.php">logout</a></button>
     </div>
    </header>
    <main>
        <div class="container" id="student-part">
            
           
            <h3>Students </h3> 
             <div id="error2"></div>
         <form action="admin.php" method="GET">
            <input type="text" name="uname"placeholder="Enter students fullname">
            <input type="text" name="class" placeholder="Enter your class">
            <input type="submit" name = "submit" value="savestudent">
         </form>
         <div class="form">
              <div id="error2"></div>
         <table cellspacing="0" 
         cellpadding="3" border="1">
            <thead>
                <td>ID</td>
                <td>FULLNAME</td>
                <td>Class</td>
                <td>Action</td>
            </thead>
            <tbody id="studentbody">
          
            </tbody >
         </table>
        </div>
</div>

           <div class="container"   id="teacher-part">
            <h3>Teacher </h3>

         <form  action="admin.php" method="GET">
            <input type="text"  name ="uname"placeholder="Enter teacher full name">
            <input type="text"  name="subject"placeholder="Enter subject">
            <input type="text" name="class" placeholder="Enter class">
            <input type="submit"  name = "submit" value="savesteacher">
         </form>
         <div class="form">
            <div id="error"></div>
            <table cellspacing="0" 
         cellpadding="3" border="1">
            <thead>
                <td>ID</td>
                <td>FULLNAME</td>
                  <td>SUBJECT</td>
                <td>Class</td>
                <td>Action</td>
            </thead>
            <tbody id="teacherbody"> 
            </tbody>
         </table>
         </div>
        </div>
    </main>
    <script>
        const error = document.getElementById("error");
  const teachers  = document.getElementById("teacherbody");
   function showTeachers(){
    document.getElementById("student-part").style.display = "none";
     document.getElementById("teacher-part").style.display = "block";
   }
   function showStudents(){
      document.getElementById("student-part").style.display = "block";
     document.getElementById("teacher-part").style.display = "none";
   }
    let html = ``;
   fetch("getData.php")
   .then(res => res.json())
   .then(data =>  { 
  
    data.forEach(teacher => {
       html+=`<tr><td>${teacher.id}</td><td>${teacher.fullname}</td><td>${teacher.subject}</td><td>${teacher.class}</td><td><button onclick="deleteteacher(${teacher.id})">Delete</button></td>
                </tr>`;
 
    })
    teachers.innerHTML = html;
      
   })
   .catch(err => console.error(err));

   function deleteteacher(index){   
 fetch(`deleteteacher.php?id=${index}`)
 .then(res => res.json())
 .then(msg => { 
     error.innerText = `${msg.message}`;
    setTimeout(() => {
            location.reload();
    }, 2000);
        
 })
   }
   
        const error2 = document.getElementById("error");
     const students  = document.getElementById("studentbody");
   let html2 = ``;
   fetch("postdata.php")
   .then(res => res.json())
  .then(data =>  { 
  
    data.forEach(student => {
       html2+=`<tr><td>${student.id}</td><td>${student.fullname}</td><td>${student.class}</td><td><button onclick="deletestudent(${student.id})">Delete</button></td>
                </tr>`;
 
    })
    students.innerHTML = html2;
      
   })
   .catch(err => console.error(err));
   function deletestudent(index){   
 fetch(`deletestudent.php?id=${index}`)
 .then(res => res.json())
 .then(msg => { 
     error2.innerText = `${msg.message}`;
    setTimeout(() => {
            location.reload();
    }, 2000);
        
 })
   }
    </script>
</body>
</html> 