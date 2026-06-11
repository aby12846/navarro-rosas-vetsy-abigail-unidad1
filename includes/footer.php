    <!-- Footer de la página -->
    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="<?php echo BASE_URL; ?>index.php" class="logo">
                    <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                        <path d="M256 224c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64zm-128-8c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm256 0c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm-19.4 122c-7.9-19-27.2-30.8-47.5-29.4l-75.1 5.4c-20.3-1.4-39.6 10.4-47.5 29.4c-9.5 22.8-31 36.6-54.8 36.6H72c-26.5 0-48 21.5-48 48v24c0 39.8 32.2 72 72 72h320c39.8 0 72-32.2 72-72v-24c0-26.5-21.5-48-48-48h-11.2c-23.8 0-45.3-13.8-54.8-36.6z"/>
                    </svg>
                    <span>Huellitas</span>
                </a>
                <p>Tu portal favorito para aprender sobre cuidados de mascotas, compartir fotos de tus compañeros animales y recibir asesoramiento en tiempo real.</p>
                <div class="footer-socials">
                    <a href="#" class="social-link" aria-label="Facebook">FB</a>
                    <a href="#" class="social-link" aria-label="Instagram">IG</a>
                    <a href="#" class="social-link" aria-label="Twitter">TW</a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Navegación</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>index.php">Inicio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>about.php">Sobre Mascotas</a></li>
                    <li><a href="<?php echo BASE_URL; ?>tips.php">Cuidados y Consejos</a></li>
                    <li><a href="<?php echo BASE_URL; ?>gallery.php">Galería de Fotos</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Soporte</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>help.php">Ayuda</a></li>
                    <li><a href="<?php echo BASE_URL; ?>faq.php">Preguntas Frecuentes</a></li>
                    <li><a href="<?php echo BASE_URL; ?>sitemap.php">Mapa del Sitio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php">Contacto</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Contacto</h4>
                <div class="footer-contact-info">
                    <p>📍 Av. de las Mascotas 123, Ciudad de México</p>
                    <p>📞 +52 55 1234 5678</p>
                    <p>✉️ soporte@huellitasco.com</p>
                </div>
            </div>
        </div>
        
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Huellitas & Co. Todos los derechos reservados. Diseñado con amor para las mascotas.</p>
            <p>🐾 Cuidado Responsable</p>
        </div>
    </footer>

    <!-- Scripts JS -->
    <script src="<?php echo BASE_URL; ?>js/main.js"></script>
</body>
</html>
