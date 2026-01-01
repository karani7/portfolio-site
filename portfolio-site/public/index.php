<?php
$sent = isset($_GET['sent']) && $_GET['sent'] == '1';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Portfolio</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="nav">
    <a href="#home" class="brand">Portfolio</a>
    <div class="nav-links">
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </div>
  </nav>

  <header id="home" class="hero">
    <h1>Hi — I'm Your Name</h1>
    <p>Front-end developer practicing with a simple portfolio site.</p>
    <a href="#projects" class="btn">See my work</a>
  </header>

  <main>
    <section id="projects" class="projects">
      <h2>Selected Projects</h2>
      <div class="grid">
        <article class="card">
          <img src="assets/images/project1.svg" alt="Project 1">
          <h3>Project One</h3>
          <p>Small demo using JS and APIs.</p>
          <a class="link" href="#">View</a>
        </article>

        <article class="card">
          <img src="assets/images/project2.svg" alt="Project 2">
          <h3>Project Two</h3>
          <p>Another practice project (CSS/animations).</p>
          <a class="link" href="#">View</a>
        </article>

        <article class="card">
          <img src="assets/images/project3.svg" alt="Project 3">
          <h3>Project Three</h3>
          <p>A small PHP + SQLite demo.</p>
          <a class="link" href="#">View</a>
        </article>
      </div>
    </section>

    <section id="contact" class="contact">
      <h2>Contact me</h2>
      <?php if ($sent): ?>
        <div class="notice success">Thank you! Your message was sent.</div>
      <?php endif; ?>

      <form id="contactForm" method="post" action="save_message.php">
        <label>Name <input name="name" required></label>
        <label>Email <input name="email" type="email" required></label>
        <label>Message <textarea name="message" rows="6" required></textarea></label>
        <button type="submit" class="btn">Send</button>
        <div id="formFeedback" role="status" aria-live="polite"></div>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <small>© Your Name — Practice portfolio</small>
  </footer>

  <script src="assets/js/app.js"></script>
</body>
</html>