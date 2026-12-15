<?php $page='home'; $title='Home'; include 'header.php'; ?>
<section class="hero">
  <div>
    <p class="tag">Personal website · Student profile</p>
    <h1>Welcome to my website.</h1>
    <p class="lead">I'm <?= e($p['name']) ?>, a Computer Science Engineering student. Browse my resume and bio-data, or use the online registration form.</p>
    <p><a class="btn" href="resume.php">View resume</a> <a class="btn ghost" href="biodata.php">View bio-data</a></p>
  </div>
  <aside class="card id">
    <span class="mark big"><?= e($p['short']) ?></span>
    <h2><?= e($p['name']) ?></h2>
    <p>Computer Science Engineering student</p>
    <dl>
      <dt>Programming</dt><dd><?= e(implode(', ',$p['prog'])) ?></dd>
      <dt>Based in</dt><dd><?= e($p['city']) ?></dd>
    </dl>
  </aside>
</section>
<section class="wrap">
  <h2>Explore the website</h2>
  <div class="grid3">
    <a class="card link" href="resume.php"><h3>Resume</h3><p>Education, skills, projects and certifications.</p><span>Open resume</span></a>
    <a class="card link" href="biodata.php"><h3>Bio-data</h3><p>Personal details, family, education and languages.</p><span>Open bio-data</span></a>
    <a class="card link" href="registration.php"><h3>Online registration</h3><p>Fill in the form and see a formatted confirmation.</p><span>Open registration</span></a>
  </div>
</section>
<?php include 'footer.php'; ?>
