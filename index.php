<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Jersey Store Pro</title>
<link rel="icon" type="image/jpg" href="https://i.pinimg.com/736x/eb/f1/23/ebf1237289dd55bf635c974fe4d6a8ab.jpg">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}

body{
  background-image: url(https://i.pinimg.com/736x/ac/83/1c/ac831ce358a7cb0bd40899927fd5cae7.jpg);
}

/* VIDEO BACKGROUND */
video{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  object-fit:cover;
  z-index:-3;
  filter:brightness(0.35) contrast(1.1);
}

/* GRADIENT OVERLAY */
.overlay{
  position:fixed;
  inset:0;
  background:linear-gradient(120deg, rgba(0,0,0,0.8), rgba(255,60,0,0.2));
  z-index:-2;
}

/* CENTER */
.container{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  color:white;
  padding:20px;
}

/* GLASS CARD */
.card{
  padding:60px 40px;
  border-radius:25px;
  background:rgba(255,255,255,0.07);
  backdrop-filter:blur(15px);
  box-shadow:0 20px 60px rgba(0,0,0,0.6);
  animation:fadeUp 1s ease;
  max-width:500px;
}

/* TITLE */
h1{
  font-size:60px;
  letter-spacing:3px;
  margin-bottom:10px;
  text-transform:uppercase;
  animation:glow 2s infinite alternate;
}

/* GLOW */
@keyframes glow{
  from{text-shadow:0 0 10px #ff3d00;}
  to{text-shadow:0 0 25px #ff9100;}
}

p{
  color:#ddd;
  margin-bottom:30px;
  font-size:16px;
}

/* BUTTONS CONTAINER */
.buttons{
  display:flex;
  gap:20px;
  justify-content:center;
  flex-wrap:wrap;
}

/* BUTTON PREMIUM */
button{
  padding:16px 45px;
  font-size:18px;
  border:none;
  border-radius:14px;
  cursor:pointer;
  font-weight:bold;
  color:white;
  background:linear-gradient(135deg,#ff3d00,#ff9100);
  box-shadow:0 0 25px rgba(255,80,0,0.6);
  transition:0.3s;
  letter-spacing:1px;
}

button:hover{
  transform:scale(1.1);
  box-shadow:0 0 40px rgba(255,120,0,0.9);
}

/* BALL ANIMATION */
.ball{
  position:absolute;
  font-size:45px;
  top:30px;
  left:-60px;
  animation:moveBall 6s infinite linear;
  opacity:0.9;
}

@keyframes moveBall{
  0%{transform:translateX(0) rotate(0deg);}
  50%{transform:translateX(120vw) rotate(360deg);}
  100%{transform:translateX(0) rotate(720deg);}
}

/* ENTRY ANIMATION */
@keyframes fadeUp{
  from{opacity:0; transform:translateY(40px) scale(0.95);}
  to{opacity:1; transform:translateY(0) scale(1);}
}

/* MOBILE */
@media(max-width:600px){
  h1{font-size:40px;}
  .card{padding:40px 20px;}
}
</style>
</head>

<body>

<!-- VIDEO -->
<video autoplay muted loop>
  <source src="https://cdn.coverr.co/videos/coverr-football-stadium-4422/1080p.mp4">
</video>

<div class="overlay"></div>

<!-- BALL -->
<div class="ball"></div>

<!-- MAIN -->
<div class="container">
  <div class="card">
    <h1>S Jersy</h1>
    <p>Maillots de football premium • Real Madrid • FC Barcelone • Paris Saint-Germain • Manchester City
</p>

    <div class="buttons">
      <button onclick="go()"> ENTER STORE</button>
      <button onclick="signin()">Sign-IN</button>
       <button onclick="login()">LOGIN</button>
    </div>

  </div>
</div>
<script>
function go(){
  window.location.href = "shop.php";
}

function signin(){
  window.location.href = "signIN.php";
}
function login(){
  window.location.href = "login.php";
}
</script>

</body>
</html>