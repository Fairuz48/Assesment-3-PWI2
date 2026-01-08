document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const collageBtn = document.getElementById('collageBtn');
    const galleryBtn = document.getElementById('galleryBtn');
    const shutterSound = document.getElementById('shutterSound'); // Ambil elemen audio

    const frameOverlay = document.getElementById('frameOverlay');
    const frameUses = document.querySelectorAll('.frame-use');

    const ctx = canvas.getContext('2d');

    let stream = null;
    let currentFrame = null;
    let collageMode = false;
    let collageShots = [];

    /* =========================
       START CAMERA
    ========================= */
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { width: { ideal: 1280 }, height: { ideal: 720 } },
                audio: false
            });
            video.srcObject = stream;
        } catch (err) {
            alert('Tidak bisa mengakses kamera. Pastikan menggunakan HTTPS atau localhost.');
            console.error(err);
        }
    }

    startCamera();

    /* =========================
       GALLERY REDIRECT
    ========================= */
    galleryBtn.addEventListener('click', () => {
        window.location.href = '/gallery';
    });

    /* =========================
       FRAME SELECT
    ========================= */
    frameUses.forEach(btn => {
        btn.addEventListener('click', () => {
            const img = btn.previousElementSibling;
            if (!img) return;
            currentFrame = img.src;
            frameOverlay.src = currentFrame;
            frameOverlay.style.display = 'block';
        });
    });

    /* =========================
       COLLAGE MODE TOGGLE
    ========================= */
    collageBtn.addEventListener('click', () => {
        collageMode = !collageMode;
        collageShots = [];
        if (collageMode) {
            collageBtn.classList.add('active'); // Tambahkan feedback visual jika ada CSS-nya
            alert('Mode kolase aktif 🧩\nAmbil 2 foto berturut-turut');
        } else {
            collageBtn.classList.remove('active');
            alert('Mode normal aktif');
        }
    });

    /* === FUNGSI KEDIP === */
    function triggerFlash() {
        const flashEl = document.getElementById('flash');
        if (flashEl) {
            flashEl.classList.add('animate-flash');
            setTimeout(() => {
                flashEl.classList.remove('animate-flash');
            }, 200); // Harus sama dengan durasi di CSS (0.2s)
        }
    }

    /* =========================
       CAPTURE PHOTO
    ========================= */
    captureBtn.addEventListener('click', async () => {
        // 1. Efek Suara Shutter
        if (shutterSound) {
            shutterSound.currentTime = 0;
            shutterSound.play();
        }

        // 2. Logika Capture
        if (!collageMode) {
            // --- FOTO NORMAL ---
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Efek Mirror (Opsional, agar hasil sama dengan preview)
            ctx.save();
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            ctx.restore();

            if (currentFrame) {
                const frameImg = new Image();
                frameImg.src = currentFrame;
                await frameImg.decode();
                ctx.drawImage(frameImg, 0, 0, canvas.width, canvas.height);
            }

            saveToDatabase(); // Panggil fungsi kirim ke Laravel
        } else {
            // --- MODE COLLAGE ---
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = video.videoWidth;
            tempCanvas.height = video.videoHeight;
            const tempCtx = tempCanvas.getContext('2d');
            
            tempCtx.translate(tempCanvas.width, 0);
            tempCtx.scale(-1, 1);
            tempCtx.drawImage(video, 0, 0);

            collageShots.push(tempCanvas);

            if (collageShots.length < 2) {
                alert('Foto pertama oke! Ambil 1 foto lagi untuk kolase.');
                return;
            }

            // Gabungkan 2 foto (Landscape side-by-side)
            canvas.width = video.videoWidth * 2;
            canvas.height = video.videoHeight;

            ctx.drawImage(collageShots[0], 0, 0);
            ctx.drawImage(collageShots[1], video.videoWidth, 0);

            if (currentFrame) {
                const frameImg = new Image();
                frameImg.src = currentFrame;
                await frameImg.decode();
                ctx.drawImage(frameImg, 0, 0, canvas.width, canvas.height);
            }

            saveToDatabase();
            
            // Reset Mode
            collageMode = false;
            collageShots = [];
        }
    });

    /* =========================
       SAVE TO DATABASE (LARAVEL)
    ========================= */
    function saveToDatabase() {
        const imageData = canvas.toDataURL('image/png', 0.9);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        captureBtn.disabled = true;

        fetch('/camera', { 
            method: 'POST',
            headers: {  
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ image: imageData })
        })
        .then(async res => {
            if (!res.ok) {
                const errorData = await res.json();
                throw new Error(errorData.message || 'Terjadi kesalahan pada server');
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                alert('Foto berhasil disimpan ke galeri website!');
                // Logika preview tetap sama...
                video.style.display = 'none';
                canvas.style.display = 'block';
                setTimeout(() => {
                    video.style.display = 'block';
                    canvas.style.display = 'none';
                }, 3000);
            }
        })
        .catch(err => {
            console.error('Detail Error:', err);
            alert('Gagal: ' + err.message); // Menampilkan pesan error asli dari Laravel
        })
        .finally(() => {
            captureBtn.disabled = false;
        });
    }
});