<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Country;
use App\Models\City;
use App\Models\Setting;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@shamiamendes.com',
            'password' => Hash::make('admin123'),
        ]);

        // Create countries
        $brasil = Country::create([
            'name' => 'Brasil',
            'slug' => 'brasil',
        ]);

        $portugal = Country::create([
            'name' => 'Portugal',
            'slug' => 'portugal',
        ]);

        $eua = Country::create([
            'name' => 'Estados Unidos',
            'slug' => 'estados-unidos',
        ]);

        // Create cities for Brasil
        City::create(['country_id' => $brasil->id, 'name' => 'São Paulo', 'slug' => 'sao-paulo']);
        City::create(['country_id' => $brasil->id, 'name' => 'Rio de Janeiro', 'slug' => 'rio-de-janeiro']);

        // Create cities for Portugal
        City::create(['country_id' => $portugal->id, 'name' => 'Lisboa', 'slug' => 'lisboa']);
        City::create(['country_id' => $portugal->id, 'name' => 'Porto', 'slug' => 'porto']);

        // Create cities for Estados Unidos
        City::create(['country_id' => $eua->id, 'name' => 'Orlando', 'slug' => 'orlando']);
        City::create(['country_id' => $eua->id, 'name' => 'Miami', 'slug' => 'miami']);

        // Create default settings
        Setting::create([
            'color_primary' => '#12395D',
            'color_secondary' => '#C0C0C0',
            'whatsapp' => '5511999999999',
            'logo' => '/images/logo-black.png',
            'email' => 'contato@shamiamendes.com',
            'address' => 'Brasil • Portugal • Estados Unidos',
            'texts' => [
                'hero_title' => 'Imóveis especiais',
                'hero_subtitle' => 'Brasil • Portugal • Estados Unidos — consultoria completa e financiamento internacional.',
                'about_title' => 'Shâmia Mendes Consultoria Imobiliária',
                'about_subtitle' => 'Consultoria Imobiliária Internacional',
                'about_text' => 'Atuação no Brasil, Portugal e Estados Unidos. Seu sonho, nossa busca. Encontramos o imóvel perfeito para o seu momento de vida, seja para morar, investir ou veranear.',
            ],
            'social_links' => [
                'instagram' => 'https://instagram.com/shamiamendes',
                'facebook' => 'https://facebook.com/shamiamendes',
                'linkedin' => 'https://linkedin.com/in/shamiamendes',
            ],
        ]);

        // Create sample services
        Service::create([
            'title' => 'Quero Comprar',
            'description' => 'Encontre o imóvel dos seus sonhos com nossa consultoria especializada. Atuamos no Brasil, Portugal e Estados Unidos.',
            'icon' => 'bi-house-door',
            'order' => 1,
            'active' => true,
        ]);

        Service::create([
            'title' => 'Quero Vender',
            'description' => 'Venda seu imóvel com segurança e agilidade. Cuidamos de todo o processo para você.',
            'icon' => 'bi-cash-coin',
            'order' => 2,
            'active' => true,
        ]);
    }
}
