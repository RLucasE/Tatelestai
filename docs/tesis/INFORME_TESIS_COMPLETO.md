# INFORME DE TESIS / PROYECTO FINAL DE CARRERA

---

# Tatelestai: Diseño e Implementación de una Plataforma Web Geolocalizada de Economía Circular para el Rescate de Excedentes Gastronómicos
 
* **Área Disciplinar:** Ingeniería de Software · Sistemas Web y Distribuidos · Economía Circular
* **Tecnologías Nucleares:** PHP 8.3 · Laravel 12 · PostgreSQL 16 · Typesense 30.1 · Laravel Reverb (WebSockets) · Vue.js 3.5 · Mercado Pago Checkout Pro · Docker Compose
* **Año Académico:** 2026

---

## Resumen

El desperdicio de alimentos aptos para el consumo humano en el último eslabón de comercialización gastronómica (panaderías, rotiserías, cafeterías y restaurantes) representa una pérdida económica sustancial para los comercios barriales y un grave problema socioambiental urbano. Sin embargo, los intentos de comercializar estos excedentes mediante plataformas de comercio electrónico tradicionales con catálogo detallado por producto fracasan debido a tres barreras estructurales: la impredecibilidad diaria del inventario sobrante, la alta carga operativa que implica para el comerciante cargar productos al cierre del turno y el riesgo de que los clientes esperen a última hora para comprar con descuento en lugar de adquirir a precio regular.

Para resolver esta problemática, esta tesis presenta el diseño, desarrollo y validación de **Tatelestai**, una plataforma web de economía circular que conecta a establecimientos gastronómicos con consumidores cercanos mediante el modelo de **bolsas o packs sorpresa** con ventanas horarias estrictas de retiro en el local. Al agrupar el excedente del día bajo un valor comercial mínimo garantizado sin detallar de antemano cada ítem exacto, el proyecto elimina la fricción de carga para el comercio y protege sus ventas habituales.

El proyecto se enfoca en cinco ejes centrales para viabilizar este ecosistema: (1) **agilidad operativa para el comerciante**, permitiendo publicar excedentes diarios en segundos mediante plantillas preconfiguradas; (2) **descubrimiento por proximidad geográfica**, facilitando que los consumidores encuentren ofertas cercanas a su ubicación a través de búsquedas por radio y mapas interactivos; (3) **gestión confiable de cupos limitados y pagos integrados**, asegurando reservas sin sobreventas, cobro electrónico automatizado y políticas claras de cancelación y reembolso; (4) **confianza, seguridad alimentaria y reputación**, mediante un proceso de verificación comercial y documental de los locales participantes, un sistema de calificaciones transparente y un canal formal de reclamos; y (5) **acompañamiento en tiempo real**, notificando al instante tanto a comercios como a compradores sobre el estado de sus reservas, retiros y disponibilidad.

---

## Índice General

