</main>
<footer class="footer">
  <div class="container flex between">
    <p>© <?= date('Y') ?> <?= htmlspecialchars(app_name()) ?>. Todos os direitos reservados.</p>
    <p><a href="<?= base_url('pages/about.php') ?>">Sobre</a></p>
  </div>
</footer>
<script src="<?= base_url('assets/js/theme.js') ?>?v=<?= time() ?>&r=<?= rand(1000,9999) ?>"></script>
</body>
</html>
