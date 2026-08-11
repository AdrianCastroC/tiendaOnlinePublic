<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    use WithoutModelEvents; // Desactiva eventos de modelo durante el seeding

    public function run()
    {
        // Categorías principales
        $componentes = Categoria::create(['nombre' => 'Componentes', 'descripcion' => 'Elementos fundamentales para el ensamblaje y funcionamiento de un equipo informático.']);
        $ordenadores = Categoria::create(['nombre' => 'Ordenadores', 'descripcion' => 'Dispositivos de procesamiento de datos, tanto de sobremesa como portátiles.']);
        $perifericos = Categoria::create(['nombre' => 'Periféricos', 'descripcion' => 'Dispositivos externos que complementan las funciones de un ordenador.']);
        $imagen = Categoria::create(['nombre' => 'Imagen', 'descripcion' => 'Equipos y accesorios relacionados con visualización y proyección de contenido.']);
        $sonido = Categoria::create(['nombre' => 'Sonido', 'descripcion' => 'Dispositivos y accesorios para reproducción y grabación de audio.']);

        // Subcategorías de Componentes
        Categoria::create(['nombre' => 'Placas base', 'descripcion' => 'Componentes principales donde se conectan todos los elementos del ordenador.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Tarjetas gráficas', 'descripcion' => 'Dispositivos para procesamiento de gráficos.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Discos duros', 'descripcion' => 'Almacenamiento permanente de datos.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Procesadores', 'descripcion' => 'Unidad central de procesamiento del equipo.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Refrigeración', 'descripcion' => 'Sistemas de enfriamiento para evitar el sobrecalentamiento del equipo.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Memorias RAM', 'descripcion' => 'Memoria de acceso rápido utilizada por el procesador.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Fuentes de alimentación', 'descripcion' => 'Proveen energía a todos los componentes del equipo.', 'fk_id_categoria_padre' => $componentes->id_categoria]);
        Categoria::create(['nombre' => 'Otros componentes', 'descripcion' => 'Componentes adicionales para diversas funciones.', 'fk_id_categoria_padre' => $componentes->id_categoria]);

        // Subcategorías de Ordenadores
        Categoria::create(['nombre' => 'PC sobremesa', 'descripcion' => 'Ordenadores de escritorio de alto rendimiento.', 'fk_id_categoria_padre' => $ordenadores->id_categoria]);
        Categoria::create(['nombre' => 'Portátiles', 'descripcion' => 'Ordenadores móviles para trabajo y entretenimiento.', 'fk_id_categoria_padre' => $ordenadores->id_categoria]);

        // Subcategorías de Periféricos
        Categoria::create(['nombre' => 'Monitores', 'descripcion' => 'Pantallas de visualización para ordenadores.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Teclados', 'descripcion' => 'Dispositivos de entrada para escritura.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Ratones', 'descripcion' => 'Dispositivos de entrada para navegación.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Sillas', 'descripcion' => 'Mobiliario ergonómico para uso de ordenadores.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Almacenamiento', 'descripcion' => 'Dispositivos externos para almacenar datos.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Otros', 'descripcion' => 'Otros dispositivos periféricos.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Impresoras', 'descripcion' => 'Dispositivos para impresión de documentos.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Redes', 'descripcion' => 'Dispositivos de conectividad en redes.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);
        Categoria::create(['nombre' => 'Cables', 'descripcion' => 'Accesorios de conexión y carga.', 'fk_id_categoria_padre' => $perifericos->id_categoria]);

        // Subcategorías de Imagen
        Categoria::create(['nombre' => 'Televisores', 'descripcion' => 'Dispositivos de visualización para entretenimiento.', 'fk_id_categoria_padre' => $imagen->id_categoria]);
        Categoria::create(['nombre' => 'Video', 'descripcion' => 'Equipos para grabación y reproducción de video.', 'fk_id_categoria_padre' => $imagen->id_categoria]);
        Categoria::create(['nombre' => 'Proyección', 'descripcion' => 'Dispositivos de proyección de imágenes.', 'fk_id_categoria_padre' => $imagen->id_categoria]);
        Categoria::create(['nombre' => 'Accesorios', 'descripcion' => 'Elementos adicionales para equipos de imagen.', 'fk_id_categoria_padre' => $imagen->id_categoria]);

        // Subcategorías de Sonido
        Categoria::create(['nombre' => 'Auriculares', 'descripcion' => 'Dispositivos de audio para uso personal.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
        Categoria::create(['nombre' => 'Altavoces', 'descripcion' => 'Dispositivos de audio para amplificación de sonido.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
        Categoria::create(['nombre' => 'Home Audio', 'descripcion' => 'Equipos de sonido para el hogar.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
        Categoria::create(['nombre' => 'HiFi / Reproductores', 'descripcion' => 'Dispositivos de audio de alta fidelidad.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
        Categoria::create(['nombre' => 'Audio Profesional', 'descripcion' => 'Equipos de audio para uso profesional.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
        Categoria::create(['nombre' => 'Micrófonos', 'descripcion' => 'Dispositivos de captura de audio.', 'fk_id_categoria_padre' => $sonido->id_categoria]);
    }
}
