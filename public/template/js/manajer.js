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
});