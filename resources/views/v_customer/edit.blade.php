@extends('v_layouts.app')
@section('content')
<!-- template -->

<div class="row">
    <div class="col-md-12">
        <div class="billing-details cozy-profile-page">
            <div class="section-title">
                <h3 class="title"> {{$judul}} </h3>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- msgError -->
                    @if(session()->has('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>{{ session('success') }}</strong>
                    </div>
                    @endif
                    <!-- end msgError -->
                    <!-- msgError -->
                    @if(session()->has('msgError'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>{{ session('msgError') }}</strong>
                    </div>
                    @endif
                    <!-- end msgError -->
                    <div id="historyAlert" class="alert alert-success alert-dismissible fade" role="alert" style="display:none; margin-top:15px;">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <span id="historyAlertText"></span>
                    </div>
                </div>
                <form action="{{ route('customer.update', $edit->user->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf

                    <div class="col-md-4">
                        <div class="card shadow-sm border-light mb-4">
                            <div class="card-body">
                                <h4 class="card-title">Foto Profil</h4>
                                <p class="card-text text-muted">Unggah dan potong foto profil Anda agar tampil rapi.</p>
                                <div class="form-group">
                                    @if ($edit->foto)
                                    <img src="{{ asset('storage/img-customer/' . $edit->user->foto) }}" class="foto-preview rounded mb-3" width="100%">
                                    @else
                                    <img src="{{ asset('storage/img-user/img-default.jpg') }}" class="foto-preview rounded mb-3" width="100%">
                                    @endif
                                    <input type="file" name="foto" id="fotoInput" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()">
                                    <div style="margin-top:10px; display:flex; gap:8px; flex-wrap: wrap;">
                                        <button type="button" id="undoCropBtn" class="btn btn-default" style="display:none;">Undo Crop</button>
                                        <button type="button" id="redoCropBtn" class="btn btn-default" style="display:none;">Redo Crop</button>
                                        <button type="button" id="clearHistoryBtn" class="btn btn-warning" style="display:none;">Clear Saved History</button>
                                    </div>
                                    @error('foto')
                                    <div class="invalid-feedback alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card shadow-sm border-light mb-4">
                            <div class="card-body">
                                <h4 class="card-title">Profil</h4>
                                <p class="card-text text-muted">Informasi nama, email, dan nomor telepon Anda.</p>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" value="{{ old('nama', $edit->user->nama) }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan Nama">
                                    @error('nama')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="{{ old('email', $edit->user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                                    @error('email')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>HP</label>
                                    <input type="text" onkeypress="return hanyaAngka(event)" name="hp" value="{{ old('hp', $edit->user->hp) }}" class="form-control @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP">
                                    @error('hp')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card shadow-sm border-light mb-4">
                            <div class="card-body">
                                <h4 class="card-title">Alamat</h4>
                                <p class="card-text text-muted">Simpan alamat dan kode pos untuk pengiriman.</p>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="4">{{ old('alamat',$edit->alamat) }}</textarea>
                                    @error('alamat')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Kode Pos</label>
                                    <input type="text" name="pos" value="{{ old('pos', $edit->pos) }}" class="form-control @error('pos') is-invalid @enderror" placeholder="Masukkan Kode Pos">
                                    @error('pos')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="col-md-12">
                        <br>
                        <div class="pull-left">
                            <button type="submit" class="primary-btn">Simpan</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
</div>

<!-- end template-->
<!-- Crop & preview scripts (includes Cropper.js via CDN) -->
<!-- Modal for cropping -->
<div id="cropModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Potong Foto Profil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div style="max-width:100%;">
          <img id="crop-image" style="max-width:100%; display:block; margin:0 auto;" src="" alt="Crop">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" id="cropUseBtn" class="btn btn-primary">Crop & Gunakan</button>
      </div>
    </div>
  </div>
</div>

<!-- Cropper.js CSS/JS -->
<link  href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
let cropper = null;
let croppedBlob = null;
const TARGET_WIDTH = 385;
const TARGET_HEIGHT = 400;
const MAX_HISTORY = 5;
let cropHistory = []; // stack of previous { blob, dataUrl, url }
let redoHistory = []; // stack for redo
let originalPreviewSrc = null;
let currentObjectUrl = null;
const STORAGE_KEY = 'profileCropHistory_{{ Auth::id() }}';

function saveHistoryToStorage() {
    try {
        // only store dataUrl items to avoid binary in localStorage
        const serial = cropHistory.map(item => ({ dataUrl: item.dataUrl || null }));
        localStorage.setItem(STORAGE_KEY, JSON.stringify(serial));
    } catch(e) { console.warn('saveHistory failed', e); }
}

function loadHistoryFromStorage() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) return;
        const arr = JSON.parse(raw);
        cropHistory = arr.map(a => ({ blob: null, dataUrl: a.dataUrl || null, url: a.dataUrl || null }));
    } catch(e) { console.warn('loadHistory failed', e); }
}

function trimHistory() {
    while (cropHistory.length > MAX_HISTORY) cropHistory.shift();
}

function clearStoredHistory() {
    try { localStorage.removeItem(STORAGE_KEY); } catch(e){}
}

function showHistoryAlert(message) {
    const toast = document.getElementById('historyToast');
    const toastText = document.getElementById('historyToastText');
    if (!toast || !toastText) return;
    toastText.textContent = message;
    toast.style.display = 'block';
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
        toast.style.display = 'none';
    }, 3200);
}

