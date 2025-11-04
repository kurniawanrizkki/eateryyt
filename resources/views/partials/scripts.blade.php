<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    function showForm() {
      document.getElementById("menu").style.display = "none";
      document.getElementById("pertanyaan").style.display = "block";
    }
    function hideForm() {
      document.getElementById("menu").style.display = "block";
      document.getElementById("pertanyaan").style.display = "none";
    }
    function showBarcode() {
      document.getElementById("pertanyaan").style.display = "none";
      document.getElementById("barcode").style.display = "block";
    }
    function hideForm2() {
      document.getElementById("barcode").style.display = "none";
    }

  </script>
  @if (request()->is("scanqr"))
  <script src="{{asset("assets/js/qr-scanner/qr-scanner.umd.min.js")}}"></script>
  <script src="{{asset("assets/js/scanqr.js")}}"></script>
  @endif
  <script src="{{asset("assets/js/qrcode.js")}}"></script>
  <script>
                const ipt_qr_code = document.getElementById("token-qr-ipt");
                new QRCode(document.getElementById("qr-code"), ipt_qr_code.value);
                new QRCode(document.getElementById("qr-code-full"), ipt_qr_code.value);

</script>
<script>
         document.getElementById('downloadBtn').addEventListener('click', function() {
            const tiketDiv = document.getElementById('tiket');
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            // Measure the div content and set canvas dimensions
            const width = tiketDiv.scrollWidth;
            const height = tiketDiv.scrollHeight;
            canvas.width = width;
            canvas.height = height;

            // Create a new Blob to hold the data URL of the div as a PNG image
            const svgData = `<svg xmlns='http://www.w3.org/2000/svg' width='${width}' height='${height}'>
                <foreignObject width='100%' height='100%'>
                    ${new XMLSerializer().serializeToString(tiketDiv)}
                </foreignObject>
              </svg>`;
            const blob = new Blob([svgData], {type: 'image/svg+xml;charset=utf-8'});

            // Create a new Image object to hold the blob and draw it onto the canvas
            const img = new Image();
            img.onload = function () {
                ctx.drawImage(img, 0, 0);

                // Convert canvas to PNG image data
                try {
                    const dataUrl = canvas.toDataURL('image/png');

                    // Create a download link
                    const link = document.createElement('a');
                    link.href = dataUrl;
                    link.download = 'tiket.png';
                    link.click();
                } catch (e) {
                    console.error('Failed to convert canvas to data URL', e);
                }
            };
            img.src = URL.createObjectURL(blob);
        });
</script>
