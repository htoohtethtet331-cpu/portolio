<?php  

if($_POST){
    if($_POST['email'] == 'hthttkyaw@gmail.com' && ($_POST['birth'] == '2122006' ||  $_POST['birth'] == '09753717611'  )){
    $_SESSION['logged_in'] = time();
    header("location: index.php");
    }else{
        echo "<script>alert('wround somethings please try again');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
    padding: 0;
    margin: 0;
    box-sizing: 
    border-box;
        letter-spacing: 1px;
}
body{
    min-height: 100vh;
   
     
    display: flex
    ;
    align-items: center;
  
    text-align: center;
    
}
main{
    width: 100vw;
    height: 100vh;
    overflow: hidden;
    display: flex;
     position: relative;
    background: linear-gradient(rgb(36, 38, 50),rgb(27, 80, 179),rgb(10, 28, 79));
  
}
.wave::-webkit-scrollbar{
    display: none;
}
.wave{
    position: absolute ;
    width: 300%;
    height: 130%;
    top: 30%;

   background: transparent;
    box-shadow: 0 0 200px 100px rgb(17, 110, 231);
    animation: wave 5s linear infinite ;
    border-radius: 100%;
}
@keyframes wave {
    0%{
        left: -60%;
        width: 300%;
    }
    20%{
            
            left:-60%;
            width:370%;
    }
    40%{
            left:-50%;
            width:390%;
    }
    60%{
            left:-55%;
            width:450%;
    }
     80%{ 
            left:-75%;
            width:400%;
    }
    100%{
              left: -60%;
        width: 300%;
    }
    
}
.wave::after{
    content: "";
     position: absolute ;
    
    height: 130%;
    background: transparent;
    box-shadow: 0 0 200px 100px blue;
    animation: wave 5s linear infinite ;
    border-radius: 80%;
    left: -30%;
}
p{
    font-size: 1rem;
    color: yellow;
}
.wave::before{
    content: "";
     position: absolute ;
    
    height: 130%;
    background: transparent;
    box-shadow: 0 0 50px 20px rgb(29, 29, 30);
    animation: wave 5s linear infinite ;
    border-radius: 80%;
    animation-delay: 0.5s;
    left: -30%;
}
.login-c{
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: aliceblue;
    width: 20rem;
    padding: 1%;
    height: auto;
    box-shadow:  0 0 20px 10px yellow;
    background: transparent;
    z-index: 1;
    display: flex;
    flex-direction: column;
    margin: auto;
    backdrop-filter: blur(50%);
    transition:  all 5s ease;


}



.form-gp{
    font-size: 1rem;
    color : white;
    width: 80%;
    margin: 5% auto;
    padding: 3%;
    background: transparent;
    border: 2px solid black;
}
label{
   margin-right:60%;
   margin-bottom: -4%;
}
.sky{
    position: absolute;
    top: 0;
    width: 100%;
    height: 30%;

}
.star{
    position: absolute
    ;
    animation: star 10s linear infinite;
    color: wheat;
    text-shadow:  0 0px 7px white;

}
@keyframes star {
    0%,100%{
        transform: translateY(-20px);
    }
    20%,80%{
        transform: translateY(0px);
    }
    
    40%,60%{
        transform: translateY(20px);
    }
    
}
.star:nth-child(1){
    top: 30%;
    left: 20%;
}
.star:nth-child(2){
     top: 50%;
    left: 70%;
}
.star:nth-child(3){
      top: 40%;
    left: 60%;
}
.star:nth-child(4){
      top: 15%;
    left: 80%;
}
.star:nth-child(5){
      top: 15%;
    left: 40%;
}
a{
    text-decoration: none;
    width: auto;
    padding: 1%;
    height: auto;
    background:transparent;
    color: yellow;
    text-shadow: 0 0 5px yellow;
}
.sign{
      width: 80%;
    margin: 5% auto;
    padding: 3%;
    background: transparent;
    border: 2px solid black;
    font-size: 1rem;
    transition: all 1s ease-out;
    color:rgb(2, 238, 255) ;
}
.sign:hover{
    box-shadow: 0 0 23px rgb(27, 246, 8);
    cursor: pointer;
    color: rgb(255, 255, 255);
    background: rgb(13, 218, 254);
}
</style>
<body>
   <main>
<div class="wave">
</div>
<div class="sky">
    <div class="star">$</div>
    <div class="star">%</div>
    <div class="star">+</div>
    <div class="star">@</div>
    <div class="star">!</div>
</div>
<form  action="adl.php" method="post" class="login-c">
    <h1>
        
            Welcome 
            <br>Htoo Htet Kyaw 
    </h1>
    <p>Enter Your info to continue</p>
    <input type="text" name="email" placeholder="email" class="form-gp">
    <input type="text" name="birth" placeholder="birthday" class="form-gp">
    <button type="submit" class="sign" >comfirm</button>
</form>
</main>
</body>

</html>