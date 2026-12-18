<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
$storeName = getenv('STORE_NAME') ?: 'BOBA BLOOM';
$wa = preg_replace('/\D+/', '', getenv('STORE_WHATSAPP') ?: '');
$instagram = getenv('STORE_INSTAGRAM') ?: '@bobabloom';
$categories = ['Semua Menu','Milk Tea','Brown Sugar','Fruit Tea','Premium'];
$sample = [
[1,'Brown Sugar Boba','Milk tea creamy dengan brown sugar dan pearl kenyal.',22000,'Brown Sugar','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',true],
[2,'Classic Milk Tea','Teh susu klasik yang lembut dan menyegarkan.',18000,'Milk Tea','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',true],
[3,'Taro Milk Boba','Rasa taro lembut dengan susu dan boba.',21000,'Milk Tea','https://images.unsplash.com/photo-1558857563-b371033873b8?w=900&q=85',false],
[4,'Mango Fruit Tea','Teh buah mangga dengan rasa segar.',19000,'Fruit Tea','https://images.unsplash.com/photo-1544145945-f90425340c7e?w=900&q=85',false],
[5,'Strawberry Tea','Perpaduan teh dan strawberry yang fruity.',19000,'Fruit Tea','https://images.unsplash.com/photo-1544145945-f90425340c7e?w=900&q=85',false],
[6,'Matcha Cream Boba','Matcha pilihan dengan lapisan cream lembut.',24000,'Premium','https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=900&q=85',true],
[7,'Choco Hazelnut','Cokelat dan hazelnut dengan rasa rich.',23000,'Premium','https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=900&q=85',false],
[8,'Oreo Milk Boba','Susu creamy dengan taburan biskuit cokelat.',23000,'Premium','https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=900&q=85',false]
];
$products=[]; $dbError=false;
try {
  $pdo=getDatabaseConnection();
  $products=$pdo->query("SELECT id,name,description,price,category,image_url,is_featured FROM products WHERE is_active=TRUE ORDER BY is_featured DESC,id")->fetchAll();
  if (!$products) $products=array_map(fn($p)=>['id'=>$p[0],'name'=>$p[1],'description'=>$p[2],'price'=>$p[3],'category'=>$p[4],'image_url'=>$p[5],'is_featured'=>$p[6]],$sample);
} catch(Throwable $e) {
  $dbError=true;
  $products=array_map(fn($p)=>['id'=>$p[0],'name'=>$p[1],'description'=>$p[2],'price'=>$p[3],'category'=>$p[4],'image_url'=>$p[5],'is_featured'=>$p[6]],$sample);
}
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($v):string{return 'Rp'.number_format((float)$v,0,',','.');}
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="BOBA BLOOM — little sips, big happiness. Temukan boba favoritmu!">
<title><?=h($storeName)?> — Little Sips, Big Happiness</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="header"><a class="brand" href="#home"><span>✿</span> BOBA <b>BLOOM</b></a><button class="toggle" aria-label="Buka menu" aria-expanded="false">☰</button><nav class="nav"><a href="#home">Beranda</a><a href="#menu">Menu</a><a href="#story">Cerita Kami</a><a href="#contact">Kontak</a><a class="nav-cta" href="#menu">Lihat Menu ↗</a></nav></header>
<main>
<section class="hero" id="home"><div class="hero-copy"><p class="eyebrow">✦ YOUR HAPPY LITTLE BUBBLE</p><h1>Little sips,<br><em>big happiness.</em></h1><p class="lead">Satu tegukan manis untuk bikin harimu lebih berwarna. Temukan boba favoritmu, dibuat fresh khusus untuk kamu.</p><div class="actions"><a class="btn" href="#menu">Explore Menu ↗</a><a class="plain" href="#story">Kenalan dengan kami →</a></div><p class="rating">★★★★★ <span>Made with love, served with joy.</span></p></div><div class="hero-visual"><div class="blob"></div><img src="https://images.unsplash.com/photo-1558857563-b371033873b8?w=1000&q=90" alt="Minuman boba"><div class="sticker">fresh<br>every<br>day ✿</div><small>01 / THE BOBA MOOD</small></div><span class="spark">✳</span></section>
<div class="ticker">FRESHLY BREWED <i>✿</i> HAPPY EVERY SIP <i>✿</i> MADE WITH LOVE <i>✿</i> FRESHLY BREWED <i>✿</i> HAPPY EVERY SIP</div>
<section class="section menu" id="menu"><div class="section-head"><div><p class="eyebrow">A LITTLE MENU FOR YOU</p><h2>Find your <em>happy sip.</em></h2></div><p>Mulai dari yang klasik sampai rasa favorit baru. Pilih mood kamu hari ini!</p></div>
<div class="filters"><?php foreach($categories as $i=>$cat):?><button class="filter <?=$i===0?'active':''?>" data-filter="<?=h($cat)?>"><?=h($cat)?></button><?php endforeach;?></div>
<div class="grid"><?php foreach($products as $p):?><article class="card" data-category="<?=h($p['category'])?>"><div class="photo"><img src="<?=h($p['image_url'])?>" alt="<?=h($p['name'])?>" loading="lazy"><?php if(!empty($p['is_featured'])):?><span class="tag">BLOOM FAVE ✦</span><?php endif;?></div><div class="card-body"><div class="name-price"><h3><?=h($p['name'])?></h3><b><?=rupiah($p['price'])?></b></div><p><?=h($p['description'])?></p><?php $msg='Halo BOBA BLOOM, saya ingin memesan '.$p['name'].'.';$order=$wa?'https://wa.me/'.$wa.'?text='.rawurlencode($msg):'#contact';?><a class="order" href="<?=h($order)?>" <?=$wa?'target="_blank" rel="noopener"':''?>>Pesan menu <span>↗</span></a></div></article><?php endforeach;?></div>
<?php if($dbError):?><p class="notice">Menu contoh sedang ditampilkan. Atur DATABASE_URL di Vercel agar menu dibaca dari Neon.</p><?php endif;?></section>
<section class="story" id="story"><div class="story-photo"><img src="https://images.unsplash.com/photo-1525385133512-2f3?auto=format&fit=crop&w=1000&q=85" alt="Minuman segar" loading="lazy"><span>A LITTLE<br>HAPPINESS<br>IN A CUP ✿</span></div><div><p class="eyebrow">HELLO, BOBA LOVERS!</p><h2>More than boba,<br><em>it's a happy moment.</em></h2><p>BOBA BLOOM hadir untuk menemani cerita kecil dan hari-hari spesialmu. Kami percaya, minuman sederhana bisa jadi alasan kecil untuk tersenyum.</p><p>Diracik dengan penuh perhatian, disajikan fresh, dan selalu siap jadi teman terbaik di setiap suasana.</p><a class="outline" href="#contact">Say hello ↗</a></div></section>
<div class="banner"><span>YOUR DAILY DOSE OF JOY</span><strong>sip, smile, repeat ♡</strong><span>MADE FOR BOBA LOVERS</span></div>
<section class="section contact" id="contact"><div><p class="eyebrow">LET'S BE FRIENDS</p><h2>Let's make<br><em>today sweeter.</em></h2><p>Punya pertanyaan atau mau pesan untuk teman-teman? Hubungi kami, ya!</p></div><div class="contact-card"><p><span>Instagram</span><b><?=h($instagram)?></b></p><p><span>WhatsApp</span><b><?=$wa?h($wa):'Atur kontak toko di Vercel'?></b></p><p><span>Jam operasional</span><b>Setiap hari · 10.00–21.00</b></p><a class="btn full" href="<?=$wa?'https://wa.me/'.h($wa):'#menu'?>" <?=$wa?'target="_blank" rel="noopener"':''?>>Chat & Order ↗</a></div></section>
</main><footer><a class="brand" href="#home"><span>✿</span> BOBA <b>BLOOM</b></a><p>Little sips, big happiness. © <?=date('Y')?> BOBA BLOOM.</p><a href="#home">Back to top ↑</a></footer><script src="assets/js/app.js"></script></body></html>
