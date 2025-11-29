i want make this page so fast in loading
<?php
$n = isset($_GET["n"]) ? $_GET["n"] : "";
$n = urldecode($n);
/* 3. Remove any HTML tags */
$n = strip_tags($n);
$badParts = [
    "@",
    "%40",
    "gmail.com",
    "yahoo.com",
    "hotmail.com",
    "outlook.com",
    "rediffmail.com"
];
$n = str_ireplace($badParts, "_", $n);
$n = urldecode($n);
$n = str_replace(
    ["-", ".", ",", "_", "+", "=", "*"],
    " ",
    $n
);
$name = str_replace(
    ["-", "@", "gmail.com", "yahoo.com"],
    [" ", "", "", ""],
    $n
);
$yname = str_replace(
    [" ", "@", "gmail.com", "yahoo.com"],
    ["-", "", "", ""],
    $n
);
$name = trim($name);
$name_safe = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
if ($name_safe === "") { $name_safe = "Your Name"; }
$yname_safe = urlencode(trim($yname));
/* Condition: invalid characters? */
$allowedPattern = '/^[\p{L}\p{N}\s\-'
                 . '\x{1F300}-\x{1FAFF}'
                 . ']+$/u';
$useSpecialBg = !preg_match($allowedPattern, $name_safe);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PBXZMQ1C0V"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PBXZMQ1C0V');
</script>
<meta name="google" content="notranslate" />
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php $name = isset($_GET['n']) ? $_GET['n'] : ''; $name = preg_replace('/[^a-zA-Z0-9\s]/', ' ', $name); echo trim($name); ?> desejando-lhe feliz Natal</title>
<meta property="og:type" content="Nova forma de cumprimentar" />
<meta property="og:title" content="<?php $name = isset($_GET['n']) ? $_GET['n'] : ''; $name = preg_replace('/[^a-zA-Z0-9\s]/', ' ', $name); echo trim($name); ?> desejando-lhe feliz Natal" />
<meta property="og:description" content="mensagem secreta 💌" />
<meta property="og:site_name" content="Crie seu cartão de visita." />
<meta property="og:image" content="../26img/main/ogmsg.jpg" />
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<style>
  @font-face {font-family: "SF Espresso Shack";
    src: url("../26img/main/1c0f6618f877568764787163e8f22a1c.eot"); /* IE9*/
    src: url("../26img/main/1c0f6618f877568764787163e8f22a1c.eot?#iefix") format("embedded-opentype"), /* IE6-IE8 */
    url("../26img/main/1c0f6618f877568764787163e8f22a1c.woff2") format("woff2"), /* chrome firefox */
    url("../26img/main/1c0f6618f877568764787163e8f22a1c.woff") format("woff"), /* chrome firefox */
    url("../26img/main/1c0f6618f877568764787163e8f22a1c.ttf") format("truetype"), /* chrome firefox opera Safari, Android, iOS 4.2+*/
    url("http://db.onlinewebfonts.com/t/1c0f6618f877568764787163e8f22a1c.svg#SF Espresso Shack") format("svg"); /* iOS 4.1- */
}
body {
  margin: 0;
  padding: 0;
  font-family:'Poppins', sans-serif;
  background: radial-gradient(circle at top, #8b0000, #2e0000 80%);
  color:#fff;
  text-align:center;
}
#curtain {
  position: fixed;
  inset: 0;
  background: url('../26img/main/gate2.jpg') center/cover no-repeat;
  transform: translateY(-100%);      /* start above */
  animation: curtainEnter 1s ease-out 0.2s forwards;
  z-index: 9999;
  opacity: 1;                         /* fully visible */
  transition: opacity 1.2s ease-out;  /* FADE on exit */
}

@keyframes curtainEnter {
  0%   { transform: translateY(-100%); }
  100% { transform: translateY(0); }
}
.curtain-exit {
  opacity: 0 !important;
}
#bell {
  position:fixed;
  top:35%;
  left:25%;
  transform:translateX(-50%);
  z-index:10001;
  cursor:pointer;
  filter:drop-shadow(0 6px 8px rgba(0,0,0,0.6));
  transition:transform .18s ease;
}
#bell:active { transform:translateX(-50%) scale(.92); }

