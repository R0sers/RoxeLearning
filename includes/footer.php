<?php
// includes/footer.php
// File ini di-include di semua halaman: login, register, dashboard, buy, history, practice
?>


<footer class="footer">
  <div class="footer-grid">
    <div class="f-brand">
      <img src="../assets/img/ROXE.png" alt=""><div class="f-logo"></div>
      <p>Tempat belajar daring<br>yang bikin cerdas beneran</p>
    </div>

    <div class="f-col">
      <h4>Social Media</h4>
      <ul>
        <li><a href="https://instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i> Instagram</a></li>
        <li><a href="https://discord.gg/" target="_blank"><i class="fa-brands fa-discord"></i> Discord</a></li>
        <li><a href="https://facebook.com/" target="_blank"><i class="fa-brands fa-facebook"></i> Facebook</a></li>
      </ul>
    </div>

    <div class="f-col">
      <h4>Help &amp; Privacy Policy</h4>
      <ul>
        <li><a href="../auth/terms.php">Kebijakan Privasi</a></li>
        <li><a href="../auth/terms.php">Ketentuan Pengguna</a></li>
        <li><a href="../auth/terms.php">Bantuan</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> ROXE. All rights reserved.</p>
  </div>
</footer>