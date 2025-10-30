<?php
require 'db_init.php';
$stmt = $db->query('SELECT * FROM uploads ORDER BY created_at DESC');
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Galeria - LoudPag</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="hero small">
    <div class="container">
      <h1>Galeria</h1>
      <a class="btn" href="upload.php">Enviar imagem</a>
    </div>
  </header>
  <main class="container">
    <div class="grid">
    <?php foreach($items as $it): ?>
      <figure class="card">
        <img src="uploads/<?php echo htmlspecialchars($it['filename']); ?>" alt="<?php echo htmlspecialchars($it['title']); ?>">
        <figcaption>
          <strong><?php echo htmlspecialchars($it['title']); ?></strong>
          <p><?php echo htmlspecialchars($it['description']); ?></p>
          <time><?php echo htmlspecialchars($it['created_at']); ?></time>
        </figcaption>
      </figure>
    <?php endforeach; ?>
    <?php if (empty($items)): ?>
      <p>Nenhuma imagem enviada ainda.</p>
    <?php endif; ?>
    </div>
  </main>
  <footer class="container footer"><p>&copy; LoudPag</p></footer>
  <script src="assets/js/main.js"></script>
</body>
</html>