1. [Capítulo 1: Introducción y Planteamiento del Problema](#capítulo-1-introducción-y-planteamiento-del-problema)
   * [1.1. Contexto y Motivación](#11-contexto-y-motivación)
   * [1.2. Definición y Formulación del Problema](#12-definición-y-formulación-del-problema)
   * [1.3. Hipótesis y Tesis Central](#13-hipótesis-y-tesis-central)
   * [1.4. Objetivos del Proyecto](#14-objetivos-del-proyecto)
   * [1.5. Alcance y Delimitación del Sistema](#15-alcance-y-delimitación-del-sistema)
   * [1.6. Justificación e Impacto del Proyecto](#16-justificación-e-impacto-del-proyecto)
2. [Capítulo 2: Marco Teórico y Estado del Arte](#capítulo-2-marco-teórico-y-estado-del-arte)
   * [2.1. Economía Circular y Plataformas Multilaterales](#21-economía-circular-y-plataformas-multilaterales-two-sided-marketplaces)
   * [2.2. Fundamentación Científica del Modelo de Bolsas Sorpresa](#22-fundamentación-científica-del-modelo-de-bolsas-sorpresa-surprise-clearance)
   * [2.3. Psicología Cognitiva y Diseño de Interacción en Aplicaciones de Rescate](#23-psicología-cognitiva-y-diseño-de-interacción-en-aplicaciones-de-rescate)
   * [2.4. Análisis del Estado del Arte y Comparativa de Plataformas](#24-análisis-del-estado-del-arte-y-comparativa-de-plataformas)
   * [2.5. Fundamentos de Ingeniería de Software Aplicados](#25-fundamentos-de-ingeniería-de-software-aplicados)
3. [Capítulo 3: Ingeniería de Requerimientos y Análisis de Dominio](#capítulo-3-ingeniería-de-requerimientos-y-análisis-de-dominio)
   * [3.1. Identificación de Actores y Roles del Sistema](#31-identificación-de-actores-y-roles-del-sistema)
   * [3.2. Priorización Estratégica de Requerimientos (MoSCoW)](#32-priorización-estratégica-de-requerimientos-metodología-moscow)
   * [3.3. Especificación de Requerimientos Funcionales (RF)](#33-especificación-de-requerimientos-funcionales-rf)
   * [3.4. Especificación de Requerimientos No Funcionales (RNF)](#34-especificación-de-requerimientos-no-funcionales-rnf)
   * [3.5. Catálogo de Reglas de Negocio (RN) e Invariantes del Dominio](#35-catálogo-de-reglas-de-negocio-rn-e-invariantes-del-dominio)
4. [Capítulo 4: Arquitectura de Software y Diseño del Sistema](#capítulo-4-arquitectura-de-software-y-diseño-del-sistema)
   * [4.1. Decisión de Estilo Arquitectónico: Monolito Modular Desacoplado](#41-decisión-de-estilo-arquitectónico-monolito-modular-desacoplado)
   * [4.2. Vistas Arquitectónicas (Modelo C4)](#42-vistas-arquitectónicas-modelo-c4)
   * [4.3. Catálogo de Patrones de Diseño Implementados](#43-catálogo-de-patrones-de-diseño-implementados)
   * [4.4. Diseño de Base de Datos y Modelo Entidad-Relación (DER)](#44-diseño-de-base-de-datos-y-modelo-entidad-relación-der)
   * [4.5. Máquinas de Estado Finitas del Dominio](#45-máquinas-de-estado-finitas-del-dominio)
   * [4.6. Registro de Decisiones de Arquitectura (ADRs)](#46-registro-de-decisiones-de-arquitectura-adrs)
5. [Capítulo 5: Implementación de Módulos Críticos e Infraestructura](#capítulo-5-implementación-de-módulos-críticos-e-infraestructura)
   * [5.1. Control de Concurrencia y Prevención de Sobreventa](#51-control-de-concurrencia-y-prevención-de-sobreventa-pessimistic-locking)
   * [5.2. Motor de Búsqueda Geoespacial con Typesense y Patrón Adaptador](#52-motor-de-búsqueda-geoespacial-con-typesense-y-patrón-adaptador)
   * [5.3. Pasarela de Pagos, Split de Comisiones y Reembolsos (Mercado Pago)](#53-pasarela-de-pagos-split-de-comisiones-y-reembolsos-mercado-pago)
   * [5.4. Seguridad Bromatológica: Verificación Documental y Ledger de Trust Score](#54-seguridad-bromatológica-verificación-documental-y-ledger-de-trust-score)
   * [5.5. Sistema de Reputación de Doble Media y Gestión de Reclamos](#55-sistema-de-reputación-de-doble-media-y-gestión-de-reclamos-purchaseclaim)
   * [5.6. Arquitectura en Tiempo Real con Laravel Reverb y Disrupción Quirúrgica](#56-arquitectura-en-tiempo-real-con-laravel-reverb-y-disrupción-quirúrgica-de-carritos)
   * [5.7. Arquitectura Frontend (Vue.js 3.5) y Sistema de Diseño](#57-arquitectura-frontend-vuejs-35-y-sistema-de-diseño)
   * [5.8. Infraestructura como Código y Orquestación Docker](#58-infraestructura-como-código-y-orquestación-docker)
6. [Capítulo 6: Pruebas, Aseguramiento de Calidad y Validación](#capítulo-6-pruebas-aseguramiento-de-calidad-y-validación)
   * [6.1. Estrategia y Pirámide de Testing](#61-estrategia-y-pirámide-de-testing)
   * [6.2. Cobertura Funcional y Organización de las 52 Suites de Pruebas](#62-cobertura-funcional-y-organización-de-las-52-suites-de-pruebas-de-backend)
   * [6.3. Análisis de Casos de Prueba Críticos](#63-análisis-de-casos-de-prueba-críticos)
   * [6.4. Estandarización del Manejo de Errores y Observabilidad (`X-Request-ID`)](#64-estandarización-del-manejo-de-errores-y-observabilidad-x-request-id)
   * [6.5. Calidad Estática y Pipeline de Integración Continua (CI/CD)](#65-calidad-estática-y-pipeline-de-integración-continua-cicd)
7. [Capítulo 7: Conclusiones, Evaluación de Impacto y Trabajo Futuro](#capítulo-7-conclusiones-evaluación-de-impacto-y-trabajo-futuro)
   * [7.1. Verificación de Cumplimiento de Objetivos](#71-verificación-de-cumplimiento-de-objetivos)
   * [7.2. Conclusiones Técnicas y de Producto](#72-conclusiones-técnicas-y-de-producto)
   * [7.3. Impacto Económico, Social y Ambiental](#73-impacto-económico-social-y-ambiental)
   * [7.4. Líneas de Trabajo Futuro](#74-líneas-de-trabajo-futuro)
8. [Referencias Bibliográficas (Norma APA 7.ª Edición)](#referencias-bibliográficas-norma-apa-7ª-edición)
9. [Anexos Técnicos](#anexos-técnicos)

---

# Capítulo 1: Introducción y Planteamiento del Problema

## 1.1. Contexto y Motivación

El desperdicio de alimentos aptos para el consumo humano constituye una de las paradojas estructurales más críticas del sistema agroalimentario y comercial contemporáneo. De acuerdo con los informes de la Organización de las Naciones Unidas para la Alimentación y la Agricultura (FAO) y el Programa de las Naciones Unidas para el Medio Ambiente (PNUMA), aproximadamente un tercio de los alimentos producidos a nivel mundial para el consumo humano se pierde o desperdicia a lo largo de la cadena de suministro, representando cerca del **8% al 10% de las emisiones globales de gases de efecto invernadero**.

En los centros urbanos de América Latina y, particularmente, en el sector gastronómico minorista de Argentina (panaderías, rotiserías, cafeterías, restaurantes, casas de sushi y fiambrerías), una proporción sustancial de esta merma se origina en el **último eslabón de comercialización**: el cierre de turno diario. Los establecimientos que elaboran productos frescos del día se enfrentan cotidianamente a una incertidumbre intrínseca de la demanda. Factores exógenos no controlables —como las condiciones meteorológicas, la estacionalidad barrial, los feriados o las fluctuaciones del flujo peatonal— impiden predecir con exactitud cuántas unidades se venderán antes del horario de cierre.

Por razones de calidad organoléptica, frescura comercial y normativas bromatológicas, los alimentos elaborados que no logran comercializarse al finalizar la jornada no pueden ofrecerse como productos frescos al día siguiente. Como consecuencia, miles de comercios barriales descartan diariamente alimentos en perfecto estado de inocuidad y aptitud nutricional, asumiendo una pérdida económica directa sobre el costo de materias primas, energía y mano de obra, al tiempo que los consumidores enfrentan un contexto económico donde el acceso a alimentos de calidad a precios asequibles resulta cada vez más restrictivo.

En este escenario nace **Tatelestai**, una plataforma tecnológica de economía circular diseñada para conectar en tiempo real a establecimientos gastronómicos que poseen excedentes operativos al final de su jornada con consumidores cercanos dispuestos a adquirirlos mediante el formato de **bolsas o packs sorpresa (*Surprise Clearance Bags*)** a precios fuertemente bonificados (entre un 50% y un 70% de descuento sobre su valor comercial regular) y bajo ventanas horarias estrictas de retiro en mostrador (*take-away*).

---

## 1.2. Definición y Formulación del Problema

El intento de resolver la comercialización de excedentes gastronómicos mediante plataformas de comercio electrónico tradicional (*e-commerce* de catálogo por ítem) o aplicaciones convencionales de *delivery on-demand* choca contra una **falla estructural de mercado y de ingeniería de producto** que se manifiesta en tres dimensiones simultáneas:

```mermaid
flowchart TD
    subgraph Problema["Falla Tripartita en la Liquidación Tradicional de Excedentes"]
        P1["1. Asimetría e Impredecibilidad del Inventario<br/>Excedentes heterogéneos, unitarios y variables cada día"]
        P2["2. Fricción Operativa en el Punto de Venta<br/>Imposibilidad de fotografiar y catalogar 15 ítems a 20 min del cierre"]
        P3["3. Disonancia Cognitiva y Concurrencia Crítica<br/>Búsquedas sin resultados, carritos fragmentados y condiciones de carrera por stock escaso"]
    end

    P1 --> Consecuencia["Colapso de Liquidez del Marketplace:<br/>Abandono de comercios y desinstalación temprana de usuarios"]
    P2 --> Consecuencia
    P3 --> Consecuencia
```

### 1.2.1. Asimetría e Impredecibilidad del Inventario Gastronómico
A diferencia de un supermercado o tienda industrial que gestiona lotes homogéneos con códigos de barras estándar (EAN/GTIN), el excedente de un comercio gastronómico artesanal es **estocástico, fragmentado y heterogéneo**. Una panadería puede cerrar el martes con 4 medialunas, 2 porciones de tarta y 1 pan de campo, mientras que el miércoles puede tener un remanente completamente distinto o nulo. Modelar esta realidad como un catálogo de productos individuales exige un esfuerzo perpetuo de mantenimiento de inventario que contradice la naturaleza misma del excedente.

### 1.2.2. Fricción Operativa Asfixiante para el Comerciante (*Supply-Side Friction*)
En los últimos 20 o 30 minutos previos al cierre de un establecimiento gastronómico, el personal se encuentra abocado a tareas críticas: atención de los últimos clientes en salón, arqueo de caja, limpieza de maquinaria e higienización de cocina. Exigirle al comerciante que audite cada sobrante individual, tome fotografías, redacte descripciones, fije precios unitarios y actualice cantidades en un sistema informático introduce un costo operativo superior al ingreso marginal recuperado. Esta fricción explica la deserción masiva de pequeños comercios en los sistemas de catálogo granular.

### 1.2.3. Desafíos Técnicos de Ingeniería de Software en Tiempo Crítico
Desde la perspectiva de la ingeniería de sistemas, un mercado de rescate de alimentos al cierre del día presenta desafíos técnicos de alta criticidad que un sistema CRUD convencional no puede satisfacer:
1. **Alta contención y condiciones de carrera (*Race Conditions*) sobre stock ultrarreducido**: Los lotes de excedentes suelen consistir en entre 1 y 5 cupos diarios por comercio. Ante descuentos del 60%, múltiples usuarios geolocalizados intentan reservar y pagar la última bolsa disponible en el mismo instante. Sin un mecanismo riguroso de aislamiento transaccional y bloqueo pesimista a nivel de base de datos, se producen sobreventas (*overselling*) que destruyen la confianza del comprador y generan conflictos presenciales en el mostrador del local.
2. **Necesidad de geobúsqueda espacial de baja latencia**: El rescate de alimentos a bajo precio solo es económicamente racional bajo el modelo de retiro en tienda (*take-away*) si el comercio se encuentra a poca distancia del comprador. El sistema debe indexar coordenadas geográficas y resolver consultas por radio de proximidad y filtros combinados en milisegundos.
3. **Riesgo bromatológico y asimetría de confianza**: Tratándose de alimentos perecederos, habilitar comercios sin auditoría documental previa o carecer de trazabilidad sobre quién aprobó una habilitación sanitaria expone a los consumidores a riesgos para la salud y a la plataforma a contingencias legales. Asimismo, las calificaciones de los usuarios requieren mecanismos que eviten tanto las reseñas falsas de no-compradores como el anclaje histórico injusto.
4. **Coordinación de estados financieros, de reserva y de tiempo real**: El ciclo de vida de una orden debe sincronizar de manera atómica e idempotente la reserva de stock, las notificaciones asíncronas de pasarelas de pago externas (webhooks de Mercado Pago), las alertas en tiempo real por WebSockets a compradores cuyos carritos se ven afectados por agotamiento de stock, las políticas de cancelación con ventanas horarias diferenciadas y la validación criptográfica/alfanumérica en el mostrador.

### Pregunta de Investigación y Desarrollo
> *¿Cómo diseñar e implementar una arquitectura de software web escalable, transaccionalmente íntegra y centrada en la reducción de fricción operativa que permita articular un mercado bilateral geolocalizado de rescate de excedentes gastronómicos mediante bolsas sorpresa, garantizando cero sobreventa bajo concurrencia, trazabilidad bromatológica auditable y viabilidad económica para comercios y consumidores?*

---

## 1.3. Hipótesis y Tesis Central

El presente trabajo sostiene la siguiente tesis de ingeniería de software y diseño de producto:

> **Tesis Central:** *En plataformas multilaterales de rescate alimentario en tiempo crítico, la combinación de un modelo de dominio basado en **bolsas sorpresa preconfiguradas mediante plantillas (`PackTemplate`)** con una **arquitectura de monolito modular desacoplado** —sustentada en transacciones ACID con bloqueo pesimista, indexación geoespacial dedicada, verificación comercial con libro mayor inmutable (Ledger) y comunicación bidireccional quirúrgica por WebSockets— optimiza simultáneamente tres vectores críticos: (1) reduce el tiempo de publicación diaria del comerciante a menos de 45 segundos, (2) comprime el tiempo de decisión del consumidor (Time-to-Value) eliminando la canibalización de ventas regulares, y (3) garantiza la consistencia estricta del inventario y la trazabilidad financiera de punta a punta.*

---

## 1.4. Objetivos del Proyecto

### 1.4.1. Objetivo General
Diseñar, construir, validar y documentar la plataforma web **Tatelestai**, un sistema integral de economía circular gastronómica que conecte geolocalizadamente a comercios productores de alimentos con consumidores finales para el rescate de excedentes diarios a través del modelo de bolsas sorpresa (*Surprise Bags*), asegurando integridad transaccional ante alta concurrencia, auditoría bromatológica trazable, procesamiento electrónico de pagos con comisiones automatizadas y una experiencia de usuario ágil en tiempo real.

### 1.4.2. Objetivos Específicos
1. **Establecer la Arquitectura de Dominio y Desacoplamiento (Backend Laravel 12)**: Implementar una arquitectura limpia basada en el flujo `FormRequest` $\rightarrow$ `DTO` $\rightarrow$ `Action` $\rightarrow$ `Contract/Adapter` $\rightarrow$ `JsonResource`, aplicando los principios SOLID y el patrón *Ports & Adapters* para desacoplar la lógica de negocio de los proveedores externos.
2. **Garantizar el Control de Concurrencia y la Integridad de Inventario**: Diseñar e implementar un mecanismo de defensa en profundidad mediante transacciones atómicas, bloqueo pesimista (`SELECT ... FOR UPDATE`) y restricciones de integridad relacional (`CHECK (quantity >= 0)`) en PostgreSQL 16.
3. **Desarrollar el Módulo de Plantillas y Bolsas Sorpresa (`PackTemplate` y `Offer`)**: Construir un sistema de plantillas reutilizables que permita a los establecimientos gastronómicos publicar sus cupos diarios en un solo clic, declarando valor mínimo garantizado, alérgenos, peso estimado y ventanas horarias estrictas de retiro.
4. **Implementar Búsqueda Geoespacial Instantánea y Cartografía Interactiva**: Integrar el motor de búsqueda en memoria **Typesense 30.1** mediante `TypesenseSearchAdapter` para indexar coordenadas geográficas (`_geoloc`), permitiendo filtrar y ordenar ofertas por radio de distancia y visualizarlas con **Leaflet** en el frontend.
5. **Integrar Pasarela de Pagos, Split de Comisiones y Reembolsos Automáticos**: Conectar el flujo de compra con **Mercado Pago Checkout Pro**, procesando webhooks con garantías de idempotencia, calculando la comisión de plataforma (15%) frente a la liquidación neta del comercio (85%), y automatizando reembolsos totales o parciales.
6. **Construir un Sistema de Confianza Bromatológica (*Trust Score*) y Reputación de Doble Media**: Desarrollar un flujo de auditoría administrativa documental y verificación con **Google Places**, respaldado por un registro inmutable (`EstablishmentTrustLog`), junto con un sistema de reseñas verificadas post-retiro que calcule asíncronamente la media histórica y la media móvil de 30 días.
7. **Orquestar Notificaciones en Tiempo Real y Consola Operativa de Mostrador**: Desplegar un servidor WebSocket con **Laravel Reverb** y **Laravel Echo**, utilizando canales privados autenticados para alertar quirúrgicamente sobre nuevas ventas, entregas mediante código/QR y disrupciones de stock en carritos activos (`NotifyCartStockDisruptionAction`).
8. **Asegurar la Calidad, Observabilidad y Reproducibilidad del Entorno**: Construir una suite exhaustiva de pruebas automatizadas con **Pest PHP**, estandarizar el manejo de errores bajo una arquitectura de doble perspectiva con trazabilidad por `X-Request-ID`, documentar el proyecto bajo el framework **Diátaxis** y encapsular la infraestructura en **Docker Compose**.

---

## 1.5. Alcance y Delimitación del Sistema

El alcance del proyecto abarca el ciclo completo de operación de los tres roles fundamentales de la plataforma:
* **Módulo de Comprador (`Customer`)**: Geolocalización automática o manual en mapa, exploración de bolsas sorpresa por radio de cercanía, categoría, precio y filtro de exclusión de alérgenos; gestión de carrito restringido a un único comercio por pedido; checkout con bloqueo de stock y pago vía Mercado Pago; obtención de código alfanumérico y código QR de retiro; cancelación voluntaria sujeta a reglas horarias con reembolso instantáneo; emisión de calificaciones post-retiro; e inicio de reclamos con evidencia fotográfica (`PurchaseClaim`) o reportes de moderación (`Report`).
* **Módulo de Vendedor / Comercio (`Seller`)**: Onboarding con geocodificación asistida por Google Places y carga de documentación legal/bromatológica; creación y mantenimiento de plantillas reutilizables de bolsas sorpresa (`PackTemplate`); publicación rápida de cupos diarios (`Offer`); consola operativa en tiempo real (*Seller Dashboard*) con métricas financieras del día; validación de retiro en mostrador por lectura de QR o ingreso de código; y cancelación por fuerza mayor.
* **Módulo de Administración y Auditoría (`Admin`)**: Panel de revisión de expedientes de comercios (aprobación individual o por lotes de documentos fiscales y bromatológicos, verificación telefónica y validación de perfil en Google Places); gestión del *Ledger* de *Trust Score*; moderación de ofertas y establecimientos con desactivación en cascada; resolución de reclamos de compra con emisión de reembolsos totales o parciales y detección de riesgo de abuso; gestión de reportes y exportación de métricas gerenciales en formato Excel.

### Exclusiones Deliberadas del Alcance (*Out of Scope*)
1. **Logística de envío a domicilio (*Delivery*)**: El modelo opera exclusivamente bajo modalidad de retiro presencial en tienda (*take-away*) para preservar el ahorro económico del consumidor y evitar emisiones de transporte motorizado.
2. **Catálogo granular de productos sueltos como flujo primario**: Descartado formalmente mediante el ADR-0004 en favor del modelo de bolsas sorpresa con cupos diarios.

---

## 1.6. Justificación e Impacto del Proyecto

| Dimensión | Impacto y Valor Generado |
|---|---|
| **Ambiental y Ecológica** | Evita que alimentos frescos y aptos para el consumo terminen en rellenos sanitarios, reduciendo la huella de carbono, el desperdicio hídrico y las emisiones de metano asociadas a la descomposición orgánica. |
| **Económica (Comercios)** | Transforma un centro de pérdida pura (la merma diaria de cierre de turno) en una fuente de recupero de costos directos y en un canal de adquisición de nuevos clientes barriales (*foot traffic*) sin canibalizar la clientela de horario regular. |
| **Social (Consumidores)** | Democratiza el acceso a productos gastronómicos de calidad elaborados en comercios cercanos con descuentos reales del 50% al 70%, dignificando la compra a través de una experiencia lúdica y transparente. |
| **Académica y de Ingeniería** | Demuestra la resolución práctica e integrada de problemas complejos de ingeniería de software: control de concurrencia pesimista, búsqueda geoespacial, diseño guiado por el dominio (DDD), máquinas de estado, idempotencia en pagos electrónicos, comunicación en tiempo real y trazabilidad de auditoría. |

---

# Capítulo 2: Marco Teórico y Estado del Arte

## 2.1. Economía Circular y Plataformas Multilaterales (*Two-Sided Marketplaces*)

La **Economía Circular** plantea un cambio de paradigma frente al modelo económico lineal tradicional ("extraer, producir, consumir y desechar"), proponiendo un sistema regenerativo en el cual los recursos y productos mantienen su utilidad y valor durante el mayor tiempo posible (Ellen MacArthur Foundation, 2019). Aplicada al sector gastronómico, la jerarquía de prevención del desperdicio alimentario (FAO, 2019) establece que, una vez optimizada la planificación en cocina, la **redistribución y comercialización oportuna para el consumo humano** es la intervención de mayor valor ambiental y social antes de recurrir al compostaje o la disposición final.

Para instrumentar esta redistribución a escala urbana, **Tatelestai** se estructura bajo la teoría económica de las **Plataformas Multilaterales o Mercados de Dos Lados (*Two-Sided Marketplaces*)** (Rochet & Tirole, 2003; Parker, Van Alstyne & Choudary, 2016). En este tipo de plataformas coexisten dos grupos de agentes interdependientes:
1. **El lado de la oferta (*Supply Side*)**: Establecimientos gastronómicos que poseen excedentes perecederos con valor comercial nulo tras la hora de cierre.
2. **El lado de la demanda (*Demand Side*)**: Consumidores cercanos sensibles al precio y motivados por el ahorro económico y la sostenibilidad.

El éxito de un mercado bilateral depende de alcanzar **efectos de red cruzados positivos (*Cross-Side Network Effects*)** con una **liquidez de mercado** suficiente en un radio geográfico hiperlocal. Si el esfuerzo requerido para publicar una oferta en la plataforma (*Supply-Side Friction*) supera un umbral crítico de tiempo, el lado de la oferta se seca; y sin densidad de comercios activos en un radio caminable (1 a 3 km), el lado de la demanda abandona la aplicación.

---

## 2.2. Fundamentación Científica del Modelo de Bolsas Sorpresa (*Surprise Clearance*)

La decisión arquitectónica y de producto de estructurar **Tatelestai** en torno a **bolsas sorpresa con cupos diarios** en lugar de un catálogo granular por ítem se sustenta en literatura científica reciente publicada en revistas indexadas con revisión por pares.

### 2.2.1. Modelo Analítico de Teoría de Juegos e Inventario Estocástico (Yang, Taylor & Yu, 2024)
En su investigación publicada en ***Management Science*** —*«Surprise Clearance: Managing Food Waste in Food Rescuing Platforms»*—, Yang, Taylor y Yu (2024) modelaron matemáticamente tres políticas operativas para la gestión de excedentes en comercios gastronómicos: (1) Sin liquidación, (2) Liquidación transparente por ítem y (3) Liquidación por bolsa sorpresa (*Surprise Clearance*). Sus conclusiones demuestran que:
* **Efecto de Canibalización Estratégica en la Liquidación Transparente**: Cuando un comercio publica sistemáticamente productos específicos con descuento a última hora, los clientes habituales con alta disposición a pagar (*high-valuation consumers*) aprenden a postergar su compra regular para adquirir exactamente el mismo producto rebajado al cierre, erosionando el margen principal del negocio.
* **Segmentación Endógena del Mercado mediante la Incertidumbre**: La bolsa sorpresa introduce una incertidumbre deliberada sobre la composición exacta del menú. Quien desea elegir un plato específico continúa comprando a precio de carta, mientras que el consumidor flexible y sensible al precio acepta la incertidumbre a cambio de un descuento masivo ($\ge 50\%$).
* **Optimalidad en Beneficio y Reducción de Desperdicio**: El esquema de *Surprise Clearance* maximiza simultáneamente el beneficio neto del comerciante y el volumen físico de alimentos rescatados.

### 2.2.2. Determinantes Empíricos de Adopción (Vo-Thanh et al., 2021)
Vo-Thanh et al. (2021), en un estudio empírico publicado en el ***International Journal of Hospitality Management*** sobre 486 usuarios evaluados mediante ecuaciones estructurales (PLS-SEM), demostraron que el predictor estadísticamente más fuerte de la descarga, primera compra y retención continua es la **percepción de ahorro económico directo** combinada con la **baja carga cognitiva de la interfaz**.

### 2.2.3. Psicología de Precios en Alimentos Sub-Óptimos (Aschemann-Witzel et al., 2018–2022)
Las investigaciones de Aschemann-Witzel et al. (2018, 2020) en ***Appetite*** y ***Waste Management*** evidencian un **umbral psicológico no lineal en el descuento**: descuentos moderados (15% a 30%) en productos individuales próximos al cierre disparan sospechas de deterioro bromatológico, mientras que al superar la barrera del **50%** bajo formato de pack sorpresa (rango del **50% al 70%** exigido en Tatelestai), la percepción muta hacia una oportunidad extraordinaria de compra inteligente (*Smart Shopping*).

---

## 2.3. Psicología Cognitiva y Diseño de Interacción en Aplicaciones de Rescate

1. **Transferencia de Esquemas Mentales (*Schema Transfer*, Norman, 1988)**: Al presentar exclusivamente Bolsas Sorpresa por rubro comercial, Tatelestai desactiva la comparación desventajosa con las aplicaciones de *delivery* a la carta e instala un esquema mental propio.
2. **Compresión del *Time-to-Value* (TTV) en la Ventana del "Día 0" (Baymard Institute, 2024)**: La combinación de geobúsqueda automática por radio (`_geoloc`) y cupos diarios evita las búsquedas sin resultados (*Zero-Result Searches*) y reduce el flujo de primera reserva a 3 clics y menos de 45 segundos.
3. **Modelo de Aceptación Tecnológica (TAM / TAM3, Davis, 1989; Venkatesh & Bala, 2008)**:
   $$\text{Adopción del Sistema} = f(PU, PEOU)$$
   Se maximiza la Facilidad de Uso Percibida ($PEOU$) tanto para el comerciante (publicación en 1 clic con `PackTemplate`) como para el comprador, y se garantiza la Utilidad Percibida ($PU$) mediante el atributo vinculante `minimum_value`.
4. **Teoría de las Perspectivas (*Prospect Theory*, Kahneman & Tversky, 1979) y Recompensa Variable (Eyal, 2014)**: Sustituye el encuadre de pérdida (*Loss Framing*) del sobrante suelto por un encuadre de ganancia (*Gain Framing*) potenciado por la expectativa del descubrimiento del pack al momento del retiro.

---

## 2.4. Análisis del Estado del Arte y Comparativa de Plataformas

| Criterio / Capacidad Arquitectónica | **Karma** (Modelo Ítems) | **Olio** (P2P Comunitario) | **Too Good To Go / Cheaf** | **Tatelestai** (Propuesta Desarrollada) |
|---|---|---|---|---|
| **Modelo de Inventario** | Catálogo granular por plato/ítem | Publicaciones libres vecinales | Bolsas Sorpresa por cupos | **Bolsas Sorpresa con Plantillas (`PackTemplate`)** |
| **Tiempo de Carga Comercial Diario** | Alto (20–35 min) | Medio (5–10 min por ítem) | Bajo (< 1 min) | **Ultrabajo (< 45 s en 1 clic)** |
| **Geobúsqueda Espacial Instantánea** | Sí | Sí | Sí | **Sí (`Typesense 30.1` + `_geoloc` + `Leaflet`)** |
| **Auditoría Bromatológica Trazable** | No | No | Validación interna opaca | **Sí: Ledger Inmutable (`EstablishmentTrustLog`) + Google Places** |
| **Algoritmo de Reputación** | Promedio simple | Estrellas P2P | Promedio simple | **Doble Media (Histórica + Móvil Reciente de 30 días)** |
| **Alertas en Tiempo Real de Carrito** | No | No | No (fallo recién en el checkout) | **Sí: WebSockets (`Reverb`) con alerta quirúrgica de disrupción** |
| **Política Dual de Reembolsos** | Estándar soporte | No aplica (gratuito) | Cancelación hasta 2 hs antes | **Ventanas diferenciadas (2h / 15m / 5m) + Reclamos (`PurchaseClaim` 14d)** |
| **Pasarela Regional y Split** | Stripe (Europa) | No aplica | Adyen / Stripe | **Mercado Pago Checkout Pro (Comisión 15% + Reembolsos API)** |

---

## 2.5. Fundamentos de Ingeniería de Software Aplicados

* **Diseño Guiado por el Dominio (DDD Táctico, Evans, 2003)**: Uso riguroso de Lenguaje Ubicuo (`PackTemplate`, `Offer`, `Sell`, `EstablishmentTrustLog`, `PurchaseClaim`) e invariantes protegidas por Enums tipados de PHP 8.3.
* **Principios SOLID, Patrón Action y Ports & Adapters**: Separación de responsabilidades en capas y desacoplamiento de infraestructura externa mediante contratos explícitos (`SearchServiceInterface`, `PaymentServiceInterface`).
* **Propiedades ACID y Bloqueo Pesimista (Kleppmann, 2017)**: Serialización de lecturas y escrituras sobre filas de inventario escaso mediante `SELECT ... FOR UPDATE` en PostgreSQL 16.
* **Estándar Documental Diátaxis (Procida, 2017)**: Estructuración sistemática de la documentación del repositorio en Tutoriales, Guías How-To, Referencia y Explicación.

---

# Capítulo 3: Ingeniería de Requerimientos y Análisis de Dominio

## 3.1. Identificación de Actores y Roles del Sistema

```mermaid
flowchart LR
    subgraph Actores["Actores Humanos"]
        C["Comprador (Customer)<br/>Rescatista de Packs"]
        S["Vendedor (Seller)<br/>Comercio Gastronómico"]
        A["Administrador (Admin)<br/>Auditor y Moderador"]
    end

    subgraph Sistema["Plataforma Tatelestai"]
        Core["Núcleo de Dominio y API REST<br/>(Laravel 12 + Vue 3.5)"]
    end

    subgraph Externos["Sistemas Externos"]
        MP["Mercado Pago API<br/>(Checkout Pro / Webhooks / Refunds)"]
        GP["Google Places API<br/>(Geocodificación / Verificación)"]
        SMTP["Servidor Correo (Gmail SMTP)<br/>(Notificaciones Transaccionales)"]
    end

    C -->|"Explora, reserva, paga, retira y califica"| Core
    S -->|"Registra local, crea plantillas, publica cupos y entrega"| Core
    A -->|"Audita documentación, modera y resuelve reclamos"| Core
    Core <-->|"Preferencias, cobros, webhooks y reembolsos"| MP
    Core <-->|"Autocompletado y validación de comercio"| GP
    Core -->|"Emails encolados de compra y estados"| SMTP
```

1. **Comprador (`Customer`)**: Explora ofertas por cercanía y filtros dietarios, gestiona su carrito único por comercio, abona vía Mercado Pago, retira con código alfanumérico o QR, cancela dentro de las ventanas permitidas, califica post-retiro e inicia reclamos o reportes.
2. **Vendedor (`Seller`)**: Registra su establecimiento con geocodificación asistida y documentación bromatológica, administra plantillas reutilizables (`PackTemplate`), publica cupos diarios en un clic, monitorea su consola en tiempo real y valida entregas en mostrador.
3. **Administrador (`Admin`)**: Audita documentos fiscales y sanitarios, administra el *Ledger* de *Trust Score*, modera ofertas y comercios con desactivación en cascada, resuelve reclamos de compra autorizando reembolsos totales o parciales y exporta reportes gerenciales.

---

## 3.2. Priorización Estratégica de Requerimientos (Metodología MoSCoW)

| Categoría MoSCoW | Criterio de Clasificación | Total Requisitos | Estado en el Proyecto |
|---|---|:---:|:---:|
| **Must Have** | Imprescindibles para la operación transaccional, seguridad e integridad del marketplace. | 21 | **100% Completado** |
| **Should Have** | Funcionalidades de alto valor competitivo (geobúsqueda, tiempo real, reputación, Trust Score). | 9 | **100% Completado** |
| **Could Have** | Mejoras operativas y de experiencia (plantillas 1 clic, consola en vivo, mapa Leaflet, exportaciones). | 5 | **100% Completado** |
| **Won't Have** | Descartados deliberadamente para evitar dispersión o contradicción con el modelo ecológico. | 2 | **Excluidos por diseño** |

---

## 3.3. Especificación de Requerimientos Funcionales (RF)

* **RF-01 a RF-03 (Identidad, Roles y Onboarding)**: Registro y autenticación con Laravel Fortify/Sanctum, control de roles (`Customer`, `Seller`, `Admin`) con Spatie Permission y alta de establecimiento con geocodificación asistida por `GooglePlacesService` (`RegisterEstablishmentAction`).
* **RF-04 a RF-07 (Verificación Bromatológica y *Trust Score*)**: Subida de archivos probatorios con *soft deletes* (`EstablishmentVerificationFile`), revisión individual y por lotes (`ReviewVerificationFileAction`), validación telefónica (`VerifyPhoneCallAction`) y de Google Places (`VerifyGooglePlacesProfileReviewAction`), asiento inmutable en `EstablishmentTrustLog` y desactivación en cascada (`DeactivateSellerAndOffersAction`).
* **RF-08 a RF-10 (Plantillas y Publicación de Packs)**: Creación y edición de plantillas (`PackTemplate`, `CreatePackTemplateAction`), publicación de cupos diarios en 1 clic (`PublishPackAction`) y validación de conflictos horarios (`CheckEstablishmentScheduleConflictAction`).
* **RF-11 a RF-13 (Geobúsqueda y Mapa Interactivo)**: Búsqueda espacial por radio (`_geoloc`) y ordenamiento por distancia en Typesense (`TypesenseSearchAdapter`), filtrado combinado con exclusión de alérgenos (`exclude_allergens`) y mapa interactivo en Vue 3 con Leaflet (`OffersMap.vue`).
* **RF-14 a RF-16 (Carrito, Checkout Atómico y Pagos)**: Carrito restringido a un único comercio (`AddToCartAction`), compra atómica con bloqueo pesimista y *snapshot* inmutable (`makeSellAction`, `VerifyPurchaseDataFreshnessAction`) e integración con Mercado Pago Checkout Pro, webhooks idempotentes y split contable del 15% de comisión (`MercadoPagoPaymentAdapter`, `MercadoPagoWebhookController`).
* **RF-17 a RF-20 (Retiro en Mostrador, Cancelaciones y Expiración)**: Generación y validación de código alfanumérico/QR (`GeneratePickupCodeAction`, `ValidatePickupCodeAction`, `ValidateCompleteSellAction`), cancelación voluntaria con ventanas horarias (2h / 15m / 5m) y restitución de stock (`CancelPurchaseAction`, `RestoreOfferStockAction`), cancelación por el vendedor (`SellerCancelSellAction`) y expiración automática (`ProcessExpiredSellsAction`).
* **RF-21 a RF-24 (Tiempo Real, Doble Media, Reclamos y Dashboard)**: Notificaciones WebSocket privadas y alerta quirúrgica de carritos (`NotifyCartStockDisruptionAction`), reseñas post-retiro con doble media (`CreateEstablishmentReviewAction`, `RecalculateEstablishmentRatingsJob`), reclamos post-compra con análisis de riesgo y reembolsos (`CreatePurchaseClaimAction`, `BuildCustomerClaimRiskSummaryAction`, `ResolvePurchaseClaimAction`) y consola operativa de vendedor (`GetSellerDashboardStatsAction`).

---

## 3.4. Especificación de Requerimientos No Funcionales (RNF)

| Código | Atributo de Calidad | Especificación Técnica y Mecanismo de Cumplimiento |
|---|---|---|
| **RNF-01** | **Integridad bajo Concurrencia** | **Cero sobreventa (*overselling*)** mediante transacciones ACID con bloqueo pesimista `SELECT ... FOR UPDATE` y constraint `CHECK (quantity >= 0)` en PostgreSQL 16. |
| **RNF-02** | **Rendimiento de Geobúsqueda** | Resolución en memoria vía **Typesense 30.1** con latencia de búsqueda espacial sub-100 ms. |
| **RNF-03** | **Seguridad y Control de Acceso** | Prevención de IDOR (`Policies` y `Actions` de propiedad), validación por *whitelist* de estados (`SellState::READY`) y disco `private` para evidencias documentales. |
| **RNF-04** | **Idempotencia en Pagos** | Verificación contra la API oficial de Mercado Pago y bloqueo pesimista sobre la orden en `MercadoPagoWebhookController`. |
| **RNF-05** | **Observabilidad y Trazabilidad** | Doble perspectiva de errores con header y contexto `X-Request-ID` (`AssignRequestId`, `ApiErrorRenderer`) y blindaje de errores `500`. |
| **RNF-06** | **Mantenibilidad y Calidad** | Desacoplamiento mediante Interfaces, DTOs inmutables, Actions cohesivas y cumplimiento del estándar **PSR-12** con Laravel Pint. |
| **RNF-07** | **Portabilidad (*Docker First*)** | Orquestación integral de 7 contenedores en Docker Compose con scripts *entrypoint* autorreparables. |

---

## 3.5. Catálogo de Reglas de Negocio (RN) e Invariantes del Dominio

1. **RN-01 (Descuento Mínimo Garantizado del 50%)**: $\text{minimum\_value} \ge 2 \times \text{price}$.
2. **RN-02 (Unicidad de Establecimiento en Carrito)**: Un carrito activo (`UserCart`) solo admite ofertas de un mismo `FoodEstablishment`.
3. **RN-03 (Validación por Lista Blanca de Estados - *Whitelist Enforcement*)**: Toda operación crítica exige explícitamente el estado habilitante exacto (`SellState::READY` para entrega, `SellState::PICKED_UP` para reseña) y nunca emplea listas negras.
4. **RN-04 (Inmutabilidad del *Snapshot* de Venta)**: `sell_details` congela al momento de compra el título, descripción, precio, valor mínimo, peso estimado y alérgenos declarados.
5. **RN-05 (Preservación de Estado y Stock en Reembolsos por Reclamo)**: La aprobación de un `PurchaseClaim` actualiza `payment_status` (`REFUNDED` o `PARTIALLY_REFUNDED`) y descuenta los montos de las métricas financieras del comercio, pero preserva `Sell.state` y **nunca restituye el stock físico**.
6. **RN-06 (Cuotas Anti-Abuso en Reclamos)**: Máximo 1 reclamo por venta, 2 reclamos abiertos en simultáneo, 3 reclamos en 30 días, 1 reclamo por orden no retirada cada 60 días y penalización de 30 días ante reclamos marcados con `is_abusive = true`.

---

# Capítulo 4: Arquitectura de Software y Diseño del Sistema

## 4.1. Decisión de Estilo Arquitectónico: Monolito Modular Desacoplado

Se optó por construir un **Monolito Modular en Laravel 12 (Backend API RESTful + WebSockets) acoplado a una Single Page Application (SPA) en Vue.js 3.5**, fundamentado en:
1. **Garantías ACID Locales sobre Inventario Crítico**: Permite ejecutar la verificación de frescura, el bloqueo pesimista (`SELECT ... FOR UPDATE`) y la creación de la orden dentro de una única transacción local en PostgreSQL 16 sin ventanas de inconsistencia eventual.
2. **Fronteras Modulares Internas**: Separación estricta en módulos cohesivos (`Offers`, `Packs`, `Cart`, `Sell`, `Verification`, `Claims`, `Reviews`, `Report`, `Search`, `Payment`) comunicados vía DTOs, Actions e Interfaces.
3. **Simplicidad Operativa**: Despliegue reproducible en una única red Docker (`tatelestai-network`).

---

## 4.2. Vistas Arquitectónicas (Modelo C4)

### 4.2.1. Nivel 1: Diagrama de Contexto del Sistema

```mermaid
flowchart TD
    Customer["👤 Comprador (Customer)<br/>Navegador Web / Móvil"]
    Seller["🏪 Vendedor (Seller)<br/>Comercio Gastronómico"]
    Admin["🛡️ Administrador (Admin)<br/>Auditor y Moderador"]

    subgraph SistemaCentral["Sistema Tatelestai"]
        Tatelestai["📦 Plataforma Tatelestai<br/>Marketplace de Economía Circular y Rescate de Alimentos"]
    end

    MP["💳 Mercado Pago API<br/>Checkout Pro, Webhooks y Reembolsos"]
    GPlaces["📍 Google Places API<br/>Geocodificación y Ficha Comercial"]
    Mail["✉️ Servidor SMTP (Gmail)<br/>Notificaciones por Correo"]

    Customer -->|"Geobúsqueda, reserva, pago, QR y reseñas (HTTPS / WSS)"| Tatelestai
    Seller -->|"Alta de local, plantillas, publicación y validación de retiro (HTTPS / WSS)"| Tatelestai
    Admin -->|"Auditoría bromatológica, Trust Score y resolución de reclamos (HTTPS)"| Tatelestai

    Tatelestai <-->|"Preferencias de cobro, verificación de pagos y reembolsos (HTTPS REST)"| MP
    Tatelestai <-->|"Búsqueda de direcciones y validación de lugar (HTTPS REST)"| GPlaces
    Tatelestai -->|"Despacho asíncrono de emails transaccionales (SMTP/TLS)"| Mail
```

### 4.2.2. Nivel 2: Diagrama de Contenedores (Infraestructura Docker)

```mermaid
flowchart TB
    subgraph Cliente["Dispositivo del Usuario (Navegador)"]
        SPA["🖥️ Vue.js 3.5 SPA<br/>(Pinia, Vue Router, Axios, Laravel Echo, Leaflet)"]
    end

    subgraph DockerNet["Red Docker: tatelestai-network"]
        Vite["tatelestai-vue<br/>Node 22 Alpine / Vite<br/>Puerto: 3000"]
        Nginx["tatelestai-nginx<br/>Nginx Alpine (Reverse Proxy)<br/>Puerto: 8000 -> 80"]
        PHPFPM["tatelestai-php-fpm<br/>PHP 8.3-FPM / Laravel 12 API<br/>Puerto interno: 9000"]
        Reverb["tatelestai-reverb<br/>Servidor WebSocket Laravel Reverb<br/>Puerto: 8080"]
        Queue["tatelestai-queue<br/>Worker Asíncrono (queue:work)<br/>PHP 8.3-FPM"]
        Postgres[("tatelestai-postgres<br/>PostgreSQL 16 Alpine<br/>Puerto: 5432")]
        Typesense[("tatelestai-typesense<br/>Typesense 30.1 (Geosearch)<br/>Puerto: 8108")]
    end

    SPA -.->|"Carga de assets / HMR (Dev :3000)"| Vite
    SPA -->|"Peticiones REST JSON (HTTP :8000/api)"| Nginx
    SPA <-->|"Suscripción a canales privados (WS :8080)"| Reverb
    Nginx -->|"FastCGI (:9000)"| PHPFPM

    PHPFPM -->|"Transacciones ACID y Pessimistic Locks"| Postgres
    PHPFPM -->|"Indexación Scout y Geobúsqueda (_geoloc)"| Typesense
    PHPFPM -->|"Emisión de eventos de tiempo real"| Reverb
    PHPFPM -->|"Encolado de Jobs (Emails, Ratings)"| Postgres
    Queue -->|"Consume tabla jobs y actualiza promedios"| Postgres
```

### 4.2.3. Nivel 3: Diagrama de Componentes y Flujo Arquitectónico del Backend

```mermaid
flowchart LR
    Req["HTTP Request<br/>+ Middleware AssignRequestId"] --> FR["1. FormRequest<br/>Validación sintáctica y autorización inicial"]
    FR --> Ctrl["2. Controller Delgado<br/>Coordinación sin lógica de negocio"]
    Ctrl --> DTO["3. DTO Inmutable<br/>Transporte tipado de datos"]
    DTO --> Act["4. Action / Policy<br/>Reglas de dominio + Transacción DB"]
    Act --> Port["5. Contract / Model<br/>Eloquent ORM o Adapter Externo"]
    Port --> Res["6. API JsonResource<br/>Desacoplamiento del contrato JSON"]
```

---

## 4.3. Catálogo de Patrones de Diseño Implementados

| Patrón de Diseño | Ubicación en el Repositorio | Problema que Resuelve en Tatelestai |
|---|---|---|
| **Command / Action Pattern** | `app/Actions/*` (47 clases) | Encapsula cada caso de uso como una unidad cohesiva y testeable aisladamente. |
| **Ports & Adapters (Adapter)** | `SearchServiceInterface` $\rightarrow$ `TypesenseSearchAdapter` / `NullSearchAdapter`<br/>`PaymentServiceInterface` $\rightarrow$ `MercadoPagoPaymentAdapter` | Desacopla el dominio de los SDKs de Typesense y Mercado Pago. |
| **Data Transfer Object (DTO)** | `app/DTOs/*` y `app/Search/DTOs/SearchQueryDTO.php` | Contratos inmutables fuertemente tipados entre controladores y acciones. |
| **Ledger Pattern (Libro Mayor)** | `app/Models/EstablishmentTrustLog.php` | Registro auditable e inmutable de cada otorgamiento o revocación de puntos de confianza. |
| **Template Object Pattern** | `app/Models/PackTemplate.php` $\rightarrow$ `PublishPackAction.php` | Separa datos fijos del pack respecto del cupo diario, habilitando la publicación en 1 clic. |
| **Observer / Publish-Subscribe** | `app/Events/*`, `app/Listeners/*`, `RealtimeOrderNotification` | Desacopla la venta del envío de correos asíncronos y notificaciones WebSocket. |

---

## 4.4. Diseño de Base de Datos y Modelo Entidad-Relación (DER)

```mermaid
erDiagram
    USERS ||--o| FOOD_ESTABLISHMENTS : "posee (Seller)"
    USERS ||--o{ USER_CARTS : "gestiona (Customer)"
    USERS ||--o{ SELLS : "compra (bought_by)"
    USERS ||--o{ ESTABLISHMENT_REVIEWS : "califica"
    USERS ||--o{ PURCHASE_CLAIMS : "reclama / resuelve"
    USERS ||--o{ REPORTS : "reporta / modera"
    USERS ||--o{ ESTABLISHMENT_TRUST_LOGS : "audita (verified_by)"

    ESTABLISHMENT_TYPES ||--o{ FOOD_ESTABLISHMENTS : "clasifica"
    FOOD_ESTABLISHMENTS ||--o{ ESTABLISHMENT_VERIFICATION_FILES : "presenta"
    FOOD_ESTABLISHMENTS ||--o{ ESTABLISHMENT_TRUST_LOGS : "registra asientos"
    FOOD_ESTABLISHMENTS ||--o{ PACK_TEMPLATES : "configura"
    FOOD_ESTABLISHMENTS ||--o{ OFFERS : "publica"
    FOOD_ESTABLISHMENTS ||--o{ SELLS : "vende (sold_by)"
    FOOD_ESTABLISHMENTS ||--o{ ESTABLISHMENT_REVIEWS : "recibe"

    PACK_TEMPLATES ||--o{ OFFERS : "instancia"
    USER_CARTS ||--o{ OFFER_CARTS : "contiene"
    OFFERS ||--o{ OFFER_CARTS : "referenciada en"
    OFFERS ||--o{ SELL_DETAILS : "originó"

    SELLS ||--|{ SELL_DETAILS : "congela snapshot"
    SELLS ||--o| ESTABLISHMENT_REVIEWS : "habilita (1:1)"
    SELLS ||--o| PURCHASE_CLAIMS : "origina (1:1)"
    PURCHASE_CLAIMS ||--o{ PURCHASE_CLAIM_EVIDENCES : "adjunta fotos"

    USERS {
        bigint id PK
        string name
        string email UK
        string state "UserState enum"
    }

    FOOD_ESTABLISHMENTS {
        bigint id PK
        bigint user_id FK
        bigint establishment_type_id FK
        string name
        decimal latitude
        decimal longitude
        string verification_status
        int trust_score
        decimal rating_average
        decimal recent_rating_average
    }

    OFFERS {
        bigint id PK
        bigint food_establishment_id FK
        bigint pack_template_id FK
        string offer_type "pack | standard"
        int quantity "CHECK (quantity >= 0)"
        decimal price
        decimal minimum_value
        json allergens
        string state "OfferState enum"
        datetime pickup_start_datetime
        datetime pickup_end_datetime
    }

    SELLS {
        bigint id PK
        bigint bought_by FK
        bigint sold_by FK
        string state "SellState enum"
        string pickup_code
        string payment_status "PaymentStatus enum"
        decimal gross_amount
        decimal platform_commission_amount
        decimal seller_net_amount
        decimal refunded_amount
    }

    SELL_DETAILS {
        bigint id PK
        bigint sell_id FK
        bigint offer_id FK
        int offer_quantity
        decimal offer_price
        decimal minimum_value
        json allergens
    }

    PURCHASE_CLAIMS {
        bigint id PK
        bigint sell_id FK_UK
        string reason "ClaimReason enum"
        string status "ClaimStatus enum"
        decimal approved_refund_amount
        boolean is_abusive
    }
```

---

## 4.5. Máquinas de Estado Finitas del Dominio

```mermaid
stateDiagram-v2
    [*] --> ReservaInicial: makeSellAction (Stock bloqueado)
    state "SellState::PENDING / CONFIRMED<br/>PaymentStatus::PENDING" as ReservaInicial

    ReservaInicial --> PagadaLista: Webhook / Verify MP aprueba cobro
    ReservaInicial --> CanceladaPago: Pago rechazado en MP

    state "SellState::READY<br/>PaymentStatus::APPROVED" as PagadaLista
    state "SellState::CANCELLED<br/>PaymentStatus::REJECTED" as CanceladaPago

    PagadaLista --> Entregada: Vendedor valida código / QR en mostrador
    PagadaLista --> CanceladaReembolsada: Cancelación en término (Cliente o Seller)
    PagadaLista --> Expirada: Vence max_pickup_datetime (No-Show)

    state "SellState::PICKED_UP<br/>PaymentStatus::APPROVED" as Entregada
    state "SellState::CANCELLED<br/>PaymentStatus::REFUNDED" as CanceladaReembolsada
    state "SellState::EXPIRED<br/>PaymentStatus::APPROVED" as Expirada

    Entregada --> ReclamadaReembolsada: Admin aprueba PurchaseClaim (<= 14 días)
    Expirada --> ReclamadaReembolsada: Admin aprueba PurchaseClaim excepcional

    state "SellState::PICKED_UP (sin cambios)<br/>PaymentStatus::REFUNDED o PARTIALLY_REFUNDED" as ReclamadaReembolsada
```

---

## 4.6. Registro de Decisiones de Arquitectura (ADRs)

| ID | Decisión Arquitectónica | Justificación e Impacto Principal |
|---|---|---|
| **ADR-0001** | **Bloqueo Pesimista (`SELECT ... FOR UPDATE`) para Control de Stock** | Serializa las peticiones en PostgreSQL sobre filas de inventario escaso, garantizando cero sobreventa bajo concurrencia. |
| **ADR-0002** | **Elección de Typesense 30.1 sobre Elasticsearch para Geobúsqueda** | Filtrado espacial nativo por `geopoint` (`_geoloc`) en memoria con bajo consumo de recursos. |
| **ADR-0003** | **Desacoplamiento mediante Patrón Action y DTOs Inmutables** | Aísla las reglas de negocio del protocolo HTTP y facilita el testing unitario rápido. |
| **ADR-0004** | **Transición del Catálogo por Ítem al Modelo de Bolsas Sorpresa (`PackTemplate`)** | Reduce el tiempo de carga comercial a menos de 45 segundos, evita la canibalización e incorpora al comercio artesanal. |
| **ADR-0005** | **Manejo de Errores de Doble Perspectiva y Correlación con `X-Request-ID`** | Contrato JSON uniforme y seguro para el cliente, logs limpios (`ShouldntReport`) y correlación instantánea de incidentes. |

---

# Capítulo 5: Implementación de Módulos Críticos e Infraestructura

## 5.1. Control de Concurrencia y Prevención de Sobreventa (*Pessimistic Locking*)

Para erradicar las condiciones de carrera (*race conditions*) sobre lotes de 1 a 5 bolsas sorpresa, `makeSellAction` y `VerifyPurchaseDataFreshnessAction` implementan una **defensa en profundidad en tres niveles**:

```mermaid
sequenceDiagram
    autonumber
    actor C1 as Comprador A
    actor C2 as Comprador B
    participant API as makeSellAction (Laravel 12)
    participant DB as PostgreSQL 16 (Row-Level Lock)
    participant Reverb as Laravel Reverb (WebSocket)

    C1->>API: POST /api/customer/sells (Pack #12, qty: 1)
    C2->>API: POST /api/customer/sells (Pack #12, qty: 1)

    API->>DB: (Tx A) BEGIN; SELECT * FROM offers WHERE id=12 FOR UPDATE;
    Note over DB: Fila #12 bloqueada exclusivamente por Tx A.<br/>Tx B queda en espera en el motor PostgreSQL.
    API->>API: Verifica frescura, expiración y stock (1 >= 1)
    API->>DB: (Tx A) UPDATE offers SET quantity = 0, state = 'purchased' WHERE id=12;
    API->>DB: (Tx A) INSERT INTO sells (...) & INSERT INTO sell_details (...);
    API->>DB: (Tx A) COMMIT;
    API->>Reverb: NotifyCartStockDisruptionAction (alerta a carritos afectados)
    API-->>C1: HTTP 201 Created (Reserva confirmada + pickup_code)

    Note over DB: PostgreSQL libera el lock y despierta a Tx B
    DB-->>API: (Tx B) Retorna fila #12 actualizada (quantity = 0, state = 'purchased')
    API->>DB: (Tx B) ROLLBACK;
    API-->>C2: HTTP 422 / 409 (Stock insuficiente o pack agotado)
```

1. **Verificación de Frescura (`VerifyPurchaseDataFreshnessAction`)**: Contrasta el estado y precio actuales de la oferta frente a los datos del carrito antes de confirmar.
2. **Transacción ACID con `lockForUpdate()`**: Ejecuta `SELECT ... FOR UPDATE` en PostgreSQL, bloqueando las filas de las ofertas involucradas hasta completar el decremento de stock, el cambio automático a `OfferState::PURCHASED` cuando `quantity == 0` y la inserción del *snapshot* en `sell_details`.
3. **Constraint Declarativo `CHECK (quantity >= 0)`**: Salvaguarda a nivel del motor PostgreSQL contra cualquier intento de escritura negativa.

---

## 5.2. Motor de Búsqueda Geoespacial con Typesense y Patrón Adaptador

A través del contrato `SearchServiceInterface` y su implementación `TypesenseSearchAdapter`, cada oferta indexa el par de coordenadas `[latitude, longitude]` del comercio bajo el campo `geopoint` `_geoloc`. Ante una consulta con latitud, longitud y radio en kilómetros, Typesense ejecuta en memoria:
```text
filter_by: _geoloc:(-34.6037, -58.3816, 5 km) && state:=active
sort_by: _geoloc(-34.6037, -58.3816):asc
```
excluyendo ofertas fuera del radio o que contengan alérgenos restringidos por el usuario, y ordenando los resultados desde el comercio más cercano hasta el más lejano. Para pruebas automatizadas sin red externa, el contenedor de inversión de control enlaza `NullSearchAdapter`.

---

## 5.3. Pasarela de Pagos, Split de Comisiones y Reembolsos (Mercado Pago)

Mediante `PaymentServiceInterface` y `MercadoPagoPaymentAdapter`:
1. **Cálculo de Comisiones**: Sobre el importe bruto (`gross_amount`), se retiene la comisión configurable de plataforma (**15%**, `platform_commission_amount`) y se registra el **85%** neto para el comercio (`seller_net_amount`).
2. **Webhooks Idempotentes (`MercadoPagoWebhookController`)**: Al recibir una alerta de pago, el backend verifica el estado real consultando la API oficial de Mercado Pago (`getPaymentDetails`), bloquea pesimistamente la fila de `Sell` (`lockForUpdate()`) e ignora entregas repetidas si la orden ya se encuentra en `SellState::READY` y `PaymentStatus::APPROVED`.
3. **Reembolsos Automatizados**: En cancelaciones dentro de las ventanas horarias (2 horas pre-franja, 15 min gracia pre-franja o 5 min gracia intra-franja) se reembolsa el 100% y se restituye el stock (`RestoreOfferStockAction`). En reclamos aprobados por Administración (`ResolvePurchaseClaimAction`), se reembolsa total o parcialmente sin restituir el stock físico y ajustando proporcionalmente las métricas netas del vendedor.

---

## 5.4. Seguridad Bromatológica: Verificación Documental y Ledger de *Trust Score*

El modelo `EstablishmentTrustLog` implementa un libro mayor inmutable donde cada validación aprobada por un administrador suma puntos auditables según el enumerado `TrustScoreCriterion`:
* **+30 puntos**: Constancia tributaria ARCA/AFIP (`tax_certificate`), Habilitación municipal/bromatológica (`municipal_permit`), Boleta de tasa municipal (`municipal_tax_receipt`) y Verificación telefónica (`phone_call_verification`).
* **+20 puntos**: Certificado de control de plagas (`pest_control_certificate`) y Ficha validada en Google Places (`google_places_profile`).
* **+10 puntos**: Fotografía de mostrador interno (`store_counter_photo`) y Fotografía de fachada exterior (`facade_photo`).

$$\text{Trust Score} = \sum_{e \in \text{Logs Activos}} \text{points}(e)$$

---

## 5.5. Sistema de Reputación de Doble Media y Gestión de Reclamos (`PurchaseClaim`)

* **Doble Media Asíncrona (`RecalculateEstablishmentRatingsJob`)**: Solo las órdenes efectivamente retiradas (`SellState::PICKED_UP`) pueden calificarse dentro de los 14 días (`SellReviewPolicy`). El worker calcula tanto la **Media Histórica ($M_H$)** como la **Media Reciente de los últimos 30 días ($M_R$)**, evitando que comercios mejorados queden anclados a malas calificaciones antiguas o que locales en declive vivan de rentas pasadas.
* **Reclamos con Perfil de Riesgo (`BuildCustomerClaimRiskSummaryAction`)**: Permite reportar problemas bromatológicos o de retiro hasta 14 días después de la compra, adjuntando evidencia fotográfica privada y brindando al administrador indicadores objetivos de riesgo de abuso del comprador.

---

## 5.6. Arquitectura en Tiempo Real con Laravel Reverb y Disrupción Quirúrgica de Carritos

El contenedor `tatelestai-reverb` mantiene conexiones WebSocket autenticadas con Sanctum sobre canales privados (`private-App.Models.User.{id}`). Cuando una venta reduce el stock de una oferta, `NotifyCartStockDisruptionAction` inspecciona únicamente los carritos activos que contienen esa oferta:
* Si el stock remanente es $0$, emite `cart_item_sold_out`.
* Si el stock remanente es mayor a $0$ pero menor a la cantidad en el carrito del usuario ($0 < Q_{\text{rem}} < Q_{\text{cart}}$), emite `cart_item_stock_reduced`.
* Si el stock remanente alcanza para cubrir el carrito ($Q_{\text{rem}} \ge Q_{\text{cart}}$), no interrumpe al comprador.

---

## 5.7. Arquitectura Frontend (Vue.js 3.5) y Sistema de Diseño

La SPA en `Frontend/vue-project/` comprende **136 componentes y vistas** construidos con Vue 3.5 (`<script setup>`), **Pinia** (`auth`, `location`, `notifications`), **Composables** especializados (`useCustomerOffers`, `useCustomerHistory`, `usePickupRedemption`, `useQrScanner`), mapas interactivos con **Leaflet** y un sistema de diseño tokenizado (`DESIGN.md` / `tokens.css`).

---

## 5.8. Infraestructura como Código y Orquestación Docker

El archivo `docker-compose.yml` orquesta los 7 contenedores (`tatelestai-vue`, `tatelestai-nginx`, `tatelestai-php-fpm`, `tatelestai-queue`, `tatelestai-reverb`, `tatelestai-postgres` y `tatelestai-typesense`) con scripts *entrypoint* capaces de inicializar variables de entorno, instalar dependencias de Composer/NPM, generar claves y esperar activamente la disponibilidad de la base de datos sin intervención manual.

---

# Capítulo 6: Pruebas, Aseguramiento de Calidad y Validación

## 6.1. Estrategia y Pirámide de Testing

La validación del sistema se apoya en **52 suites de pruebas automatizadas en Backend con Pest PHP** (`44 Feature Tests` y `8 Unit Tests`) y **2 suites en Frontend con Vitest**, complementadas con verificación de estilo **PSR-12** mediante **Laravel Pint**.

## 6.2. Cobertura Funcional de las Suites de Pruebas

| Dominio Evaluado | Suites de Prueba Clave |
|---|---|
| **Concurrencia y Carrito** | `PurchaseConcurrencyTest`, `CustomerCartAndPurchaseFlowTest`, `CustomerCartTest`, `GetCustomerCartActionTest` |
| **Packs y Plantillas** | `PackTemplateControllerTest`, `PackSellerControllerTest`, `PackCustomerControllerTest`, `PublishPackActionTest` |
| **Geobúsqueda Espacial** | `TypesenseSearchAdapterTest`, `NullSearchAdapterTest`, `OfferVisibilityTest` |
| **Pagos, Comisiones y Reembolsos** | `MercadoPagoPaymentAndCommissionTest`, `PurchaseRefundFlowTest`, `CustomerCancelPurchaseTest`, `PurchaseCancellationPolicyTest`, `CancelPurchaseActionTest`, `RestoreOfferStockActionTest` |
| **Verificación y Trust Score** | `EstablishmentTrustLedgerTest`, `AdminDocumentReviewTest`, `AdminGooglePlacesAndPhoneReviewTest`, `RegisterEstablishmentTest`, `GooglePlacesSearchTest` |
| **Reputación y Reclamos** | `EstablishmentReviewTest`, `PurchaseClaimCreationTest`, `PurchaseClaimResolutionTest`, `PurchaseClaimMetricsImpactTest` |
| **Tiempo Real, Mostrador y QR** | `RealtimeNotificationsTest`, `SellerDashboardTest`, `SellerSellControllerTest`, `SellStateTest`, `PickupQrRequestNormalizationTest` |
| **Errores, Seguridad y Admin** | `ApiErrorHandlingTest`, `QaAuditFixesTest`, `AdmUserControllerTest`, `AdmOfferControllerTest`, `AdmReportControllerTest` |

## 6.3. Casos de Prueba Críticos Validados

1. **Contención Concurrente (`PurchaseConcurrencyTest`)**: Demuestra que ante dos compradores disputando el último pack (`quantity = 1`), solo el primero concreta la orden (`HTTP 201`), la oferta pasa a `PURCHASED` con `quantity = 0` y el segundo comprador recibe un rechazo controlado sin producirse jamás stock negativo.
2. **Idempotencia de Webhooks y Comisiones (`MercadoPagoPaymentAndCommissionTest`)**: Verifica el cálculo exacto del 15% de comisión y 85% neto, y comprueba que entregas repetidas del mismo webhook de Mercado Pago no alteran ni duplican efectos secundarios.
3. **Impacto Contable de Reclamos (`PurchaseClaimMetricsImpactTest`)**: Verifica que los reembolsos totales o parciales por reclamos aprobados descuenten el importe devuelto de las estadísticas financieras del vendedor sin restituir unidades al stock físico.
4. **Inmutabilidad del Ledger (`EstablishmentTrustLedgerTest`)**: Comprueba la suma y resta auditable de puntos de confianza ante aprobaciones y revocaciones documentales.

## 6.4. Estandarización del Manejo de Errores y Observabilidad (`X-Request-ID`)

El middleware `AssignRequestId` y el renderizador centralizado `ApiErrorRenderer` garantizan que toda respuesta de la API incluya el identificador `req_<12-hex>`, separando los datos seguros para el cliente (`publicContext`) del registro técnico detallado en Monolog (`context`) y blindando cualquier error `500` bajo el código `INTERNAL_ERROR`.

---

# Capítulo 7: Conclusiones, Evaluación de Impacto y Trabajo Futuro

## 7.1. Verificación de Cumplimiento de Objetivos

La totalidad de los ocho objetivos específicos planteados en el Capítulo 1 fueron alcanzados y verificados empíricamente mediante código en producción y suites de pruebas automatizadas (100% de los requerimientos *Must Have*, *Should Have* y *Could Have* de la matriz MoSCoW completados).

## 7.2. Conclusiones Técnicas y de Producto

1. **Sinergia entre el modelo de Bolsas Sorpresa (`PackTemplate`) y la viabilidad operativa**: Reducir el tiempo de publicación diaria del comerciante a menos de 45 segundos y comprimir el *Time-to-Value* del comprador resolvió la falla de liquidez propia de los catálogos granulares de excedentes, evitando al mismo tiempo la canibalización de ventas regulares.
2. **Idoneidad del Monolito Modular con Bloqueo Pesimista**: Mantener los módulos transaccionales sobre una única base de datos PostgreSQL 16 permitió garantizar consistencia ACID estricta (`SELECT ... FOR UPDATE`) sobre inventarios escasos sin incurrir en la complejidad ni en la latencia de transacciones distribuidas.
3. **Seguridad alimentaria y justicia reputacional**: El libro mayor inmutable de confianza (`EstablishmentTrustLog`), la doble media de calificaciones (histórica y móvil de 30 días) y los reclamos respaldados por *snapshots* inmutables (`SellDetail`) dotan al marketplace de mecanismos robustos contra el fraude bromatológico y el abuso oportunista.
4. **Notificaciones quirúrgicas en tiempo real**: La difusión selectiva por canales privados en **Laravel Reverb** (`NotifyCartStockDisruptionAction`) probó ser significativamente más eficiente y limpia para la experiencia de usuario que el *polling* HTTP o los *broadcasts* masivos.

## 7.3. Impacto Económico, Social y Ambiental

**Tatelestai** ofrece una herramienta concreta para evitar el descarte diario de alimentos frescos en comercios barriales, recuperar costos hundidos de producción gastronómica y facilitar el acceso ciudadano a alimentos de calidad con descuentos del 50% al 70% sin huella adicional de transporte motorizado.

## 7.4. Líneas de Trabajo Futuro

1. **Aplicaciones Móviles Nativas / PWA con Notificaciones *Push* Georreferenciadas**: Empaquetamiento del cliente web como PWA o aplicación móvil con alertas *push* ante la publicación de bolsas sorpresa en comercios cercanos favoritos.
2. **Liquidación Financiera Automatizada (*Marketplace Split* en Pasarela) y Facturación Electrónica**: Dispersión automática de fondos entre la cuenta del comercio y la plataforma mediante OAuth de Mercado Pago e integración con Web Services de facturación electrónica (ARCA/AFIP).
3. **Analítica Predictiva de Merma para Comercios**: Modelos de series temporales sobre el historial de ventas y horarios de agotamiento para asistir a los establecimientos gastronómicos en la planificación de su producción diaria.

---

# Referencias Bibliográficas (Norma APA 7.ª Edición)

* Aschemann-Witzel, J., Giménez, A., & Ares, G. (2018). Convenience or price orientation? Consumer characteristics influencing food waste behaviour in the context of an emerging country and possibilities for action. *Food Policy*, 79, 1–10.
* Aschemann-Witzel, J., Otterbring, T., de Hooge, I. E., Normann, A., Rohm, H., Almli, V. L., & Oostindjer, M. (2018). Exploring the role of price discounting for sub-optimal food: Consumer perceptions and food waste reduction. *Appetite*, 125, 407–416.
* Aschemann-Witzel, J., De Hooge, I. E., & Almli, V. L. (2020). Consumer-related food waste: Causes and potential for intervention. *Waste Management*, 108, 149–158.
* Baymard Institute. (2024). *Mobile E-Commerce Usability and Search Abandonment Benchmarks*. Baymard Research.
* Brown, S. (2018). *The C4 model for visualising software architecture*. Leanpub.
* Davis, F. D. (1989). Perceived usefulness, perceived ease of use, and user acceptance of information technology. *MIS Quarterly*, 13(3), 319–340.
* Ellen MacArthur Foundation. (2019). *Cities and Circular Economy for Food*. Ellen MacArthur Foundation Publishing.
* Evans, E. (2003). *Domain-Driven Design: Tackling Complexity in the Heart of Software*. Addison-Wesley Professional.
* Eyal, N. (2014). *Hooked: How to Build Habit-Forming Products*. Portfolio / Penguin.
* FAO. (2019). *The State of Food and Agriculture 2019. Moving forward on food loss and waste reduction*. Food and Agriculture Organization of the United Nations.
* Fowler, M. (2002). *Patterns of Enterprise Application Architecture*. Addison-Wesley Professional.
* Fowler, M. (2015). *MonolithFirst*. MartinFowler.com.
* Gray, J., & Reuter, A. (1992). *Transaction Processing: Concepts and Techniques*. Morgan Kaufmann.
* Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica*, 47(2), 263–291.
* Kleppmann, M. (2017). *Designing Data-Intensive Applications: The Big Ideas Behind Reliable, Scalable, and Maintainable Systems*. O'Reilly Media.
* Norman, D. A. (1988). *The Design of Everyday Things*. Basic Books.
* Parker, G. G., Van Alstyne, M. W., & Choudary, S. P. (2016). *Platform Revolution: How Networked Markets Are Transforming the Economy and How to Make Them Work for You*. W. W. Norton & Company.
* Procida, D. (2017). *Diátaxis: A systematic framework for technical documentation authoring*. https://diataxis.fr/
* Richards, M., & Ford, N. (2020). *Fundamentals of Software Architecture: An Engineering Approach*. O'Reilly Media.
* Rochet, J. C., & Tirole, J. (2003). Platform competition in two-sided markets. *Journal of the European Economic Association*, 1(4), 990–1029.
* Skinner, B. F. (1953). *Science and Human Behavior*. Macmillan.
* UNEP (PNUMA). (2024). *Food Waste Index Report 2024*. United Nations Environment Programme.
* Venkatesh, V., & Bala, H. (2008). Technology acceptance model 3 and a research agenda on interventions. *Decision Sciences*, 39(2), 273–315.
* Vernon, V. (2013). *Implementing Domain-Driven Design*. Addison-Wesley Professional.
* Vo-Thanh, T., Zaman, M., Hasan, R., Rather, R. A., Lombardi, R., & Secundo, G. (2021). How to drive consumer adoption of mobile food-rescue applications: An empirical investigation of Too Good To Go. *International Journal of Hospitality Management*, 96, 102980.
* Yang, L., Taylor, T. A., & Yu, W. (2024). Surprise Clearance: Managing Food Waste in Food Rescuing Platforms. *Management Science*, Articles in Advance.

---

# Anexos Técnicos

## Anexo A: Resumen de Servicios y Puertos de la Orquestación Docker

| Contenedor | Tecnología / Imagen | Puerto Expuesto | Rol en la Arquitectura |
|---|---|---|---|
| `tatelestai-vue` | `node:22-alpine` (Vite) | `3000` | Servidor SPA Vue 3.5 con Hot Module Replacement (HMR). |
| `tatelestai-nginx` | `nginx:alpine` | `8000` | Proxy inverso HTTP hacia el backend FastCGI. |
| `tatelestai-php-fpm` | `php:8.3-fpm-alpine` | `9000` (interno) | Núcleo de aplicación Laravel 12 API REST y Actions de dominio. |
| `tatelestai-reverb` | `php:8.3-fpm-alpine` | `8080` | Servidor WebSocket nativo para canales privados en tiempo real. |
| `tatelestai-queue` | `php:8.3-fpm-alpine` | N/A | Procesador en segundo plano de correos y recálculo de doble media. |
| `tatelestai-postgres` | `postgres:16-alpine` | `5432` | Motor relacional ACID con soporte de bloqueos pesimistas. |
| `tatelestai-typesense` | `typesense/typesense:30.1` | `8108` | Motor de indexación y búsqueda geoespacial en memoria (`_geoloc`). |

## Anexo B: Principales Contratos de Endpoints REST de la Plataforma

| Módulo | Método y Ruta Principal | Controlador Responsable | Descripción |
|---|---|---|---|
| **Geobúsqueda y Packs (Customer)** | `GET /api/customer/packs` | `PackCustomerController` | Búsqueda geolocalizada por radio (`lat`, `lng`, `radius`), categoría y exclusión de alérgenos. |
| **Carrito de Compras** | `POST /api/customer/cart` | `CustomerCartController` | Agrega bolsas sorpresa validando unicidad de establecimiento y stock disponible. |
| **Checkout Atómico** | `POST /api/customer/sells` | `CustomerSellController` | Ejecuta compra con `lockForUpdate()`, congela `sell_details` y genera `pickup_code`. |
| **Pagos y Webhooks** | `POST /api/customer/payment/create-preference`<br/>`POST /api/webhooks/mercadopago` | `CustomerPaymentController`<br/>`MercadoPagoWebhookController` | Crea preferencia en Mercado Pago Checkout Pro y procesa confirmación idempotente con comisión del 15%. |
| **Cancelación Voluntaria** | `POST /api/customer/purchases/{sell}/cancel` | `CustomerSellController` | Valida ventanas horarias (2h / 15m / 5m), reembolsa el 100% en MP y restituye stock. |
| **Calificaciones Post-Retiro** | `POST /api/customer/pack-reservations/{sell}/review` | `EstablishmentReviewController` | Registra reseña verificada (`PICKED_UP`, $\le 14\text{d}$) y encola cálculo de doble media. |
| **Reclamos Post-Compra** | `POST /api/customer/purchases/{sell}/claims`<br/>`PATCH /api/adm/purchase-claims/{claim}/resolve` | `CustomerPurchaseClaimController`<br/>`AdmPurchaseClaimController` | Creación de reclamo con evidencia privada y resolución administrativa con reembolso total/parcial. |
| **Plantillas y Packs (Seller)** | `POST /api/seller/pack-templates`<br/>`POST /api/seller/packs` | `PackTemplateController`<br/>`PackSellerController` | Gestión de plantillas reutilizables y publicación de cupos diarios en 1 clic. |
| **Mostrador y Dashboard (Seller)** | `GET /api/seller/dashboard`<br/>`POST /api/check-customer-code`<br/>`POST /api/complete-sell/{sellNumber}` | `SellerDashboardController`<br/>`SellerSellController` | Métricas operativas en tiempo real y validación criptográfica/QR de entrega en local. |
| **Auditoría y *Trust Score* (Admin)** | `POST /api/adm/establishments/{id}/files/{file}/review`<br/>`POST /api/adm/establishments/{id}/verify-phone-call`<br/>`POST /api/adm/establishments/{id}/verify-google-places` | `EstablishmentVerificationController` | Auditoría documental, telefónica y de Google Places con asiento en `EstablishmentTrustLog`. |
