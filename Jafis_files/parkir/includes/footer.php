        <footer class="mt-5 py-3 bg-light text-center">
            <div class="container">
                <p class="mb-0">Sistem Manajemen Parkir &copy; <?php echo date('Y'); ?></p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                window.location.href = 'pages/hapus.php?id=' + id;
            }
        }
        
        function hitungBiaya() {
            const jenis = document.getElementById('jenis_kendaraan').value;
            const jam = document.getElementById('lama_jam').value;
            
            let tarifPerJam = jenis === 'Mobil' ? 5000 : 3000;
            let biaya = tarifPerJam * jam;
            
            document.getElementById('biaya').value = biaya;
        }
    </script>
</body>
</html>