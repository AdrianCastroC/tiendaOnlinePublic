<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Caracteristica;
use App\Models\ProductoCaracteristica;


class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos de productos por categoría
        $productosPorCategoria = [
            6 => [ // Categoria: Placa base (id_categoria = 6)
                [
                    'nombre' => 'MSI MAG B650 TOMAHAWK WIFI',
                    'precio' => 207.99,
                    'stock' => 25,
                    'fk_id_promocion' => 1,
                    'img1' => 'images/Productos/PlacasBase/msi-mag-b650-tomahawk-wifi-01.webp',
                    'img2' => 'images/Productos/PlacasBase/msi-mag-b650-tomahawk-wifi-02.webp',
                    'img3' => 'images/Productos/PlacasBase/msi-mag-b650-tomahawk-wifi-03.webp',
                    'img4' => 'images/Productos/PlacasBase/msi-mag-b650-tomahawk-wifi-04.webp',
                    'img5' => 'images/Productos/PlacasBase/msi-mag-b650-tomahawk-wifi-05.webp',
                    'caracteristicas' => [
                        1 => 'Socket AM5', // id_caracteristica 1: Socket
                        2 => 'AMD B650 Chipset', // id_caracteristica 2: Chipset
                        3 => 'Dual Channel DDR5', // id_caracteristica 3: Tipo Memoria RAM
                        4 => '4', // id_caracteristica 4: Slots Memoria RAM
                        5 => '1', // id_caracteristica 5: DisplayPort
                        6 => '1', // id_caracteristica 6: HDMI
                        7 => '4', // id_caracteristica 7: USB 3.2 Gen 2
                        8 => '6', // id_caracteristica 8: USB 3.2 Gen 1
                        9 => '6', // id_caracteristica 9: USB 2.0
                        10 => '6', // id_caracteristica 10: SATA 6Gb/s
                        11 => '3', // id_caracteristica 11: M.2
                        12 => '2', // id_caracteristica 12: PCIe 4.0 x16
                        13 => '1', // id_caracteristica 12: PCIe 3.0 x1
                        14 => 'Realtek® RTL8125BG 2.5Gbps', // id_caracteristica 12: LAN
                        15 => '8-Channel (7.1) HD Audio with Audio Boost 5', // id_caracteristica 13: Audio
                        16 => 'Bluetooth 5.2', // id_caracteristica 14: Bluetooth
                        17 => 'AMD Wi-Fi 6E', // id_caracteristica 15: Wi-Fi
                        18 => 'ATX', // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'MSI PRO B650-S WIFI',
                    'precio' => 159.99,
                    'stock' => 25,
                    'fk_id_promocion' => 3,
                    'img1' => 'images/Productos/PlacasBase/msi-pro-b650-s-wifi-01.webp',
                    'img2' => 'images/Productos/PlacasBase/msi-pro-b650-s-wifi-02.webp',
                    'img3' => 'images/Productos/PlacasBase/msi-pro-b650-s-wifi-03.webp',
                    'img4' => 'images/Productos/PlacasBase/msi-pro-b650-s-wifi-04.webp',
                    'img5' => 'images/Productos/PlacasBase/msi-pro-b650-s-wifi-05.webp',
                    'caracteristicas' => [
                        1 => 'Socket AM5', // id_caracteristica 1: Socket
                        2 => 'AMD B650 Chipset', // id_caracteristica 2: Chipset
                        3 => 'Dual Channel DDR5', // id_caracteristica 3: Tipo Memoria RAM
                        4 => '4', // id_caracteristica 4: Slots Memoria RAM
                        5 => '1', // id_caracteristica 5: DisplayPort
                        6 => '1', // id_caracteristica 6: HDMI
                        7 => '3', // id_caracteristica 7: USB 3.2 Gen 2
                        8 => '6', // id_caracteristica 8: USB 3.2 Gen 1
                        9 => '4', // id_caracteristica 9: USB 2.0
                        10 => '4', // id_caracteristica 10: SATA 6Gb/s
                        11 => '2', // id_caracteristica 11: M.2
                        12 => '1', // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => 'Realtek® RTL8125BG 2.5Gbps', // id_caracteristica 12: LAN
                        15 => '8-Channel (7.1) HD Audio with Audio Boost 5', // id_caracteristica 13: Audio
                        16 => 'Bluetooth 5.3', // id_caracteristica 14: Bluetooth
                        17 => 'AMD Wi-Fi 6E', // id_caracteristica 15: Wi-Fi
                        18 => 'ATX', // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'ASUS PRIME B760-PLUS',
                    'precio' => 125.99,
                    'stock' => 25,
                    'fk_id_promocion' => 4,
                    'img1' => 'images/Productos/PlacasBase/asus-prime-b760-plus-01.webp',
                    'img2' => 'images/Productos/PlacasBase/asus-prime-b760-plus-02.webp',
                    'img3' => 'images/Productos/PlacasBase/asus-prime-b760-plus-03.webp',
                    'img4' => 'images/Productos/PlacasBase/asus-prime-b760-plus-04.webp',
                    'img5' => 'images/Productos/PlacasBase/asus-prime-b760-plus-05.webp',
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Chipset
                        3 => null, // id_caracteristica 3: Tipo Memoria RAM
                        4 => null, // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => null, // id_caracteristica 6: HDMI
                        7 => null, // id_caracteristica 7: USB 3.2 Gen 2
                        8 => null, // id_caracteristica 8: USB 3.2 Gen 1
                        9 => null, // id_caracteristica 9: USB 2.0
                        10 => null, // id_caracteristica 10: SATA 6Gb/s
                        11 => null, // id_caracteristica 11: M.2
                        12 => null, // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => null, // id_caracteristica 12: LAN
                        15 => null, // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => null, // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'GIGABYTE B650M DS3H',
                    'precio' => 149.99,
                    'stock' => 25,
                    'fk_id_promocion' => 2,
                    'img1' => 'images/Productos/PlacasBase/gigabyte-b650m-ds3h-01.webp',
                    'img2' => 'images/Productos/PlacasBase/gigabyte-b650m-ds3h-02.webp',
                    'img3' => 'images/Productos/PlacasBase/gigabyte-b650m-ds3h-03.webp',
                    'img4' => 'images/Productos/PlacasBase/gigabyte-b650m-ds3h-04.webp',
                    'img5' => 'images/Productos/PlacasBase/gigabyte-b650m-ds3h-05.webp',
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Chipset
                        3 => null, // id_caracteristica 3: Tipo Memoria RAM
                        4 => null, // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => null, // id_caracteristica 6: HDMI
                        7 => null, // id_caracteristica 7: USB 3.2 Gen 2
                        8 => null, // id_caracteristica 8: USB 3.2 Gen 1
                        9 => null, // id_caracteristica 9: USB 2.0
                        10 => null, // id_caracteristica 10: SATA 6Gb/s
                        11 => null, // id_caracteristica 11: M.2
                        12 => null, // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => null, // id_caracteristica 12: LAN
                        15 => null, // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => null, // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'ASROCK B650M PRO4',
                    'precio' => 75.99,
                    'stock' => 25,
                    'fk_id_promocion' => 5,
                    'img1' => 'images/Productos/PlacasBase/asrock-b450m-pro4-r20-01.webp',
                    'img2' => 'images/Productos/PlacasBase/asrock-b450m-pro4-r20-02.webp',
                    'img3' => 'images/Productos/PlacasBase/asrock-b450m-pro4-r20-03.webp',
                    'img4' => 'images/Productos/PlacasBase/asrock-b450m-pro4-r20-04.webp',
                    'img5' => 'images/Productos/PlacasBase/asrock-b450m-pro4-r20-05.webp',
                    'caracteristicas' => [
                        1 => 'AMD AM4', // id_caracteristica 1: Socket
                        2 => 'AMD B450', // id_caracteristica 2: Chipset
                        3 => 'DDR4 Dual-channel', // id_caracteristica 3: Tipo Memoria RAM
                        4 => '4', // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => '1', // id_caracteristica 6: HDMI
                        7 => '2', // id_caracteristica 7: USB 3.2 Gen 2
                        8 => '4', // id_caracteristica 8: USB 3.2 Gen 1
                        9 => '2', // id_caracteristica 9: USB 2.0
                        10 => '4', // id_caracteristica 10: SATA 6Gb/s
                        11 => '2', // id_caracteristica 11: M.2
                        12 => '2', // id_caracteristica 12: PCIe 4.0 x16
                        13 => '1', // id_caracteristica 12: PCIe 3.0 x1
                        14 => 'Realtek RTL8111H', // id_caracteristica 12: LAN
                        15 => 'Realtek ALC892 / Realtek ALC897', // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => 'ATX', // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'MSI MPG B550 GAMING PLUS',
                    'precio' => 131.99,
                    'stock' => 25,
                    'fk_id_promocion' => 6,
                    'img1' => 'images/Productos/PlacasBase/msi-mpg-b550-gaming-plus-01.webp',
                    'img2' => 'images/Productos/PlacasBase/msi-mpg-b550-gaming-plus-02.webp',
                    'img3' => 'images/Productos/PlacasBase/msi-mpg-b550-gaming-plus-03.webp',
                    'img4' => 'images/Productos/PlacasBase/msi-mpg-b550-gaming-plus-04.webp',
                    'img5' => 'images/Productos/PlacasBase/msi-mpg-b550-gaming-plus-05.webp',
                    'caracteristicas' => [
                        1 => 'AMD AM4', // id_caracteristica 1: Socket
                        2 => 'AMD B550', // id_caracteristica 2: Chipset
                        3 => 'DDR4 Dual-channel', // id_caracteristica 3: Tipo Memoria RAM
                        4 => '4', // id_caracteristica 4: Slots Memoria RAM
                        5 => '1', // id_caracteristica 5: DisplayPort
                        6 => '1', // id_caracteristica 6: HDMI
                        7 => '2', // id_caracteristica 7: USB 3.2 Gen 2
                        8 => '5', // id_caracteristica 8: USB 3.2 Gen 1
                        9 => '8', // id_caracteristica 9: USB 2.0
                        10 => '6', // id_caracteristica 10: SATA 6Gb/s
                        11 => '2', // id_caracteristica 11: M.2
                        12 => '1', // id_caracteristica 12: PCIe 4.0 x16
                        13 => '1', // id_caracteristica 12: PCIe 3.0 x1
                        14 => 'Realtek RTL8111H', // id_caracteristica 12: LAN
                        15 => '8-Channel (7.1) HD Audio with Audio Boost', // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => 'ATX', // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'ASUS TUF B550-PRO GAMING',
                    'precio' => 184.33,
                    'stock' => 25,
                    'fk_id_promocion' => 2,
                    'img1' => 'images/Productos/PlacasBase/asus-tuf-gaming-b550-pro-01.webp',
                    'img2' => 'images/Productos/PlacasBase/asus-tuf-gaming-b550-pro-02.webp',
                    'img3' => 'images/Productos/PlacasBase/asus-tuf-gaming-b550-pro-03.webp',
                    'img4' => 'images/Productos/PlacasBase/asus-tuf-gaming-b550-pro-04.webp',
                    'img5' => 'images/Productos/PlacasBase/asus-tuf-gaming-b550-pro-05.webp',
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Chipset
                        3 => null, // id_caracteristica 3: Tipo Memoria RAM
                        4 => null, // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => null, // id_caracteristica 6: HDMI
                        7 => null, // id_caracteristica 7: USB 3.2 Gen 2
                        8 => null, // id_caracteristica 8: USB 3.2 Gen 1
                        9 => null, // id_caracteristica 9: USB 2.0
                        10 => null, // id_caracteristica 10: SATA 6Gb/s
                        11 => null, // id_caracteristica 11: M.2
                        12 => null, // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => null, // id_caracteristica 12: LAN
                        15 => null, // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => null, // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'GIGABYTE B650 AORUS ELITE AX V2',
                    'precio' => 199.99,
                    'stock' => 25,
                    'fk_id_promocion' => 1,
                    'img1' => 'images/Productos/PlacasBase/gigabyte-b650-aorus-elite-ax-v2-01.webp',
                    'img2' => 'images/Productos/PlacasBase/gigabyte-b650-aorus-elite-ax-v2-02.webp',
                    'img3' => 'images/Productos/PlacasBase/gigabyte-b650-aorus-elite-ax-v2-03.webp',
                    'img4' => 'images/Productos/PlacasBase/gigabyte-b650-aorus-elite-ax-v2-04.webp',
                    'img5' => 'images/Productos/PlacasBase/gigabyte-b650-aorus-elite-ax-v2-05.webp',
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Chipset
                        3 => null, // id_caracteristica 3: Tipo Memoria RAM
                        4 => null, // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => null, // id_caracteristica 6: HDMI
                        7 => null, // id_caracteristica 7: USB 3.2 Gen 2
                        8 => null, // id_caracteristica 8: USB 3.2 Gen 1
                        9 => null, // id_caracteristica 9: USB 2.0
                        10 => null, // id_caracteristica 10: SATA 6Gb/s
                        11 => null, // id_caracteristica 11: M.2
                        12 => null, // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => null, // id_caracteristica 12: LAN
                        15 => null, // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => null, // id_caracteristica 16: Formato
                    ]
                ],
                [
                    'nombre' => 'ASROCK B550M STEEL LEGEND',
                    'precio' => 109.99,
                    'stock' => 25,
                    'fk_id_promocion' => 3,
                    'img1' => 'images/Productos/PlacasBase/asrock-b550-steel-legend-01.webp',
                    'img2' => 'images/Productos/PlacasBase/asrock-b550-steel-legend-02.webp',
                    'img3' => 'images/Productos/PlacasBase/asrock-b550-steel-legend-03.webp',
                    'img4' => 'images/Productos/PlacasBase/asrock-b550-steel-legend-04.webp',
                    'img5' => 'images/Productos/PlacasBase/asrock-b550-steel-legend-05.webp',
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Chipset
                        3 => null, // id_caracteristica 3: Tipo Memoria RAM
                        4 => null, // id_caracteristica 4: Slots Memoria RAM
                        5 => null, // id_caracteristica 5: DisplayPort
                        6 => null, // id_caracteristica 6: HDMI
                        7 => null, // id_caracteristica 7: USB 3.2 Gen 2
                        8 => null, // id_caracteristica 8: USB 3.2 Gen 1
                        9 => null, // id_caracteristica 9: USB 2.0
                        10 => null, // id_caracteristica 10: SATA 6Gb/s
                        11 => null, // id_caracteristica 11: M.2
                        12 => null, // id_caracteristica 12: PCIe 4.0 x16
                        13 => null, // id_caracteristica 12: PCIe 3.0 x1
                        14 => null, // id_caracteristica 12: LAN
                        15 => null, // id_caracteristica 13: Audio
                        16 => null, // id_caracteristica 14: Bluetooth
                        17 => null, // id_caracteristica 15: Wi-Fi
                        18 => null, // id_caracteristica 16: Formato
                    ]
                ],
            ],
            7 => [ // Categoria: Tarjeta gráfica (id_categoria = 7)
                [
                    'nombre' => 'Gigabyte GeForce RTX 4060 EAGLE OC 8GB GDDR6 DLSS3',
                    'precio' => 335.99,
                    'stock' => 25,
                    'fk_id_promocion' => 1,
                    'img1' => 'images/Productos/TarjetasGraficas/gigabyte-geforce-rtx-4060-eagle-oc-8gb-gddr6-dlss3-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/gigabyte-geforce-rtx-4060-eagle-oc-8gb-gddr6-dlss3-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/gigabyte-geforce-rtx-4060-eagle-oc-8gb-gddr6-dlss3-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/gigabyte-geforce-rtx-4060-eagle-oc-8gb-gddr6-dlss3-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/gigabyte-geforce-rtx-4060-eagle-oc-8gb-gddr6-dlss3-05.webp',
                    'caracteristicas' => [
                        1 => 'NVIDIA GeForce RTX 4060', // id_caracteristica 1: GPU
                        2 => '3072', // id_caracteristica 2: Nucleos CUDA
                        3 => '8GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128-bit', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '2', // id_caracteristica 6: DisplayPort
                        8 => '2', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'MSI GeForce RTX 4060 GAMING X 8GB GDDR6 DLSS3',
                    'precio' => 379.99,
                    'stock' => 25,
                    'img1' => 'images/Productos/TarjetasGraficas/msi-geforce-rtx-4060-gaming-x-8gb-gddr6-dlss3-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/msi-geforce-rtx-4060-gaming-x-8gb-gddr6-dlss3-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/msi-geforce-rtx-4060-gaming-x-8gb-gddr6-dlss3-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/msi-geforce-rtx-4060-gaming-x-8gb-gddr6-dlss3-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/msi-geforce-rtx-4060-gaming-x-8gb-gddr6-dlss3-05.webp',
                    'caracteristicas' => [
                        1 => 'NVIDIA GeForce RTX 4060', // id_caracteristica 1: GPU
                        2 => '3072', // id_caracteristica 2: Nucleos CUDA
                        3 => '8GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128 bits', // id_caracteristica 5: Bus de Memoria
                        5 => null, // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => '115W', // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'ASUS TUF Gaming GeForce RTX 4060 TI 8GB GDDR6 DLSS3',
                    'precio' => 485.90,
                    'stock' => 25,
                    'img1' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-geforce-rtx-4060-ti-oc-edition-8gb-gddr6-dlss3-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-geforce-rtx-4060-ti-oc-edition-8gb-gddr6-dlss3-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-geforce-rtx-4060-ti-oc-edition-8gb-gddr6-dlss3-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-geforce-rtx-4060-ti-oc-edition-8gb-gddr6-dlss3-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-geforce-rtx-4060-ti-oc-edition-8gb-gddr6-dlss3-05.webp',
                    'caracteristicas' => [
                        1 => 'NVIDIA GeForce RTX 4060', // id_caracteristica 1: GPU
                        2 => '4352', // id_caracteristica 2: Nucleos CUDA
                        3 => '8GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128 bits', // id_caracteristica 5: Bus de Memoria
                        5 => null, // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'AsRock Phantom Gaming AMD Radeon RX 7700 XT OC Edition 12GB GDDR6',
                    'precio' => 514.63,
                    'stock' => 25,
                    'fk_id_promocion' => 4,
                    'img1' => 'images/Productos/TarjetasGraficas/asrock-phantom-gaming-amd-radeon-rx-7700-xt-oc-edition-12gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/asrock-phantom-gaming-amd-radeon-rx-7700-xt-oc-edition-12gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/asrock-phantom-gaming-amd-radeon-rx-7700-xt-oc-edition-12gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/asrock-phantom-gaming-amd-radeon-rx-7700-xt-oc-edition-12gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/asrock-phantom-gaming-amd-radeon-rx-7700-xt-oc-edition-12gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'Radeon RX 7700 XT', // id_caracteristica 1: GPU
                        2 => '3456', // id_caracteristica 2: Nucleos CUDA
                        3 => '12GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '192 bits', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'Gigabyte Radeon RX 6600 XT GAMING OC 8GB GDDR6',
                    'precio' => 528.28,
                    'stock' => 25,
                    'fk_id_promocion' => 3,
                    'img1' => 'images/Productos/TarjetasGraficas/gigabyte-radeon-rx-6600-xt-gaming-oc-8gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/gigabyte-radeon-rx-6600-xt-gaming-oc-8gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/gigabyte-radeon-rx-6600-xt-gaming-oc-8gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/gigabyte-radeon-rx-6600-xt-gaming-oc-8gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/gigabyte-radeon-rx-6600-xt-gaming-oc-8gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'Radeon RX 6600 XT', // id_caracteristica 1: GPU
                        2 => '2048', // id_caracteristica 2: Nucleos CUDA
                        3 => '8GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128 bits', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '2', // id_caracteristica 6: DisplayPort
                        8 => '2', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'Tarjeta Gráfica MSI AMD Radeon RX 6600 MECH 2X 8GB GDDR6',
                    'precio' => 503.48,
                    'stock' => 25,
                    'img1' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6600-mech-2x-8gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6600-mech-2x-8gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6600-mech-2x-8gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6600-mech-2x-8gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6600-mech-2x-8gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'Radeon RX 6600', // id_caracteristica 1: GPU
                        2 => null, // id_caracteristica 2: Nucleos CUDA
                        3 => '8GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128 bit', // id_caracteristica 5: Bus de Memoria
                        5 => '12.0', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => '132W', // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'ASUS TUF Gaming Radeon RX 7600 XT OC Edition 16GB GDDR6',
                    'precio' => 497.99,
                    'stock' => 25,
                    'img1' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-radeon-rx-7600-xt-oc-edition-16gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-radeon-rx-7600-xt-oc-edition-16gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-radeon-rx-7600-xt-oc-edition-16gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-radeon-rx-7600-xt-oc-edition-16gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/asus-tuf-gaming-radeon-rx-7600-xt-oc-edition-16gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'Radeon RX 7600 XT', // id_caracteristica 1: GPU
                        2 => '2048', // id_caracteristica 2: Nucleos CUDA
                        3 => '16GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '128 bits', // id_caracteristica 5: Bus de Memoria
                        5 => null, // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'AsRock AMD Radeon RX 6750 XT PHANTOM GAMING D OC 12GB GDDR6',
                    'precio' => 658.90,
                    'stock' => 25,
                    'img1' => 'images/Productos/TarjetasGraficas/asrock-amd-radeon-rx-6750-xt-phantom-gaming-d-oc-12gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/asrock-amd-radeon-rx-6750-xt-phantom-gaming-d-oc-12gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/asrock-amd-radeon-rx-6750-xt-phantom-gaming-d-oc-12gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/asrock-amd-radeon-rx-6750-xt-phantom-gaming-d-oc-12gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/asrock-amd-radeon-rx-6750-xt-phantom-gaming-d-oc-12gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'RX 6750 XT', // id_caracteristica 1: GPU
                        2 => null, // id_caracteristica 2: Nucleos CUDA
                        3 => '12GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '192-bit', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'Gigabyte AMD Radeon RX 6700 XT GAMING OC 12GB GDDR6',
                    'precio' => 935.05,
                    'stock' => 25,
                    'fk_id_promocion' => 5,
                    'img1' => 'images/Productos/TarjetasGraficas/gigabyte-amd-radeon-rx-6700-xt-gaming-oc-12gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/gigabyte-amd-radeon-rx-6700-xt-gaming-oc-12gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/gigabyte-amd-radeon-rx-6700-xt-gaming-oc-12gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/gigabyte-amd-radeon-rx-6700-xt-gaming-oc-12gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/gigabyte-amd-radeon-rx-6700-xt-gaming-oc-12gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'RX 6700 XT', // id_caracteristica 1: GPU
                        2 => null, // id_caracteristica 2: Nucleos CUDA
                        3 => '12GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '192-bit', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '2', // id_caracteristica 6: DisplayPort
                        8 => '2', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => null, // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
                [
                    'nombre' => 'MSI AMD Radeon RX 6750 XT GAMING X TRIO 12GB GDDR6',
                    'precio' => 1168.10,
                    'stock' => 25,
                    'fk_id_promocion' => 11,
                    'img1' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6750-xt-gaming-x-trio-12gb-gddr6-01.webp',
                    'img2' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6750-xt-gaming-x-trio-12gb-gddr6-02.webp',
                    'img3' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6750-xt-gaming-x-trio-12gb-gddr6-03.webp',
                    'img4' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6750-xt-gaming-x-trio-12gb-gddr6-04.webp',
                    'img5' => 'images/Productos/TarjetasGraficas/msi-amd-radeon-rx-6750-xt-gaming-x-trio-12gb-gddr6-05.webp',
                    'caracteristicas' => [
                        1 => 'RX 6750 XT', // id_caracteristica 1: GPU
                        2 => null, // id_caracteristica 2: Nucleos CUDA
                        3 => '12GB GDDR6', // id_caracteristica 4: Memoria
                        4 => '192-bit', // id_caracteristica 5: Bus de Memoria
                        5 => '12', // id_caracteristica 6: DirectX
                        6 => '4.6', // id_caracteristica 7: OpenGL
                        7 => '3', // id_caracteristica 6: DisplayPort
                        8 => '1', // id_caracteristica 7: HDMI
                        9 => null, // id_caracteristica 6: DVI
                        10 => '520', // id_caracteristica 7: Consumo
                        11 => 'Ventiladores', // id_caracteristica 6: Refrigeración
                    ]
                ],
            ],
            8 => [ // Categoria: Disco duro (id_categoria = 8)
                [
                    'nombre' => 'Kingston NV2 1TB Disco SSD 3500MB/S NVMe PCIe 4.0 M.2 Gen4',
                    'precio' => 56.99,
                    'stock' => 25,
                    'img1' => 'images/Productos/DiscosDuros/kingston-nv2-1tb-ssd-pcie-40-nvme-gen-4x4-01.webp',
                    'img2' => 'images/Productos/DiscosDuros/kingston-nv2-1tb-ssd-pcie-40-nvme-gen-4x4-02.webp',
                    'img3' => 'images/Productos/DiscosDuros/kingston-nv2-1tb-ssd-pcie-40-nvme-gen-4x4-03.webp',
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => '1TB', // id_caracteristica 1: Capacidad
                        2 => '4.0 x4 NVMe', // id_caracteristica 2: Interfaz
                        3 => '3.500 MB/s', // id_caracteristica 4: Velocidad
                        4 => 'M.2 2280', // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Samsung 990 Pro 2TB Disco SSD 7450MB/S NVMe PCIe 4.0 M.2 Gen4',
                    'precio' => 165.95,
                    'stock' => 25,
                    'img1' => 'images/Productos/DiscosDuros/samsung-990-pro-2tb-ssd-pcie-40-nvme-m2-01.webp',
                    'img2' => 'images/Productos/DiscosDuros/samsung-990-pro-2tb-ssd-pcie-40-nvme-m2-02.webp',
                    'img3' => 'images/Productos/DiscosDuros/samsung-990-pro-2tb-ssd-pcie-40-nvme-m2-03.webp',
                    'img4' => 'images/Productos/DiscosDuros/samsung-990-pro-2tb-ssd-pcie-40-nvme-m2-04.webp',
                    'img5' => 'images/Productos/DiscosDuros/samsung-990-pro-2tb-ssd-pcie-40-nvme-m2-05.webp',
                    'caracteristicas' => [
                        1 => '2TB', // id_caracteristica 1: Capacidad
                        2 => '4.0 x4, NVMe', // id_caracteristica 2: Interfaz
                        3 => '7,450 MB/s', // id_caracteristica 4: Velocidad
                        4 => 'M.2 2280', // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Crucial P5 Plus 500GB SSD M.2 2280 PCIe 4.0',
                    'precio' => 98.34,
                    'stock' => 25,
                    'img1' => 'images/Productos/DiscosDuros/crucial-p5-plus-500gb-ssd-m2-2280-pcie-40-01.webp',
                    'img2' => 'images/Productos/DiscosDuros/crucial-p5-plus-500gb-ssd-m2-2280-pcie-40-02.webp',
                    'img3' => 'images/Productos/DiscosDuros/crucial-p5-plus-500gb-ssd-m2-2280-pcie-40-03.webp',
                    'img4' => 'images/Productos/DiscosDuros/crucial-p5-plus-500gb-ssd-m2-2280-pcie-40-04.webp',
                    'img5' => 'images/Productos/DiscosDuros/crucial-p5-plus-500gb-ssd-m2-2280-pcie-40-05.webp',
                    'caracteristicas' => [
                        1 => '500GB', // id_caracteristica 1: Capacidad
                        2 => '4.0 x4, NVMe', // id_caracteristica 2: Interfaz
                        3 => '4,000 MB/s', // id_caracteristica 4: Velocidad
                        4 => 'M.2 2280', // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Disco Duro Kingston NV3 2TB SSD M.2 NVMe 2280 PCIe 4.0 3D NAND',
                    'precio' => 229.99,
                    'stock' => 25,
                    'img1' => 'images/Productos/DiscosDuros/kingston-nv3-2tb-ssd-m2-nvme-2280-pcie-40-3d-nand-foto-01.webp',
                    'img2' => 'images/Productos/DiscosDuros/kingston-nv3-2tb-ssd-m2-nvme-2280-pcie-40-3d-nand-foto-02.webp',
                    'img3' => 'images/Productos/DiscosDuros/kingston-nv3-2tb-ssd-m2-nvme-2280-pcie-40-3d-nand-foto-03.webp',
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => '2TB', // id_caracteristica 1: Capacidad
                        2 => 'PCI Express 4.0', // id_caracteristica 2: Interfaz
                        3 => '6000 MB/s', // id_caracteristica 4: Velocidad
                        4 => 'M.2', // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Disco Duro Samsung 990 Pro 4TB Disco SSD 7450MB/S NVMe PCIe 4.0 M.2 Gen4',
                    'precio' => 299.99,
                    'stock' => 25,
                    'img1' => 'images/Productos/DiscosDuros/samsung-990-pro-4tb-ssd-pcie-40-nvme-m2-01.webp',
                    'img2' => 'images/Productos/DiscosDuros/samsung-990-pro-4tb-ssd-pcie-40-nvme-m2-02.webp',
                    'img3' => 'images/Productos/DiscosDuros/samsung-990-pro-4tb-ssd-pcie-40-nvme-m2-03.webp',
                    'img4' => 'images/Productos/DiscosDuros/samsung-990-pro-4tb-ssd-pcie-40-nvme-m2-04.webp',
                    'img5' => null,
                    'caracteristicas' => [
                        1 => '4TB', // id_caracteristica 1: Capacidad
                        2 => 'PCI Express 4.0', // id_caracteristica 2: Interfaz
                        3 => '7450MB/S', // id_caracteristica 4: Velocidad
                        4 => 'M.2', // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                
            ],
            9 => [ // Categoria: Procesador (id_categoria = 9)
                [
                    'nombre' => 'AMD Ryzen 7 7800X3D 4.2 GHz/5 GHz',
                    'precio' => 521.42,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'Intel Core i9-13900K 3.5 GHz/5.2 GHz',
                    'precio' => 599.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'AMD Ryzen 9 7900X 3.7 GHz/5.1 GHz',
                    'precio' => 699.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'Intel Core i9-14900K 3.2 GHz/5.3 GHz',
                    'precio' => 799.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'AMD Ryzen 9 7900X 3.7 GHz/5.1 GHz',
                    'precio' => 699.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'Intel Core i9-14900K 3.2 GHz/5.3 GHz',
                    'precio' => 799.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'AMD Ryzen 9 7900X 3.7 GHz/5.1 GHz',
                    'precio' => 699.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'Intel Core i9-14900K 3.2 GHz/5.3 GHz',
                    'precio' => 799.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'AMD Ryzen 9 7900X 3.7 GHz/5.1 GHz',
                    'precio' => 699.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                [
                    'nombre' => 'Intel Core i9-14900K 3.2 GHz/5.3 GHz',
                    'precio' => 799.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Socket
                        2 => null, // id_caracteristica 2: Nucleos
                        3 => null, // id_caracteristica 4: Hilos
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Cache
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 6: Gráficos
                    ]
                ],
                
            ],
            10 => [ // Categoria: Refrigeración (id_categoria = 10)
                [
                    'nombre' => 'Tempest Liquid Cooler 360 ARGB Kit de Refrigeración Líquida 360mm Negro',
                    'precio' => 76.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Ventiladores
                        3 => null, // id_caracteristica 4: Tamaño ventilador
                        4 => null, // id_caracteristica 5: Ruido
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Corsair iCUE LINK TITAN 360 RX RGB Kit Refrigeración Líquida 360mm Negra',
                    'precio' => 190.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Ventiladores
                        3 => null, // id_caracteristica 4: Tamaño ventilador
                        4 => null, // id_caracteristica 5: Ruido
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Tempest Cooler 4Pipes 2x120mm RGB Ventilador CPU Negro',
                    'precio' => 23.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Ventiladores
                        3 => null, // id_caracteristica 4: Tamaño ventilador
                        4 => null, // id_caracteristica 5: Ruido
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Nox Hummer H-212 CPU Cooler',
                    'precio' => 27.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Ventiladores
                        3 => null, // id_caracteristica 4: Tamaño ventilador
                        4 => null, // id_caracteristica 5: Ruido
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Noctua NH-D15S',
                    'precio' => 99.90,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Ventiladores
                        3 => null, // id_caracteristica 4: Tamaño ventilador
                        4 => null, // id_caracteristica 5: Ruido
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            11 => [ // Categoria: Memoria RAM (id_categoria = 11)
                [
                    'nombre' => 'Acer Predator Vesta II RGB DDR5 6000MHz 32GB 2x16GB CL32',
                    'precio' => 125.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Modulos
                        3 => null, // id_caracteristica 4: Tipo
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Latencia
                        6 => null, // id_caracteristica 7: Consumo
                    ]
                ],
                [
                    'nombre' => 'Corsair Vengeance DDR5 6400MHz PC5-51200 32GB 2x16GB CL32 Negra',
                    'precio' => 139.98,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Modulos
                        3 => null, // id_caracteristica 4: Tipo
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Latencia
                        6 => null, // id_caracteristica 7: Consumo
                    ]
                ],
                [
                    'nombre' => 'Kingston FURY Beast DDR4 3200 MHz 16GB 2x8GB CL16',
                    'precio' => 35.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Modulos
                        3 => null, // id_caracteristica 4: Tipo
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Latencia
                        6 => null, // id_caracteristica 7: Consumo
                    ]
                ],
                [
                    'nombre' => 'G.Skill Trident Z RGB DDR4 3600 MHz 32GB 2x16GB CL16',
                    'precio' => 99.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Modulos
                        3 => null, // id_caracteristica 4: Tipo
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Latencia
                        6 => null, // id_caracteristica 7: Consumo
                    ]
                ],
                [
                    'nombre' => 'HyperX Predator DDR4 3200 MHz 16GB 2x8GB CL16',
                    'precio' => 59.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Modulos
                        3 => null, // id_caracteristica 4: Tipo
                        4 => null, // id_caracteristica 5: Frecuencia
                        5 => null, // id_caracteristica 6: Latencia
                        6 => null, // id_caracteristica 7: Consumo
                    ]
                ],

            ],
            12 => [ // Categoria: Fuente de alimentación (id_categoria = 12)
                [
                    'nombre' => 'Tempest PSU 750W Fuente de Alimentación',
                    'precio' => 30.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Potencia
                        2 => null, // id_caracteristica 2: Certificacion
                        3 => null, // id_caracteristica 4: Conectores
                        4 => null, // id_caracteristica 5: Modular
                        5 => null, // id_caracteristica 6: Ventilador
                        6 => null, // id_caracteristica 7: Dimensiones
                    ]
                ],
                [
                    'nombre' => 'Corsair RM850x 850W 80 Plus Gold Modular Fuente de Alimentación',
                    'precio' => 119.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Potencia
                        2 => null, // id_caracteristica 2: Certificacion
                        3 => null, // id_caracteristica 4: Conectores
                        4 => null, // id_caracteristica 5: Modular
                        5 => null, // id_caracteristica 6: Ventilador
                        6 => null, // id_caracteristica 7: Dimensiones
                    ]
                ],
                [
                    'nombre' => 'Nox Hummer GD750 750W 80 Plus Gold Modular Fuente de Alimentación',
                    'precio' => 89.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Potencia
                        2 => null, // id_caracteristica 2: Certificacion
                        3 => null, // id_caracteristica 4: Conectores
                        4 => null, // id_caracteristica 5: Modular
                        5 => null, // id_caracteristica 6: Ventilador
                        6 => null, // id_caracteristica 7: Dimensiones
                    ]
                ],
                [
                    'nombre' => 'Gigabyte P750GM 750W 80 Plus Gold Full Modular',
                    'precio' => 91.98,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Potencia
                        2 => null, // id_caracteristica 2: Certificacion
                        3 => null, // id_caracteristica 4: Conectores
                        4 => null, // id_caracteristica 5: Modular
                        5 => null, // id_caracteristica 6: Ventilador
                        6 => null, // id_caracteristica 7: Dimensiones
                    ]
                ],
                [
                    'nombre' => 'MSI MAG A850GL PCIE5 850W 80 PLUS Gold Modular',
                    'precio' => 133.70,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Potencia
                        2 => null, // id_caracteristica 2: Certificacion
                        3 => null, // id_caracteristica 4: Conectores
                        4 => null, // id_caracteristica 5: Modular
                        5 => null, // id_caracteristica 6: Ventilador
                        6 => null, // id_caracteristica 7: Dimensiones
                    ]
                ],
            ],
            13 => [ // Categoria: Otros componentes (id_categoria = 13)
                [
                    'nombre' => 'Tempest Umbra RGB Torre ATX Negra',
                    'precio' => 55.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Bahias
                        3 => null, // id_caracteristica 4: Ventiladores
                        4 => null, // id_caracteristica 5: Tamaño Ventilador
                        5 => null, // id_caracteristica 6: Ruido
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 8: Canales
                        8 => null, // id_caracteristica 9: conectores
                        9 => null, // id_caracteristica 10: Frecuencia
                        10 => null, // id_caracteristica 11: Resolucion
                    ]
                ],
                [
                    'nombre' => 'Corsair iCUE 5000X RGB Cristal Templado ATX Negra',
                    'precio' => 199.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Bahias
                        3 => null, // id_caracteristica 4: Ventiladores
                        4 => null, // id_caracteristica 5: Tamaño Ventilador
                        5 => null, // id_caracteristica 6: Ruido
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 8: Canales
                        8 => null, // id_caracteristica 9: conectores
                        9 => null, // id_caracteristica 10: Frecuencia
                        10 => null, // id_caracteristica 11: Resolucion
                    ]
                ],
                [
                    'nombre' => 'Nox Hummer ZS ATX Negra',
                    'precio' => 39.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Bahias
                        3 => null, // id_caracteristica 4: Ventiladores
                        4 => null, // id_caracteristica 5: Tamaño Ventilador
                        5 => null, // id_caracteristica 6: Ruido
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 8: Canales
                        8 => null, // id_caracteristica 9: conectores
                        9 => null, // id_caracteristica 10: Frecuencia
                        10 => null, // id_caracteristica 11: Resolucion
                    ]
                ],
                [
                    'nombre' => 'Gigabyte C200 ATX Negra',
                    'precio' => 49.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Bahias
                        3 => null, // id_caracteristica 4: Ventiladores
                        4 => null, // id_caracteristica 5: Tamaño Ventilador
                        5 => null, // id_caracteristica 6: Ruido
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 8: Canales
                        8 => null, // id_caracteristica 9: conectores
                        9 => null, // id_caracteristica 10: Frecuencia
                        10 => null, // id_caracteristica 11: Resolucion
                    ]
                ],
                [
                    'nombre' => 'MSI MAG FORGE 100R ATX Negra',
                    'precio' => 59.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Bahias
                        3 => null, // id_caracteristica 4: Ventiladores
                        4 => null, // id_caracteristica 5: Tamaño Ventilador
                        5 => null, // id_caracteristica 6: Ruido
                        6 => null, // id_caracteristica 7: Consumo
                        7 => null, // id_caracteristica 8: Canales
                        8 => null, // id_caracteristica 9: conectores
                        9 => null, // id_caracteristica 10: Frecuencia
                        10 => null, // id_caracteristica 11: Resolucion
                    ]
                ],
            ],
            14 => [ // Categoria: PC sobremesa (id_categoria = 14)
                [
                    'nombre' => 'HP M01-F3005ns AMD Ryzen 5 5600G/16GB/512GB SSD',
                    'precio' => 439.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Fuentes de alimentación
                        6 => null, // id_caracteristica 7: Refrigeración
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Ordenador Sobremesa HP OMEN 35L GT16-0001ns AMD Ryzen 5 8500G/16GB/1TB SSD/RTX 4060 Ti',
                    'precio' => 1269.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Fuentes de alimentación
                        6 => null, // id_caracteristica 7: Refrigeración
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Ordenador Sobremesa HP Victus TG02-0187ns AMD Ryzen 7 5700G/32GB/1TB SSD/RTX 4060',
                    'precio' => 999.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Fuentes de alimentación
                        6 => null, // id_caracteristica 7: Refrigeración
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'HP Pavilion TP01-4005ns Intel Core i5-13400/16GB/1TB SSD',
                    'precio' => 799.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Fuentes de alimentación
                        6 => null, // id_caracteristica 7: Refrigeración
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Ordenador Sobremesa ASUS ROG Strix G13CHR-71470F0530 Intel Core i7-14700F/32GB/1TB SSD/RTX 4060 Ti',
                    'precio' => 1599.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Fuentes de alimentación
                        6 => null, // id_caracteristica 7: Refrigeración
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
            ],
            15 => [ // Categoria: Portátiles (id_categoria = 15)
                [
                    'nombre' => 'Portátil Acer Gaming Nitro V 15 ANV15-51 Intel Core i7-13620H/16GB/512GB SSD/RTX 4050/15.6"',
                    'precio' => 799.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Battería
                        6 => null, // id_caracteristica 7: Pantalla
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Portátil ASUS TUF Gaming F15 FX506HM-HN001 Intel Core i5-12400H/16GB/512GB SSD/RTX 4050/15.6"',
                    'precio' => 899.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Battería
                        6 => null, // id_caracteristica 7: Pantalla
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Portátil HP Victus 16-e0001ns Intel Core i7-14700H/16GB/512GB SSD/RTX 4050/16.1"',
                    'precio' => 999.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Battería
                        6 => null, // id_caracteristica 7: Pantalla
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Portátil MSI Katana GF66 11UD-001XES Intel Core i5-11400H/16GB/512GB SSD/RTX 4050/15.6"',
                    'precio' => 1099.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Battería
                        6 => null, // id_caracteristica 7: Pantalla
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
                [
                    'nombre' => 'Portátil ASUS ROG Strix G15 G513RH-HN001 Intel Core i7-14700H/16GB/512GB SSD/RTX 4050/15.6"',
                    'precio' => 1199.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Procesador
                        2 => null, // id_caracteristica 2: Memoría RAM
                        3 => null, // id_caracteristica 4: Tarjeta Gráfica
                        4 => null, // id_caracteristica 5: Disco Duro
                        5 => null, // id_caracteristica 6: Battería
                        6 => null, // id_caracteristica 7: Pantalla
                        7 => null, // id_caracteristica 8: Conexiones
                        8 => null, // id_caracteristica 9: Sistema Operativo
                    ]
                ],
            ],
            16 => [ // Categoria: Monitores (id_categoria = 16)
                [
                    'nombre' => 'Monitor AOC 24B3HA2 23.8" LED IPS FullHD 100Hz',
                    'precio' => 74.90,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 2: Resolución
                        3 => null, // id_caracteristica 4: frecuencia
                        4 => null, // id_caracteristica 5: Panel
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 9: consumo
                    ]
                ],
                [
                    'nombre' => 'Monitor ASUS VP249HE 23.8" LED IPS FullHD 75Hz',
                    'precio' => 99.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 2: Resolución
                        3 => null, // id_caracteristica 4: frecuencia
                        4 => null, // id_caracteristica 5: Panel
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 9: consumo
                    ]
                ],
                [
                    'nombre' => 'Monitor HP 24m 23.8" LED IPS FullHD 75Hz',
                    'precio' => 109.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 2: Resolución
                        3 => null, // id_caracteristica 4: frecuencia
                        4 => null, // id_caracteristica 5: Panel
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 9: consumo
                    ]
                ],
                [
                    'nombre' => 'Monitor LG 24MK400H-B 23.8" LED TN FullHD 75Hz',
                    'precio' => 119.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 2: Resolución
                        3 => null, // id_caracteristica 4: frecuencia
                        4 => null, // id_caracteristica 5: Panel
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 9: consumo
                    ]
                ],
                [
                    'nombre' => 'Monitor Samsung S24F354FHU 23.5" LED PLS FullHD 75Hz',
                    'precio' => 129.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 2: Resolución
                        3 => null, // id_caracteristica 4: frecuencia
                        4 => null, // id_caracteristica 5: Panel
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 9: consumo
                    ]
                ],
            ],
            17 => [ // Categoria: Teclados (id_categoria = 17)
                [
                    'nombre' => 'Tempest K11 Ogre Teclado Mecánico Gaming RGB Negro',
                    'precio' => 20.29,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Retroiluminacion
                        4 => null, // id_caracteristica 5: Distribucion
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Newskill Serike V2 Teclado Mecánico Gaming RGB Blanco NewSwitch Red',
                    'precio' => 68.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Retroiluminacion
                        4 => null, // id_caracteristica 5: Distribucion
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Logitech MK270 Combo Teclado y Ratón Inalámbrico para Windows, Ratón Compacto, 8 Teclas Multimedia',
                    'precio' => 28.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Retroiluminacion
                        4 => null, // id_caracteristica 5: Distribucion
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Logitech G213 Prodigy Teclado Gaming',
                    'precio' => 52,99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Retroiluminacion
                        4 => null, // id_caracteristica 5: Distribucion
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],

            ],
            18 => [ // Categoria: Ratones (id_categoria = 18)
                [
                    'nombre' => 'Tempest X8 Keeper RGB Ratón Gaming 10.000 DPI Negro',
                    'precio' => 13.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Sensor
                        4 => null, // id_caracteristica 5: Botones
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            19 => [ // Categoria: Sillas (id_categoria = 19)
                [
                    'nombre' => 'Corsair TC100 RELAXED v2 Fabric Silla Gaming Negra con Cojín y Almohada Cervical Grises',
                    'precio' => 219.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Material
                        2 => null, // id_caracteristica 2: Reposabrazos
                        3 => null, // id_caracteristica 4: reclinable
                        4 => null, // id_caracteristica 5: Peso maximo
                    ]
                ],
            ],
            20 => [ // Categoria: Almacenamiento (id_categoria = 20)
                [
                    'nombre' => 'Disco Duro Toshiba Canvio Basics 4TB Disco Externo Portátil USB 3.2 Negro',
                    'precio' => 104.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Corsair EX100U Disco Duro Externo Portátil SSD 1TB USB-C',
                    'precio' => 96.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Kingston Data Traveler Exodia 64GB USB 3.2',
                    'precio' => 3.95,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'SanDisk Extreme microSDXC 256GB UHS-I A2 V30 Clase 10 con Adaptador',
                    'precio' => 29.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'Kingston Canvas Select Plus MicroSDXC UHS-I 256GB Clase 10',
                    'precio' => 19.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
                [
                    'nombre' => 'SanDisk Tarjeta Micro SDXC 1TB UHS-I para Nintendo Switch Edición Zelda',
                    'precio' => 129.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Capacidad
                        2 => null, // id_caracteristica 2: Interfaz
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Formato
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            21 => [ // Categoria: Otros (id_categoria = 21)
                [
                    'nombre' => 'Razer Kiyo Pro Webcam FullHD',
                    'precio' => 99.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Resolucion
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Microfono
                        4 => null, // id_caracteristica 5: Potencia
                        5 => null, // id_caracteristica 6: Conexiones
                        6 => null, // id_caracteristica 7: Autonomia
                        7 => null, // id_caracteristica 8: Consumo
                    ]
                ],
            ],
            22 => [ // Categoria: Impresoras (id_categoria = 22)
                [
                    'nombre' => 'Brother MFC-L2800DW Multifunción Láser Monocromo WiFi Dúplex Fax',
                    'precio' => 159.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Tecnologia
                        3 => null, // id_caracteristica 4: Velocidad
                        4 => null, // id_caracteristica 5: Conexiones
                        5 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            23 => [ // Categoria: Redes (id_categoria = 23)
                [
                    'nombre' => 'TP-Link Archer AX53 Router Wi-Fi 6 Gigabit de Doble Banda AX3000',
                    'precio' => 64.90,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 4: Velocidad
                        3 => null, // id_caracteristica 5: Conexiones
                        4 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            24 => [ // Categoria: Cables (id_categoria = 24)
                [
                    'nombre' => 'Nanocable Bobina Cable de Red Cat.7 SFTP PIMF AWG23 100m Naranja',
                    'precio' => 94.94,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 4: Longitud
                        3 => null, // id_caracteristica 5: Conexiones
                    ]
                ],
            ],
            25 => [ // Categoria: Televisores (id_categoria = 25)
                [
                    'nombre' => 'LG 43UR781C0LK 43" LED UltraHD 4K HDR10',
                    'precio' => 315.62,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tamaño
                        2 => null, // id_caracteristica 4: Resolucion
                        3 => null, // id_caracteristica 5: Frecuencia
                        4 => null, // id_caracteristica 6: Conexiones
                        5 => null, // id_caracteristica 7: Consumo
                    ]
                ],
            ],
            26 => [ // Categoria: Video (id_categoria = 26)
                [
                    'nombre' => 'LG BP250 Reproductor Blu-Ray',
                    'precio' => 140.60,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Resolucion
                        2 => null, // id_caracteristica 4: Frecuencia
                        3 => null, // id_caracteristica 5: Conexiones
                        4 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            27 => [ // Categoria: Proyección (id_categoria = 27)
                [
                    'nombre' => 'Xiaomi Mi Smart Projector 2 Proyector ANSI DLP FullHD 500 Lúmenes',
                    'precio' => 419.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Resolucion
                        2 => null, // id_caracteristica 4: Brillo
                        3 => null, // id_caracteristica 5: Conexiones
                        4 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ],
            28 => [ // Categoria: Accesorios (id_categoria = 28)
                [
                    'nombre' => 'Aisens Soporte de Mesa Pro Giratorio e Inclinable para Monitor/TV 9Kg de 17" a 32" Negro',
                    'precio' => 48.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Compatibilidad
                        2 => null, // id_caracteristica 2: Tamaño
                        3 => null, // id_caracteristica 3: Peso maximo
                        4 => null, // id_caracteristica 4: Inclinacion
                        5 => null, // id_caracteristica 5: Giro
                        6 => null, // id_caracteristica 1: Tipo
                        7 => null, // id_caracteristica 2: Conexion
                        8 => null, // id_caracteristica 3: Alcance
                    ]
                ],
            ],
            29 => [ // Categoria: Auriculares (id_categoria = 29)
                [
                    'nombre' => 'Tempest GHS400 Inquisitor Auriculares Gaming RGB Wireless PC',
                    'precio' => 30.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 3: Tipo de sonido
                        4 => null, // id_caracteristica 4: Cancelacion de ruido
                        5 => null, // id_caracteristica 5: Microfono
                    ]
                ],
            ],
            30 => [ // Categoria: Altavoces (id_categoria = 30)
                [
                    'nombre' => 'Logitech Speaker System Z313 Altavoces 2.1',
                    'precio' => 45.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Potencia
                        4 => null, // id_caracteristica 3: Tipo de sonido
                        5 => null, // id_caracteristica 5: Consumo
                    ]
                ],
            ],
            31 => [ // Categoria: Home Audio (id_categoria = 31)
                [
                    'nombre' => 'Denon AVC-S660H Amplificador AV 5.2 Canales 8K',
                    'precio' => 534.38,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Potencia
                        4 => null, // id_caracteristica 3: Tipo de sonido
                        5 => null, // id_caracteristica 5: Consumo
                    ]
                ],
            ],
            32 => [ // Categoria: HiFi / Reproductores (id_categoria = 32)
                [
                    'nombre' => 'LG CM2460DAB Micro Cadena Bluetooth con 100W Negra',
                    'precio' => 119.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Potencia
                        4 => null, // id_caracteristica 3: Tipo de sonido
                        5 => null, // id_caracteristica 5: Consumo
                    ]
                ],
            ],
            33 => [ // Categoria: Audio Profesional (id_categoria = 33)
                [
                    'nombre' => 'Pioneer DJ DDJ-200 Controlador 2 Canales con Bluetooth1',
                    'precio' => 159.99,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 4: Potencia
                        4 => null, // id_caracteristica 3: Tipo de sonido
                        5 => null, // id_caracteristica 5: Consumo
                    ]
                ],
            ],
            34 => [ // Categoria: Micrófonos (id_categoria = 34)
                [
                    'nombre' => 'Logitech G Yeti GX Micrófono de Superficie Negro',
                    'precio' => 115.00,
                    'stock' => 25,
                    'img1' => null,
                    'img2' => null,
                    'img3' => null,
                    'img4' => null,
                    'img5' => null,
                    'caracteristicas' => [
                        1 => null, // id_caracteristica 1: Tipo
                        2 => null, // id_caracteristica 2: Conexion
                        3 => null, // id_caracteristica 3: Direccionalidad
                        4 => null, // id_caracteristica 4: Cancelacion de sonido
                        5 => null, // id_caracteristica 5: Frecuencia
                        6 => null, // id_caracteristica 6: Consumo
                    ]
                ],
            ]
        ];

        // Insertar productos por cada categoría
        foreach ($productosPorCategoria as $categoriaId => $productos) {
            foreach ($productos as $producto) {
                $productoCreado = Producto::create([
                    'fk_id_categoria' => $categoriaId,
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'stock' => $producto['stock'],
                    'fk_id_promocion' => $producto['fk_id_promocion'] ?? null,
                    'img1' => $producto['img1'] ?? null,
                    'img2' => $producto['img2'] ?? null,
                    'img3' => $producto['img3'] ?? null,
                    'img4' => $producto['img4'] ?? null,
                    'img5' => $producto['img5'] ?? null,
                ]);
    
                // Agregar las características para el producto
                if (isset($producto['caracteristicas'])) {
                    foreach ($producto['caracteristicas'] as $idCaracteristica => $valor) {
                        ProductoCaracteristica::create([
                            'fk_id_producto' => $productoCreado->id_producto, // Usar el ID del producto creado
                            'fk_id_caracteristica' => $idCaracteristica,
                            'valor' => $valor ?? null,
                        ]);
                    }
                }
            }
        }
    }
}