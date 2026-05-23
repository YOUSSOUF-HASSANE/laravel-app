@extends('layouts.app')

@section('title', 'Modifier Produit — CHAD PRID')

@push('styles')
<style>
    .upload-zone {
        border: 2px dashed rgba(255,215,0,0.3);
        border-radius: 4px; padding: 2rem; text-align: center;
        cursor: pointer; transition: all 0.3s ease;
        background: rgba(255,215,0,0.02); position: relative;
    }
    .upload-zone:hover, .upload-zone.dragover { border-color: var(--gold); background: rgba(255,215,0,0.06); }
    .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .preview-img { max-height: 200px; border-radius: 4px; border: 1px solid rgba(255,215,0,0.2); object-fit: cover; width: 100%; }
    .invalid-feedback { color: #ff6b6b; font-size: 0.8rem; }
    .current-img { width: 100%; max-height: 180px; object-fit: cover; border-radius: 4px; border: 1px solid rgba(255,215,0,0.2); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color:var(--gold);text-decoration:none">Produits</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">Modifier</li>
            </ol>
        </nav>
        <h1>Modifier <span>Produit</span></h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card-chad p-4">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label-chad">Nom du produit *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control-chad w-100 @error('name') is-invalid @enderror"
                               placeholder="Nom du produit">
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control-chad w-100 @error('description') is-invalid @enderror"
                                  placeholder="Description...">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Prix (MAD) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0"
                               class="form-control-chad w-100 @error('price') is-invalid @enderror">
                        @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Photo du vêtement</label>

                        @if($product->image)
                        <div class="mb-3">
                            <p style="color:rgba(255,255,255,0.4);font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:0.5rem">
                                Photo actuelle
                            </p>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="current-img">
                        </div>
                        @endif

                        <div class="upload-zone" id="uploadZone">
                            <input type="file" name="image" id="imageInput" accept="image/*">
                            <div id="uploadPlaceholder">
                                <i class="bi bi-cloud-upload" style="font-size:2rem;color:rgba(255,215,0,0.4)"></i>
                                <p style="color:rgba(255,255,255,0.5);margin:0.5rem 0 0;font-size:0.85rem">
                                    {{ $product->image ? 'Changer la photo' : 'Ajouter une photo' }}
                                </p>
                                <p style="color:rgba(255,255,255,0.3);font-size:0.75rem;margin:0.3rem 0 0">JPG, PNG, WEBP — max 2 Mo</p>
                            </div>
                            <div id="previewContainer" style="display:none">
                                <img id="previewImg" class="preview-img" src="" alt="Aperçu">
                                <p id="previewName" style="color:rgba(255,215,0,0.7);font-size:0.8rem;margin-top:0.5rem"></p>
                            </div>
                        </div>
                        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-3 justify-content-between align-items-center flex-wrap">
                        <button type="button" class="btn-outline-danger-chad"
                                onclick="if(confirm('Supprimer ce produit ?')) document.getElementById('deleteProductForm').submit()">
                            <i class="bi bi-trash me-1"></i>Supprimer
                        </button>
                        <div class="d-flex gap-3">
                            <a href="{{ route('products.index') }}" class="btn-outline-gold text-decoration-none">Annuler</a>
                            <button type="submit" class="btn-gold">
                                <i class="bi bi-check-lg me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
                <form id="deleteProductForm" action="{{ route('products.destroy', $product) }}" method="POST" style="display:none">
                    @csrf @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const imageInput = document.getElementById('imageInput');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    const previewName = document.getElementById('previewName');
    const uploadZone = document.getElementById('uploadZone');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewName.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' Ko)';
                uploadPlaceholder.style.display = 'none';
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('dragover'); });
    uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            imageInput.files = dt.files;
            imageInput.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
