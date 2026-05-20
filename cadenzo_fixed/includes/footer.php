</main> <footer class="footer">
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> CADENZO ™. All instrument rights reserved.</p>
    </div>
</footer>

<script src="js/main.js"></script>
<?php if (isset($extra_js)): ?>
    <script src="js/<?php echo $extra_js; ?>"></script>
<?php endif; ?>
</body>
</html>