/* TAP TEXT */
.tap-text {
  position: fixed;
  top: 10%;
  left: 50%;
  transform: translateX(-50%);  
  color: #000; /* Text color */
  font-weight: 600;
  font-size: 1.2rem;
  padding: 10px 10px;
  background: #ffd700; /* Yellow highlight */
  border-radius: 8px;
  box-shadow: 0 0 12px rgba(255, 215, 0, 0.7);
  text-shadow: 0 0 4px rgba(0,0,0,0.4);
  animation: glow 1.5s infinite alternate;
  z-index: 10001;
}
@keyframes glow {
  from {
    box-shadow: 0 0 6px rgba(255, 215, 0, 0.6);
  }
  to {
    box-shadow: 0 0 16px rgba(255, 215, 0, 1);
  }
}
#arrow-stack {
  position: fixed;
  top: 16%;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  flex-direction: column;
  gap: 12px;
  z-index: 10001;
  opacity: 1;
  transition: opacity .4s ease;
}
#arrow-stack .arrow {
  width: 20px;
  height: 20px;
  border-right: 4px solid white;
  border-bottom: 4px solid white;
  transform: rotate(45deg);
  opacity: 0.9;
  animation: arrowBounce 1.3s infinite;
}
#arrow-stack.hide {
  opacity: 0;
}
#arrow-stack .arrow:nth-child(2) { animation-delay: .15s; }
#arrow-stack .arrow:nth-child(3) { animation-delay: .30s; }
#arrow-stack .arrow:nth-child(4) { animation-delay: .45s; }
#arrow-stack .arrow:nth-child(5) { animation-delay: .60s; }
@keyframes arrowBounce {
  0%   { transform: translateY(0) rotate(45deg); opacity: 0.6; }
  50%  { transform: translateY(12px) rotate(45deg); opacity: 1; }
  100% { transform: translateY(0) rotate(45deg); opacity: 0.6; }
}
.particle {
  position:fixed;
  width:8px;
  height:8px;
  border-radius:50%;
  pointer-events:none;
  z-index:10005;
  box-shadow:0 0 8px rgba(255,215,0,0.9);
}
.frame-content {
  padding: 2px;
}
.message {
  font-family: 'Mountains of Christmas', cursive;
  font-size: 22px;
  color: #fffadc;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.6);
  line-height: 1.6;
}
.input-footer {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(255, 215, 0, 0.15);
  backdrop-filter: blur(10px);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 12px;
  gap: 10px;
  box-shadow: 0 -2px 10px rgba(255,215,0,0.3);
}
input {
  flex: 1;
  padding: 10px;
  border-radius: 8px;
  border: none;
  outline: none;
  font-size: 1rem;
  text-align: center;
  color: #333;
  max-width: 250px;
}
button {
  background: linear-gradient(270deg, #ff3300, #ffcc00, #ff3300);
  background-size: 300% 100%;
  color: #fff;
  border: none;
  padding: 10px 18px;
  font-size: 1.1rem;
  border-radius: 8px;
  cursor: pointer;
  animation: buttonGlow 3s linear infinite;
    animation: zoomPulse 1.2s ease-in-out infinite;
}
@keyframes buttonGlow {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
@keyframes zoomPulse {
  0%   { transform: scale(1); }
  50%  { transform: scale(1.12); }
  100% { transform: scale(1); }
}
@keyframes zoomPulse {
  0%   { transform: scale(1); }
  50%  { transform: scale(1.12); }
  100% { transform: scale(1); }
}
.snow {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 1;
}
.test{padding: 0!important;width: 100%!important;text-align: center}.test .name{margin: auto!important;padding: 0!important;text-align: center;font-size: 13px;text-transform: uppercase;font-weight: bold}.test .name span{min-width: 10px;display:inline-block;font-size: 3.5em;user-select:none}.name span{display:inline-block;animation:shake-rotate 5s ease-in-out infinite}@keyframes float{0%,100%{transform:none}33%{transform:translateY(-1px) rotate(-2deg)}66%{transform:translateY(1px) rotate(2deg)}}.name span:nth-child(8n){color:hsl(50, 75%, 55%);text-shadow:1px 1px hsl(50, 75%, 45%), 2px 2px hsl(50, 45%, 45%), 3px 3px hsl(50, 45%, 45%), 4px 4px hsl(50, 75%, 45%)}.name span:nth-child(8n-1){color:hsl(135, 35%, 55%);text-shadow:1px 1px hsl(135, 35%, 45%), 2px 2px hsl(135, 35%, 45%), 3px 3px hsl(135, 35%, 45%), 4px 4px hsl(135, 35%, 45%)}.name span:nth-child(8n-2){color:hsl(155, 35%, 60%);text-shadow:1px 1px hsl(155, 25%, 50%), 2px 2px hsl(155, 25%, 50%), 3px 3px hsl(155, 25%, 50%), 4px 4px hsl(140, 25%, 50%)}.name span:nth-child(8n-3){color:hsl(30, 65%, 60%);text-shadow:1px 1px hsl(30, 45%, 50%), 2px 2px hsl(30, 45%, 50%), 3px 3px hsl(30, 45%, 50%), 4px 4px hsl(30, 45%, 50%)}.name span:nth-child(8n-4){color:hsl(323, 100%, 50%, 1);text-shadow:1px 1px hsl(323, 75%, 50%, 1), 2px 2px hsl(323, 75%, 35%, 1), 3px 3px hsl(323, 75%, 35%, 1), 4px 4px hsl(323, 75%, 35%, 1)}.name span:nth-child(8n-5){color:hsl(245, 40%, 50%, 1);text-shadow:1px 1px hsl(245, 40%, 35%, 1), 2px 2px hsl(245, 40%, 35%, 1), 3px 3px hsl(245, 40%, 35%, 1), 4px 4px hsl(245, 40%, 35%, 1)}/* BLUE */
/* GREEN */.name span:nth-child(8n-6){  color:hsl(140, 70%, 45%);  text-shadow:    1px 1px hsl(140, 70%, 25%),    2px 2px hsl(140, 70%, 25%),    3px 3px hsl(140, 70%, 25%),    4px 4px hsl(140, 70%, 25%);}.name span:nth-child(8n-7){  color:hsl(150, 75%, 55%);  text-shadow:    1px 1px hsl(150, 75%, 40%),    2px 2px hsl(150, 75%, 40%),    3px 3px hsl(150, 75%, 40%),    4px 4px hsl(150, 75%, 40%);}/* PINK */.name span:nth-child(8n-6){  color:hsl(330, 90%, 65%);  text-shadow:    1px 1px hsl(330, 90%, 45%),    2px 2px hsl(330, 90%, 45%),    3px 3px hsl(330, 90%, 45%),    4px 4px hsl(330, 90%, 45%);}.name span:nth-child(8n-7){  color:hsl(345, 100%, 70%);  text-shadow:    1px 1px hsl(345, 100%, 50%),    2px 2px hsl(345, 100%, 50%),    3px 3px hsl(345, 100%, 50%),    4px 4px hsl(345, 100%, 50%);}
.name span:nth-child(4){animation-delay: .3s}.name span:nth-child(5){animation-delay: .4s}.name span:nth-child(6){animation-delay: .5s}.name span:nth-child(7){animation-delay: .6s}.name span:nth-child(8){animation-delay: .7s}.name span:nth-child(9){animation-delay: .8s}.name span:nth-child(10){animation-delay: .9s}.name span:nth-child(11){animation-delay: 1s}.name span:nth-child(12){animation-delay: 1.1s}.name span:nth-child(13){animation-delay: 1.2s}.name span:nth-child(14){animation-delay: 1.3s}.name span:nth-child(15){animation-delay: 1.4s}.name span:nth-child(16){animation-delay: 1.5s}.name span:nth-child(17){animation-delay: 1.6s}.name span:nth-child(18){animation-delay: 1.7s}.name span:nth-child(19){animation-delay: 1.8s}.name span:nth-child(20){animation-delay: 1.9s}.name span:nth-child(21){animation-delay: 2s}.test{margin-top: 0!important;margin-bottom: 0!important}@-webkit-keyframes shake-rotate{0%, 10%, 20%, 30%, 40%, 50%, 60%, 70%, 80%, 90%, 100%{-webkit-transform: rotate(10deg);transform: rotate(10deg)}5%,15%,25%,35%,45%,55%,65%,75%,85%,95%{-webkit-transform: rotate(-10deg);transform: rotate(-10deg)}}@keyframes shake-rotate{0%, 10%, 20%, 30%, 40%, 50%, 60%, 70%, 80%, 90%, 100%{-webkit-transform: rotate(10deg);transform: rotate(10deg)}5%,15%,25%,35%,45%,55%,65%,75%,85%,95%{-webkit-transform: rotate(-10deg);transform: rotate(-10deg)}}.sname{font-weight: 700;font-size: 40px;text-transform: uppercase;margin-top: 20px;margin-bottom: 5px;animation: swing 4s infinite;overflow-wrap: break-word}.sname1{font-weight: 700;font-size: 25px;text-transform: uppercase;margin-top: 20px;margin-bottom: 5px;animation: swing 4s infinite;overflow-wrap: break-word}.emoji-free{background: url("../26img/main/sname.gif");-webkit-background-clip: text;-webkit-text-fill-color: transparent;color: transparent}.emoji{color: black;background: none}
        @-webkit-keyframes tada{0%{-webkit-transform: scaleX(1);transform: scaleX(1)}10%, 20%{-webkit-transform: scale3d(0.9, 0.9, 0.9) rotate(-3deg);transform: scale3d(0.9, 0.9, 0.9) rotate(-3deg)}30%, 50%, 70%, 90%{-webkit-transform: scale3d(1.1, 1.1, 1.1) rotate(3deg);transform: scale3d(1.1, 1.1, 1.1) rotate(3deg)}40%, 60%, 80%{-webkit-transform: scale3d(1.1, 1.1, 1.1) rotate(-3deg);transform: scale3d(1.1, 1.1, 1.1) rotate(-3deg)}to{-webkit-transform: scaleX(1);transform: scaleX(1)}}@keyframes tada{0%{-webkit-transform: scaleX(1);transform: scaleX(1)}10%, 20%{-webkit-transform: scale3d(0.9, 0.9, 0.9) rotate(-3deg);transform: scale3d(0.9, 0.9, 0.9) rotate(-3deg)}30%, 50%, 70%, 90%{-webkit-transform: scale3d(1.1, 1.1, 1.1) rotate(3deg);transform: scale3d(1.1, 1.1, 1.1) rotate(3deg)}40%, 60%, 80%{-webkit-transform: scale3d(1.1, 1.1, 1.1) rotate(-3deg);transform: scale3d(1.1, 1.1, 1.1) rotate(-3deg)}to{-webkit-transform: scaleX(1);transform: scaleX(1)}}.tada{-webkit-animation-name: tada;animation-name: tada}@-webkit-keyframes wobble{0%{-webkit-transform: none;transform: none}15%{-webkit-transform: translate3d(-25%, 0, 0) rotate(-5deg);transform: translate3d(-25%, 0, 0) rotate(-5deg)}30%{-webkit-transform: translate3d(20%, 0, 0) rotate(3deg);transform: translate3d(20%, 0, 0) rotate(3deg)}45%{-webkit-transform: translate3d(-15%, 0, 0) rotate(-3deg);transform: translate3d(-15%, 0, 0) rotate(-3deg)}60%{-webkit-transform: translate3d(10%, 0, 0) rotate(2deg);transform: translate3d(10%, 0, 0) rotate(2deg)}75%{-webkit-transform: translate3d(-5%, 0, 0) rotate(-1deg);transform: translate3d(-5%, 0, 0) rotate(-1deg)}to{-webkit-transform: none;transform: none}}
        .pulse{-webkit-animation-name:pulse;animation-name:pulse}
@-webkit-keyframes pulse{0%{-webkit-transform:scaleX(1);transform:scaleX(1)}50%{-webkit-transform:scale3d(1.05,1.05,1.05);transform:scale3d(1.05,1.05,1.05)}to{-webkit-transform:scaleX(1);transform:scaleX(1)}}@keyframes pulse{0%{-webkit-transform:scaleX(1);transform:scaleX(1)}50%{-webkit-transform:scale3d(1.05,1.05,1.05);transform:scale3d(1.05,1.05,1.05)}to{-webkit-transform:scaleX(1);transform:scaleX(1)}}
.santa-runner {
    position: fixed;
    top: 15px;                 /* matches pine border thickness */
    left: 15px;
    right: -10px;
    bottom: 60px;
    pointer-events: none;
    z-index: 5000;             /* above frame but below footer */
}
.santa {
    position: absolute;
    font-size: 25px;           /* adjust size */
    animation: santaPath 8s linear infinite;
}
@keyframes santaPath {
    0%   { top: 0; left: 0; }
    25%  { top: 0; left: calc(100% - 45px); }
    50%  { top: calc(100% - 45px); left: calc(100% - 45px); }
    75%  { top: calc(100% - 45px); left: 0; }
    100% { top: 0; left: 0; }
}
.pine-wrap {
    display: inline-block;
    top: 0;
    left: 0;
    right: 0;
    padding: 18px;
    margin: 0px auto 100px auto;  /* bottom gap so footer never overlaps */
    border: 40px solid transparent;
    border-image: url('../26img/main/pine.png') 80 round;
    border-radius: 22px; 
    box-sizing: border-box;
    pointer-events: none; /* does not block buttons */
    z-index: 1; /* behind footer, behind content */
}

@media (max-width: 480px) {
    .pine-wrap {
        padding: 10px;
        border-width: 28px;
        border-image-slice: 70;
    }
}
.GodMessage {
    color: #fff;
    font-size: 22px;
    font-weight: bold;
    margin-top: 20px;
    text-shadow: 0px 0px 10px #afafaf;
    font-family: 'Cormorant Garamond', serif;
}
 .GodMessage p {
    margin: 0.3em 0;
    }
    .line1 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #E33663;
    }
    .line2 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #F5B89A;
    }
    .line3 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #C687E8;
    }
    .line4 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #88E079;
    }
    .line5 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #EDB651;
    }
    .line6 {
    text-shadow: 1px 1px 3px black, 1px 1px 3px black, -1px -1px 3px black,
    -1px -1px 3px black;
    color: #ED51ED;
    }

    .username {
    color: white; /* Fallback: assume this color ON TOP of image */
    background: url("../26img/main/sname.gif");
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: swing 4s infinite;
    text-transform: uppercase;
    margin-top: 10px;
    margin-bottom: 5px;
    font-weight: bold;
    font-size: 25px;
    overflow-wrap: break-word;
    }
