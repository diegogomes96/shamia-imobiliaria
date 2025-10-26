@extends('layouts.site')

@section('title', 'Financiamento EUA - Shâmia Mendes')

@section('content')
<div style="padding-top: 80px;"></div>

<section class="py-5" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);">
    <div class="container text-white text-center">
        <h1 class="display-4 fw-bold mb-3">Financie seu imóvel nos EUA</h1>
        <p class="lead">LTV até 70% • Prazo até 30 anos • Taxas competitivas</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="mb-4">Simule agora</h2>
                        
                        <form action="{{ route('financing.simulate') }}" method="POST">
                            @csrf
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Seu nome *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">E-mail *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">WhatsApp *</label>
                                    <div class="input-group">
                                        <select name="phone_country" class="form-select" style="max-width: 120px;">
                                            <option value="+55" selected>🇧🇷 +55</option>
                                            <option value="+1">🇺🇸 +1</option>
                                        </select>
                                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="11 99999-9999" required>
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Valor do imóvel (USD)</label>
                                    <input type="text" name="desired_price_usd_display" id="desired_price_usd_display" class="form-control @error('desired_price_usd') is-invalid @enderror" placeholder="USD 0.00">
                                    <input type="hidden" name="desired_price_usd" id="desired_price_usd" value="{{ old('desired_price_usd') }}">
                                    @error('desired_price_usd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Renda anual (USD)</label>
                                    <input type="text" name="income_usd_display" id="income_usd_display" class="form-control @error('income_usd') is-invalid @enderror" placeholder="USD 0.00">
                                    <input type="hidden" name="income_usd" id="income_usd" value="{{ old('income_usd') }}">
                                    @error('income_usd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Entrada (USD)</label>
                                    <input type="text" name="down_payment_usd_display" id="down_payment_usd_display" class="form-control @error('down_payment_usd') is-invalid @enderror" placeholder="USD 0.00">
                                    <input type="hidden" name="down_payment_usd" id="down_payment_usd" value="{{ old('down_payment_usd') }}">
                                    @error('down_payment_usd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Cidade/Estado (EUA)</label>
                                    <input type="text" name="city_state_us" class="form-control @error('city_state_us') is-invalid @enderror" value="{{ old('city_state_us') }}" placeholder="Ex: Orlando, FL">
                                    @error('city_state_us')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Cidadania</label>
                                    <input type="text" name="citizenship" class="form-control @error('citizenship') is-invalid @enderror" value="{{ old('citizenship') }}" placeholder="Ex: Brasileira">
                                    @error('citizenship')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Mensagem adicional</label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-send"></i> Enviar simulação
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Cards -->
                <div class="row g-4 mt-4">
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="bi bi-percent display-4 text-primary mb-3"></i>
                                <h5>LTV até 70%</h5>
                                <p class="text-muted">Financie até 70% do valor do imóvel</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="bi bi-calendar-range display-4 text-primary mb-3"></i>
                                <h5>Prazo até 30 anos</h5>
                                <p class="text-muted">Parcelas que cabem no seu bolso</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="bi bi-graph-up display-4 text-primary mb-3"></i>
                                <h5>Taxas competitivas</h5>
                                <p class="text-muted">As melhores condições do mercado</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Máscara de dinheiro USD - Versão Corrigida
function formatCurrencyDisplay(value) {
    if (!value) return '';
    
    // Remove tudo exceto números
    let number = value.replace(/\D/g, '');
    
    if (!number) return '';
    
    // Converte para número e divide por 100 para ter centavos
    let num = parseFloat(number) / 100;
    
    // Formata com separadores de milhar e 2 casas decimais
    return 'USD ' + num.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function setupCurrencyInput(displayId, hiddenId) {
    const displayInput = document.getElementById(displayId);
    const hiddenInput = document.getElementById(hiddenId);
    
    if (!displayInput || !hiddenInput) return;
    
    displayInput.addEventListener('input', function(e) {
        let value = e.target.value;
        
        // Remove tudo exceto números
        let cleanValue = value.replace(/\D/g, '');
        
        if (!cleanValue) {
            displayInput.value = '';
            hiddenInput.value = '';
            return;
        }
        
        // Calcula o valor real (divide por 100)
        let realValue = (parseFloat(cleanValue) / 100).toFixed(2);
        
        // Atualiza o campo hidden com o valor numérico
        hiddenInput.value = realValue;
        
        // Formata e exibe
        displayInput.value = formatCurrencyDisplay(cleanValue);
    });
    
    displayInput.addEventListener('focus', function(e) {
        // Remove o prefixo USD ao focar para facilitar edição
        if (e.target.value.startsWith('USD ')) {
            let numValue = hiddenInput.value;
            if (numValue) {
                // Converte de volta para centavos para exibição
                let cents = Math.round(parseFloat(numValue) * 100).toString();
                e.target.value = formatCurrencyDisplay(cents);
            }
        }
    });
    
    displayInput.addEventListener('blur', function(e) {
        if (!e.target.value || e.target.value === 'USD 0.00') {
            e.target.value = '';
            hiddenInput.value = '';
        }
    });
}

// Aplica máscara nos campos de moeda
setupCurrencyInput('desired_price_usd_display', 'desired_price_usd');
setupCurrencyInput('income_usd_display', 'income_usd');
setupCurrencyInput('down_payment_usd_display', 'down_payment_usd');
</script>
@endpush

