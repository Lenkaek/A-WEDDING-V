<?php
session_start();
require_once "db.php";

$password = "12345";

if (isset($_POST["pass"])) {
  if ($_POST["pass"] === $password) {
    $_SESSION["admin"] = true;
  }
}

if (!isset($_SESSION["admin"])) {
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ вход</title>

<!-- PWA -->
<link rel="icon" type="image/png" href="/icon.png">
<link rel="apple-touch-icon" href="/icon.png">
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#3f2e21">

<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">

<link href="https://fonts.googleapis.com/css2?family=Forum&family=Manrope:wght@300;400;500&display=swap" rel="stylesheet">

<style>

body{
  margin:0;
  font-family:'Manrope', sans-serif;
  background: linear-gradient(135deg, #faf7f2, #f1e7dc);
  display:flex;
  align-items:center;
  justify-content:center;
  height:100vh;
  color:#3f2e21;
}

/* ===== LOGIN BOX ===== */
.login-box{
  width:340px;
  padding:50px 35px;
  border-radius:40px;
  background: linear-gradient(145deg,#fffdf9,#f5efe8);
  border:1px solid rgba(207,187,166,0.35);
  box-shadow:0 25px 60px rgba(0,0,0,0.10);
  text-align:center;
  position:relative;
  overflow:hidden;
}

/* декоративные ореолы */
.login-box::before,
.login-box::after{
  content:"";
  position:absolute;
  width:160px;
  height:160px;
  background:radial-gradient(circle, rgba(178,139,101,0.15), transparent 70%);
}

.login-box::before{ top:-60px; right:-60px; }
.login-box::after{ bottom:-60px; left:-60px; }

/* ===== TITLE ===== */
h2{
  font-family:'Forum', serif;
  font-weight:400;
  letter-spacing:3px;
  margin-bottom:25px;
  font-size:1.7rem;
  position:relative;
}

/* декоративные линии (ВОТ ОНИ, ОСТАВЛЕНЫ 100%) */
h2::before,
h2::after{
  content:"";
  position:absolute;
  top:50%;
  width:45px;
  height:1px;
  background:#c3aa8c;
}

h2::before{ left:-60px; }
h2::after{ right:-60px; }

/* ===== INPUT ===== */
input{
  width:100%;
  padding:14px 18px;
  border-radius:30px;
  border:1px solid #e3d5c6;
  outline:none;
  margin-bottom:15px;
  font-size:1rem;
  background:#fffaf5;
  transition:0.2s;
}

input:focus{
  border-color:#b28b65;
  box-shadow:0 0 0 3px rgba(178,139,101,0.15);
}

/* ===== BUTTON ===== */
button{
  width:100%;
  padding:14px;
  border:none;
  border-radius:30px;
  background:#3f2e21;
  color:white;
  letter-spacing:2px;
  cursor:pointer;
  transition:0.3s;
}

button:hover{
  background:#b28b65;
  transform:translateY(-1px);
}

/* ===== MOBILE ===== */
@media (max-width: 768px){
  .login-box{
    width:90%;
    padding:35px 20px;
    border-radius:28px;
  }

  h2::before,
  h2::after{
    width:25px;
  }
}

</style>
</head>

<body>

<div class="login-box">
  <h2>Админ вход</h2>

  <form method="POST">
    <input type="password" name="pass" placeholder="Пароль" required>
    <button type="submit">Войти</button>
  </form>
</div>

</body>
</html>

<?php
exit;
}
?>

<!-- ================= ADMIN PANEL ================= -->

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ панель</title>

<!-- PWA -->
<link rel="icon" type="image/png" href="/icon.png">
<link rel="apple-touch-icon" href="/icon.png">
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#3f2e21">

<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">

<link href="https://fonts.googleapis.com/css2?family=Forum&family=Manrope:wght@300;400;500&display=swap" rel="stylesheet">

<style>

body{
  margin:0;
  font-family:'Manrope', sans-serif;
  background:#faf7f2;
  color:#3f2e21;
}

.search{
  display:flex;
  gap:10px;
  margin-bottom:30px;
}

.search input{
  flex:1;
  padding:12px 18px;
  border-radius:30px;
  border:1px solid #e3d5c6;
  outline:none;
}

.search button{
  padding:12px 20px;
  border-radius:30px;
  border:none;
  background:#3f2e21;
  color:white;
  cursor:pointer;
}

/* ===== WRAPPER ===== */
.wrapper{
  max-width:900px;
  margin:80px auto;
  padding:0 20px;
}

/* ===== TITLE (С ДЕКОРОМ — НЕ ТРОГАЛ) ===== */
h1{
  font-family:'Forum', serif;
  text-align:center;
  font-size:3rem;
  letter-spacing:4px;
  margin-bottom:60px;
  position:relative;
}

h1::before,
h1::after{
  content:"";
  position:absolute;
  top:50%;
  width:80px;
  height:1px;
  background:#ccb79f;
}

h1::before{ left:0; }
h1::after{ right:0; }

/* ===== CARD ===== */
.card{
  background: linear-gradient(145deg,#fffdf9,#f5efe8);
  border:1px solid rgba(207,187,166,0.3);
  border-radius:40px;
  padding:30px 28px;
  margin-bottom:20px;
  box-shadow:0 10px 30px rgba(0,0,0,0.05);
  transition:0.3s;
  position:relative;
}

.card:hover{
  transform:translateY(-4px);
  box-shadow:0 20px 40px rgba(0,0,0,0.08);
}

.card::before{
  content:"";
  position:absolute;
  top:0;
  left:50%;
  transform:translateX(-50%);
  width:60%;
  height:1px;
  background:linear-gradient(to right, transparent, #c3aa8c, transparent);
}

.label{
  font-size:0.8rem;
  letter-spacing:3px;
  text-transform:uppercase;
  color:#b28b65;
  margin-top:12px;
}

.value{
  font-size:1.1rem;
  margin-top:6px;
  color:#3f2e21;
}

.date{
  font-size:0.85rem;
  color:#8b7054;
  margin-top:10px;
}

/* MOBILE */
@media (max-width: 768px){
  .wrapper{
    margin:40px auto;
    padding:0 15px;
  }

  h1{
    font-size:2rem;
    letter-spacing:2px;
  }

  h1::before,
  h1::after{
    width:30px;
  }

  .card{
    padding:20px;
    border-radius:25px;
  }
}

</style>
</head>

<body>

<div class="wrapper">

<h1>Анкеты гостей</h1>

<form method="GET" class="search">
  <input type="text" name="q" placeholder="Поиск по имени или фамилии"
    value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  <button type="submit">Найти</button>
</form>

<?php
$search = $_GET["q"] ?? "";

if (!empty($search)) {

  $like = "%$search%";

  $stmt = $conn->prepare("
    SELECT * FROM rsvps 
    WHERE guests LIKE ?
    ORDER BY created_at DESC
  ");

  $stmt->bind_param("s", $like);
  $stmt->execute();
  $result = $stmt->get_result();

} else {
  $result = $conn->query("SELECT * FROM rsvps ORDER BY created_at DESC");
}

while($row = $result->fetch_assoc()):
  $guests = json_decode($row["guests"], true);
  if (!is_array($guests)) $guests = [];
?>

<div class="card">

  <div class="label">Гости</div>
  <div class="value">
    <?= implode(", ", $guests) ?>
  </div>

  <div class="label">Присутствие</div>
  <div class="value"><?= $row["attend"] ?></div>

  <div class="label">Транспорт</div>
  <div class="value"><?= $row["transfer"] ?></div>

  <div class="date"><?= $row["created_at"] ?></div>

</div>

<?php endwhile; ?>

</div>

</body>
</html>