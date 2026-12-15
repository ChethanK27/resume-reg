<?php $page='biodata'; $title='Bio-data'; include 'header.php';
$rows = ['Personal details'=>[
 'Name'=>$p['name'],'Date of birth'=>$p['dob'],'Age'=>$p['age'],'Email'=>$p['email'],"Father's name"=>$p['father'],
 "Mother's name"=>$p['mother'],'Gender'=>$p['gender'],'Nationality'=>$p['nation'],'Address'=>$p['address']],
 'Education'=>['School'=>$p['school'],'PU'=>$p['pu'],'Course'=>'CSE'],
 'Languages known'=>['Languages'=>implode(', ',$p['langs'])]]; ?>
<section class="wrap pagehead">
  <h1>Bio-data.</h1><p>A structured profile with personal and educational details.</p>
  <button class="btn ghost" onclick="window.print()">Print bio-data</button>
</section>
<section class="wrap narrow">
<?php foreach($rows as $h=>$r): ?>
  <article class="card"><h2><?= e($h) ?></h2><dl>
  <?php foreach($r as $k=>$v) echo '<dt>'.e($k).'</dt><dd>'.e($v).'</dd>'; ?></dl></article>
<?php endforeach; ?>
</section>
<?php include 'footer.php'; ?>
