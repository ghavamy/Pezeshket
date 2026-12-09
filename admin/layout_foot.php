    </div><!-- /.admin-content -->
  </main>
</div><!-- /.admin-layout -->

<!-- Toast container (shared with public site JS pattern) -->
<div id="toast-container" style="position:fixed;bottom:24px;left:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;"></div>

<script>
function showToast(msg, type = 'success') {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = 'admin-toast admin-toast-' + type;
    t.textContent = msg;
    c.appendChild(t);
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3200);
}
function confirmDelete(url, name) {
    if (confirm('حذف «' + name + '»؟ این عمل قابل بازگشت نیست.')) {
        window.location.href = url;
    }
}
</script>
<script src="<?= BASE ?>/admin/js/admin.js"></script>
</body>
</html>
