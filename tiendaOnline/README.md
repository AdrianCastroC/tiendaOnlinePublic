# Proyecto fin de ciclo

![Imagen de la aplicacion](public/images/ImagenApp.png)

## Descripción

> Este proyecto es una plataforma de comercio electrónico centrada en la venta de productos de tecnología. Su objetivo es ofrecer a los usuarios una experiencia de compra fácil, rápida y segura, con una interfaz moderna que permite navegar por productos de distintas categorías. Los usuarios pueden buscar productos, agregar al carrito y proceder al pago sin complicaciones. Además, los administradores tienen la capacidad de gestionar productos, categorías y pedidos, asegurando que la tienda se mantenga organizada y actualizada. Utiliza Laravel como framework backend para asegurar un alto rendimiento y escalabilidad, lo que permite gestionar eficientemente el tráfico y las operaciones de la tienda online.

## Instalación / Puesta en marcha

1. **Ubicación del código:**
   - Dirígete a la carpeta donde deseas alojar el código de la aplicación.

2. **Clonar el repositorio:**
   - Usa el siguiente comando para clonar el repositorio:
     ```bash
     git clone https://github.com/AdrianCastroC/tiendaOnlinePublic.git
     ```

3. **Acceder a la carpeta de la aplicación:**
   - Entra en la carpeta de la aplicación con:
     ```bash
     cd tiendaOnlinePublic/tiendaOnline
     ```

4. **Verificar la versión de PHP:**
   - Asegúrate de tener **PHP 8.2 o superior**. Si no es así, actualiza PHP. Además, asegúrate de tener **Composer** instalado.

5. **Instalar dependencias con Composer:**
   - Ejecuta el siguiente comando para instalar las dependencias:
     ```bash
     composer install
     ```
   - Luego, actualiza Composer con:
     ```bash
     composer update
     ```

6. **Generar clave de cifrado de Laravel:**
   - Ejecuta:
     ```bash
     php artisan key:generate
     ```

7. **Instalar dependencias de npm:**
   - Ejecuta:
     ```bash
     npm install
     ```

8. **Configurar el archivo `.env`:**
   - En **Windows**, ejecuta:
     ```bash
     copy .env.example .env
     ```
   - En **Linux**, ejecuta:
     ```bash
     cp .env.example .env
     ```
   - Luego, edita el archivo `.env` con tus configuraciones, como las claves de correo, Stripe y PayPal.

9. **Realizar migraciones y seeders:**
   - Ejecuta las migraciones:
     ```bash
     php artisan migrate --force
     ```
   - Ejecuta los seeders para poblar la base de datos:
     ```bash
     php artisan db:seed
     ```

10. **Ejecutar npm:**
    - Ejecuta el siguiente comando para compilar los assets:
      ```bash
      npm run dev
      ```

11. **Iniciar el servidor de desarrollo:**
    - Ejecuta el siguiente comando para iniciar el servidor de Laravel:
      ```bash
      php artisan serve
      ```

12. **Ejecutar ambos comandos en paralelo:**
    - Asegúrate de que ambos comandos (`npm run dev` y `php artisan serve`) estén corriendo al mismo tiempo en dos terminales separadas.

13. **Acceder a la aplicación:**
    - Abre el navegador y accede a:
      ```
      http://127.0.0.1:8000
      ```
      La aplicación debería estar funcionando correctamente.


## Uso

> La plataforma está diseñada para que los usuarios realicen compras de manera sencilla y rápida. Los usuarios pueden explorar las categorías de productos disponibles, filtrar por características y añadir productos al carrito de compras. El proceso de compra es fluido, permitiendo a los usuarios realizar pagos de manera segura sin complicaciones.
> Los administradores, por otro lado, tienen acceso a un panel donde pueden gestionar el inventario de productos, crear o editar categorías, y monitorear el estado de los pedidos. Además, pueden generar informes sobre el rendimiento de la tienda y gestionar las ventas de manera eficiente. Todo esto, con una interfaz gráfica intuitiva que facilita tanto la compra como la gestión administrativa.