function previewFoto(){
    const input = document.querySelector('input[name="foto"]');
    if (!input || !input.files || !input.files[0]) return;
    // new selection: clear redo history and previous in-memory history
    cropHistory = [];
    redoHistory = [];
    croppedBlob = null;
    if (currentObjectUrl) { try { URL.revokeObjectURL(currentObjectUrl); } catch(e){} currentObjectUrl = null; }
    document.getElementById('undoCropBtn').style.display = 'none';
    document.getElementById('redoCropBtn').style.display = 'none';
    // clear persisted history because new file selection starts a new session
    clearStoredHistory();
    const file = input.files[0];
    if (!file.type.match('image.*')) return;

    const reader = new FileReader();
    reader.onload = function(e){
        // show modal with cropper
        const img = document.getElementById('crop-image');
        img.src = e.target.result;
        $('#cropModal').modal('show');
        // init cropper after modal shown
        $('#cropModal').on('shown.bs.modal', function () {
            if (cropper) { cropper.destroy(); cropper = null; }
            cropper = new Cropper(img, {
                aspectRatio: TARGET_WIDTH / TARGET_HEIGHT,
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
                background: false,
            });
        });
        // destroy cropper when modal hidden to avoid duplicates
        $('#cropModal').on('hidden.bs.modal', function () {
            if (cropper) { cropper.destroy(); cropper = null; }
            // unbind events to prevent stacking handlers
            $('#cropModal').off('shown.bs.modal hidden.bs.modal');
        });
    }
    reader.readAsDataURL(file);
}

