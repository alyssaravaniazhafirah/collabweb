(function () {
    var button = document.querySelector('[data-save-report-jpg]');
    if (!button) return;

    function makeBlob(canvas) {
        return new Promise(function (resolve, reject) {
            canvas.toBlob(function (blob) {
                if (blob) resolve(blob);
                else reject(new Error('JPG gagal dibuat.'));
            }, 'image/jpeg', 0.94);
        });
    }

    function readDataUrl(blob) {
        return new Promise(function (resolve, reject) {
            var reader = new FileReader();
            reader.onload = function () { resolve(reader.result); };
            reader.onerror = function () { reject(new Error('JPG gagal dibaca.')); };
            reader.readAsDataURL(blob);
        });
    }

    function parseJson(text) {
        try {
            return JSON.parse(text);
        } catch (error) {
            throw new Error('Server tidak mengirim respons JSON yang valid.');
        }
    }

    button.addEventListener('click', async function () {
        var table = document.querySelector('[data-report-table]');
        if (!table) {
            alert('Tidak ada tabel laporan untuk disimpan.');
            return;
        }

        var originalText = button.textContent;
        var capture = document.createElement('div');
        capture.className = 'report-jpg-capture';
        var summary = document.querySelector('[data-report-summary]');
        if (summary) capture.appendChild(summary.cloneNode(true));
        capture.appendChild(table.cloneNode(true));
        document.body.appendChild(capture);
        button.disabled = true;
        button.textContent = 'Menyiapkan JPG...';

        try {
            if (typeof window.html2canvas !== 'function') {
                throw new Error('Library pembuat JPG belum termuat.');
            }
            var canvas = await html2canvas(capture, {
                scale: 2,
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false,
                windowWidth: 1300
            });
            var blob = await makeBlob(canvas);
            var form = new FormData();
            form.append('action', 'save_report_jpg');
            form.append('csrf', button.dataset.csrf || '');
            form.append('report_page', button.dataset.reportPage || '');
            form.append('report_start', button.dataset.reportStart || '');
            form.append('report_end', button.dataset.reportEnd || '');
            form.append('image', await readDataUrl(blob));

            var response = await fetch('index.php?page=' + encodeURIComponent(button.dataset.reportPage || ''), {
                method: 'POST',
                body: form,
                headers: { 'Accept': 'application/json' }
            });
            var result = parseJson(await response.text());
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'JPG gagal disimpan ke database.');
            }

            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'laporan-' + button.dataset.reportPage + '-' +
                button.dataset.reportStart + '-' + button.dataset.reportEnd + '.jpg';
            link.click();
            setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
            button.textContent = 'JPG tersimpan';
        } catch (error) {
            alert(error.message);
            button.textContent = originalText;
        } finally {
            capture.remove();
            button.disabled = false;
            setTimeout(function () {
                if (button.textContent === 'JPG tersimpan') button.textContent = originalText;
            }, 1800);
        }
    });
})();

