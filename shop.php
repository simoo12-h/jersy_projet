
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>JustJURSSYYY</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
<link rel="icon" type="image/jpg" href="https://i.pinimg.com/736x/eb/f1/23/ebf1237289dd55bf635c974fe4d6a8ab.jpg">
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,400;0,500;1,400&display=swap');
*{box-sizing:border-box;margin:0;padding:0;}
#shop{
  background:#0c0c0c;color:#f0f0f0;font-family:'DM Sans',sans-serif;
  min-height:620px;
}
header{
  display:flex;align-items:center;justify-content:space-between;
  padding:16px 20px;border-bottom:1px solid #222;background:#0c0c0c;
}
.brand{display:flex;align-items:center;gap:10px;}
.brand-mark{
  width:34px;height:34px;background:#00e676;border-radius:6px;
  display:flex;align-items:center;justify-content:center;
}
.brand-mark i{font-size:18px;color:#000;}
.brand-name{font-family:'Bebas Neue',sans-serif;font-size:24px;letter-spacing:2px;}
.brand-tag{font-size:11px;color:#666;letter-spacing:3px;text-transform:uppercase;margin-top:-4px;}
.cart-btn{
  display:flex;align-items:center;gap:8px;background:transparent;
  border:1px solid #2a2a2a;color:#f0f0f0;padding:8px 16px;
  border-radius:8px;cursor:pointer;font-size:13px;font-family:'DM Sans',sans-serif;
  transition:.15s;
}
.cart-btn:hover{border-color:#00e676;color:#00e676;}
.badge{
  background:#00e676;color:#000;border-radius:50%;width:18px;height:18px;
  display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;
}

.bar{
  display:flex;align-items:center;gap:10px;padding:14px 20px;
  border-bottom:1px solid #1a1a1a;background:#0e0e0e;flex-wrap:wrap;
}
.bar-title{font-family:'Bebas Neue',sans-serif;font-size:22px;letter-spacing:1px;flex:1;}
.filters{display:flex;gap:6px;flex-wrap:wrap;}
.filter-btn{
  background:transparent;border:1px solid #2a2a2a;color:#999;
  padding:5px 12px;border-radius:20px;cursor:pointer;font-size:12px;
  font-family:'DM Sans',sans-serif;transition:.15s;
}
.filter-btn:hover,.filter-btn.active{background:#00e676;border-color:#00e676;color:#000;font-weight:500;}
.search-wrap{position:relative;}
.search-wrap i{position:absolute;left:9px;top:50%;transform:translateY(-50%);color:#555;font-size:15px;}
.search-input{
  background:#1a1a1a;border:1px solid #2a2a2a;color:#f0f0f0;
  padding:7px 10px 7px 30px;border-radius:8px;font-size:13px;
  font-family:'DM Sans',sans-serif;width:180px;
}
.search-input:focus{outline:none;border-color:#00e676;}
.search-input::placeholder{color:#555;}

.layout{display:flex;}
.products{flex:1;padding:16px 20px;}
.grid{
  display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;
}

/* ── CARD ── */
.card {
  overflow: visible;
  width: 190px;
  height: 254px;
  cursor: pointer;
  margin: auto;
}

.card-inner {
  width: 100%;
  height: 100%;
  position: relative;
  transform-style: preserve-3d;
  transition: transform 0.7s ease;
  transform: rotateY(0deg);
  box-shadow: 0px 0px 10px 1px #000000ee;
  border-radius: 5px;
}

.card-inner.flipped {
  transform: rotateY(180deg);
}

.card-front, .card-back {
  background-color: #151515;
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  -webkit-backface-visibility: hidden;
  border-radius: 5px;
  overflow: hidden;
}

/* FRONT */
.card-front {
  transform: rotateY(0deg);
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 10px;
}

.card-front img.img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: absolute;
  inset: 0;
  border-radius: 5px;
}

.front-content {
  position: absolute;
  width: 100%;
  height: 100%;
  padding: 10px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  z-index: 1;
}

.front-content .badge {
  background-color: #00000055;
  padding: 2px 10px;
  border-radius: 10px;
  backdrop-filter: blur(2px);
  width: fit-content;
  font-size: 10px;
  letter-spacing: 1px;
}

.description {
  box-shadow: 0px 0px 10px 5px #00000088;
  width: 100%;
  padding: 10px;
  background-color: #00000099;
  backdrop-filter: blur(5px);
  border-radius: 5px;
}

.title {
  font-size: 11px;
  max-width: 100%;
  display: flex;
  justify-content: space-between;
}

.title p { width: 50%; }

.card-footer-label {
  color: #ffffff88;
  margin-top: 5px;
  font-size: 8px;
}

/* BACK */
.card-back {
  transform: rotateY(180deg);
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}

.card-back::before {
  position: absolute;
  content: ' ';
  display: block;
  width: 160px;
  height: 160%;
  background: linear-gradient(90deg, transparent, #ff9966, #ff9966, #ff9966, #ff9966, transparent);
  animation: rotation_481 5000ms infinite linear;
}

.back-content {
  position: absolute;
  width: 99%;
  height: 99%;
  background-color: #151515;
  border-radius: 5px;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 16px;
  z-index: 1;
}

.back-content .league-label {
  background-color: #00000055;
  padding: 2px 10px;
  border-radius: 10px;
  backdrop-filter: blur(2px);
  font-size: 10px;
  letter-spacing: 1px;
  color: #00e676;
  border: 1px solid rgba(0,230,118,0.3);
}

.back-content h3 {
  margin: 0;
  font-size: 14px;
  font-family: 'DM Sans', sans-serif;
  text-align: center;
  padding: 0 10px;
}

.back-content .price {
  color: #00e676;
  font-weight: bold;
  font-family: 'Bebas Neue', sans-serif;
  font-size: 22px;
}

.back-content .add-btn {
  background: #00e676;
  color: #000;
  border: none;
  padding: 8px 18px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(0,230,118,0.3);
  font-family: 'DM Sans', sans-serif;
}

.back-content .add-btn:hover {
  opacity: 0.85;
  transform: translateY(-1px);
}

.back-content .add-btn:active {
  transform: scale(0.95);
}

.circle {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  background-color: #ffbb66;
  position: relative;
  filter: blur(15px);
  animation: floating 2600ms infinite linear;
}

#bottom {
  background-color: #ff8866;
  left: 50px;
  top: 0px;
  width: 150px;
  height: 150px;
  animation-delay: -800ms;
}

#right {
  background-color: #ff2233;
  left: 160px;
  top: -80px;
  width: 30px;
  height: 30px;
  animation-delay: -1800ms;
}

@keyframes floating {
  0%   { transform: translateY(0px); }
  50%  { transform: translateY(10px); }
  100% { transform: translateY(0px); }
}

@keyframes rotation_481 {
  0%   { transform: rotateZ(0deg); }
  100% { transform: rotateZ(360deg); }
}

.no-results{
  grid-column:1/-1;text-align:center;padding:50px 0;color:#444;
}
.no-results i{font-size:40px;display:block;margin-bottom:10px;}

.cart-panel{
  width:0;overflow:hidden;background:#111;
  border-left:1px solid #1e1e1e;transition:.3s;flex-shrink:0;
}
.cart-panel.open{width:270px;}
.cart-inner{width:270px;padding:20px;display:flex;flex-direction:column;min-height:530px;}
.cpanel-title{
  font-family:'Bebas Neue',sans-serif;font-size:22px;
  margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;
}
.close-cart{background:none;border:none;color:#555;cursor:pointer;font-size:18px;box-shadow:none;padding:0;}
.close-cart:hover{color:#f0f0f0;transform:none;box-shadow:none;filter:none;}
.cart-list{flex:1;}
.ci{
  display:flex;align-items:center;gap:10px;padding:10px 0;
  border-bottom:1px solid #1e1e1e;
}
.ci-img{width:44px;height:44px;border-radius:6px;object-fit:cover;background:#1a1a1a;flex-shrink:0;}
.ci-ph{width:44px;height:44px;border-radius:6px;background:#1e1e1e;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.ci-info{flex:1;min-width:0;}
.ci-name{font-size:12px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.ci-price{font-size:12px;color:#00e676;margin-top:2px;}
.ci-qty{display:flex;align-items:center;gap:6px;margin-top:4px;}
.qty-btn{background:#222;border:none;color:#f0f0f0;width:20px;height:20px;border-radius:4px;cursor:pointer;font-size:12px;padding:0;box-shadow:none;}
.qty-btn:hover{background:#333;transform:none;box-shadow:none;filter:none;}
.qty-val{font-size:12px;min-width:16px;text-align:center;}
.ci-del{background:none;border:none;color:#444;cursor:pointer;font-size:15px;flex-shrink:0;padding:0;box-shadow:none;}
.ci-del:hover{color:#f55;transform:none;box-shadow:none;filter:none;}
.cart-empty{text-align:center;padding:40px 0;color:#444;}
.cart-empty i{font-size:36px;display:block;margin-bottom:8px;}
.cart-footer{padding-top:14px;border-top:1px solid #1e1e1e;margin-top:10px;}
.total-row{display:flex;justify-content:space-between;margin-bottom:12px;align-items:baseline;}
.total-label{font-size:13px;color:#666;}
.total-val{font-family:'Bebas Neue',sans-serif;font-size:22px;}
.checkout-btn{
  width:100%;background:#00e676;color:#000;border:none;padding:11px;
  border-radius:8px;cursor:pointer;font-size:14px;font-weight:500;
  font-family:'DM Sans',sans-serif;transition:.15s;box-shadow:none;
}
.checkout-btn:hover{opacity:.85;transform:none;box-shadow:none;filter:none;}

.footer{
  background:#000;
  color:white;
  padding:60px 10%;
  font-family:Arial, sans-serif;
}

.footer-container{
  display:flex;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:40px;
}

.footer-logo h2{
  font-size:32px;
  margin-bottom:10px;
  letter-spacing:2px;
}

.footer-logo p{
  color:#aaa;
  max-width:250px;
  line-height:1.6;
}

.footer-links,
.footer-social{
  display:flex;
  flex-direction:column;
  gap:12px;
}

.footer-links h3,
.footer-social h3{
  margin-bottom:10px;
  font-size:20px;
}

.footer a{
  color:#aaa;
  text-decoration:none;
  transition:0.3s;
}

.footer a:hover{
  color:white;
  transform:translateX(5px);
}

.footer-bottom{
  border-top:1px solid #222;
  margin-top:50px;
  padding-top:20px;
  text-align:center;
  color:#777;
  font-size:14px;
}

@media(max-width:768px){
  .footer-container{
    flex-direction:column;
  }
}
</style>
</head>
<body>
<div id="shop">
  <header>
    <div class="brand">
      <div class="brand-mark"><i class="ti ti-shirt" aria-hidden="true"></i></div>
      <div>
        <div class="brand-name">S Jersy</div>
        <div class="brand-tag">Official Jerseys</div>
      </div>
    </div>
    <button class="cart-btn" onclick="toggleCart()" aria-label="Open cart">
      <i class="ti ti-shopping-cart" aria-hidden="true"></i>
      Cart
      <span class="badge" id="cartBadge">0</span>
    </button>
  </header>

  <div class="bar">
    <div class="bar-title">All Jerseys</div>
    <div class="filters" id="filters"></div>
    <div class="search-wrap">
      <i class="ti ti-search" aria-hidden="true"></i>
      <input class="search-input" id="search" placeholder="Search..." oninput="render()">
    </div>
  </div>

  <div class="layout">
    <div class="products">
      <div class="grid" id="grid"></div>
    </div>
    <div class="cart-panel" id="cartPanel">
      <div class="cart-inner">
        <div class="cpanel-title">
          My cart
          <button class="close-cart" onclick="toggleCart()" aria-label="Close cart"><i class="ti ti-x"></i></button>
        </div>
        <div class="cart-list" id="cartList"></div>
        <div id="cartFooter" style="display:none">
          <div class="cart-footer">
            <div class="total-row">
              <span class="total-label">Total</span>
              <span class="total-val" id="totalVal">$0</span>
            </div>
            <button class="checkout-btn" onclick="checkout()">Buy Now</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="footer">
  <div class="footer-container">

    <div class="footer-logo">
      <h2>JERSY STORE</h2>
      <p>Premium Jersy for your style.</p>
    </div>

    <div class="footer-links">
      <h3>Links</h3>
      <a href="index.php">Home</a>
      <a href="shop.php">Shop</a>
      <a href="#">About</a>
      <a href="#">Contact</a>
    </div>

    <div class="footer-social">
      <h3>Follow Us</h3>
      <a href="https://www.instagram.com/simoo_s04?igsh=anN3bG9sNmY4MW82&utm_source=qr">Instagram</a>
      <a href="#">Facebook</a>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 CAP STORE. All Rights Reserved.</p>
  </div>
</footer>

<script>
const products = [
  {id: 1,  name: "AC Milan",          league: "Serie A",              price: 120, img: "https://i.pinimg.com/736x/4a/a2/30/4aa2301fd19d3cbb3193254321053cb4.jpg"},
  {id: 2,  name: "AC Milan",          league: "Serie A",              price: 110, img: "https://i.pinimg.com/736x/53/a9/e2/53a9e29ce7e52df8665760b743cfa5fa.jpg"},
  {id: 3,  name: "Argentine",         league: "National Team Jersy",       price: 115, img: "https://i.pinimg.com/736x/50/d4/20/50d4206ca1ad8f1d65201b0c49421bcf.jpg"},
  {id: 4,  name: "Brasil",            league: "National Team Jersy",       price: 118, img: "https://i.pinimg.com/736x/2c/b1/03/2cb10371de4f88da1ab1c0bb79abd0a9.jpg"},
  {id: 5,  name: "Chelsea FC",           league: "Premier League",       price: 115, img: "https://i.pinimg.com/736x/70/6c/14/706c14ff8b76c08c499cdd3908cef199.jpg"},
  {id: 6,  name: "Man United",           league: "Premier League",       price: 108, img: "https://i.pinimg.com/736x/cb/f6/26/cbf6262f6681566f0da12a55d8d40c27.jpg"},
  {id: 7,  name: "Man United",           league: "Premier League",       price: 107, img: "https://i.pinimg.com/736x/34/9a/65/349a6530508f28ded4457ffb23aa803b.jpg"},
  {id: 8,  name: "AC Milan",        league: "Serie A",           price: 118, img: "https://i.pinimg.com/736x/32/a3/d9/32a3d920dcd4cda49b6266968ae558d6.jpg"},
  {id: 9,  name: "FC Barcelona",    league: "la liga",           price: 112, img: "https://i.pinimg.com/1200x/9d/6e/28/9d6e28710e9fc33666d2e4bd06b86b53.jpg"},
   {id: 10,  name: "FC Barcelona",    league: "la liga",           price: 112, img: "https://i.pinimg.com/736x/d2/01/eb/d201ebee4d8da71309d218579fe73e5a.jpg"},
  
  {id: 11, name: "Inter Milan",             league: "Serie A",              price: 100, img: "https://i.pinimg.com/1200x/22/cd/50/22cd50b6371b691987b289dd2010752f.jpg"},
  {id: 12, name: "Brasil",             league: "National Team Jersy",              price: 102, img: "https://i.pinimg.com/736x/09/25/e6/0925e64c550fec43ca2cb819a53bd9d7.jpg"},
  {id: 13, name: "Arsenal",          league: "Premier League",              price: 103, img: "https://i.pinimg.com/736x/59/d5/5d/59d55d28d465470417693dd927955aba.jpg"},
  {id: 14, name: "Real Madrid FC",       league: "la liga",           price: 98,  img: "https://i.pinimg.com/736x/02/20/b0/0220b063c487973cdda8b0e715bbc6ca.jpg"},
  {id: 15, name: "Real Madrid FC",             league: "la liga",        price: 97,  img: "https://i.pinimg.com/736x/c9/fa/75/c9fa757c8bd105f14636dfbefa1d327d.jpg"},
  {id: 16, name: "Germany",           league: "National Team Jersy",        price: 99,  img: "https://i.pinimg.com/1200x/04/46/e6/0446e6aa0a7a68f159b07d1cf5d3a16b.jpg"},
  {id: 17, name: "Napoli",          league: "Serie A",    price: 95,  img: "https://i.pinimg.com/736x/d5/88/9d/d5889dd05812afe3e01c7676f0bd6058.jpg"},
  {id: 18, name: "Lion",         league: "Ligue 1",    price: 95,  img: "https://i.pinimg.com/736x/22/f2/1a/22f21a1f5a7a9421760df791b0c2247c.jpg"},
  {id: 19, name: "Paris",          league: "Ligue 1",     price: 90,  img: "https://i.pinimg.com/1200x/f7/3e/b2/f73eb271a790f3680a1998862dc9c896.jpg"},
  {id: 20, name: "USA JERSY",      league: "National Team Jersy",              price: 113, img: "https://i.pinimg.com/1200x/25/68/db/2568db4e30502162aa963cf3c6290307.jpg"},
  {id: 21, name: "Man city",             league: "Premier League",              price: 80,  img: "https://i.pinimg.com/736x/d0/66/a4/d066a4106af17eda9b083cfccae2417d.jpg"},
  {id: 22, name: "Man city",      league: "Premier League",        price: 97,  img: "https://i.pinimg.com/1200x/3a/09/a2/3a09a26a1d25312a948875f7856fea00.jpg"},
  {id: 23, name: "Chelsea FC",    league: "Premier League",        price: 99,  img: "https://i.pinimg.com/1200x/f0/5d/67/f05d6773a902c7329cc2aeb19835be74.jpg"},
  {id: 24, name: "Portugal",   league: "National Team Jersy",    price: 95,  img: "https://i.pinimg.com/736x/1c/66/0b/1c660b7e009d3e857cf01582b9e10fc7.jpg"},
  {id: 25, name: "FC Barcelona",  league: "la liga",    price: 95,  img: "https://i.pinimg.com/736x/12/a2/08/12a208d4a6cb6f26f9c60c3b51865a5f.jpg"},
  {id: 26, name: "INTER Milan",      league: "Serie A",     price: 90,  img: "https://i.pinimg.com/736x/ed/3a/e8/ed3ae85952250eb91e813e63e07954c0.jpg"},
  {id: 27, name: "Liverpool",      league: "Premier League",              price: 113, img: "https://i.pinimg.com/736x/72/fd/f0/72fdf08c8bcc91334b3957a5d40a0285.jpg"},

  {id: 29, name: "Juventuse",      league: "Serie A",     price: 90,  img: "https://i.pinimg.com/1200x/5c/22/9e/5c229e6f946895acef1b1e06fb1753c5.jpg"},
  {id: 30, name: "MAN United",      league: "Premier League",              price: 113, img: "https://i.pinimg.com/736x/e9/5b/ab/e95babbe20f6e402a09da90352b8edaa.jpg"},
  {id: 28, name: "Italie",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/736x/da/c8/e7/dac8e767e26baae2738ed1749a9471b5.jpg"},

{id: 28, name: "england",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/736x/aa/8a/63/aa8a63558bc27d9faaac5490a0737e59.jpg"},
{id: 28, name: "france",       league: "National Team Jersy",              price: 180,  img: "https://i.pinimg.com/736x/e5/40/4c/e5404c47df922f545c8af0b4463fc2f1.jpg"},
{id: 28, name: "man city",       league: "Premier League",              price: 80,  img: "https://i.pinimg.com/1200x/f5/0b/27/f50b2760e9958e36f240912d175d9550.jpg"},
{id: 28, name: "brazil",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/1200x/3f/0a/a3/3f0aa3f1e94fb562a12f65970ee4b36c.jpg"},
{id: 28, name: "portugal",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/1200x/17/b3/8f/17b38f383e38920a1cbb30fde7711b51.jpg"},
{id: 28, name: "Barcelona",       league: "la liga",              price: 80,  img: "https://i.pinimg.com/736x/20/e5/13/20e513485be2132ed025d1345d73f2b4.jpg"},
{id: 28, name: "portugal",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/1200x/46/22/9a/46229a362401944abd7ac9f404837432.jpg"},
{id: 28, name: "chelsea",       league: "Premier League",              price: 80,  img: "https://i.pinimg.com/736x/70/6c/14/706c14ff8b76c08c499cdd3908cef199.jpg"},
{id: 28, name: "liverpool",       league: "Premier League",              price: 80,  img: "https://i.pinimg.com/736x/85/e2/4a/85e24ac6c8c67a120d203aa5429655f7.jpg"},
{id: 28, name: "man united",       league: "Premier League",              price: 80,  img: "https://i.pinimg.com/1200x/de/82/93/de8293b7b66c7b8f0b2c8d5320d23ef6.jpg"},
{id: 28, name: "ac milan",       league: "Serie A",              price: 80,  img: "https://i.pinimg.com/736x/b8/27/cc/b827cc340d3f110e4bbce9fdacee7288.jpg"},
{id: 28, name: "arsenal",       league: "Premier League",              price: 80,  img: "https://i.pinimg.com/736x/59/d5/5d/59d55d28d465470417693dd927955aba.jpg"}

];

let cart = {};
let activeFilter = "All";

const leagues = ["All", ...[...new Set(products.map(p => p.league))]];

function buildFilters(){
  const el = document.getElementById("filters");
  el.innerHTML = leagues.map(l =>
    `<button class="filter-btn${l === activeFilter ? ' active' : ''}" onclick="setFilter('${l}')">${l}</button>`
  ).join('');
}

function setFilter(l){ activeFilter = l; buildFilters(); render(); }

function filtered(){
  const q = document.getElementById("search").value.toLowerCase();
  return products.filter(p => {
    const matchL = activeFilter === "All" || p.league === activeFilter;
    const matchQ = !q || p.name.toLowerCase().includes(q) || p.league.toLowerCase().includes(q);
    return matchL && matchQ;
  });
}

function render(){
  const list = filtered();
  const grid = document.getElementById("grid");

  if(!list.length){
    grid.innerHTML = `<div class="no-results"><i class="ti ti-search-off"></i>No jerseys found</div>`;
    return;
  }

  grid.innerHTML = list.map(p => `
    <div class="card">
      <div class="card-inner" onclick="this.classList.toggle('flipped')">

        <!-- BACK (visible by default, spins away on hover) -->
        <div class="card-back">
          <div class="circle" id="bottom"></div>
          <div class="circle" id="right"></div>
          <div class="back-content">
            <span class="league-label">${p.league}</span>
            <h3>${p.name}</h3>
            <span class="price">dh${p.price}</span>
            <button class="add-btn" onclick="event.stopPropagation(); addItem(${p.id})">
              ${cart[p.id] ? `In cart (${cart[p.id]})` : "Add to cart"}
            </button>
          </div>
        </div>

        <!-- FRONT (jersey image, revealed on hover) -->
        <div class="card-front">
          <img class="img" src="${p.img}" alt="${p.name}">
          <div class="front-content">
            <span class="badge">${p.league}</span>
            <div class="description">
              <div class="title">
                <p>${p.name}</p>
                <p style="text-align:right;color:#00e676;font-family:'Bebas Neue',sans-serif;font-size:16px;">$${p.price}</p>
              </div>
              <p class="card-footer-label">Hover back to add to cart</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  `).join('');
}

function addItem(id){
  cart[id] = (cart[id] || 0) + 1;
  renderCart();
  render();
  if(!document.getElementById("cartPanel").classList.contains("open")) toggleCart();
}

function changeQty(id, delta){
  cart[id] = (cart[id] || 0) + delta;
  if(cart[id] <= 0) delete cart[id];
  renderCart();
  render();
}

function renderCart(){
  const keys = Object.keys(cart);
  document.getElementById("cartBadge").textContent = keys.reduce((s, k) => s + cart[k], 0);
  const list = document.getElementById("cartList");
  const footer = document.getElementById("cartFooter");

  if(!keys.length){
    list.innerHTML = `<div class="cart-empty"><i class="ti ti-shopping-cart" aria-hidden="true"></i>Your cart is empty</div>`;
    footer.style.display = "none";
    return;
  }

  list.innerHTML = keys.map(id => {
    const p = products.find(x => x.id == id);
    const q = cart[id];
    const imgEl = p.img
      ? `<img class="ci-img" src="${p.img}" alt="${p.name}">`
      : `<div class="ci-ph"><i class="ti ti-shirt" aria-hidden="true"></i></div>`;
    return `<div class="ci">
      ${imgEl}
      <div class="ci-info">
        <div class="ci-name">${p.name}</div>
        <div class="ci-price">$${p.price * q}</div>
        <div class="ci-qty">
          <button class="qty-btn" onclick="changeQty(${id},-1)">-</button>
          <span class="qty-val">${q}</span>
          <button class="qty-btn" onclick="changeQty(${id},1)">+</button>
        </div>
      </div>
      <button class="ci-del" onclick="changeQty(${id},-${q})" aria-label="Remove"><i class="ti ti-trash"></i></button>
    </div>`;
  }).join('');

  const total = keys.reduce((s, id) => s + products.find(x => x.id == id).price * cart[id], 0);
  document.getElementById("totalVal").textContent = "$" + total;
  footer.style.display = "block";
}

function toggleCart(){
  document.getElementById("cartPanel").classList.toggle("open");
}

function checkout(){
  if(!Object.keys(cart).length) return;
  localStorage.setItem('cart', JSON.stringify(cart));
  window.location.href = "shekout.php";
}

buildFilters();
render();
renderCart();
</script>
</body>
</html>
