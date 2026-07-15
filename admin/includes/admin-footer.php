        </main>
        <footer class="admin-footer">
            &copy; <?= date('Y') ?> SMP Muhammadiyah 1 Tuban - Admin Panel
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('toggleSidebar')?.addEventListener('click', function () {
    document.getElementById('adminSidebar').classList.toggle('show');
});
// Auto dismiss alert setelah 4 detik
setTimeout(() => {
    document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
        const alert = bootstrap.Alert.getOrCreateInstance(el);
        alert.close();
    });
}, 4000);
</script>
</body>
</html>
