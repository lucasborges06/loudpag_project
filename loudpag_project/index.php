<?php
// index.php - Landing page
require 'db_init.php';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>LoudPag — Showcase Interativo</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="hero">
    <div class="container">
      <h1>LoudPag</h1>
      <p class="subtitle">Mostre seu projeto com estilo. Uploads rápidos, galeria dinâmica e visual vibrante.</p>
      <a class="btn" href="gallery.php">Ver Galeria</a>
    </div>
  </header>

  <main class="container">
    <section class="features">
      <article>
        <h2>Upload</h2>
        <p>Envie imagens e adicione título e descrição.</p>
        <a class="btn hollow" href="upload.php">Enviar</a>
      </article>
      <article>
        <h2>Contato</h2>
        <p>Envie uma mensagem direta ao administrador.</p>
        <form method="post" action="index.php#contact" class="contact-form">
          <input name="name" placeholder="Seu nome" required>
          <input name="email" type="email" placeholder="Seu email" required>
          <textarea name="message" placeholder="Sua mensagem" required></textarea>
          <button type="submit" class="btn">Enviar</button>
        </form>
      </article>
    </section>
  </main>

  <footer class="container footer">
    <p>&copy; LoudPag — Projeto acadêmico</p>
  </footer>

<?php
// handle contact post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $name = substr(trim($_POST['name']),0,100);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) ? $_POST['email'] : '';
    $message = trim($_POST['message']);
    if ($email) {
        $db->prepare('INSERT INTO messages (name,email,message) VALUES (?,?,?)')
           ->execute([$name,$email,$message]);
        // try to send an email (may need server config)
        @mail('admin@example.com', 'Contato LoudPag', "From: $name <$email>\n\n".$message);
        echo "<script>location.hash='contact';alert('Mensagem enviada com sucesso.');</script>";
    } else {
        echo "<script>alert('Email inválido.');</script>";
    }
}
?>
<script src="assets/js/main.js"></script>
</body>
</html>
