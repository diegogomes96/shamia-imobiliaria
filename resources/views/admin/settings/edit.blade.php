@extends('layouts.admin')

@section('title', 'Configurações')

@section('content')
<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Configurações do Site</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <h6 class="border-bottom pb-2 mb-3">Cores do Site</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color_primary" class="form-label">Cor Primária <span class="text-danger">*</span></label>
                                <input type="color" class="form-control form-control-color @error('color_primary') is-invalid @enderror" 
                                       id="color_primary" name="color_primary" 
                                       value="{{ old('color_primary', $setting->color_primary) }}" required>
                                @error('color_primary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Cor principal do site (azul marinho #12395D)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color_secondary" class="form-label">Cor Secundária <span class="text-danger">*</span></label>
                                <input type="color" class="form-control form-control-color @error('color_secondary') is-invalid @enderror" 
                                       id="color_secondary" name="color_secondary" 
                                       value="{{ old('color_secondary', $setting->color_secondary) }}" required>
                                @error('color_secondary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Cor secundária do site (prata #C0C0C0)</small>
                            </div>
                        </div>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3 mt-4">Informações de Contato</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" 
                                       id="whatsapp" name="whatsapp" 
                                       value="{{ old('whatsapp', $setting->whatsapp) }}" 
                                       placeholder="+55 11 99999-9999">
                                @error('whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Número com código do país. Exemplo: +55 11 99999-9999
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" 
                                       value="{{ old('email', $setting->email) }}" 
                                       placeholder="contato@shamiamendes.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Endereço</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" 
                               id="address" name="address" 
                               value="{{ old('address', $setting->address) }}" 
                               placeholder="Rua Exemplo, 123 - São Paulo, SP">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h6 class="border-bottom pb-2 mb-3 mt-4">Logo</h6>

                    <div class="mb-3">
                        <label for="logo" class="form-label">Upload de Logo</label>
                        @if($setting->logo)
                            <div class="mb-2">
                                <img src="{{ Storage::url($setting->logo) }}" alt="Logo atual" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" accept="image/*">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Formatos aceitos: JPG, PNG, SVG. Tamanho máximo: 2MB
                        </small>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3 mt-4">Redes Sociais</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="facebook" class="form-label">Facebook</label>
                                <input type="url" class="form-control" id="facebook" 
                                       name="social_links[facebook]" 
                                       value="{{ old('social_links.facebook', $setting->social_links['facebook'] ?? '') }}" 
                                       placeholder="https://facebook.com/shamiamendes">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="instagram" class="form-label">Instagram</label>
                                <input type="url" class="form-control" id="instagram" 
                                       name="social_links[instagram]" 
                                       value="{{ old('social_links.instagram', $setting->social_links['instagram'] ?? '') }}" 
                                       placeholder="https://instagram.com/shamiamendes">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="linkedin" class="form-label">LinkedIn</label>
                                <input type="url" class="form-control" id="linkedin" 
                                       name="social_links[linkedin]" 
                                       value="{{ old('social_links.linkedin', $setting->social_links['linkedin'] ?? '') }}" 
                                       placeholder="https://linkedin.com/in/shamiamendes">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="youtube" class="form-label">YouTube</label>
                                <input type="url" class="form-control" id="youtube" 
                                       name="social_links[youtube]" 
                                       value="{{ old('social_links.youtube', $setting->social_links['youtube'] ?? '') }}" 
                                       placeholder="https://youtube.com/@shamiamendes">
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle"></i> 
                        Estas configurações afetam todo o site público. O WhatsApp será usado nos botões de contato.
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Salvar Configurações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

