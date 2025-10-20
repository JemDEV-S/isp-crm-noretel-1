# 🌐 ISP-CRM — Sistema Integral para Proveedores de Internet

**ISP-CRM** es un sistema modular desarrollado en **Laravel** que centraliza la gestión comercial, técnica y administrativa de empresas proveedoras de servicios de Internet (ISP).  
Su objetivo es automatizar los procesos de atención al cliente, soporte técnico, facturación, control de red, gestión de personal y análisis de datos, todo en una sola plataforma.

---

## 🚀 Características Principales

- Arquitectura **modular y escalable**.
- API RESTful para interoperabilidad entre módulos.
- Gestión completa de **clientes, servicios, contratos y facturación**.
- Paneles administrativos con roles y permisos.
- Control de inventario, soporte técnico y red en tiempo real.
- Dashboards y reportes analíticos personalizables.
- Compatible con **MySQL / PostgreSQL**.
- Autenticación mediante **JWT** y control de acceso granular.
- Integraciones externas con pasarelas de pago, ERPs o SIGA.

---

## 🧩 Módulos del Sistema

| N° | Módulo | Descripción |
|----|---------|-------------|
| 1 | **Gestión de Clientes** | Administración completa de clientes, documentación, contactos e historial de interacciones. |
| 2 | **Servicios y Planes** | Catálogo de servicios (Internet, TV, telefonía), reglas de compatibilidad y promociones. |
| 3 | **Contratos** | Ciclo de vida contractual, servicios contratados, renovaciones y asignaciones técnicas. |
| 4 | **Operaciones de Campo** | Instalaciones, asignación de técnicos, planificación de rutas y firmas digitales. |
| 5 | **Inventario y Recursos** | Control de equipos, materiales, stock, garantías y mantenimientos. |
| 6 | **Soporte Técnico** | Tickets, incidencias, base de conocimiento, SLA y métricas de atención. |
| 7 | **Infraestructura de Red** | Gestión de nodos, OLTs, equipos de red, monitoreo y alertas. |
| 8 | **Comercial y Marketing** | Leads, oportunidades, cotizaciones, campañas y reportes de ventas. |
| 9 | **Facturación y Cobranza** | Facturación automática, pagos, notas de crédito, recordatorios y estados de cuenta. |
| 10 | **Recursos Humanos** | Empleados, capacitaciones, desempeño, zonas de trabajo y asistencias. |
| 11 | **Proyectos** | Gestión de proyectos técnicos y de expansión con cronogramas y presupuestos. |
| 12 | **Analytics y Reportes** | Dashboards de indicadores, métricas operativas y análisis de tendencias. |
| 13 | **Administración del Sistema** | Configuraciones generales, roles, permisos, logs, integraciones y seguridad. |

---

## 🏗️ Arquitectura del Proyecto

El sistema sigue una arquitectura **limpia y modular**, basada en principios de **Domain-Driven Design (DDD)** y **Clean Architecture**.

/app
├── Modules/
│ ├── Customers/
│ ├── Services/
│ ├── Contracts/
│ ├── FieldOperations/
│ ├── Inventory/
│ ├── Support/
│ ├── Network/
│ ├── Sales/
│ ├── Billing/
│ ├── HumanResources/
│ ├── Projects/
│ ├── Analytics/
│ └── System/
├── Http/
│ ├── Controllers/
│ ├── Middleware/
│ └── Requests/
├── Models/
├── Services/
├── Repositories/
├── Observers/
├── Events/
├── Jobs/
└── Providers/
Cada módulo contiene sus propias capas internas:
- **Models** → Entidades y relaciones Eloquent  
- **Controllers** → Lógica de entrada/salida (API)  
- **Services** → Reglas de negocio  
- **Repositories** → Acceso a datos  
- **Requests** → Validación de datos  
- **Resources** → Formato de respuesta JSON  

---

## ⚙️ Requisitos Previos

Asegúrate de tener instalados los siguientes componentes:

- **PHP** >= 8.2  
- **Composer** >= 2.x  
- **MySQL** o **PostgreSQL**  
- **Node.js** >= 18.x  
- **NPM** o **Yarn**  
- **Git**