## Sobre el autor

> Soy un técnico superior en Desarrollo de Aplicaciones Web con experiencia en lenguajes como Java, PHP, C#, JavaScript, Kotlin y experiencia en frontend con CSS, Bootstrap, Tailwind; Tambien poseo capacidades para desarrollar en Android y aplicaciones de escritorio. Me centro principalmente en el desarrollo frontend, buscando siempre crear interfaces de usuario atractivas y funcionales. Tengo experiencia utilizando frameworks como Laravel y .NET para el desarrollo web, y sé cómo integrar estas tecnologías para ofrecer una experiencia óptima.
> Mi experiencia en JavaScript y PHP me permite trabajar con tecnologías backend y frontend, asegurando que las aplicaciones sean completas y eficientes. Además, cuento con sólidos conocimientos en Bootstrap y CSS para crear diseños responsivos que se adapten a distintos dispositivos y tamaños de pantalla.
> Elegí este proyecto para aplicar mis conocimientos y seguir aprendiendo sobre el desarrollo de aplicaciones web y mejorar mis habilidades en diseño de interfaces.
> Para contactarme, puedes enviarme un correo a [contacto@acastro.dev] o conectar conmigo a través de [LinkedIn](https://www.linkedin.com/in/adrián-castro-cajade) para discutir posibles colaboraciones o cualquier consulta relacionada con el proyecto.

## Licencia

> Este proyecto está licenciado bajo la GNU General Public License Version 3. Esta licencia garantiza que cualquier persona puede usar, modificar y distribuir este software, siempre que lo haga bajo los mismos términos de la licencia. Además, cualquier obra derivada debe ser compartida bajo la misma licencia, asegurando que el proyecto y sus derivados permanezcan libres y accesibles para todos.
>Para más detalles, consulta el archivo [LICENSE] (LICENSE) en la raíz del repositorio, donde se encuentra el texto completo de la licencia.
>Al usar este proyecto, aceptas los términos de la GNU General Public License Version 3.


## Índice

1. Anteproyecto
    * 1.1. [Idea](anteproyecto/1_idea.md)
    * 1.2. [Necesidades](anteproyecto/2_necesidades.md)
    * 1.3. [Análisis](anteproyecto/3_analise.md)


## Guía de contribución

> 1. **Realización de nuevas funcionalidades**: Si deseas agregar una nueva funcionalidad, asegúrate de que esté bien documentada y de que pase las pruebas existentes o agregues nuevas pruebas si es necesario.
> 2. **Corrección de errores y optimización**: Si encuentras algún error o consideras que el código puede optimizarse, por favor, abre un *issue* detallando el problema o realiza una *pull request* con las correcciones.
> 3. **Pruebas automatizadas**: Asegúrate de que el código sea compatible con las pruebas automatizadas existentes. Si agregas nuevas funcionalidades, incluye pruebas automatizadas para garantizar su correcto funcionamiento.
> 4. **Mejoras en la interfaz**: Si tienes sugerencias para mejorar la interfaz de usuario, puedes crear un diseño o una propuesta de mejora y someterla a revisión.
> 5. **Desarrollo de plugins o extensiones**: Si deseas desarrollar plugins o extensiones que mejoren el proyecto, sigue las pautas de codificación del repositorio y crea una propuesta de integración.
> Para contribuir, simplemente haz un *fork* del repositorio, crea una nueva rama con tu contribución y envía un *pull request*. Asegúrate de seguir las mejores prácticas de desarrollo y de documentar tu código para facilitar su revisión.

## Links

> - [Laravel Documentation](https://laravel.com/docs) – Documentación oficial de Laravel.
> - [Tailwind CSS](https://tailwindcss.com/) – Framework de CSS utilizado para el diseño de la interfaz.
> - [GitHub Repository](https://github.com/AdrianCastroC/tiendaOnlinePublic) – Enlace al repositorio donde puedes ver y contribuir al código.