</style>
</head>
<body>

<div id="main">
  <div id="curtain"></div>

  <div class="tap-text">toque neste sino</div>
  <div id="arrow-stack">
  <div class="arrow"></div>
  <div class="arrow"></div>
  <div class="arrow"></div>
</div>
<img id="bell" src="../26img/main/jinglebell.png" style="width:200px; height:auto; animation: tada 2.5s infinite;" loading="lazy" />

</div>
<div class="santa-runner">
    <div class="santa">🎅</div>
</div>

<!-- Snowfall -->
<canvas class="snow"></canvas>

<!-- Main Frame -->
<div class="pine-wrap">
  <div class="frame-content">
<?php

$div1 = '<div class="test"><div class="name">';
$div2 = '</div></div>';

$allowedPattern = '/^[\p{L}\p{N}\s\-'
                 . '\x{1F300}-\x{1FAFF}'
                 . ']+$/u';

$invalidName = !preg_match($allowedPattern, $name_safe);

function wrapCharactersInTags($text, $invalidName) {
    global $div1, $div2;

    // ensure UTF-8
    $text = mb_convert_encoding($text, 'UTF-8', 'auto');

    if ($invalidName) {
        return '
        <div class="sname" style="
            background:url(\'https://mi-msj.com/26img/main/sname.gif\') center/cover no-repeat;
            -webkit-background-clip:text;
            color:transparent;
            text-transform:uppercase;
            font-weight:700;
            animation: tada 3.5s infinite;
        ">
        ' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '
        </div>';
    }

    $wrappedText = '';
    $length = mb_strlen($text, 'UTF-8');

    for ($i = 0; $i < $length; $i++) {
        $char = mb_substr($text, $i, 1, 'UTF-8');
        $wrappedText .= "<span>$char</span>";
    }

    return $div1 . $wrappedText . $div2;
}

echo wrapCharactersInTags($name_safe, $invalidName);

?>

<img src="../26img/all/br/wish2.png" style="width:60%; height:auto; animation: pluse 2.5s infinite;" loading="lazy" />

<div id="countdown"
     data-number-color="#FFD700"
     data-label-color="white"
     data-font="'Cormorant Garamond', serif"
     data-size="1.1rem">
</div>
<img src="../26img/all/br/ch25main1.webp" style="width:90%; height:auto; animation: tada 2.5s infinite;" loading="lazy" />
<img src="../26img/main/under1.gif" style="width:45%; height:auto; " loading="lazy" />
<img src="../26img/main/under3.gif" style="width:45%; height:auto; " loading="lazy" />
  <div class="GodMessage">
      <p class="line1">Que a Temporada de Natal</p>
      <p class="line2">traga muita felicidade</p>
      <p class="line3">e alegria para você e</p>
      <p class="line4">sua linda família</p>
      <p class="line5">hoje, amanhã e para sempre.</p>
      <p class="line6">Feliz Natal antecipado!🎄</p>
<div class="username">*<?php echo $name_safe; ?>*</div>
  </div>
</div>
</div> 
<div class="input-footer">
  <input type="text" id="username" placeholder="🎅 insira seu nome aqui...">
  <button onclick="createCard()">VER 👈</button>
</div>
<script>
  //start ct countdown
function updateCountdown() {
  const cd = document.getElementById('countdown');

  const numColor = cd.getAttribute("data-number-color") || "#fff";
  const labelColor = cd.getAttribute("data-label-color") || "#fff";
  const fontFamily = cd.getAttribute("data-font") || "'Poppins', sans-serif";
  const fontSize = cd.getAttribute("data-size") || "1rem";

  const now = new Date();
  const christmas = new Date('Dec 25, 2025 00:00:00');
  const diff = christmas - now;

  if (diff < 0) {
    cd.innerHTML = "<span style='color:"+labelColor+"; font-family:"+fontFamily+"; font-size:"+fontSize+";'></span>";
    return;
  }

  const d = Math.floor(diff / (1000*60*60*24));
  const h = Math.floor((diff/(1000*60*60)) % 24);
  const m = Math.floor((diff/(1000*60)) % 60);
  const s = Math.floor((diff/1000) % 60);

  cd.innerHTML = `
    <span style="color:${numColor}; font-family:${fontFamily}; font-size:${fontSize};">${d}</span>
    <span style="color:${labelColor}; font-family:${fontFamily}; font-size:${fontSize};"> Día</span>,

    <span style="color:${numColor}; font-family:${fontFamily}; font-size:${fontSize};">${h}</span>
    <span style="color:${labelColor}; font-family:${fontFamily}; font-size:${fontSize};"> H,</span>,

    <span style="color:${numColor}; font-family:${fontFamily}; font-size:${fontSize};">${m}</span>
    <span style="color:${labelColor}; font-family:${fontFamily}; font-size:${fontSize};"> Min</span>,

    <span style="color:${numColor}; font-family:${fontFamily}; font-size:${fontSize};">${s}</span>
    <span style="color:${labelColor}; font-family:${fontFamily}; font-size:${fontSize};"> seg antes</span>
  `;
}

setInterval(updateCountdown, 1000);

const canvas = document.querySelector('.snow');
const ctx = canvas.getContext('2d');
function resizeSnow() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}
resizeSnow();
window.addEventListener('resize', resizeSnow);

