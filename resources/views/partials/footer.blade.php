<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4 text-center text-md-start">
                <div class="footer-logo">TP</div>
                <div style="font-weight: 600; letter-spacing: 1px;">TOMORROW PARFUM</div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="footer-heading">CUSTOMER CARE</div>
                <ul>
                    <li><span class="me-2">📞</span> 087805889380</li>
                    <li><span class="me-2">✉️</span> tomorrowparfum@gmail.com</li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <div class="footer-heading">SOCIAL MEDIA</div>
                <ul>
                    <li>@tomorrow.Indonesia</li>
                    <li>@tomorrow.Parfum</li>
                    <li>@tomorrow.Salatiga</li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script>
// Indikator Progress Membaca
document.addEventListener("DOMContentLoaded", function() {
    const progressBar = document.createElement('div');
    progressBar.style.cssText = 'position:fixed; top:0; left:0; height:4px; background:#000; z-index:9999; transition: width 0.2s;';
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', () => {
        const scrollTop = document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        if (scrollHeight > 0) {
            const scrollPercent = (scrollTop / scrollHeight) * 100;
            progressBar.style.width = scrollPercent + '%';
        }
    });
});
</script>
