document.addEventListener("DOMContentLoaded", function() {
    var canvas = document.getElementById('signature-pad');
    if (!canvas) return;

    var signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)'
    });

    function resizeCanvas() {
        var ratio =  Math.max(window.devicePixelRatio || 1, 1);
        var padWrapper = canvas.parentElement;
        canvas.width = padWrapper.offsetWidth * ratio;
        canvas.height = padWrapper.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }
    
    window.addEventListener("resize", resizeCanvas);
    var modalElement = document.getElementById('firmaModal');
    var currentAssetId = null;

    document.querySelectorAll('.action-assign').forEach(button => {
        button.addEventListener('click', function() {
            currentAssetId = this.dataset.assetId;
            let assetName = this.dataset.assetName;
            document.getElementById('firmaModalLabel').textContent = 'Asignar: ' + assetName;
        });
    });

    $(modalElement).on('show.bs.modal', function () {
        resizeCanvas();
    });

    $(modalElement).on('hidden.bs.modal', function () {
        signaturePad.clear();
        document.getElementById('supervisorSelect').value = '';
        currentAssetId = null;
    });

    document.querySelector("[data-action='save']").addEventListener("click", function(event) {
        let supervisorId = document.getElementById('supervisorSelect').value;

        if (supervisorId === "") {
            alert("Por favor, seleccione un supervisor.");
            return;
        }
        if (signaturePad.isEmpty()) {
            alert("La firma es requerida para la asignación.");
            return;
        }

        const dataURL = signaturePad.toDataURL('image/png');
        
        fetch('index.php?page=activo_procesar_asignacion', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                asset_id: currentAssetId,
                supervisor_id: supervisorId,
                firma_digital: dataURL
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error en la petición:', error);
            alert('Hubo un error de comunicación con el servidor.');
        });
        
        $('#firmaModal').modal('hide');
    });

    document.querySelector("[data-action='clear']").addEventListener("click", () => signaturePad.clear());
});