const flakes = Array.from({length: 70}, () => ({
  x: Math.random()*canvas.width,
  y: Math.random()*canvas.height,
  r: Math.random()*3+1,
  d: Math.random()+0.5
}));

function drawSnow() {
  ctx.clearRect(0,0,canvas.width,canvas.height);
  ctx.beginPath();
  flakes.forEach(f=>{
    ctx.moveTo(f.x,f.y);
    ctx.arc(f.x,f.y,f.r,0,Math.PI*2);
    f.y+=f.d;
    if(f.y>canvas.height) f.y=0;
  });
  ctx.fillStyle="rgba(255,255,255,0.8)";
  ctx.fill();
}
setInterval(drawSnow,33);

// share
function createCard(){
  const name = document.getElementById("username").value.trim();
  if(!name){ alert("👉 insira seu nome aqui...!"); return; }
  window.location.href = "share.php?n=" + encodeURIComponent(name);
}

// Curtain reveal
const sparkle = new Audio("../26img/all/br/spark.mp3");
const jingle = new Audio("../26img/all/br/brazil1.mp3");

function openCurtain() {

  sparkle.play().catch(()=>{});

  const bell = document.getElementById("bell");
  const arrows = document.getElementById("arrow-stack");
  const tapText = document.querySelector(".tap-text");
  const curtain = document.getElementById("curtain");

  // Explosion effect
  const rect = bell.getBoundingClientRect();
  spawnExplosion(rect.left + rect.width / 2, rect.top + rect.height / 2);
  arrows.style.opacity = "0";
  setTimeout(() => arrows.remove(), 300);
  bell.style.opacity = "0";
  tapText.style.opacity = "0";
  curtain.classList.add("curtain-exit");
  // Play jingle
  setTimeout(() => jingle.play().catch(()=>{}), 1200);
  // Remove elements after fade
  setTimeout(() => {
    curtain.remove();
    bell.remove();
    tapText.remove();
  }, 600);
}

