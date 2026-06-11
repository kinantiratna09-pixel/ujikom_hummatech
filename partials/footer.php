<?php if (!in_array($page, ['login', 'register'])): ?>
    <!-- ini tuh biar footernya ga muncul di halaman aktifnya login dan register -->
<footer class="footer">
    <div class="container">

        <div class="row">

            <div class="col-md-6">
                <h4>🌿 Haven Coffee House</h4>

                <p>
                    Tempat nyaman untuk menikmati kopi
                    dan bersantai bersama orang terdekat.
                </p>
            </div>

            <div class="col-md-6">
                <h5>Contact Us</h5>

                <p>📍 Jl. Raya Haven House No. 12, Surabaya</p>
                <p>📞 0812-3456-7890</p>
                <p>✉️ havencoffehouse@gmail.com</p>
            </div>

        </div>

        <hr>

        <p class="text-center mb-0">
Copyright © 2026 GetSkill        </p>

    </div>
</footer>

<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>