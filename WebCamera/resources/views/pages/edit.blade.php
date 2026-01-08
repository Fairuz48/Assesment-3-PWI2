@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endpush

@section('content')
<div class="edit-body">
    <div class="main-editor">
        <div class="canvas-container" id="export-area">
            <img id="editingImage" src="{{ asset('storage/photos/' . $photo->filename) }}" crossorigin="anonymous">
            <div id="frameOverlay" class="frame-overlay"></div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 15px;">
            <button class="btn-cyber" onclick="window.location.href='/gallery'">BACK</button>
            <button type="button" onclick="saveChanges()" class="btn-cyber" id="applyBtn">APPLY CHANGES</button>
        </div>
    </div>

    <div class="control-panel">
        <h3 style="border-bottom: 1px solid #b72e2e; padding-bottom: 5px;">Edit Photo</h3>
        
        <div id="collage-section">
            <label style="font-size: 11px;">[ Gallery ]</label>
            <div class="collage-grid-select">
                @foreach($allPhotos as $p)
                <img src="{{ asset('storage/photos/' . $p->filename) }}" 
                     class="collage-thumb" 
                     id="thumb-{{ $p->id }}" 
                     onclick="toggleCollagePhoto({{ $p->id }}, '{{ asset('storage/photos/' . $p->filename) }}')">
                @endforeach
            </div>
            <div id="collage-status" style="font-size: 10px; margin-top: 8px; color: #b72e2e;">Selected: 0/5</div>
        </div>

        <div>
            <label style="font-size: 11px;">[ Frame ]</label>
            <div class="frame-selector">
                <img src="{{ asset('frames/frame1.png') }}" class="frame-thumb" onclick="changeFrame('{{ asset('frames/frame1.png') }}', this)">
                <img src="{{ asset('frames/frame2.png') }}" class="frame-thumb" onclick="changeFrame('{{ asset('frames/frame2.png') }}', this)">
                <img src="{{ asset('frames/frame3.png') }}" class="frame-thumb" onclick="changeFrame('{{ asset('frames/frame3.png') }}', this)">
                <img src="{{ asset('frames/frame4.png') }}" class="frame-thumb" onclick="changeFrame('{{ asset('frames/frame4.png') }}', this)">
                <button class="btn-cyber" onclick="changeFrame('', null)" style="grid-column: span 2; font-size: 9px;">Remove Frame</button>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn-cyber btn-danger-cyber" onclick="triggerDelete({{ $photo->id }})">Delete Image</button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    let selectedPhotos = [];
    const originalImageHtml = document.getElementById('export-area').innerHTML;

    // --- FUNGSI FRAME ---
    function changeFrame(frameUrl, element) {
        const overlay = document.getElementById('frameOverlay');
        const thumbs = document.querySelectorAll('.frame-thumb');
        if (frameUrl) {
            overlay.style.backgroundImage = `url('${frameUrl}')`;
        } else {
            overlay.style.backgroundImage = 'none';
        }
        thumbs.forEach(t => t.classList.remove('active'));
        if (element) element.classList.add('active');
    }

    // --- FUNGSI COLLAGE ---
    function toggleCollagePhoto(id, url) {
        const thumb = document.getElementById(`thumb-${id}`);
        const index = selectedPhotos.findIndex(p => p.id === id);

        if (index > -1) {
            selectedPhotos.splice(index, 1);
            thumb.classList.remove('selected');
        } else {
            if (selectedPhotos.length >= 5) {
                alert("MAX_CAPACITY: 5 Photos Only");
                return;
            }
            selectedPhotos.push({id, url});
            thumb.classList.add('selected');
        }
        renderCollage();
    }

    function renderCollage() {
        const area = document.getElementById('export-area');
        const status = document.getElementById('collage-status');
        status.innerText = `SELECTED: ${selectedPhotos.length}/5`;

        if (selectedPhotos.length < 1) {
            area.innerHTML = originalImageHtml;
            return;
        }

        let gridClass = `collage-display-grid`;
        let gridStyles = `display: grid; gap: 5px; width: 500px; height: 500px;`;
        
        // Atur Grid Template berdasarkan jumlah
        const count = selectedPhotos.length;
        let template = "";
        if (count === 1) template = "grid-template-columns: 1fr;";
        if (count === 2) template = "grid-template-columns: 1fr 1fr;";
        if (count === 3) template = "grid-template-columns: 1fr 1fr 1fr;";
        if (count === 4) template = "grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr;";
        if (count === 5) template = "grid-template-columns: 1fr 1fr 1fr; grid-template-rows: 1fr 1fr;";

        const imagesHtml = selectedPhotos.map(p => 
            `<img src="${p.url}" style="width:100%; height:100%; object-fit:cover;">`
        ).join('');

        area.innerHTML = `
            <div style="${gridStyles} ${template}">
                ${imagesHtml}
            </div>
            <div id="frameOverlay" class="frame-overlay"></div>
        `;
    }

    // --- FUNGSI SAVE ---
    async function saveChanges() {
        const applyBtn = document.getElementById('applyBtn');
        const exportArea = document.getElementById('export-area');
        
        applyBtn.innerText = 'UPLOADING...';
        applyBtn.disabled = true;

        try {
            const canvas = await html2canvas(exportArea, {
                useCORS: true,
                scale: 2,
                backgroundColor: null
            });
            
            const imageData = canvas.toDataURL('image/png');

            const response = await fetch("{{ route('photos.update', $photo->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ image: imageData })
            });

            const result = await response.json();
            if (result.success) {
                alert('SUCCESS: Target Updated');
                window.location.href = '/gallery';
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error(error);
            alert('CRITICAL_ERROR: ' + error.message);
            applyBtn.innerText = 'APPLY CHANGES';
            applyBtn.disabled = false;
        }
    }

    // --- FUNGSI DELETE ---
    async function triggerDelete(id) {
        if (!confirm('ACCESS_DENIED: PERMANENTLY DELETE DATA?')) return;
        try {
            const res = await fetch(`/photos/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) window.location.href = '/gallery';
        } catch (err) {
            console.error('Error:', err);
        }
    }
</script>
@endpush
@endsection