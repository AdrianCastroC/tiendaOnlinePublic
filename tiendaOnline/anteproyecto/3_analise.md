# Requirimentos do Sistema

Este documento describe os requirimentos para **Tienda online** especificando que funcionalidade ofrecerá e de que xeito.

## Descrición Xeral

Descrición xeral do proxecto: O proxecto consiste na creación dunha tenda online especializada en compoñentes de ordenador, periféricos e produtos electrónicos, enfocada en ofrecer unha experiencia de compra intuitiva e eficiente. A plataforma permitirá xestionar un amplo catálogo de produtos e ofrecer unha navegación rápida e segura para os usuarios.

## Funcionalidades

As funcionalidades que o proxecto ofrecerá son as seguintes:

- **Xestión de clientes na BD**: Creación, actualización e eliminación de perfís de usuario. Cada usuario terá acceso aos seus datos persoais e histórico de compras.
- **Xestión de pedidos**: Sistema de control e seguimento de pedidos, incluíndo o estado do envío, facturación e notificacións ao usuario.
- **Xestión de inventario**: Control do stock de produtos dispoñibles, actualización automática tras cada compra.
- **Carrito de compras dinámico**: Permitir aos usuarios engadir produtos ao carrito, visualizar o prezo total e proceder ao pagamento.
- **Pasarela de pago**: Integración con sistemas de pagamento como PayPal ou Stripe.
- **Panel de administración**: Para a xestión do catálogo de produtos, usuarios, e visualización de métricas e informes de vendas.
- **Sistema de autenticación**: Xestión de roles de usuario e sistema de acceso seguro.
- **Sección de ofertas**: Mostrará produtos con descontos ou promocións especiais, que serán actualizadas desde o backend.
- **Envío de correos con promocións**: Envío automático de correos electrónicos aos clientes rexistrados, ofrecendo promocións e ofertas personalizadas, xestionado a través do backend.
- **Envío de facturas en PDF**: Ao completar unha compra, o sistema xerará e enviará automaticamente unha factura en formato PDF ao cliente vía correo electrónico.

Estas funcionalidades contarán cos seguintes actores principais:
- **Administrador**: Xestiona produtos, inventario e pedidos.
- **Cliente**: Realiza compras e xestiona o seu perfil.

## Requerimentos non funcionais

Os requirimentos non funcionais inclúen:
- **Rendemento**: A plataforma deberá ser capaz de soportar múltiples solicitudes simultáneas sen perder eficiencia.
- **Seguridade**: Os datos persoais e financeiros dos usuarios estarán protexidos mediante protocolos de cifrado como HTTPS e OAuth2.
- **Escalabilidade**: O sistema deberá poder escalar facilmente para soportar un número crecente de usuarios e produtos.

## Tipos de Usuarios

- **Administrador**: Terá acceso completo ao sistema, podendo xestionar clientes, pedidos e o inventario.
- **Cliente**: Poderá navegar pola tenda, realizar compras e consultar o seu historial de pedidos.

## Avaliación da viabilidade técnica do proxecto

### Hardware Requerido

O hardware necesario para implementar este proxecto inclúe servidores cloud ou VPS para aloxar a aplicación web. As opcións de hosting poderían ser Amazon Web Services (AWS) ou Ionos, que ofrecen a flexibilidade e capacidade de escalado necesarias para o proxecto.

### Software

O proxecto utilizará as seguintes tecnoloxías de software:
- **Backend**: **PHP** con **MySQL** para a xestión de datos.
- **Frontend**: **HTML**, **CSS** e **JavaScript** para o desenvolvemento da interface de usuario.

Estas ferramentas son ideais para un proxecto de e-commerce polas súas funcionalidades e facilidade de integración con APIs e pasarelas de pago.

### Interfaces Externos

- **Interfaces de Usuario**: Pantallas web responsivas que permitirán a interacción co sistema mediante dispositivos móbiles ou de escritorio.
- **Interfaces de Software**: API REST para a comunicación entre o frontend e backend, e integración con pasarelas de pago externas (Stripe/PayPal).

### Interfaces Hardware

Non se prevé o uso de interfaces hardware específicos, agás o uso de servidores para a aloxar o proxecto.

### Interfaces Software

O sistema permitirá conexións API para a xestión de datos entre a interface de usuario e o servidor, garantindo a actualización dinámica de información.

## Análise de Riscos e Interesados

Os interesados no proxecto inclúen:
- **Usuarios finais**: Clientes que compren a través da tenda.
- **Administradores**: Persoas encargadas de xestionar a plataforma.

Os riscos potenciais inclúen:
- **Fallas de seguridade**: Ataques de hacking ou roubo de datos, que se mitigarán con medidas de seguridade como cifrado e auditoría de código.
- **Problemas de escalabilidade**: O crecemento repentino no número de usuarios podería saturar os servidores. Isto mitigariase usando unha infraestrutura escalable en cloud.

## Actividades

As actividades para levar a cabo o proxecto inclúen:
- **Análise de requisitos**.
- **Deseño da interface e arquitectura do sistema**.
- **Desenvolvemento** do backend e frontend.
- **Testeo** de funcionalidades e seguridade.
- **Despregamento** do sistema en produción.

Estas actividades estarán organizadas mediante unha metodoloxía áxil como SCRUM.

## Melloras Futuras

No futuro, poderíase ampliar o proxecto con novas funcionalidades, tales como:
- **Recomendacións personalizadas**: Mediante algoritmos de machine learning.
- **Aplicación móbil nativa**: Para mellorar a experiencia de compra en dispositivos móbiles.
