<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: login.php");
    exit();
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout — JustJURSSYYY</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
<link rel="icon" type="image/jpg" href="https://i.pinimg.com/736x/eb/f1/23/ebf1237289dd55bf635c974fe4d6a8ab.jpg">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  background:#0c0c0c;color:#f0f0f0;font-family:'DM Sans',sans-serif;
  min-height:100vh;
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
.back-link{
  display:flex;align-items:center;gap:6px;color:#999;text-decoration:none;
  font-size:13px;border:1px solid #2a2a2a;padding:8px 14px;border-radius:8px;
  transition:.15s;
}
.back-link:hover{border-color:#00e676;color:#00e676;}

.page-title{
  padding:26px 20px 6px;max-width:1000px;margin:0 auto;width:100%;
}
.page-title .eyebrow{
  font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#00e676;
  display:flex;align-items:center;gap:8px;margin-bottom:6px;
}
.page-title .eyebrow::before{content:"";width:20px;height:1px;background:#00e676;}
.page-title h1{font-family:'Bebas Neue',sans-serif;font-size:34px;letter-spacing:1px;}

.layout{
  display:flex;gap:24px;max-width:1000px;margin:0 auto;padding:20px;
  align-items:flex-start;flex-wrap:wrap;
}
.col-summary{flex:1 1 340px;min-width:300px;}
.col-form{flex:1.3 1 400px;min-width:320px;}

.panel{
  background:#111;border:1px solid #1e1e1e;border-radius:12px;padding:20px;
}
.panel + .panel{margin-top:18px;}
.panel-title{
  font-family:'Bebas Neue',sans-serif;font-size:19px;letter-spacing:1px;
  margin-bottom:16px;display:flex;align-items:center;gap:8px;
}
.panel-title i{color:#00e676;font-size:18px;}

.order-item{
  display:flex;align-items:center;gap:12px;padding:12px 0;
  border-bottom:1px solid #1a1a1a;
}
.order-item:last-child{border-bottom:none;}
.oi-img{width:52px;height:52px;border-radius:8px;object-fit:cover;background:#1a1a1a;flex-shrink:0;}
.oi-info{flex:1;min-width:0;}
.oi-name{font-size:13.5px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.oi-league{font-size:11.5px;color:#666;margin-top:2px;}
.oi-qty{display:flex;align-items:center;gap:8px;margin-top:6px;}
.oi-qty button{
  background:#1e1e1e;border:none;color:#f0f0f0;width:20px;height:20px;
  border-radius:5px;cursor:pointer;font-size:12px;
}
.oi-qty button:hover{background:#2a2a2a;}
.oi-qty span{font-size:12px;min-width:14px;text-align:center;}
.oi-price{font-size:13.5px;color:#00e676;font-weight:600;text-align:right;flex-shrink:0;min-width:56px;}
.oi-del{background:none;border:none;color:#444;cursor:pointer;font-size:14px;flex-shrink:0;}
.oi-del:hover{color:#f55;}

.empty-cart{text-align:center;padding:40px 10px;color:#555;}
.empty-cart i{font-size:38px;display:block;margin-bottom:10px;}
.empty-cart a{color:#00e676;text-decoration:none;font-weight:500;}

.summary-row{
  display:flex;justify-content:space-between;font-size:13px;color:#888;
  padding:6px 0;
}
.summary-row.total{
  border-top:1px dashed #222;margin-top:8px;padding-top:14px;
  font-size:15px;color:#f0f0f0;
}
.summary-row.total .val{
  font-family:'Bebas Neue',sans-serif;font-size:22px;color:#00e676;
}

.field{margin-bottom:16px;}
.field:last-child{margin-bottom:0;}
label{display:block;font-size:12.5px;color:#999;margin-bottom:6px;}
label .req{color:#00e676;margin-left:2px;}
input, textarea{
  width:100%;background:#0c0c0c;border:1px solid #2a2a2a;border-radius:8px;
  padding:11px 12px;font-size:14px;color:#f0f0f0;font-family:'DM Sans',sans-serif;
  outline:none;transition:border-color .15s;
}
textarea{resize:vertical;min-height:64px;}
input::placeholder, textarea::placeholder{color:#4a4a4a;}
input:focus, textarea:focus{border-color:#00e676;box-shadow:0 0 0 3px rgba(0,230,118,0.15);}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.error-msg{display:none;color:#ff6b5b;font-size:11.5px;margin-top:5px;}
.field.invalid input, .field.invalid textarea{
  border-color:#ff6b5b;box-shadow:0 0 0 3px rgba(255,107,91,0.15);
}
.field.invalid .error-msg{display:block;}

.confirm-btn{
  width:100%;background:#00e676;color:#000;border:none;padding:13px;
  border-radius:8px;cursor:pointer;font-size:14.5px;font-weight:700;
  font-family:'DM Sans',sans-serif;margin-top:18px;transition:.15s;
}
.confirm-btn:hover{opacity:.88;}
.confirm-btn:disabled{opacity:.4;cursor:not-allowed;}

.note{
  display:flex;gap:8px;align-items:flex-start;margin-top:14px;
  font-size:11.5px;color:#555;line-height:1.5;
}
.note i{font-size:14px;color:#555;margin-top:1px;}

.success-panel{display:none;text-align:center;padding:40px 20px;}
.success-panel.show{display:block;}
.success-icon{
  width:56px;height:56px;margin:0 auto 16px;border-radius:50%;
  background:rgba(0,230,118,0.12);border:1px solid rgba(0,230,118,0.4);
  display:flex;align-items:center;justify-content:center;
}
.success-icon i{font-size:26px;color:#00e676;}
.success-panel h2{font-family:'Bebas Neue',sans-serif;font-size:24px;letter-spacing:1px;margin-bottom:8px;}
.success-panel p{color:#999;font-size:13.5px;line-height:1.6;margin-bottom:4px;}
.success-panel .ref{
  display:inline-block;margin-top:14px;padding:8px 16px;background:#0c0c0c;
  border:1px solid #2a2a2a;border-radius:8px;font-size:13px;color:#00e676;
}

.footer{background:#000;color:white;padding:50px 10% 30px;font-family:Arial,sans-serif;margin-top:20px;}
.footer-bottom{border-top:1px solid #222;margin-top:30px;padding-top:20px;text-align:center;color:#777;font-size:13px;}

@media(max-width:700px){
  .row2{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<header>
  <div class="brand">
    <div class="brand-mark"><i class="ti ti-shirt" aria-hidden="true"></i></div>
    <div>
      <div class="brand-name">S Jersy</div>
      <div class="brand-tag">Official Jerseys</div>
    </div>
  </div>
  <a class="back-link" href="shop.php"><i class="ti ti-arrow-left"></i> Retour à la boutique
</a>
</header>

<div class="page-title">
  <div class="eyebrow">Etape Final</div>
  <h1>CHECKOUT</h1>
</div>

<div class="layout">

  <div class="col-summary">
    <div class="panel">
      <div class="panel-title"><i class="ti ti-shopping-bag"></i>Votre commande</div>
      <div id="orderList"></div>
      <div id="orderTotals" style="display:none">
        <div class="summary-row"><span>Subtotal</span><span id="subtotalVal">dh 0</span></div>
        <div class="summary-row total"><span>Total</span><span class="val" id="totalVal">$0</span></div>
      </div>
    </div>
  </div>

  <div class="col-form">
    <div class="panel" id="formPanel">
      <div class="panel-title"><i class="ti ti-user"></i>Your details</div>
      <form id="orderForm" novalidate>

        <div class="field" data-field="name">
          <label>Nom complet<span class="req">*</span></label>
          <input type="text" name="name" placeholder="e.g. Yassine El Amrani">
          <div class="error-msg">Veuillez saisir votre nom complet.</div>
        </div>

        <div class="field" data-field="phone">
          <label>Numéro de télephone<span class="req">*</span></label>
          <input type="tel" name="phone" placeholder="06 12 34 56 78">
          <div class="error-msg">Veuillez saisir un numéro de téléphone marocain valide (ex. : 0612345678).
.</div>
        </div>

        <div class="row2">
          <div class="field" data-field="city">
            <label>City<span class="req">*</span></label>
            <input type="text" name="city" placeholder="Casablanca">
            <div class="error-msg">Ce champ est obligatoire..</div>
          </div>
          <div class="field" data-field="size">
            <label>Taille préférée</label>
            <input type="text" name="size" placeholder="S / M / L / XL">
          </div>
        </div>

        <div class="field" data-field="address">
          <label>Veuillez saisir votre adresse complète.
<span class="req">*</span></label>
          <textarea name="address" placeholder="Neighborhood, street, number..."></textarea>
          <div class="error-msg">Veuillez saisir votre adresse complète.
</div>
        </div>

        <div class="field" data-field="note">
          <label>Note (optional)</label>
          <input type="text" name="note" placeholder="e.g. deliver after 6pm">
        </div>

        <button type="submit" class="confirm-btn" id="confirmBtn">Commande confirmée.</button>

        <div class="note">
          <i class="ti ti-info-circle"></i>
          <span>Paiement à la livraison. Aucune information bancaire n'est requise. Un membre de notre équipe vous contactera pour confirmer votre commande avant l'expédition..</span>
        </div>
      </form>
    </div>

    <div class="panel success-panel" id="successPanel">
      <div class="success-icon"><i class="ti ti-check"></i></div>
      <h2>Commande confirmée.</h2>
      <p>Votre commande a été validée avec succès.
Notre équipe vous contactera dans un délai de 24 heures pour confirmer votre commande.
Merci pour votre confiance !
</p>
      <div class="ref" id="refCode"></div>
    </div>
  </div>

</div>

<footer class="footer">
  <div class="footer-bottom">
    <p>© 2026 CAP STORE. All Rights Reserved.</p>
  </div>
</footer>

<script>
/* Same catalog as shop.php — kept in sync so cart IDs resolve to the right product */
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
  {id: 28, name: "Italie",       league: "National Team Jersy",              price: 80,  img: "https://i.pinimg.com/736x/da/c8/e7/dac8e767e26baae2738ed1749a9471b5.jpg"}
];

let cart = {};
try{
  cart = JSON.parse(localStorage.getItem('cart') || '{}');
}catch(e){
  cart = {};
}

const orderList = document.getElementById('orderList');
const orderTotals = document.getElementById('orderTotals');
const formPanel = document.getElementById('formPanel');
const confirmBtn = document.getElementById('confirmBtn');

function renderOrder(){
  const ids = Object.keys(cart).filter(id => cart[id] > 0);

  if(!ids.length){
    orderList.innerHTML = `
      <div class="empty-cart">
        <i class="ti ti-shopping-cart-off"></i>
        Your cart is empty.<br>
        <a href="shop.php">Go back and pick a jersey</a>
      </div>`;
    orderTotals.style.display = 'none';
    confirmBtn.disabled = true;
    return;
  }

  confirmBtn.disabled = false;

  orderList.innerHTML = ids.map(id => {
    const p = products.find(x => x.id == id);
    if(!p) return '';
    const qty = cart[id];
    return `
      <div class="order-item">
        <img class="oi-img" src="${p.img}" alt="${p.name}">
        <div class="oi-info">
          <div class="oi-name">${p.name}</div>
          <div class="oi-league">${p.league}</div>
          <div class="oi-qty">
            <button type="button" onclick="changeQty(${id},-1)">−</button>
            <span>${qty}</span>
            <button type="button" onclick="changeQty(${id},1)">+</button>
          </div>
        </div>
        <div class="oi-price">$${p.price * qty}</div>
        <button type="button" class="oi-del" onclick="removeItem(${id})"><i class="ti ti-trash"></i></button>
      </div>`;
  }).join('');

  const subtotal = ids.reduce((s, id) => {
    const p = products.find(x => x.id == id);
    return p ? s + p.price * cart[id] : s;
  }, 0);

  document.getElementById('subtotalVal').textContent = '$' + subtotal;
  document.getElementById('totalVal').textContent = '$' + subtotal;
  orderTotals.style.display = 'block';
}

function persistCart(){
  localStorage.setItem('cart', JSON.stringify(cart));
}

function changeQty(id, delta){
  cart[id] = (cart[id] || 0) + delta;
  if(cart[id] <= 0) delete cart[id];
  persistCart();
  renderOrder();
}

function removeItem(id){
  delete cart[id];
  persistCart();
  renderOrder();
}

renderOrder();

/* ---- Form validation (client-side) ---- */
const form = document.getElementById('orderForm');
const successPanel = document.getElementById('successPanel');

function setInvalid(fieldName, invalid){
  const el = form.querySelector(`[data-field="${fieldName}"]`);
  el.classList.toggle('invalid', invalid);
}

function validate(){
  let ok = true;

  const name = form.name.value.trim();
  if(name.length < 3){ setInvalid('name', true); ok = false; } else { setInvalid('name', false); }

  const phoneRaw = form.phone.value.replace(/[\s.-]/g, '');
  const phoneRegex = /^0[5-7][0-9]{8}$/;
  if(!phoneRegex.test(phoneRaw)){ setInvalid('phone', true); ok = false; } else { setInvalid('phone', false); }

  const city = form.city.value.trim();
  if(city.length < 2){ setInvalid('city', true); ok = false; } else { setInvalid('city', false); }

  const address = form.address.value.trim();
  if(address.length < 6){ setInvalid('address', true); ok = false; } else { setInvalid('address', false); }

  return ok;
}

['name','phone','city','address'].forEach(fieldName => {
  const input = form.querySelector(`[data-field="${fieldName}"] input, [data-field="${fieldName}"] textarea`);
  if(input){
    input.addEventListener('blur', validate);
    input.addEventListener('input', () => {
      const fieldEl = form.querySelector(`[data-field="${fieldName}"]`);
      if(fieldEl.classList.contains('invalid')) validate();
    });
  }
});

form.addEventListener('submit', function(e){
  e.preventDefault();

  const ids = Object.keys(cart).filter(id => cart[id] > 0);
  if(!ids.length) return;

  if(!validate()){
    const firstInvalid = form.querySelector('.invalid');
    if(firstInvalid) firstInvalid.scrollIntoView({behavior:'smooth', block:'center'});
    return;
  }

  const ref = 'JRS-' + Math.floor(100000 + Math.random()*900000);
  document.getElementById('refCode').textContent = 'Reference: ' + ref;

  formPanel.style.display = 'none';
  successPanel.classList.add('show');

  localStorage.removeItem('cart');
});
</script>
</body>
</html>