document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('cropUseBtn').addEventListener('click', function(){
        if (!cropper) return;
        const canvas = cropper.getCroppedCanvas({ width: TARGET_WIDTH, height: TARGET_HEIGHT });
        canvas.toBlob(function(blob){
            const preview = document.querySelector('.foto-preview');
            // push previous state to history
            if (!originalPreviewSrc) {
                originalPreviewSrc = preview ? preview.src : null;
            }
            // get dataUrl for storage and quick preview
            const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
            const prevState = { blob: croppedBlob, dataUrl: dataUrl, url: preview ? preview.src : null };
            cropHistory.push(prevState);
            // trim history
            trimHistory();
            // persist history
            saveHistoryToStorage();
            // new action clears redo stack
            redoHistory = [];
            // create object URL for new blob and set as preview
            if (currentObjectUrl) { try { URL.revokeObjectURL(currentObjectUrl); } catch(e){} }
            currentObjectUrl = URL.createObjectURL(blob);
            croppedBlob = blob;
            if (preview) {
                preview.src = currentObjectUrl;
            }
            // show undo button
            const undoBtn = document.getElementById('undoCropBtn');
            if (undoBtn) undoBtn.style.display = cropHistory.length ? 'inline-block' : 'none';
            // hide redo button because redo stack cleared
            const redoBtn = document.getElementById('redoCropBtn');
            if (redoBtn) redoBtn.style.display = 'none';
            // hide modal
            $('#cropModal').modal('hide');
        }, 'image/jpeg', 0.92);
    });

    // Undo button handler
    const undoBtn = document.getElementById('undoCropBtn');
    if (undoBtn) {
        undoBtn.addEventListener('click', function(){
            if (!cropHistory.length) return;
            const last = cropHistory.pop();
            const preview = document.querySelector('.foto-preview');
            // push current state to redo stack
            const currentState = { blob: croppedBlob, dataUrl: preview && preview.src && preview.src.indexOf('data:')===0 ? preview.src : null, url: preview ? preview.src : null };
            redoHistory.push(currentState);
            // revoke current object URL
            if (currentObjectUrl) { try { URL.revokeObjectURL(currentObjectUrl); } catch(e){} currentObjectUrl = null; }
            if (last && last.blob) {
                // restore blob
                croppedBlob = last.blob;
                const restoredUrl = URL.createObjectURL(last.blob);
                currentObjectUrl = restoredUrl;
                if (preview) preview.src = restoredUrl;
            } else {
                // restore original preview (no cropped blob)
                croppedBlob = null;
                if (preview) preview.src = last && last.url ? last.url : (originalPreviewSrc || preview.src);
                // clear file input so submission will use original file if present
                const input = document.getElementById('fotoInput');
                if (input) input.value = '';
            }
            // persist updated history
            saveHistoryToStorage();
            undoBtn.style.display = cropHistory.length ? 'inline-block' : 'none';
            const redoBtn = document.getElementById('redoCropBtn');
            if (redoBtn) redoBtn.style.display = redoHistory.length ? 'inline-block' : 'none';
        });
    }

    // Redo button handler
    const redoBtn = document.getElementById('redoCropBtn');
    if (redoBtn) {
        redoBtn.addEventListener('click', function(){
            if (!redoHistory.length) return;
            const next = redoHistory.pop();
            const preview = document.querySelector('.foto-preview');
            // push current state to undo stack
            const currentState = { blob: croppedBlob, dataUrl: preview && preview.src && preview.src.indexOf('data:')===0 ? preview.src : null, url: preview ? preview.src : null };
            cropHistory.push(currentState);
            // revoke current object URL
            if (currentObjectUrl) { try { URL.revokeObjectURL(currentObjectUrl); } catch(e){} currentObjectUrl = null; }
            if (next && next.blob) {
                croppedBlob = next.blob;
                const nextUrl = URL.createObjectURL(next.blob);
                currentObjectUrl = nextUrl;
                if (preview) preview.src = nextUrl;
            } else {
                croppedBlob = null;
                if (preview) preview.src = next && next.url ? next.url : (originalPreviewSrc || preview.src);
            }
            // persist updated history
            trimHistory();
            saveHistoryToStorage();
            // update buttons
            undoBtn.style.display = cropHistory.length ? 'inline-block' : 'none';
            redoBtn.style.display = redoHistory.length ? 'inline-block' : 'none';
        });
    }

    // on load, read stored history and update undo button visibility
    loadHistoryFromStorage();
    const undoBtnInit = document.getElementById('undoCropBtn');
    const redoBtnInit = document.getElementById('redoCropBtn');
    if (undoBtnInit) undoBtnInit.style.display = cropHistory.length ? 'inline-block' : 'none';
    if (redoBtnInit) redoBtnInit.style.display = redoHistory.length ? 'inline-block' : 'none';
    const clearBtnInit = document.getElementById('clearHistoryBtn');
    if (clearBtnInit) clearBtnInit.style.display = cropHistory.length ? 'inline-block' : 'none';

    // Clear Saved History button handler
    const clearBtn = document.getElementById('clearHistoryBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', function(){
            if (!confirm('Hapus history crop yang tersimpan? Tindakan ini tidak dapat dibatalkan.')) return;
            // clear storage and in-memory stacks
            clearStoredHistory();
            cropHistory = [];
            redoHistory = [];
            // revoke object url and restore original preview
            if (currentObjectUrl) { try { URL.revokeObjectURL(currentObjectUrl); } catch(e){} currentObjectUrl = null; }
            const preview = document.querySelector('.foto-preview');
            if (preview && originalPreviewSrc) preview.src = originalPreviewSrc;
            // reset file input
            const input = document.getElementById('fotoInput'); if (input) input.value = '';
            // update buttons
            if (undoBtnInit) undoBtnInit.style.display = 'none';
            if (redoBtnInit) redoBtnInit.style.display = 'none';
            clearBtn.style.display = 'none';
+                    showHistoryAlert('History crop tersimpan telah dihapus.');

            // send via fetch
            fetch(action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            }).then(function(resp){
                if (resp.ok) {
                    // reload to show success message from server redirect
                    window.location.reload();
                } else {
                    resp.text().then(t=>{ alert('Terjadi kesalahan: ' + resp.status); console.error(t); });
                }
            }).catch(function(err){
                console.error(err);
                alert('Gagal mengirim data, silakan coba lagi.');
            });
        });
    }
});
</script>

@endsection