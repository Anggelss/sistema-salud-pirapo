{{-- Grabación de voz (dictado) para campos de texto. Uso: <button type="button" data-voz="#idDelCampo">Grabar</button> --}}
@push('scripts')
<script>
(function () {
    const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    const botones = document.querySelectorAll('[data-voz]');
    let activo = null, reco = null;

    botones.forEach(function (btn) {
        if (!SR) {
            btn.disabled = true;
            btn.title = 'Su navegador no admite dictado por voz (use Chrome o Edge).';
            return;
        }
        btn.addEventListener('click', function () {
            if (activo === btn) { reco.stop(); return; }   // segundo clic: detener
            if (reco) { reco.stop(); }

            const campo = document.querySelector(btn.dataset.voz);
            reco = new SR();
            reco.lang = 'es-PY';
            reco.continuous = true;
            reco.interimResults = false;

            reco.onresult = function (e) {
                for (let i = e.resultIndex; i < e.results.length; i++) {
                    if (e.results[i].isFinal) {
                        campo.value = (campo.value ? campo.value.trimEnd() + ' ' : '') + e.results[i][0].transcript.trim();
                        campo.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                }
            };
            reco.onend = function () {
                btn.classList.remove('btn-danger'); btn.classList.add('btn-outline-secondary');
                btn.innerHTML = '<i class="fa-solid fa-microphone me-1"></i> Grabar';
                activo = null;
            };
            reco.onerror = function () { reco.stop(); };

            activo = btn;
            btn.classList.remove('btn-outline-secondary'); btn.classList.add('btn-danger');
            btn.innerHTML = '<i class="fa-solid fa-microphone-lines me-1"></i> Grabando…';
            reco.start();
        });
    });
})();
</script>
@endpush
