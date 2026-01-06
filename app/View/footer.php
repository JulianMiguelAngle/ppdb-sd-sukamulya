<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('main-sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const sidebarContents = document.querySelectorAll('.sidebar-content');

    // 1. Fungsi untuk menerapkan state
    function applySidebarState(state) {
        if (state === 'closed') {
            sidebar.classList.replace('w-[360px]', 'w-[100px]');
            sidebarContents.forEach(content => content.classList.add('hidden'));
        } else {
            sidebar.classList.replace('w-[100px]', 'w-[360px]');
            sidebarContents.forEach(content => content.classList.remove('hidden'));
        }
    }

    // 2. Cek memori browser saat halaman dimuat
    const savedState = localStorage.getItem('sidebarState') || 'opened';
    applySidebarState(savedState);

    // 3. Event Listener Klik
    toggleBtn.addEventListener('click', function() {
        const currentState = sidebar.classList.contains('w-[360px]') ? 'opened' : 'closed';
        const newState = currentState === 'opened' ? 'closed' : 'opened';
        
        applySidebarState(newState);
        localStorage.setItem('sidebarState', newState); // Simpan state
    });
});
</script>
</body>
</html>