document.addEventListener('DOMContentLoaded', () => {
    // Tombol Ekspor PDF (Print)
    document.querySelectorAll('[data-action="print"]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });

    // Atur lebar progress bar kapasitas stok secara dinamis
    document.querySelectorAll('.sl-meter span[data-width]').forEach((bar) => {
        const value = Math.min(parseFloat(bar.dataset.width) || 0, 100);
        bar.style.width = `${value}%`;
    });

    // Animasi batang grafik di halaman Detail Manajer
    document.querySelectorAll('.sl-dt-col[data-height]').forEach((col, index) => {
        const value = Math.min(parseFloat(col.dataset.height) || 0, 85);
        col.style.transitionDelay = `${index * 45}ms`;
        requestAnimationFrame(() => {
            col.style.height = `${value}%`;
        });
    });
});
