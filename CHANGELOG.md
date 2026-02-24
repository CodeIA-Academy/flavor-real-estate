# Changelog

Todos los cambios notables de este proyecto se documentan en este archivo.

El formato se basa en [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/)
y este proyecto sigue [Semantic Versioning](https://semver.org/lang/es/).

## [0.1.0] - 2026-02-24

### Añadido

- **Custom Post Types**: `property` (Propiedades) y `flavor_agent` (Agentes)
- **7 Taxonomías**: Tipo de Propiedad, Tipo de Operación, Ubicación (jerárquica), Características, Estado de Construcción, Certificado Energético, Especialización de Agente
- **Meta Boxes**: ~25 campos para propiedades (precio, dimensiones, ubicación, referencias, multimedia, agente) y ~12 campos para agentes (contacto, profesional, redes sociales)
- **Columnas personalizadas**: Listado de propiedades con thumbnail, referencia, precio, operación, tipo, ubicación, disponibilidad y agente. Listado de agentes con foto circular, teléfono, email, especialización y conteo de propiedades
- **Página de opciones**: 4 tabs (General, Redes Sociales, Configuración, Horarios) + Dashboard + Herramientas
- **Seeder interactivo**: Generación progresiva por pasos de 8 agentes y 50 propiedades con datos realistas españoles, barra de progreso, lista de pasos y log de actividad en tiempo real
- **Imágenes de Unsplash**: Descarga automática de 3-5 imágenes por propiedad y retratos de agentes usando la API de Unsplash (requiere Access Key)
- **Términos predefinidos**: Inserción automática al activar el plugin (12 tipos de propiedad, 4 operaciones, 17+ ubicaciones jerárquicas, 18 características, 6 estados, 9 certificados energéticos, 6 especializaciones)
- **Assets admin**: CSS y JS para meta boxes, galería, badges, seeder interactivo y página de opciones
- **Autoloading PSR-4**: Carga automática de clases con namespace `Flavor\RealEstate`
- **Internacionalización**: Soporte i18n con text domain `flavor-real-estate`
