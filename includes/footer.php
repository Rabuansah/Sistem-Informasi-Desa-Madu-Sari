  </main>
  <footer>
    <p>&copy; <?php echo date("Y"); ?> Desa Madu Sari. All rights reserved.</p>
  </footer>
  <script src="../assets/js/script.js"></script>
  <script>
    const toggle = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("nav-links");
    const links = navLinks.querySelectorAll("a");

    // Toggle menu
    toggle.addEventListener("click", () => {
      navLinks.classList.toggle("show");
    });

    // Active link
    links.forEach(link => {
      link.addEventListener("click", () => {
        links.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
        navLinks.classList.remove("show"); // auto-close setelah klik
      });
    });
  </script>

  </body>

  </html>