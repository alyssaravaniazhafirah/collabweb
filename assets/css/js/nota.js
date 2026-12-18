(function () {
    var button = document.getElementById('downloadReceiptJpg') ||
        document.getElementById('publicSaveReceipt');
    if (!button) return;

    var area = document.getElementById('receiptArea') ||
        document.getElementById('publicReceipt');
    var status = document.getElementById('receiptSaveStatus') ||
        document.getElementById('publicSaveStatus');
    var printButton = document.getElementById('publicPrintReceipt');
    var busy = false;

    async function createReceipt() {
        if (typeof window.html2canvas !== 'function') {
            throw new Error('Library pembuat JPG belum termuat.');
        }
        await area.querySelector('.receipt-template').decode?.();
        return html2canvas(area, {
            scale: 3,
            backgroundColor: '#fff9e8',
            useCORS: true,
            logging: false,
            windowWidth: area.scrollWidth
        });
    }

    async function saveReceipt(download) {
        if (busy) return null;
        busy = true;
        button.disabled = true;
        if (printButton) printButton.disabled = true;
        button.textContent = button.dataset.processingText || 'Membuat JPG...';
        try {
            var canvas = await createReceipt();
            var form = new FormData();
            form.append('csrf', button.dataset.csrf || '');
            form.append('action', 'save_receipt_jpg');
            form.append('id_pemesanan', button.dataset.orderId || '');
            form.append('image', canvas.toDataURL('image/jpeg', 0.94));
            var response = await fetch(button.dataset.url || '', {
                method: 'POST',
                body: form
            });
            var result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Nota gagal disimpan.');
            }
            if (download && result.path) {
                var link = document.createElement('a');
                link.href = result.path;
                link.download = button.dataset.downloadName || 'nota.jpg';
                link.click();
            }
            button.textContent = button.dataset.successText || 'JPG tersimpan';
            if (status) {
                status.textContent = 'Nota JPG berhasil disimpan ke database.';
                if (status.id === 'publicSaveStatus') {
                    status.className = 'muted public-save-status success';
                }
            }
            return canvas;
        } catch (error) {
            alert(error.message);
            button.textContent = button.dataset.idleText || 'Simpan / Unduh Nota JPG';
            if (status) {
                status.textContent = 'Nota gagal disimpan.';
                if (status.id === 'publicSaveStatus') {
                    status.className = 'muted public-save-status error';
                }
            }
            return null;
        } finally {
            button.disabled = false;
            if (printButton) printButton.disabled = false;
            busy = false;
        }
    }

    button.addEventListener('click', function () {
        saveReceipt(button.id === 'downloadReceiptJpg');
    });
    if (printButton) {
        printButton.addEventListener('click', async function () {
            var canvas = await saveReceipt(false);
            if (canvas) setTimeout(function () { window.print(); }, 250);
        });
    }
    if (button.id === 'downloadReceiptJpg') {
        saveReceipt(false).then(function () {
            setTimeout(function () {
                button.textContent = button.dataset.idleText || 'Simpan / Unduh Nota JPG';
            }, 1800);
        });
    }
})();
