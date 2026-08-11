<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Caracteristica;

class CaracteristicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriasCaracteristicas = [
            6 => [ // Categoria: Placa base (id_categoria = 6)
                [
                    'nombre' => 'Socket',
                    'descripcion' => 'Tipo de socket del procesador.',
                ],
                [
                    'nombre' => 'Chipset',
                    'descripcion' => 'Chipset de la placa base.',
                ],
                [
                    'nombre' => 'Tipo Memoria RAM',
                    'descripcion' => 'Tipo de memoria RAM soportada.',
                ],
                [
                    'nombre' => 'Slots Memoria RAM',
                    'descripcion' => 'Número de slots de memoria RAM.',
                ],
                [
                    'nombre' => 'DisplayPort',
                    'descripcion' => 'Número de puertos DisplayPort.',
                ],
                [
                    'nombre' => 'HDMI',
                    'descripcion' => 'Número de puertos HDMI.',
                ],
                [
                    'nombre' => 'USB 3.2 Gen 2',
                    'descripcion' => 'Número de puertos USB 3.2. Gen 2.',
                ],
                [
                    'nombre' => 'USB 3.2 Gen 1',
                    'descripcion' => 'Número de puertos USB 3.2. Gen 1.',
                ],
                [
                    'nombre' => 'USB 2.0',
                    'descripcion' => 'Número de puertos USB 2.0.',
                ],
                [
                    'nombre' => 'SATA 6Gb/s',
                    'descripcion' => 'Número de puertos SATA 6Gb/s.',
                ],
                [
                    'nombre' => 'M.2',
                    'descripcion' => 'Número de slots M.2.',
                ],
                [
                    'nombre' => 'PCIe 4.0 x16',
                    'descripcion' => 'Número de puertos PCIe 4.0 x16.',
                ],
                [
                    'nombre' => 'PCIe 3.0 x1',
                    'descripcion' => 'Número de puertos PCIe 3.0 x1.',
                ],
                [
                    'nombre' => 'LAN',
                    'descripcion' => 'Tipo de puerto LAN.',
                ],
                [
                    'nombre' => 'Audio',
                    'descripcion' => 'Tipo de audio.',
                ],
                [
                    'nombre' => 'Bluetooth',
                    'descripcion' => 'Versión de Bluetooth.',
                ],
                [
                    'nombre' => 'Wi-Fi',
                    'descripcion' => 'Versión de Wi-Fi.',
                ],
                [
                    'nombre' => 'Formato',
                    'descripcion' => 'Formato de la placa base.',
                ],
            ],
            7 => [ // Categoria: Tarjeta gráfica (id_categoria = 7)
                [
                    'nombre' => 'GPU',
                    'descripcion' => 'Procesador de gráficos.',
                ],
                [
                    'nombre' => 'Núcleos CUDA',
                    'descripcion' => 'Número de núcleos CUDA.',
                ],
                [
                    'nombre' => 'Memoria',
                    'descripcion' => 'Memoria de la tarjeta gráfica.',
                ],
                [
                    'nombre' => 'Interfaz Memoria',
                    'descripcion' => 'Interfaz de la memoria de la tarjeta gráfica.',
                ],
                [
                    'nombre' => 'DirectX',
                    'descripcion' => 'Versión de DirectX soportada.',
                ],
                [
                    'nombre' => 'OpenGL',
                    'descripcion' => 'Versión de OpenGL soportada.',
                ],
                [
                    'nombre' => 'HDMI',
                    'descripcion' => 'Número de puertos HDMI.',
                ],
                [
                    'nombre' => 'DisplayPort',
                    'descripcion' => 'Número de puertos DisplayPort.',
                ],
                [
                    'nombre' => 'DVI',
                    'descripcion' => 'Número de puertos DVI.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la tarjeta gráfica.',
                ],
                [
                    'nombre' => 'Refrigeración',
                    'descripcion' => 'Sistema de refrigeración de la tarjeta gráfica.',
                ],
            ],
            8 => [ // Categoria: Disco duro (id_categoria = 8)
                [
                    'nombre' => 'Capacidad',
                    'descripcion' => 'Capacidad del disco duro.',
                ],
                [
                    'nombre' => 'Interfaz',
                    'descripcion' => 'Interfaz del disco duro.',
                ],
                [
                    'nombre' => 'Velocidad',
                    'descripcion' => 'Velocidad de lectura/escritura del disco duro.',
                ],
                [
                    'nombre' => 'Formato',
                    'descripcion' => 'Formato del disco duro.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del disco duro.',
                ],
            ],
            9 => [ // Categoria: Procesador (id_categoria = 9)
                [
                    'nombre' => 'Socket',
                    'descripcion' => 'Tipo de socket del procesador.',
                ],
                [
                    'nombre' => 'Núcleos',
                    'descripcion' => 'Número de núcleos del procesador.',
                ],
                [
                    'nombre' => 'Hilos',
                    'descripcion' => 'Número de hilos del procesador.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia del procesador.',
                ],
                [
                    'nombre' => 'Caché',
                    'descripcion' => 'Caché del procesador.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del procesador.',
                ],
                [
                    'nombre' => 'Gráficos',
                    'descripcion' => 'Gráficos integrados del procesador.',
                ],
            ],
            10 => [ // Categoria: Refrigeración (id_categoria = 10)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de refrigeración.',
                ],
                [
                    'nombre' => 'Ventiladores',
                    'descripcion' => 'Número de ventiladores.',
                ],
                [
                    'nombre' => 'Tamaño Ventilador',
                    'descripcion' => 'Tamaño del ventilador.',
                ],
                [
                    'nombre' => 'Ruido',
                    'descripcion' => 'Nivel de ruido.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la refrigeración.',
                ],
            ],
            11 => [ // Categoria: Memoria RAM (id_categoria = 11)
                [
                    'nombre' => 'Capacidad',
                    'descripcion' => 'Capacidad de la memoria RAM.',
                ],
                [
                    'nombre' => 'Modulos',
                    'descripcion' => 'Número de módulos de memoria RAM.',
                ],
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de memoria RAM.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia de la memoria RAM.',
                ],
                [
                    'nombre' => 'Latencia',
                    'descripcion' => 'Latencia de la memoria RAM.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la memoria RAM.',
                ],
            ],
            12 => [ // Categoria: Fuente de alimentación (id_categoria = 12)
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia de la fuente de alimentación.',
                ],
                [
                    'nombre' => 'Certificación',
                    'descripcion' => 'Certificación de eficiencia energética.',
                ],
                [
                    'nombre' => 'Conectores',
                    'descripcion' => 'Conectores de la fuente de alimentación.',
                ],
                [
                    'nombre' => 'Modular',
                    'descripcion' => 'Tipo de cableado modular.',
                ],
                [
                    'nombre' => 'Ventilador',
                    'descripcion' => 'Ventilador de la fuente de alimentación.',
                ],
                [
                    'nombre' => 'Dimensiones',
                    'descripcion' => 'Dimensiones de la fuente de alimentación.',
                ],
            ],
            13 => [ // Categoria: Otros componentes (id_categoria = 13)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de torre.',
                ],
                [
                    'nombre' => 'Bahías',
                    'descripcion' => 'Número de bahías.',
                ],
                [
                    'nombre' => 'Ventiladores',
                    'descripcion' => 'Número de ventiladores.',
                ],
                [
                    'nombre' => 'Tamaño Ventilador',
                    'descripcion' => 'Tamaño del ventilador.',
                ],
                [
                    'nombre' => 'Ruido',
                    'descripcion' => 'Nivel de ruido.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la torre.',
                ],
                [
                    'nombre' => 'Canales',
                    'descripcion' => 'Número de canales de audio.',
                ],
                [
                    'nombre' => 'Conectores',
                    'descripcion' => 'Conectores de la tarjeta de sonido.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia de muestreo.',
                ],
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución de audio.',
                ],
            ],
            14 => [ // Categoria: PC sobremesa (id_categoria = 14)
                [
                    'nombre' => 'Procesador',
                    'descripcion' => 'Procesador del PC sobremesa.',
                ],
                [
                    'nombre' => 'Memoria RAM',
                    'descripcion' => 'Memoria RAM del PC sobremesa.',
                ],
                [
                    'nombre' => 'Tarjeta gráfica',
                    'descripcion' => 'Tarjeta gráfica del PC sobremesa.',
                ],
                [
                    'nombre' => 'Disco duro',
                    'descripcion' => 'Disco duro del PC sobremesa.',
                ],
                [
                    'nombre' => 'Fuente de alimentación',
                    'descripcion' => 'Fuente de alimentación del PC sobremesa.',
                ],
                [
                    'nombre' => 'Refrigeración',
                    'descripcion' => 'Refrigeración del PC sobremesa.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del PC sobremesa.',
                ],
                [
                    'nombre' => 'Sistema operativo',
                    'descripcion' => 'Sistema operativo del PC sobremesa.',
                ],
            ],
            15 => [ // Categoria: Portátiles (id_categoria = 15)
                [
                    'nombre' => 'Procesador',
                    'descripcion' => 'Procesador del portátil.',
                ],
                [
                    'nombre' => 'Memoria RAM',
                    'descripcion' => 'Memoria RAM del portátil.',
                ],
                [
                    'nombre' => 'Tarjeta gráfica',
                    'descripcion' => 'Tarjeta gráfica del portátil.',
                ],
                [
                    'nombre' => 'Disco duro',
                    'descripcion' => 'Disco duro del portátil.',
                ],
                [
                    'nombre' => 'Batería',
                    'descripcion' => 'Batería del portátil.',
                ],
                [
                    'nombre' => 'Pantalla',
                    'descripcion' => 'Pantalla del portátil.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del portátil.',
                ],
                [
                    'nombre' => 'Sistema operativo',
                    'descripcion' => 'Sistema operativo del portátil.',
                ],
            ],
            16 => [ // Categoria: Monitores (id_categoria = 16)
                [
                    'nombre' => 'Tamaño',
                    'descripcion' => 'Tamaño del monitor.',
                ],
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución del monitor.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia de refresco del monitor.',
                ],
                [
                    'nombre' => 'Panel',
                    'descripcion' => 'Tipo de panel del monitor.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del monitor.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del monitor.',
                ],
            ],
            17 => [ // Categoria: Teclados (id_categoria = 17)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de teclado.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del teclado.',
                ],
                [
                    'nombre' => 'Retroiluminación',
                    'descripcion' => 'Retroiluminación del teclado.',
                ],
                [
                    'nombre' => 'Distribución',
                    'descripcion' => 'Distribución de teclas.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del teclado.',
                ],
            ],
            18 => [ // Categoria: Ratones (id_categoria = 18)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de ratón.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del ratón.',
                ],
                [
                    'nombre' => 'Sensor',
                    'descripcion' => 'Tipo de sensor del ratón.',
                ],
                [
                    'nombre' => 'Botones',
                    'descripcion' => 'Número de botones del ratón.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del ratón.',
                ],
            ],
            19 => [ // Categoria: Sillas (id_categoria = 19)
                [
                    'nombre' => 'Material',
                    'descripcion' => 'Material de la silla.',
                ],
                [
                    'nombre' => 'Reposabrazos',
                    'descripcion' => 'Tipo de reposabrazos.',
                ],
                [
                    'nombre' => 'Reclinable',
                    'descripcion' => 'Reclinable o no.',
                ],
                [
                    'nombre' => 'Peso máximo',
                    'descripcion' => 'Peso máximo soportado.',
                ],
            ],
            20 => [ // Categoria: Almacenamiento (id_categoria = 20)
                [
                    'nombre' => 'Capacidad',
                    'descripcion' => 'Capacidad de almacenamiento.',
                ],
                [
                    'nombre' => 'Interfaz',
                    'descripcion' => 'Interfaz de almacenamiento.',
                ],
                [
                    'nombre' => 'Velocidad',
                    'descripcion' => 'Velocidad de lectura/escritura.',
                ],
                [
                    'nombre' => 'Formato',
                    'descripcion' => 'Formato de almacenamiento.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de almacenamiento.',
                ],
            ],
            21 => [ // Categoria: Otros (Webcams) (id_categoria = 21)
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución de la webcam.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión de la webcam.',
                ],
                [
                    'nombre' => 'Micrófono',
                    'descripcion' => 'Micrófono integrado.',
                ],
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia del SAI.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del SAI.',
                ],
                [
                    'nombre' => 'Autonomía',
                    'descripcion' => 'Autonomía del SAI.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del SAI.',
                ],
            ],
            22 => [ // Categoria: Impresoras (id_categoria = 22)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de impresora.',
                ],
                [
                    'nombre' => 'Tecnología',
                    'descripcion' => 'Tecnología de impresión.',
                ],
                [
                    'nombre' => 'Velocidad',
                    'descripcion' => 'Velocidad de impresión.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones de la impresora.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la impresora.',
                ],
            ],
            23 => [ // Categoria: Redes (id_categoria = 23)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de red.',
                ],
                [
                    'nombre' => 'Velocidad',
                    'descripcion' => 'Velocidad de la red.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones de red.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de red.',
                ],
            ],
            24 => [ // Categoria: Cables (id_categoria = 24)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de cable.',
                ],
                [
                    'nombre' => 'Longitud',
                    'descripcion' => 'Longitud del cable.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del cable.',
                ],
            ],
            25 => [ // Categoria: Televisores (id_categoria = 25)
                [
                    'nombre' => 'Tamaño',
                    'descripcion' => 'Tamaño del televisor.',
                ],
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución del televisor.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia de refresco del televisor.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del televisor.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del televisor.',
                ],
            ],
            26 => [ // Categoria: Video (id_categoria = 26)
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución del vídeo.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia de refresco del vídeo.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones del vídeo.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del vídeo.',
                ],
            ],
            27 => [ // Categoria: Proyección (id_categoria = 27)
                [
                    'nombre' => 'Resolución',
                    'descripcion' => 'Resolución de la proyección.',
                ],
                [
                    'nombre' => 'Brillo',
                    'descripcion' => 'Brillo de la proyección.',
                ],
                [
                    'nombre' => 'Conexiones',
                    'descripcion' => 'Conexiones de la proyección.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de la proyección.',
                ],
            ],
            28 => [ // Categoria: Accesorios(Soportes) (id_categoria = 28)
                [
                    'nombre' => 'Compatibilidad',
                    'descripcion' => 'Tipo de soporte.',
                ],
                [
                    'nombre' => 'Tamaño',
                    'descripcion' => 'Tamaño del soporte.',
                ],
                [
                    'nombre' => 'Peso máximo',
                    'descripcion' => 'Peso máximo soportado.',
                ],
                [
                    'nombre' => 'Inclinación',
                    'descripcion' => 'Inclinación del soporte.',
                ],
                [
                    'nombre' => 'Giro',
                    'descripcion' => 'Giro del soporte.',
                ],
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de mando a distancia.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Conexión del mando a distancia.',
                ],
                [
                    'nombre' => 'Alcance',
                    'descripcion' => 'Alcance del mando a distancia.',
                ],
            ],
            29 => [ // Categoria: Auriculares (id_categoria = 29)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de auriculares.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión de los auriculares.',
                ],
                [
                    'nombre' => 'Tipo de sonido',
                    'descripcion' => 'Tipo de sonido de los auriculares.',
                ],
                [
                    'nombre' => 'Cancelación de ruido',
                    'descripcion' => 'Cancelación de ruido de los auriculares.',
                ],
                [
                    'nombre' => 'Micrófono',
                    'descripcion' => 'Micrófono integrado.',
                ],
            ],
            30 => [ // Categoria: Altavoces (id_categoria = 30)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de altavoces.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión de los altavoces.',
                ],
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia de los altavoces.',
                ],
                [
                    'nombre' => 'Tipo de sonido',
                    'descripcion' => 'Tipo de sonido de los auriculares.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo de los altavoces.',
                ],
            ],
            31 => [ // Categoria: Home Audio (id_categoria = 31)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de sistema de audio.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del sistema de audio.',
                ],
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia del sistema de audio.',
                ],
                [
                    'nombre' => 'Tipo de sonido',
                    'descripcion' => 'Tipo de sonido del sistema de audio.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del sistema de audio.',
                ],
            ],
            32 => [ // Categoria: HiFi / Reproductores (id_categoria = 32)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de reproductor HiFi.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del reproductor HiFi.',
                ],
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia del reproductor HiFi.',
                ],
                [
                    'nombre' => 'Tipo de sonido',
                    'descripcion' => 'Tipo de sonido del reproductor HiFi.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del reproductor HiFi.',
                ],
            ],
            33 => [ // Categoria: Audio Profesional (id_categoria = 33)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de equipo de audio profesional.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del equipo de audio profesional.',
                ],
                [
                    'nombre' => 'Potencia',
                    'descripcion' => 'Potencia del equipo de audio profesional.',
                ],
                [
                    'nombre' => 'Tipo de sonido',
                    'descripcion' => 'Tipo de sonido del equipo de audio profesional.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del equipo de audio profesional.',
                ],
            ],
            34 => [ // Categoria: Micrófonos (id_categoria = 34)
                [
                    'nombre' => 'Tipo',
                    'descripcion' => 'Tipo de micrófono.',
                ],
                [
                    'nombre' => 'Conexión',
                    'descripcion' => 'Tipo de conexión del micrófono.',
                ],
                [
                    'nombre' => 'Direccionalidad',
                    'descripcion' => 'Direccionalidad del micrófono.',
                ],
                [
                    'nombre' => 'Cancelación de ruido',
                    'descripcion' => 'Cancelación de ruido del micrófono.',
                ],
                [
                    'nombre' => 'Frecuencia',
                    'descripcion' => 'Frecuencia del micrófono.',
                ],
                [
                    'nombre' => 'Consumo',
                    'descripcion' => 'Consumo del micrófono.',
                ],
            ],


        ];

        // Insertar características por categoría
        foreach ($categoriasCaracteristicas as $categoriaId => $caracteristicas) {
            foreach ($caracteristicas as $caracteristica) {
                Caracteristica::create([
                    'fk_id_categoria' => $categoriaId,
                    'nombre' => $caracteristica['nombre'],
                    'descripcion' => $caracteristica['descripcion'],
                ]);
            }
        }
    }
}
