# Rentas - Sistema de Gestión de Arrendamientos

## 1. Resumen Profesional para CV (2-3 líneas)
Lideré el diseño y desarrollo full-stack de **Rentas**, un sistema integral de gestión inmobiliaria (Property Management) utilizando **Laravel 12** y **Tailwind CSS**. Implementé portales interactivos tanto para administradores como para inquilinos, automatización de notificaciones, flujos de facturación y pagos masivos, optimizando la administración operativa a través de una arquitectura modular y procesos automatizados en segundo plano.

## 2. Stack Tecnológico
*   **Backend:** PHP 8.2+, Laravel 12.0
*   **Frontend:** Blade Templates, Tailwind CSS v4, Vanilla JS / Axios
*   **Build Tools & Bundlers:** Vite, Node.js, npm
*   **Base de Datos:** SQLite / MySQL (gestionado mediante migraciones y Eloquent ORM)
*   **Herramientas & Ecosistema:** Artisan Console, Node.js `child_process` (para automatización de tareas)

## 3. Funcionalidades Clave Desarrolladas
*   **Portal Dual (Admin e Inquilinos):** Construí interfaces diferenciadas; un dashboard administrativo completo y un portal orientado a clientes web/móvil con navegación inferior (Bottom Bar) para que los inquilinos gestionen su perfil, documentos y visualicen estados de pago.
*   **Gestión del Ciclo de Vida del Arrendamiento:** Desarrollo de módulos CRUD y flujos complejos para propiedades, unidades, inquilinos, contratos (Leases) y registro de gastos.
*   **Motor de Pagos y Facturación:** Implementación de flujos de pago individuales y edición masiva (`bulk-edit`), carga de facturas/comprobantes y control visual de estados financieros (Pendiente, Facturado, Pagado).
*   **Automatización de Notificaciones:** Creación de un módulo de notificaciones automáticas y manuales para contratos, alertando sobre vencimientos o cobros.
*   **Reportes y Auditoría:** Desarrollo de reportes de ingresos (exportables), matrices de estado y una bitácora de actividad (Activity Log) estricta para auditar cambios en el sistema.

## 4. Logros Técnicos Destacables
*   **Despachador de Tareas Independiente (Cron Alternative):** Diseñé un script nativo en Node.js (`worker.js`) para ejecutar el programador de tareas de Laravel (`schedule:run`) de manera ininterrumpida, solucionando dependencias de configuración de Cron en el servidor.
*   **Diseño de UI/UX y Sistema de Diseño Propio:** Elaboré e implementé un `DESIGN.md` con lineamientos estrictos de UI (Glassmorphism, gradientes radiales, paletas de estados, animaciones), logrando una apariencia "premium" y responsiva sin depender de plantillas prefabricadas.
*   **Arquitectura MVC Robusta y Escalable:** Separación estricta de responsabilidades en controladores especializados (`PaymentController`, `LeaseController`, `DownloadController`), asegurando un código mantenible ante la incorporación de nuevas reglas de negocio.
*   **Seguridad en Gestión Documental:** Implementé rutas y controladores de descarga segura (`DownloadController`) para proteger la privacidad de contratos y comprobantes fiscales asociados a los pagos.

## 5. Soft Skills Implícitas (Demostradas en el proyecto)
*   **Visión de Producto y Orientación al Usuario:** Evidenciado en la creación de un sistema de diseño minucioso y adaptaciones móviles específicas (como el bottom nav) priorizando la experiencia del inquilino final.
*   **Resolución de Problemas (Problem Solving):** Capacidad para buscar vías alternativas eficientes (uso de Node.js + child_process) ante limitaciones de infraestructura para la ejecución de procesos en segundo plano.
*   **Pensamiento Arquitectónico y Escalabilidad:** Demostrado en la modularización estructurada (Múltiples controladores cohesivos, rutas bien definidas) que permite escalar el proyecto a multi-sucursal o multi-empresa fácilmente.
*   **Atención al Detalle:** Reflejada en la consistencia de estilos, manejo preciso de estados financieros y el mantenimiento de bitácoras de auditoría para seguridad.
