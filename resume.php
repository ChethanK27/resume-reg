<?php $page='resume'; $title='Resume'; include 'header.php'; ?>
<section class="wrap pagehead">
  <h1>Resume.</h1><p>Education, technical skills, projects and certifications.</p>
  <button class="btn ghost" onclick="window.print()">Print resume</button>
</section>
<section class="wrap two">
  <aside class="card">
    <span class="mark big"><?= e($p['short']) ?></span>
    <h2><?= e($p['name']) ?></h2><p><?= e($p['course']) ?></p>
    <h3>Contact</h3>
    <dl><dt>Email</dt><dd><a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a></dd>
    <dt>Date of birth</dt><dd><?= e($p['dob']) ?></dd><dt>Age</dt><dd><?= e($p['age']) ?></dd></dl>
    <h3>Languages spoken</h3>
    <p class="chips"><?php foreach($p['langs'] as $l) echo '<b>'.e($l).'</b>'; ?></p>
  </aside>
  <div>
    <article class="card"><h2>Education</h2>
      <dl><dt>Course</dt><dd><?= e($p['course']) ?></dd><dt>School</dt><dd><?= e($p['school']) ?></dd><dt>PU</dt><dd><?= e($p['pu']) ?></dd></dl></article>
    <article class="card"><h2>Skills</h2><h3>Programming languages</h3>
      <p class="chips"><?php foreach($p['prog'] as $l) echo '<b>'.e($l).'</b>'; ?></p></article>
    <article class="card"><h2>Projects</h2><ul><?php foreach($p['projects'] as $x) echo '<li>'.e($x).'</li>'; ?></ul></article>
    <article class="card"><h2>Certifications</h2><ul><?php foreach($p['certs'] as $x) echo '<li>'.e($x).'</li>'; ?></ul></article>
  </div>
</section>
<?php include 'footer.php'; ?>
