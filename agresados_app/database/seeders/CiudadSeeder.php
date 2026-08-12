<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departamento;
use App\Models\Ciudad;

class CiudadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $ciudadesPorDepartamento = [
            // Alemania
            'Baviera' => ['Múnich', 'Núremberg'],
            'Berlín' => ['Berlín', 'Spandau'],
            'Hamburgo' => ['Hamburgo', 'Altona'],
            'Sajonia' => ['Dresde', 'Leipzig'],
            'Hesse' => ['Fráncfort', 'Wiesbaden'],

            // Argentina
            'Buenos Aires' => ['La Plata', 'Mar del Plata'],
            'Córdoba' => ['Córdoba', 'Río Cuarto'],
            'Santa Fe' => ['Rosario', 'Santa Fe'],
            'Mendoza' => ['Mendoza', 'San Rafael'],
            'Tucumán' => ['San Miguel de Tucumán', 'Tafí Viejo'],

            // Australia
            'Nueva Gales del Sur' => ['Sídney', 'Newcastle'],
            'Victoria' => ['Melbourne', 'Geelong'],
            'Queensland' => ['Brisbane', 'Gold Coast'],
            'Australia Occidental' => ['Perth', 'Mandurah'],
            'Tasmania' => ['Hobart', 'Launceston'],

            // Brasil
            'Sâo Paulo' => ['São Paulo', 'Campinas'],
            'Río de Janeiro' => ['Río de Janeiro', 'Niterói'],
            'Minas Gerais' => ['Belo Horizonte', 'Uberlândia'],
            'Bahía' => ['Salvador', 'Feira de Santana'],
            'Paraná' => ['Curitiba', 'Londrina'],

            // Canadá
            'Ontario' => ['Toronto', 'Ottawa'],
            'Quebec' => ['Montreal', 'Ciudad de Quebec'],
            'Colombia Británica' => ['Vancouver', 'Victoria'],
            'Alberta' => ['Calgary', 'Edmonton'],
            'Manitoba' => ['Winnipeg', 'Brandon'],

            // Chile
            'Santiago' => ['Santiago', 'Puente Alto'],
            'Valparaíso' => ['Valparaíso', 'Viña del Mar'],
            'Biobío' => ['Concepción', 'Talcahuano'],
            'Antofagasta' => ['Antofagasta', 'Calama'],
            'Araucanía' => ['Temuco', 'Padre Las Casas'],

            // China
            'Cantón' => ['Cantón', 'Shenzhen'],
            'Sichuan' => ['Chengdu', 'Mianyang'],
            'Zhejiang' => ['Hangzhou', 'Ningbo'],
            'Henan' => ['Zhengzhou', 'Luoyang'],
            'Shandong' => ['Jinan', 'Qingdao'],

            // Colombia
            'Cauca' => ['Popayán', 'Santander de Quilichao'],
            'Antioquia' => ['Medellín', 'Bello'],
            'Valle del Cauca' => ['Cali', 'Palmira'],
            'Cundinamarca' => ['Bogotá', 'Soacha'],
            'Atlántico' => ['Barranquilla', 'Soledad'],

            // España
            'Madrid' => ['Madrid', 'Alcalá de Henares'],
            'Cataluña' => ['Barcelona', 'Girona'],
            'Andalucía' => ['Sevilla', 'Málaga'],
            'País Vasco' => ['Bilbao', 'San Sebastián'],
            'Comunidad Valenciana' => ['Valencia', 'Alicante'],

            // Estados Unidos
            'California' => ['Los Ángeles', 'San Francisco'],
            'Texas' => ['Houston', 'Dallas'],
            'Florida' => ['Miami', 'Orlando'],
            'Nueva York' => ['Nueva York', 'Buffalo'],
            'Illinois' => ['Chicago', 'Aurora'],

            // Francia
            'Isla de Francia' => ['París', 'Versalles'],
            'Provenza-Alpes-Costa Azul' => ['Marsella', 'Niza'],
            'Occitania' => ['Toulouse', 'Montpellier'],
            'Nueva Aquitania' => ['Burdeos', 'Limoges'],
            'Auvernia-Ródano-Alpes' => ['Lyon', 'Grenoble'],

            // India
            'Maharastra' => ['Bombay', 'Pune'],
            'Uttar Pradesh' => ['Lucknow', 'Kanpur'],
            'Tamil Nadu' => ['Chennai', 'Madurai'],
            'Bengala Occidental' => ['Calcuta', 'Howrah'],
            'Karnataka' => ['Bangalore', 'Mysore'],

            // Italia
            'Lombardía' => ['Milán', 'Brescia'],
            'Lacio' => ['Roma', 'Latina'],
            'Campania' => ['Nápoles', 'Salerno'],
            'Véneto' => ['Venecia', 'Verona'],
            'Piamonte' => ['Turín', 'Novara'],

            // Japón
            'Tokio' => ['Tokio', 'Hachioji'],
            'Osaka' => ['Osaka', 'Sakai'],
            'Kanagawa' => ['Yokohama', 'Kawasaki'],
            'Aichi' => ['Nagoya', 'Toyota'],
            'Hokkaido' => ['Sapporo', 'Hakodate'],

            // México
            'Ciudad de México' => ['Ciudad de México', 'Iztapalapa'],
            'Jalisco' => ['Guadalajara', 'Zapopan'],
            'Nuevo León' => ['Monterrey', 'Guadalupe'],
            'Puebla' => ['Puebla', 'Tehuacán'],
            'Veracruz' => ['Veracruz', 'Xalapa'],

            // Perú
            'Lima' => ['Lima', 'Callao'],
            'Arequipa' => ['Arequipa', 'Camaná'],
            'Cuzco' => ['Cuzco', 'Sicuani'],
            'La Libertad' => ['Trujillo', 'Huamachuco'],
            'Piura' => ['Piura', 'Sullana'],

            // Reino Unido
            'Inglaterra' => ['Mánchester', 'Birmingham'],
            'Escocia' => ['Edimburgo', 'Glasgow'],
            'Gales' => ['Cardiff', 'Swansea'],
            'Irlanda del Norte' => ['Belfast', 'Derry'],
            'Gran Londres' => ['Camden', 'Westminster'],
        ];


        foreach ($ciudadesPorDepartamento as $nombreDepartamento => $ciudades) {
            $departamento = Departamento::where('nombre', $nombreDepartamento)->first();


            if ($departamento) {
                foreach ($ciudades as $nombreCiudad) {
                    Ciudad::create([
                        'nombre' => $nombreCiudad,
                        'departamento_id' => $departamento->id,
                    ]);
                }
            }
        }
    }
}