document.getElementById("bell").addEventListener("click", openCurtain);
document.querySelector(".tap-text").addEventListener("click", openCurtain);
// Explosion Effect
function rand(min,max){ return Math.random()*(max-min)+min; }
function spawnExplosion(x,y){
  const total = 200, colors=['#cc0000','#8b0000','#ffd700','#ffdd66'];
  for(let i=0;i<total;i++){
    const p=document.createElement('div');
    p.className='particle';
    p.style.background=colors[Math.floor(Math.random()*colors.length)];
    p.style.left=x+"px";
    p.style.top=y+"px";
    document.body.appendChild(p);
    const angle=rand(0,Math.PI*2),
          speed=rand(40,260),
          dx=Math.cos(angle)*speed,
          dy=Math.sin(angle)*speed-rand(0,80),
          rot=rand(-720,720),
          duration=rand(700,1400),
          start=performance.now();
    function frame(t){
      const k=Math.min(1,(t-start)/duration),
            e=1-Math.pow(1-k,3);
      p.style.transform=`translate(${dx*e}px,${dy*e+(k*80)}px) rotate(${rot*e}deg) scale(${1-0.7*k})`;
      p.style.opacity=(1-k)+"";
      if(k<1) requestAnimationFrame(frame);
      else p.remove();
    }
    requestAnimationFrame(frame);
  }
}

</script>

</body>
</html>
