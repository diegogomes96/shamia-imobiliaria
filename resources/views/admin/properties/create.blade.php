@extends('layouts.admin')
@section('title', 'Novo Imóvel')
@section('content')
<h1 class="h3 mb-4">Novo Imóvel</h1>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Título *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">País *</label>
                    <select name="country_id" id="country_id" class="form-select" required>
                        <option value="">Selecione um país</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cidade *</label>
                    <select name="city_id" id="city_id" class="form-select" required>
                        <option value="">Selecione um país primeiro</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="address" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Moeda *</label>
                    <select name="currency" id="currency" class="form-select" required>
                        <option value="BRL">BRL (R$)</option>
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço *</label>
                    <div class="input-group">
                        <span class="input-group-text" id="currency-symbol">R$</span>
                        <input type="text" id="price" name="price" class="form-control price-input-admin" required>
                        <input type="hidden" id="price_raw" name="price_raw">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quartos</label>
                    <input type="number" name="bedrooms" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Banheiros</label>
                    <input type="number" name="bathrooms" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Área (m²)</label>
                    <input type="number" step="0.01" name="area_m2" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="available">Disponível</option>
                        <option value="reserved">Reservado</option>
                        <option value="sold">Vendido</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de Publicação</label>
                    <input type="datetime-local" name="published_at" class="form-control">
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="highlight" class="form-check-input" id="highlight">
                        <label class="form-check-label" for="highlight">Destacar</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Descrição</label>
                    <textarea name="description" class="form-control" rows="5"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">URL do Vídeo</label>
                    <input type="url" name="video_url" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link Financiamento (EUA)</label>
                    <input type="url" name="financing_link_us" class="form-control">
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

// City loading
document.getElementById('country_id').addEventListener('change', function() {
    const countryId = this.value;
    const citySelect = document.getElementById('city_id');
    
    // Limpar opções
    citySelect.innerHTML = '<option value="">Carregando...</option>';
    
    if (!countryId) {
        citySelect.innerHTML = '<option value="">Selecione um país primeiro</option>';
        return;
    }
    
    // Buscar cidades do país
    fetch(`/admin/api/cities/${countryId}`)
        .then(response => response.json())
        .then(cities => {
            citySelect.innerHTML = '<option value="">Selecione uma cidade</option>';
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erro ao carregar cidades:', error);
            citySelect.innerHTML = '<option value="">Erro ao carregar cidades</option>';
        });
});
</script>
@endpush
