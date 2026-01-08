@extends('layouts.app')

{{-- CSS GALLERY --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
<style>
    /* Tambahan CSS agar toolbar rapi */
    .preview-container { display: flex; flex-direction: column; align-items: center; max-width: 90%; }
    .preview-toolbar { margin-top: 20px; display: flex; gap: 10px; background: rgba(0,0,0,0.5); padding: 10px; border-radius: 8px; }
    .btn-tool { padding: 8px 15px; cursor: pointer; border: none; border-radius: 4px; font-weight: bold; }
    .btn-danger { background: #ff4d4d; color: white; }
    @media print { .preview-toolbar, .back-float-btn, .close-preview { display: none !important; } }
</style>
@endpush

@section('content')

<h2 class="gallery-title">Gallery</h2>

<div id="galleryGrid" class="gallery-grid">
    @forelse($photos as $photo)
        <div class="gallery-item">
            {{-- Tambahkan data-id agar JS bisa mengenali foto mana yang dihapus --}}
            <img src="{{ asset('storage/photos/' . $photo->filename) }}" 
                 class="gallery-img" 
                 alt="Photo {{ $loop->iteration }}"
                 data-id="{{ $photo->id }}">
        </div>
    @empty
        <p class="empty-text">Belum ada foto</p>
    @endforelse
</div>

<button id="backToCamera" class="back-float-btn">BACK</button>

<div id="previewOverlay" class="preview-overlay">
    <span id="closePreview" class="close-preview">✕</span>
    
    <div class="preview-container">
        <img id="previewImage" class="preview-image">
        
        <div class="preview-toolbar">
            <button id="pDownload" class="btn-tool">Download</button>
            <button id="pPrint" class="btn-tool">Print</button>
            <button id="pEdit" class="btn-tool">Edit</button>
            <button id="pDelete" class="btn-tool btn-danger">Delete</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('previewOverlay');
    const previewImg = document.getElementById('previewImage');
    const closePreview = document.getElementById('closePreview');
    const backBtn = document.getElementById('backToCamera');
    
    const pDownload = document.getElementById('pDownload');
    const pPrint = document.getElementById('pPrint');
    const pEdit = document.getElementById('pEdit');
    const pDelete = document.getElementById('pDelete');

    backBtn.addEventListener('click', () => {
        window.location.href = '/camera';
    });

    // Logic Preview & Action Buttons
    document.querySelectorAll('.gallery-img').forEach((img, index) => {
        img.addEventListener('click', () => {
            const photoId = img.getAttribute('data-id'); 
            const photoUrl = img.src;
            const photoIndex = index + 1;

            overlay.classList.add('show');
            previewImg.src = photoUrl;

            // 1. Fungsi Download
            pDownload.onclick = () => {
                const a = document.createElement('a');
                a.href = photoUrl;
                a.download = `photo_${photoIndex}.png`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            };

            // 2. Fungsi Cetak
            pPrint.onclick = () => {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <body style="margin:0; display:flex; justify-content:center; align-items:center;">
                            <img src="${photoUrl}" style="max-width:100%; height:auto;">
                            <script>window.onload = function() { window.print(); window.close(); };<\/script>
                        </body>
                    </html>
                `);
                printWindow.document.close();
            };

            // 3. Fungsi Edit
            pEdit.onclick = () => {
                window.location.href = `/photos/${photoId}/edit`;
            };

            // 4. Fungsi Delete
            pDelete.onclick = async () => {
                if (!confirm('Yakin ingin menghapus foto ini?')) return;

                try {
                    const res = await fetch(`/photos/${photoId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (data.success) {
                        img.closest('.gallery-item').remove();
                        overlay.classList.remove('show');
                    }
                } catch (err) {
                    alert('Gagal menghapus foto');
                    console.error(err);
                }
            };
        });
    });

    closePreview.addEventListener('click', () => overlay.classList.remove('show'));
    overlay.addEventListener('click', (e) => { if(e.target === overlay) overlay.classList.remove('show'); });
});
</script>
@endpush

@endsection