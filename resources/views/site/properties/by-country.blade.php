@extends('layouts.site')

@section('title', 'Imóveis em ' . $country->name)

@section('content')
<div style="padding-top: 100px;"></div>
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4 mb-2">Imóveis em {{ $country->name }}</h1>
            <p class="text-muted">{{ $properties->total() }} imóveis disponíveis</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('site.properties.by-country', $country->slug) }}">
                <div class="row g-3">
                    <!-- Cidade -->
                    <div class="col-md-3">
                        <label class="form-label">Cidade</label>
                        <select name="city_id" class="form-select">
                            <option value="">Todas as cidades</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Preço Mínimo -->
                    <div class="col-md-2">
                        <label class="form-label">Preço Mínimo</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                @if($country->slug == 'brasil')
                                    R$
                                @elseif($country->slug == 'portugal')
                                    €
                                @else
                                    $
                                @endif
                            </span>
                            <input type="text" name="min_price" class="form-control price-input" placeholder="0" value="{{ request('min_price') }}">
                        </div>
                    </div>

                    <!-- Preço Máximo -->
                    <div class="col-md-2">
                        <label class="form-label">Preço Máximo</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                @if($country->slug == 'brasil')
                                    R$
                                @elseif($country->slug == 'portugal')
                                    €
                                @else
                                    $
                                @endif
                            </span>
                            <input type="text" name="max_price" class="form-control price-input" placeholder="Sem limite" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <!-- Quartos -->
                    <div class="col-md-2">
                        <label class="form-label">Quartos (mín)</label>
                        <select name="bedrooms" class="form-select">
                            <option value="">Qualquer</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ request('bedrooms') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Banheiros -->
                    <div class="col-md-2">
                        <label class="form-label">Banheiros (mín)</label>
                        <select name="bathrooms" class="form-select">
                            <option value="">Qualquer</option>
                            @for($i = 1; $i <= 4; $i++)
                                <option value="{{ $i }}" {{ request('bathrooms') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Área Mínima -->
                    <div class="col-md-2">
                        <label class="form-label">Área Mín (m²)</label>
                        <input type="number" name="min_area" class="form-control" placeholder="0" value="{{ request('min_area') }}">
                    </div>

                    <!-- Status -->
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Todos</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reservado</option>
                            <option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>Vendido</option>
                        </select>
                    </div>

                    <!-- Botões -->
                    <div class="col-md-8 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                        <a href="{{ route('site.properties.by-country', $country->slug) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Limpar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Listagem de Imóveis -->
    @if($properties->count() > 0)
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm property-card">
                        <!-- Imagem -->
                        <div class="position-relative">
                            @if($property->images->count() > 0)
                                <img src="{{ Storage::url($property->images->first()->path) }}" 
                                     class="card-img-top" 
                                     alt="{{ $property->title }}"
                                     style="height: 250px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x250?text=Sem+Imagem" 
                                     class="card-img-top" 
                                     alt="Sem imagem"
                                     style="height: 250px; object-fit: cover;">
                            @endif

                            <!-- Badges -->
                            <div class="position-absolute top-0 start-0 m-2">
                                @if($property->highlight)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill"></i> Destaque
                                    </span>
                                @endif
                                @if($property->status == 'sold')
                                    <span class="badge bg-danger">Vendido</span>
                                @elseif($property->status == 'reserved')
                                    <span class="badge bg-info">Reservado</span>
                                @else
                                    <span class="badge bg-success">Disponível</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title">{{ $property->title }}</h5>
                            
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt"></i> {{ $property->city->name }}, {{ $property->country->name }}
                            </p>

                            <h4 class="text-primary mb-3">
                                {{ $property->currency }} {{ number_format($property->price, 2, ',', '.') }}
                            </h4>

                            <div class="d-flex justify-content-between text-muted small mb-3">
                                @if($property->area_m2)
                                    <span><i class="bi bi-rulers"></i> {{ number_format($property->area_m2, 0) }} m²</span>
                                @endif
                                @if($property->bedrooms)
                                    <span><i class="bi bi-door-closed"></i> {{ $property->bedrooms }} quartos</span>
                                @endif
                                @if($property->bathrooms)
                                    <span><i class="bi bi-droplet"></i> {{ $property->bathrooms }} banheiros</span>
                                @endif
                            </div>

                            <a href="{{ route('site.properties.show', $property->slug) }}" class="btn btn-outline-primary w-100">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="mt-5">
            {{ $properties->appends(request()->query())->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Nenhum imóvel encontrado com os filtros selecionados.
        </div>
    @endif
</div>

<style>
.property-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Format price inputs with thousand separators
    const priceInputs = document.querySelectorAll('.price-input');
    
    priceInputs.forEach(input => {
        // Format on load if has value
        if (input.value) {
            input.value = formatNumber(input.value);
        }
        
        // Format while typing
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
            e.target.value = formatNumber(value);
        });
        
        // Remove formatting before submit to send clean number
        input.closest('form').addEventListener('submit', function() {
            priceInputs.forEach(inp => {
                inp.value = inp.value.replace(/\D/g, '');
            });
        });
    });
    
    function formatNumber(value) {
        if (!value) return '';
        return parseInt(value).toLocaleString('pt-BR');
    }
});
</script>
@endsection

