@extends('layouts.admin')
@section('title', 'Editar Imóvel')
@section('content')
<h1 class="h3 mb-4">Editar Imóvel</h1>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Título *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">País *</label>
                    <select name="country_id" id="country_id" class="form-select" required>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ old('country_id', $property->country_id) == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cidade *</label>
                    <select name="city_id" id="city_id" class="form-select" required>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ old('city_id', $property->city_id) == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $property->address) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $property->latitude) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $property->longitude) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Moeda *</label>
                    <select name="currency" id="currency" class="form-select" required>
                        <option value="BRL" {{ old('currency', $property->currency) == 'BRL' ? 'selected' : '' }}>BRL (R$)</option>
                        <option value="USD" {{ old('currency', $property->currency) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR" {{ old('currency', $property->currency) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço *</label>
                    <div class="input-group">
                        <span class="input-group-text" id="currency-symbol">
                            @if(old('currency', $property->currency) == 'BRL')
                                R$
                            @elseif(old('currency', $property->currency) == 'EUR')
                                €
                            @else
                                $
                            @endif
                        </span>
                        <input type="text" id="price" name="price" class="form-control price-input-admin" value="{{ number_format(old('price', $property->price), 2, ',', '.') }}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quartos</label>
                    <input type="number" name="bedrooms" class="form-control" value="{{ old('bedrooms', $property->bedrooms) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Banheiros</label>
                    <input type="number" name="bathrooms" class="form-control" value="{{ old('bathrooms', $property->bathrooms) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Área (m²)</label>
                    <input type="number" step="0.01" name="area_m2" class="form-control" value="{{ old('area_m2', $property->area_m2) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Disponível</option>
                        <option value="reserved" {{ old('status', $property->status) == 'reserved' ? 'selected' : '' }}>Reservado</option>
                        <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Vendido</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de Publicação</label>
                    <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $property->published_at ? $property->published_at->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="highlight" class="form-check-input" id="highlight" {{ old('highlight', $property->highlight) ? 'checked' : '' }}>
                        <label class="form-check-label" for="highlight">Destacar</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Descrição</label>
                    <textarea name="description" class="form-control" rows="5">{{ old('description', $property->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">URL do Vídeo</label>
                    <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $property->video_url) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link Financiamento (EUA)</label>
                    <input type="url" name="financing_link_us" class="form-control" value="{{ old('financing_link_us', $property->financing_link_us) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Imagens</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Currency symbol update
const currencySelect = document.getElementById('currency');
const currencySymbol = document.getElementById('currency-symbol');
const priceInput = document.getElementById('price');

const currencySymbols = {
    'BRL': 'R$',
    'USD': '$',
    'EUR': '€'
};

currencySelect.addEventListener('change', function() {
    currencySymbol.textContent = currencySymbols[this.value];
});

// Price formatting
priceInput.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value) {
        // Format with thousand separators and decimals
        let formatted = (parseInt(value) / 100).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        e.target.value = formatted;
    }
});

// Before submit, convert to decimal format
priceInput.closest('form').addEventListener('submit', function(e) {
    let rawValue = priceInput.value.replace(/\./g, '').replace(',', '.');
    priceInput.value = rawValue;
});
</script>
@endpush
