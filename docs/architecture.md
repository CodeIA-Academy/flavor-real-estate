# Arquitectura — Flavor Real Estate v0.1.0

## Descripción General

Plugin de WordPress para gestión inmobiliaria completa. Gestiona propiedades, agentes, taxonomías y configuración de la inmobiliaria usando exclusivamente APIs nativas de WordPress (sin dependencias externas).

## Stack Técnico

- **WordPress**: 6.0+
- **PHP**: 8.0+
- **Autoloading**: PSR-4 (Composer o fallback manual)
- **Namespace**: `Flavor\RealEstate`
- **Text Domain**: `flavor-real-estate`

## Estructura de Archivos

```
flavor-real-estate/
├── flavor-real-estate.php         → Punto de entrada, constantes, autoloader, hooks
├── uninstall.php                   → Limpieza al desinstalar
├── composer.json                   → PSR-4 autoloading
├── includes/
│   ├── Plugin.php                  → Singleton, orquesta hooks
│   ├── Activator.php               → Activación: flush rules, términos, defaults
│   ├── Deactivator.php             → Desactivación: flush rules
│   ├── PostTypes/
│   │   ├── PropertyPostType.php    → CPT: property (propiedades)
│   │   └── AgentPostType.php       → CPT: flavor_agent (agentes)
│   ├── Taxonomies/
│   │   ├── PropertyTaxonomies.php  → 6 taxonomías de property
│   │   └── AgentTaxonomies.php     → 1 taxonomía de agent
│   ├── MetaBoxes/
│   │   ├── PropertyMetaBox.php     → ~25 campos, enfoque data-driven
│   │   └── AgentMetaBox.php        → ~12 campos
│   ├── Admin/
│   │   ├── AdminMenu.php           → Menú, dashboard, settings tabs, herramientas
│   │   ├── SettingsGeneral.php     → Tab: datos empresa
│   │   ├── SettingsSocial.php      → Tab: redes sociales
│   │   ├── SettingsConfig.php      → Tab: moneda, unidades, Maps API
│   │   ├── SettingsSchedule.php    → Tab: horarios
│   │   ├── PropertyColumns.php     → Columnas custom en listado propiedades
│   │   └── AgentColumns.php        → Columnas custom en listado agentes
│   ├── Seed/
│   │   ├── Seeder.php              → Orquestador por pasos: seed/clean/AJAX progresivo
│   │   ├── AgentSeeder.php         → 8 agentes realistas con fotos de Unsplash
│   │   ├── PropertySeeder.php      → 50 propiedades con datos coherentes e imágenes
│   │   └── ImageDownloader.php     → Descarga imágenes desde Unsplash API
│   └── Helpers/
│       └── Helpers.php             → Utilidades: moneda, formato, selects
├── admin/
│   ├── css/admin-style.css         → Estilos admin
│   ├── js/admin-script.js          → Galería, file uploader, seeder AJAX
│   └── views/
│       ├── meta-box-property.php   → Vista meta box property
│       └── meta-box-agent.php      → Vista meta box agent
└── languages/                      → Traducciones
```

## Custom Post Types

| CPT | Slug | Rewrite | Icono |
|-----|------|---------|-------|
| `property` | property | /propiedades | dashicons-building |
| `flavor_agent` | flavor_agent | /agentes | dashicons-businessperson |

## Taxonomías

| Taxonomía | CPT | Jerárquica | Rewrite |
|-----------|-----|-----------|---------|
| `property_type` | property | Sí | /tipo-propiedad |
| `operation_type` | property | No | /operacion |
| `property_location` | property | Sí | /ubicacion |
| `property_feature` | property | No | /caracteristica |
| `property_status` | property | No | /estado-propiedad |
| `energy_certificate` | property | No | /certificado-energetico |
| `agent_specialization` | flavor_agent | No | /especializacion |

## Convenciones de Nombres

| Tipo | Prefijo | Ejemplo |
|------|---------|---------|
| Opciones del plugin | `flavor_re_` | `flavor_re_company_name` |
| Meta de property | `_property_` | `_property_price` |
| Meta de agent | `_agent_` | `_agent_phone` |
| Meta de seed | `_flavor_re_seed` | Flag para identificar datos de prueba |

## Flujo de Datos

1. **Activación**: `Activator::activate()` → registra CPTs/taxonomías, inserta términos, flush rules
2. **Runtime**: `Plugin::init()` → registra hooks para CPTs, taxonomías, meta boxes, admin, columnas
3. **Seeder**: `Herramientas` → AJAX progresivo por pasos → `Seeder::runStep()` → `AgentSeeder` / `PropertySeeder::seedBatch()` → `ImageDownloader`
4. **Desinstalación**: `uninstall.php` → elimina posts, términos y opciones

## Seguridad

- Nonces en todos los formularios (`wp_nonce_field` / `wp_verify_nonce`)
- Capability checks (`current_user_can`)
- Sanitización de inputs (`sanitize_text_field`, `absint`, `esc_url_raw`, etc.)
- Escaping de outputs (`esc_html`, `esc_attr`, `esc_url`)
