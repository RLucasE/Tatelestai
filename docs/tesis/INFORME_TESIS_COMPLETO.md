# INFORME DE TESIS / PROYECTO FINAL DE CARRERA

---

# Tatelestai: Diseño e Implementación de una Plataforma Web Geolocalizada de Economía Circular para el Rescate de Excedentes Gastronómicos
 
* **Tecnologías Nucleares:** PHP 8.3 · Laravel 12 · PostgreSQL 16 · Typesense 30.1 · Laravel Reverb (WebSockets) · Vue.js 3.5 · Mercado Pago Checkout Pro · Docker Compose
* **Año Académico:** 2026

---

## Resumen

El desperdicio de alimentos aptos para el consumo humano en el último eslabón de comercialización gastronómica (panaderías, rotiserías, cafeterías y restaurantes) representa una pérdida económica sustancial para los comercios barriales y un grave problema socioambiental urbano. Sin embargo, los intentos de comercializar estos excedentes mediante plataformas de comercio electrónico tradicionales con catálogo detallado por producto fracasan debido a tres barreras estructurales: la impredecibilidad diaria del inventario sobrante, la alta carga operativa que implica para el comerciante cargar productos al cierre del turno y el riesgo de que los clientes esperen a última hora para comprar con descuento en lugar de adquirir a precio regular.

Para resolver esta problemática, esta tesis presenta el diseño, desarrollo y validación de **Tatelestai**, una plataforma web de economía circular que conecta a establecimientos gastronómicos con consumidores cercanos mediante el modelo de **bolsas o packs sorpresa** con ventanas horarias estrictas de retiro en el local. Al agrupar el excedente del día bajo un valor comercial mínimo garantizado sin detallar de antemano cada ítem exacto, el proyecto elimina la fricción de carga para el comercio y protege sus ventas habituales.

El proyecto se enfoca en cinco ejes centrales para viabilizar este ecosistema: (1) **agilidad operativa para el comerciante**, permitiendo publicar excedentes diarios en segundos mediante plantillas preconfiguradas; (2) **descubrimiento por proximidad geográfica**, facilitando que los consumidores encuentren ofertas cercanas a su ubicación a través de búsquedas por radio; (3) **gestión confiable de cupos limitados y pagos integrados**, asegurando reservas sin sobreventas, cobro electrónico automatizado y políticas claras de cancelación y reembolso; (4) **confianza, seguridad alimentaria y reputación**, mediante un proceso de verificación comercial y documental de los locales participantes, un sistema de calificaciones transparente y un canal formal de reclamos; y (5) **acompañamiento en tiempo real**, notificando al instante tanto a comercios como a compradores sobre el estado de sus reservas, retiros y disponibilidad.

---

## Índice General

1. [Capítulo 1: Introducción y Planteamiento del Problema](#capítulo-1-introducción-y-planteamiento-del-problema)
   * [1.1. Contexto y Motivación](#11-contexto-y-motivación)
   * [1.2. Definición y Formulación del Problema](#12-definición-y-formulación-del-problema)
   * [1.3. Objetivos del Proyecto](#13-objetivos-del-proyecto)
   * [1.4. Alcance y Delimitación del Sistema](#14-alcance-y-delimitación-del-sistema)
   * [1.5. Justificación e Impacto del Proyecto](#15-justificación-e-impacto-del-proyecto)
2. [Capítulo 2: Marco Teórico y Estado del Arte](#capítulo-2-marco-teórico-y-estado-del-arte)
   * [2.1. Economía Circular y Plataformas de Dos Lados](#21-economía-circular-y-plataformas-de-dos-lados)
   * [2.2. Justificación del Modelo de Bolsas Sorpresa](#22-justificación-del-modelo-de-bolsas-sorpresa)
   * [2.3. Análisis del Estado del Arte y Comparativa de Plataformas](#23-análisis-del-estado-del-arte-y-comparativa-de-plataformas)
3. [Capítulo 3: Ingeniería de Requerimientos y Análisis de Dominio](#capítulo-3-ingeniería-de-requerimientos-y-análisis-de-dominio)
   * [3.1. Identificación de Actores y Roles del Sistema](#31-identificación-de-actores-y-roles-del-sistema)
4. [Capítulo 4: Diseño del Sistema](#capítulo-4-diseño-del-sistema)
   * [4.1. Arquitectura General](#41-arquitectura-general)
   * [4.2. Organización Interna y Flujo de una Operación](#42-organización-interna-y-flujo-de-una-operación)
   * [4.3. Módulos Funcionales](#43-módulos-funcionales)
   * [4.4. Ciclo de Vida de las Entidades Principales](#44-ciclo-de-vida-de-las-entidades-principales)
   * [4.5. Modelo de Datos](#45-modelo-de-datos)
   * [4.6. Arquitectura del Cliente Web](#46-arquitectura-del-cliente-web)
   * [4.7. Atributos de Calidad y Decisiones Transversales](#47-atributos-de-calidad-y-decisiones-transversales)
   * [4.8. Trazabilidad entre Objetivos y Diseño](#48-trazabilidad-entre-objetivos-y-diseño)
5. [Capítulo 5: Implementación de Módulos Críticos e Infraestructura](#capítulo-5-implementación-de-módulos-críticos-e-infraestructura)
   * [5.1. Control de Concurrencia y Prevención de Sobreventa](#51-control-de-concurrencia-y-prevención-de-sobreventa)
   * [5.2. Motor de Búsqueda Geoespacial con Typesense](#52-motor-de-búsqueda-geoespacial-con-typesense)
   * [5.3. Pasarela de Pagos, Reparto de Comisiones y Reembolsos (Mercado Pago)](#53-pasarela-de-pagos-reparto-de-comisiones-y-reembolsos-mercado-pago)
   * [5.4. Seguridad Bromatológica: Verificación Documental y Puntaje de Confianza](#54-seguridad-bromatológica-verificación-documental-y-puntaje-de-confianza)
   * [5.5. Sistema de Reputación de Doble Media y Gestión de Reclamos](#55-sistema-de-reputación-de-doble-media-y-gestión-de-reclamos)
   * [5.6. Arquitectura en Tiempo Real con Laravel Reverb y Alerta Selectiva de Carritos](#56-arquitectura-en-tiempo-real-con-laravel-reverb-y-alerta-selectiva-de-carritos)
   * [5.7. Arquitectura Frontend (Vue.js 3.5) y Sistema de Diseño](#57-arquitectura-frontend-vuejs-35-y-sistema-de-diseño)
   * [5.8. Infraestructura como Código y Orquestación Docker](#58-infraestructura-como-código-y-orquestación-docker)
6. [Capítulo 6: Pruebas, Aseguramiento de Calidad y Validación](#capítulo-6-pruebas-aseguramiento-de-calidad-y-validación)
   * [6.1. Estrategia y Pirámide de Pruebas](#61-estrategia-y-pirámide-de-pruebas)
   * [6.2. Cobertura Funcional de las Suites de Pruebas](#62-cobertura-funcional-de-las-suites-de-pruebas)
   * [6.3. Casos de Prueba Críticos Validados](#63-casos-de-prueba-críticos-validados)
   * [6.4. Estandarización del Manejo de Errores y Observabilidad (`X-Request-ID`)](#64-estandarización-del-manejo-de-errores-y-observabilidad-x-request-id)
   * [6.5. Calidad Estática y Flujo de Integración Continua](#65-calidad-estática-y-flujo-de-integración-continua)
7. [Capítulo 7: Conclusiones, Evaluación de Impacto y Trabajo Futuro](#capítulo-7-conclusiones-evaluación-de-impacto-y-trabajo-futuro)
   * [7.1. Verificación de Cumplimiento de Objetivos](#71-verificación-de-cumplimiento-de-objetivos)
   * [7.2. Conclusiones Técnicas y de Producto](#72-conclusiones-técnicas-y-de-producto)
   * [7.3. Impacto Económico, Social y Ambiental](#73-impacto-económico-social-y-ambiental)
   * [7.4. Líneas de Trabajo Futuro](#74-líneas-de-trabajo-futuro)
8. [Anexos Técnicos](#anexos-técnicos)

---

# Capítulo 1: Introducción y Planteamiento del Problema

## 1.1. Contexto y Motivación

El desperdicio de alimentos aptos para el consumo humano constituye una de las paradojas estructurales más críticas del sistema agroalimentario y comercial contemporáneo. De acuerdo con los informes de la Organización de las Naciones Unidas para la Alimentación y la Agricultura (FAO) y el Programa de las Naciones Unidas para el Medio Ambiente (PNUMA), aproximadamente un tercio de los alimentos producidos a nivel mundial para el consumo humano se pierde o desperdicia a lo largo de la cadena de suministro, representando cerca del **8% al 10% de las emisiones globales de gases de efecto invernadero**.

En los centros urbanos de América Latina y, particularmente, en el sector gastronómico minorista de Argentina (panaderías, rotiserías, cafeterías, restaurantes, casas de sushi y fiambrerías), una proporción sustancial de esta merma se origina en el **último eslabón de comercialización**: el cierre de turno diario. Los establecimientos que elaboran productos frescos del día se enfrentan cotidianamente a una incertidumbre intrínseca de la demanda. Factores exógenos no controlables —como las condiciones meteorológicas, la estacionalidad barrial, los feriados o las fluctuaciones del flujo peatonal— impiden predecir con exactitud cuántas unidades se venderán antes del horario de cierre.

Por razones de calidad organoléptica, frescura comercial y normativas bromatológicas, los alimentos elaborados que no logran comercializarse al finalizar la jornada no pueden ofrecerse como productos frescos al día siguiente. Como consecuencia, miles de comercios barriales descartan diariamente alimentos en perfecto estado de inocuidad y aptitud nutricional, asumiendo una pérdida económica directa sobre el costo de materias primas, energía y mano de obra, al tiempo que los consumidores enfrentan un contexto económico donde el acceso a alimentos de calidad a precios asequibles resulta cada vez más restrictivo.

En este escenario nace **Tatelestai**, una plataforma tecnológica de economía circular diseñada para conectar en tiempo real a establecimientos gastronómicos que poseen excedentes operativos al final de su jornada con consumidores cercanos dispuestos a adquirirlos mediante el formato de **bolsas o packs sorpresa** a precios fuertemente bonificados (entre un 50% y un 70% de descuento sobre su valor comercial regular) y bajo ventanas horarias estrictas de retiro en mostrador.

---

## 1.2. Definición y Formulación del Problema

Todos los días, los pequeños comercios gastronómicos y de cercanía —como panaderías, verdulerías, kioscos y restaurantes— llegan al horario de cierre con mercadería en buen estado que no lograron vender. Al tratarse de alimentos frescos, elaborados en el día o próximos a su fecha de vencimiento, gran parte de estos sobrantes terminan descartándose, lo que genera una pérdida económica directa para el comerciante y un desperdicio innecesario de comida.

El problema central que se busca resolver es la **falta de una forma rápida, sencilla y rentable para que estos establecimientos vendan sus excedentes diarios antes del cierre**, sin exigirles tiempo ni esfuerzo operativo extra para publicar y gestionar cada producto sobrante.

### 1.2.1. Desafíos Técnicos
Desde la perspectiva de la ingeniería de sistemas, un mercado de rescate de alimentos al cierre del día presenta desafíos técnicos:

1. **Alta contención**: A diferencia del envío a domicilio convencional, el retiro de excedentes ocurre en una franja de tiempo muy corta antes del cierre del establecimiento. El sistema debe coordinar con precisión los plazos de reserva y entrega en el local para evitar demoras, pedidos vencidos, sobreventas o inconvenientes en la atención al cierre.
2. **Necesidad de búsqueda geográfica de baja latencia**: El rescate de alimentos a bajo precio solo es económicamente racional bajo el modelo de retiro en tienda si el comercio se encuentra a poca distancia del comprador. El sistema debe indexar coordenadas geográficas y resolver consultas por radio de proximidad y filtros combinados en milisegundos.
3. **Riesgo bromatológico y asimetría de confianza**: Tratándose de alimentos perecederos, habilitar comercios sin auditoría documental previa o carecer de trazabilidad sobre quién aprobó una habilitación sanitaria expone a los consumidores a riesgos para la salud y a la plataforma a contingencias legales. Asimismo, las calificaciones de los usuarios requieren mecanismos que eviten tanto las reseñas falsas de no-compradores como el anclaje histórico injusto.
4. **Coordinación de estados financieros, de reserva y de tiempo real**: El ciclo de vida de una orden debe sincronizar de manera atómica e idempotente la reserva de existencias, las notificaciones asíncronas de pasarelas de pago externas, las alertas en tiempo real a compradores cuyos carritos se ven afectados por agotamiento de cupos, las políticas de cancelación con ventanas horarias diferenciadas y la validación en el mostrador.


## 1.3. Objetivos del Proyecto

### 1.3.1. Objetivo General
Diseñar, desarrollar y validar **Tatelestai**, una plataforma web de economía circular que conecte por cercanía geográfica a comercios productores de alimentos con consumidores finales para el rescate de excedentes diarios mediante bolsas sorpresa, asegurando la consistencia del inventario ante compras simultáneas, la confiabilidad sanitaria de los locales adheridos, el cobro electrónico automatizado y una experiencia de uso ágil en tiempo real.

### 1.3.2. Objetivos Específicos
1. **Agilizar la publicación diaria de excedentes para el comerciante**: Permitir que los establecimientos gastronómicos configuren plantillas reutilizables y publiquen sus cupos disponibles en segundos, declarando valor mínimo garantizado, alérgenos, peso estimado y franjas horarias de retiro sin superposiciones.
2. **Facilitar el descubrimiento de ofertas por cercanía geográfica**: Brindar a los consumidores un catálogo y mapa interactivo para encontrar bolsas sorpresa cercanas según su ubicación, radio de distancia, categoría, precio y restricciones alimentarias.
3. **Garantizar la integridad del inventario ante compras simultáneas**: Asegurar que la reserva y compra de cupos limitados sea consistente bajo demanda concurrente, evitando sobreventas y validando la vigencia de la oferta antes de confirmar cada operación.
4. **Integrar el procesamiento electrónico de pagos, comisiones y reembolsos**: Automatizar el cobro en línea, el cálculo de la comisión de la plataforma y la liquidación neta del comercio, así como las devoluciones correspondientes ante cancelaciones o reclamos aprobados.
5. **Asegurar establecimientos verificados y confiables**: Garantizar que solo operen locales legítimos y aptos sanitariamente mediante un proceso de auditoría documental y validación comercial previa, complementado con un sistema de reputación transparente basado únicamente en compras efectivamente retiradas.
6. **Coordinar entregas en mostrador y alertas en tiempo real**: Mantener informados al instante a vendedores y compradores sobre nuevas ventas, cambios en la disponibilidad de ítems en el carrito y validación segura de retiros en el local mediante código único o QR.
7. **Establecer políticas equitativas de cancelación y resolución de reclamos**: Proteger a ambas partes mediante ventanas claras de cancelación anticipada y un canal formal de reclamos posteriores al retiro con respaldo probatorio y prevención de abusos.
8. **Asegurar la calidad, trazabilidad y reproducibilidad del sistema**: Validar el funcionamiento integral de la plataforma mediante pruebas automatizadas, mantener un registro trazable ante fallos y empaquetar el entorno para su despliegue reproducible.

---

## 1.4. Alcance y Delimitación del Sistema

El alcance del proyecto abarca el ciclo completo de operación de los tres roles fundamentales de la plataforma:
* **Módulo de Comprador**: Geolocalización automática o manual en mapa, exploración de bolsas sorpresa por radio de cercanía, categoría, precio y filtro de exclusión de alérgenos; gestión de carrito restringido a un único comercio por pedido; pago en línea con reserva de cupo; obtención de código alfanumérico y código QR de retiro; cancelación voluntaria sujeta a reglas horarias con reembolso instantáneo; emisión de calificaciones posteriores al retiro; e inicio de reclamos con evidencia fotográfica o reportes de moderación.
* **Módulo de Vendedor / Comercio**: Registro inicial con geolocalización asistida y carga de documentación legal y bromatológica; creación y mantenimiento de plantillas reutilizables de bolsas sorpresa; publicación rápida de cupos diarios; tablero operativo en tiempo real con métricas financieras del día; validación de retiro en mostrador por lectura de QR o ingreso de código; y cancelación por fuerza mayor.
* **Módulo de Administración y Auditoría**: Panel de revisión de expedientes de comercios (aprobación individual o por lotes de documentos fiscales y bromatológicos, verificación telefónica y validación de ficha comercial); gestión del historial de puntaje de confianza; moderación de ofertas y establecimientos con desactivación en cascada; resolución de reclamos de compra con emisión de reembolsos totales o parciales y detección de riesgo de abuso; gestión de reportes y exportación de métricas gerenciales en formato de planilla.

### Exclusiones Deliberadas del Alcance
1. **Logística de envío a domicilio**: La plataforma opera exclusivamente bajo modalidad de retiro presencial en tienda. Incorporar o tercerizar una red de cadetería encarecería el valor final de bolsas pensadas para ser económicas, introduciría demoras operativas incompatibles con las ventanas acotadas de cierre de los locales y desviaría el foco del sistema, orientado a conectar comercios barriales con vecinos cercanos.
2. **Catálogo granular de productos sueltos como flujo primario**: Descartado formalmente mediante decisión de diseño en favor del modelo de bolsas sorpresa con cupos diarios.

---

## 1.5. Justificación e Impacto del Proyecto

| Dimensión | Impacto y Valor Generado |
|---|---|
| **Ambiental y Ecológica** | Evita que alimentos frescos y aptos para el consumo terminen en rellenos sanitarios, reduciendo la huella de carbono, el desperdicio hídrico y las emisiones de metano asociadas a la descomposición orgánica. |
| **Económica (Comercios)** | Transforma un centro de pérdida pura (la merma diaria de cierre de turno) en una fuente de recupero de costos directos y en un canal de adquisición de nuevos clientes barriales sin canibalizar la clientela de horario regular. |
| **Social (Consumidores)** | Democratiza el acceso a productos gastronómicos de calidad elaborados en comercios cercanos con descuentos reales del 50% al 70%, dignificando la compra a través de una experiencia lúdica y transparente. |
| **Académica y de Ingeniería** | Demuestra la resolución práctica e integrada de problemas complejos de ingeniería de software: control de concurrencia, búsqueda geoespacial, diseño guiado por el dominio, máquinas de estado, idempotencia en pagos electrónicos, comunicación en tiempo real y trazabilidad de auditoría. |

---

# Capítulo 2: Marco Teórico y Estado del Arte

## 2.1. Economía Circular y Plataformas de Dos Lados

La **Economía Circular** propone aprovechar los recursos el mayor tiempo posible en lugar de descartarlos tras un primer uso. Aplicada al rubro gastronómico, la alternativa prioritaria frente al desperdicio es lograr que los alimentos elaborados que aún están en condiciones aptas lleguen a consumidores reales antes del cierre del comercio.

Para articular este intercambio, **Tatelestai** funciona como una plataforma de dos lados donde conviven dos actores interdependientes:
1. **El lado de la oferta**: Establecimientos gastronómicos que cuentan con excedentes perecederos cuyo valor comercial se vuelve nulo al finalizar la jornada.
2. **El lado de la demanda**: Consumidores cercanos interesados en acceder a alimentos de calidad a un precio reducido.

El funcionamiento saludable de este mercado depende de que ambos lados encuentren valor sin fricción: si publicar excedentes demanda demasiado tiempo al cierre del turno, los comercios dejan de usar la plataforma; y si no hay locales disponibles dentro de un radio caminable para el usuario (1 a 3 km), los compradores pierden interés. Por eso el diseño del sistema prioriza la cercanía geográfica y la rapidez operativa.

---

## 2.2. Justificación del Modelo de Bolsas Sorpresa

La decisión de estructurar **Tatelestai** en torno a **bolsas sorpresa con cupos diarios**, en lugar de un catálogo detallado por producto individual, responde a tres razones operativas y de negocio concretas:

1. **Impredecibilidad del excedente diario**: Un comercio gastronómico no sabe con certeza qué productos exactos le van a sobrar al final del día. Un día pueden quedar medialunas y sándwiches; al día siguiente, porciones de tarta y pan. Exigir que el local cargue fotos, nombres y stock de cada ítem suelto al momento del cierre es inviable en la práctica.
2. **Publicación rápida mediante plantillas**: Con el modelo de bolsas sorpresa, el comercio define una sola vez una plantilla con el valor comercial mínimo garantizado, el precio bonificado y los alérgenos posibles. Cada día, antes del cierre, solo indica cuántos cupos tiene disponibles y en qué horario se retiran, reduciendo la operación a pocos segundos.
3. **Protección de las ventas regulares**: Si el cliente pudiera elegir productos específicos con 50% o 70% de descuento a última hora, muchos compradores habituales esperarían al cierre para pagar menos por exactamente lo que ya consumen. Al mantener el contenido como sorpresa dentro de un rubro y un valor mínimo garantizado, quienes buscan un producto puntual siguen comprando a precio regular, mientras que los usuarios flexibles rescatan el excedente.

---


## 2.3. Análisis del Estado del Arte y Comparativa de Plataformas

| Criterio / Capacidad | **Karma** (Modelo por Producto) | **Olio** (Comunitario entre Pares) | **Too Good To Go / Cheaf** | **Tatelestai** (Propuesta Desarrollada) |
|---|---|---|---|---|
| **Modelo de Inventario** | Catálogo granular por plato | Publicaciones libres vecinales | Bolsas Sorpresa por cupos | **Bolsas Sorpresa con Plantillas (`PackTemplate`)** |
| **Tiempo de Carga Comercial Diario** | Alto (20–35 min) | Medio (5–10 min por ítem) | Bajo (< 1 min) | **Ultrabajo (< 45 s en 1 clic)** |
| **Búsqueda Geográfica Instantánea** | Sí | Sí | Sí | **Sí (`Typesense 30.1` + `_geoloc` + `Leaflet`)** |
| **Auditoría Bromatológica Trazable** | No | No | Validación interna opaca | **Sí: Registro Histórico Inmutable (`EstablishmentTrustLog`) + Google Places** |
| **Algoritmo de Reputación** | Promedio simple | Estrellas entre pares | Promedio simple | **Doble Media (Histórica + Móvil Reciente de 30 días)** |
| **Alertas en Tiempo Real de Carrito** | No | No | No (fallo recién en el pago) | **Sí: WebSockets (`Reverb`) con alerta selectiva de disponibilidad** |
| **Política Dual de Reembolsos** | Soporte estándar | No aplica (gratuito) | Cancelación hasta 2 hs antes | **Ventanas diferenciadas (2h / 15m / 5m) + Reclamos (14 días)** |
| **Pasarela Regional y Comisiones** | Stripe (Europa) | No aplica | Adyen / Stripe | **Mercado Pago Checkout Pro (Comisión 15% + Reembolsos vía API)** |

# Capítulo 3: Ingeniería de Requerimientos y Análisis de Dominio

## 3.1. Identificación de Actores y Roles del Sistema

```mermaid
flowchart LR
    subgraph Actores["Actores Humanos"]
        C["Comprador<br/>Rescatista de Bolsas"]
        S["Vendedor<br/>Comercio Gastronómico"]
        A["Administrador<br/>Auditor y Moderador"]
    end

    subgraph Sistema["Plataforma Tatelestai"]
        Core["Núcleo de Dominio y API REST<br/>(Laravel 12 + Vue 3.5)"]
    end

    subgraph Externos["Sistemas Externos"]
        MP["Mercado Pago API<br/>(Checkout Pro / Webhooks / Reembolsos)"]
        GP["Google Places API<br/>(Geocodificación / Verificación)"]
        SMTP["Servidor Correo (Gmail SMTP)<br/>(Notificaciones Transaccionales)"]
    end

    C -->|"Explora, reserva, paga, retira y califica"| Core
    S -->|"Registra local, crea plantillas, publica cupos y entrega"| Core
    A -->|"Audita documentación, modera y resuelve reclamos"| Core
    Core <-->|"Preferencias, cobros, webhooks y reembolsos"| MP
    Core <-->|"Autocompletado y validación de comercio"| GP
    Core -->|"Correos encolados de compra y estados"| SMTP
```

1. **Comprador (`Customer`)**: Explora ofertas por cercanía y filtros alimentarios, gestiona su carrito único por comercio, abona vía Mercado Pago, retira con código alfanumérico o QR, cancela dentro de las ventanas permitidas, califica luego del retiro e inicia reclamos o reportes.
2. **Vendedor (`Seller`)**: Registra su establecimiento con geocodificación asistida y documentación bromatológica, administra plantillas reutilizables (`PackTemplate`), publica cupos diarios en un clic, monitorea su tablero en tiempo real y valida entregas en mostrador.
3. **Administrador (`Admin`)**: Audita documentos fiscales y sanitarios, administra el historial del Puntaje de Confianza, modera ofertas y comercios con desactivación en cascada, resuelve reclamos de compra autorizando reembolsos totales o parciales y exporta reportes gerenciales.


# Capítulo 4: Diseño del Sistema

## 4.1. Arquitectura General

Tatelestai se concibe como una **aplicación web cliente-servidor con un backend monolítico modular y un cliente de página única**. El backend, desarrollado sobre Laravel, expone una API HTTP y un servidor de eventos en tiempo real; el cliente, desarrollado en Vue.js, consume esa API y ofrece una interfaz diferenciada para compradores, vendedores y administradores. La base de datos PostgreSQL es la fuente de verdad del sistema, mientras que Typesense mantiene un índice especializado para la búsqueda geográfica y Laravel Reverb gestiona las notificaciones en tiempo real.

La elección de un monolito modular, en lugar de una arquitectura de microservicios, responde principalmente a la naturaleza transaccional del negocio. Una compra modifica el stock de una oferta, crea una venta, congela el detalle de lo adquirido y registra el estado del pago. Esas operaciones deben ocurrir juntas: si el stock se descuenta pero la venta no se crea, o si la venta se crea pero el pago queda inconsistente, el comercio y el comprador pierden confianza. Mantener todo el dominio sobre una única base de datos permite resolver esa secuencia con una transacción local, sin coordinación distribuida ni compensaciones posteriores.

La modularidad, en este contexto, es **lógica y no física**. Los módulos se separan por responsabilidad —identidad, comercios, catálogo, carrito, compras, pagos, postventa y administración— pero comparten el mismo despliegue y la misma base de datos. Esta decisión reduce la complejidad operativa de un equipo pequeño y deja abierta la posibilidad de extraer un módulo en el futuro si el volumen o la organización lo justifican.

```mermaid
flowchart TB
    subgraph Cliente["Cliente web"]
        SPA["Aplicación Vue.js<br/>comprador · vendedor · administrador"]
    end

    subgraph Aplicacion["Servidor de aplicación"]
        API["API HTTP<br/>Laravel"]
        REVERB["Servidor WebSocket<br/>Laravel Reverb"]
        WORKER["Procesador de tareas<br/>correos y reputación"]
    end

    subgraph Datos["Persistencia"]
        PG[("PostgreSQL<br/>datos transaccionales")]
        TS[("Typesense<br/>índice de búsqueda")]
    end

    MP["Mercado Pago"]
    GP["Google Places"]
    MAIL["Servidor SMTP"]

    SPA -->|"HTTPS / JSON"| API
    SPA <-->|"WebSocket"| REVERB
    API -->|"Lectura y escritura"| PG
    API -->|"Indexación y consulta"| TS
    API -->|"Eventos"| REVERB
    API -->|"Tareas asíncronas"| WORKER
    WORKER -->|"Correos"| MAIL
    API <-->|"Pagos y reembolsos"| MP
    API -->|"Geocodificación"| GP
```

**Tabla 4.1. Componentes principales de la arquitectura.**

| Componente | Función | Tecnología |
|---|---|---|
| Cliente web | Interfaz de comprador, vendedor y administrador; navegación por rol y estado de cuenta. | Vue.js 3.5, Vue Router y Pinia. |
| API HTTP | Autenticación, validación, reglas de negocio y contrato JSON. | Laravel 12 sobre PHP 8.3. |
| Servidor WebSocket | Notificaciones privadas de compras, retiros, reclamos y stock. | Laravel Reverb. |
| Procesador de tareas | Correos transaccionales y recálculo de reputación. | Cola de Laravel sobre PostgreSQL. |
| Base de datos | Persistencia transaccional y fuente de verdad del dominio. | PostgreSQL 16. |
| Índice de búsqueda | Consultas por texto y proximidad geográfica de baja latencia. | Typesense 30.1. |
| Servicios externos | Cobros y reembolsos, geocodificación y correo electrónico. | Mercado Pago, Google Places y SMTP. |

El despliegue se resuelve con Docker Compose en una red privada. La API, el servidor WebSocket y el procesador de tareas comparten la misma imagen y el mismo código, pero se ejecutan como procesos separados para aislar responsabilidades: la API atiende las peticiones, el servidor WebSocket mantiene las conexiones abiertas y el trabajador consume la cola. La cola, la sesión y la caché se apoyan en PostgreSQL, lo que evita incorporar Redis y reduce la cantidad de componentes del entorno.

Esta configuración tiene ventajas y límites. Entre las ventajas, ofrece un despliegue reproducible, una única fuente de verdad y una operación sencilla de diagnosticar. Entre los límites, la base de datos y la API constituyen un punto único de fallo y el crecimiento debe resolverse, en primera instancia, escalando verticalmente o replicando lecturas. Para el volumen esperado de un mercado barrial de excedentes, ese intercambio resulta razonable; si la plataforma creciera a escala nacional, la separación de módulos ya definida facilitaría una extracción gradual.

---

## 4.2. Organización Interna y Flujo de una Operación

El backend se organiza en cuatro capas con responsabilidades diferenciadas. La **capa de interfaz** recibe las peticiones HTTP, aplica la autenticación y la autorización, y devuelve las respuestas. La **capa de aplicación** contiene los casos de uso: coordina validaciones, transacciones y efectos secundarios. La **capa de dominio** representa las entidades, los estados y las reglas de elegibilidad. La **capa de infraestructura** conecta el sistema con la base de datos, el buscador, la pasarela de pagos y el correo.

Los controladores actúan como puntos de entrada delgados: no deciden reglas de negocio, sino que reciben una petición validada, invocan el caso de uso correspondiente y construyen la respuesta. Los casos de uso se encapsulan en acciones dedicadas, que son las unidades donde vive la lógica de aplicación. Las validaciones de forma se separan en objetos de petición; las reglas de negocio reutilizables, como las ventanas de cancelación o las cuotas de reclamos, se agrupan en políticas; y los estados se representan con enumerados, no con cadenas sueltas.

El flujo típico de una operación es el siguiente:

1. El cliente envía una petición autenticada con su cookie de sesión.
2. El servidor verifica el rol y el estado de la cuenta antes de ejecutar cualquier regla.
3. La petición se valida y se normaliza.
4. El caso de uso correspondiente se ejecuta dentro de una transacción si modifica más de una entidad.
5. La operación persiste los cambios y, cuando corresponde, dispara eventos o tareas asíncronas.
6. La respuesta se transforma en un contrato JSON estable para el cliente.

```mermaid
flowchart LR
    P["Petición del cliente"] --> A["Autenticación y autorización<br/>rol y estado de cuenta"]
    A --> V["Validación de entrada"]
    V --> U["Caso de uso<br/>reglas de negocio"]
    U --> T["Transacción"]
    T --> DB[("Base de datos")]
    U --> X["Servicios externos<br/>pagos · búsqueda · correo"]
    U --> E["Eventos y tareas asíncronas"]
    U --> R["Respuesta JSON"]
```

Dos decisiones de esta organización merecen destacarse. La primera es que **la autorización no se limita al rol**: además de comprobar que un usuario sea comprador, vendedor o administrador, el sistema verifica que la compra, la oferta o el comercio le pertenezcan antes de permitir la operación. La segunda es que **los efectos secundarios no bloquean la respuesta**: el envío de correos y el recálculo de reputación se difieren a la cola, mientras que las notificaciones en tiempo real se emiten por un canal separado.

La arquitectura también define un contrato uniforme de errores. Todas las respuestas de la API comparten una estructura con mensaje, código de error y un identificador de petición, lo que permite que el cliente muestre un mensaje comprensible y que el equipo técnico correlacione una incidencia concreta con su registro en el servidor. Este identificador acompaña a la petición desde su entrada hasta el log, incluso cuando el error se produce en una capa profunda.

---

## 4.3. Módulos Funcionales

Los módulos agrupan casos de uso que comparten entidades y reglas. La Tabla 4.2 resume su responsabilidad y la decisión de diseño más relevante en cada uno.

**Tabla 4.2. Módulos funcionales y decisiones de diseño.**

| Módulo | Responsabilidad | Decisión de diseño |
|---|---|---|
| Identidad y acceso | Registro, selección de rol, sesión y estados de cuenta. | Separar el rol (qué puede hacer) del estado (si puede operar en este momento). |
| Comercios y confianza | Alta del local, documentación y puntaje de confianza. | Auditar documentos y derivar el puntaje de un historial auditable, no de un valor aislado. |
| Catálogo | Plantillas reutilizables y publicación diaria de bolsas. | Separar la definición estable de la bolsa de su publicación diaria. |
| Carrito y compra | Selección de bolsas, reserva de stock y generación de la orden. | Checkout en dos fases y reserva atómica por transacción. |
| Pagos y reembolsos | Cobro, conciliación y devoluciones. | Conciliar por webhook y por retorno del navegador, con operaciones idempotentes. |
| Retiro y postventa | Validación de retiro, cancelaciones, reseñas y reclamos. | Vincular la reseña y el reclamo a una compra efectivamente retirada. |
| Búsqueda y notificaciones | Descubrimiento por cercanía y avisos en tiempo real. | Índice especializado y notificaciones selectivas por usuario. |
| Administración | Moderación, resolución de reclamos y métricas. | Acciones administrativas con registro de revisor y efecto en cascada. |

### 4.3.1. Identidad, Roles y Acceso

El sistema distingue tres roles operativos —comprador, vendedor y administrador— y un rol inicial que permite elegir el camino de registro. Además del rol, cada cuenta tiene un estado que determina si puede operar: selección de rol, registro de comercio en curso, espera de confirmación, cuenta activa, cuenta rechazada o cuenta inactiva.

Esta separación evita un problema frecuente en las plataformas de dos lados: un vendedor puede tener el rol correcto y, sin embargo, no estar habilitado para publicar porque su comercio todavía no fue verificado. El estado permite expresar esa situación sin crear roles adicionales. El servidor aplica ambas condiciones en cada petición y el cliente redirige al usuario a la pantalla que corresponde a su situación.

El alta del vendedor es un recorrido de varios pasos: elige el rol, completa los datos del comercio, adjunta documentación y espera la revisión. Si es aprobado, se activa su cuenta y puede publicar; si es rechazado, puede corregir el expediente y volver a enviarlo. El comprador, en cambio, queda habilitado en el mismo momento en que elige su rol.

### 4.3.2. Comercios y Puntaje de Confianza

Cada vendedor se asocia a un único comercio, que constituye la unidad operativa desde la que se publican ofertas y se validan retiros. El alta admite dos modalidades: la búsqueda asistida en Google Places, que completa nombre, dirección, teléfono y coordenadas, o la carga manual de los datos y la ubicación sobre un mapa. Google Places es una ayuda, no una dependencia obligatoria: si no está configurado, el vendedor puede completar el alta por su cuenta.

La confianza no se reduce a un documento aprobado. Cada evidencia —constancia tributaria, habilitación municipal, certificado de plagas, ficha comercial, llamada telefónica o fotografías del local— genera un asiento en un historial auditable. El puntaje se obtiene sumando los asientos activos y se expresa en niveles de confianza. Si un documento se revoca, el asiento se desactiva, pero no se borra: el comercio pierde los puntos y el historial conserva el rastro de lo ocurrido.

La aprobación del comercio se realiza una sola vez y bajo control de concurrencia, para evitar que dos administradores habiliten el mismo expediente al mismo tiempo. Cuando un comercio es dado de baja, sus ofertas activas se desactivan en cascada para que no sigan apareciendo en el catálogo.

### 4.3.3. Publicación de Excedentes

El catálogo distingue dos conceptos. La **plantilla** es la definición estable de una bolsa: título, descripción, alérgenos y peso estimado. La **oferta** es la publicación concreta de un día: toma los datos de la plantilla y agrega precio, valor mínimo garantizado, cantidad de cupos y ventana de retiro. Esta separación es la que permite que publicar el excedente diario sea una operación de pocos segundos.

Una oferta puede programarse para mostrarse más tarde y deja de estar disponible al finalizar su franja de retiro. Si el comercio publica varias ofertas con horarios distintos, el sistema le advierte que los clientes las verán como turnos separados, pero no le impide hacerlo: un local puede tener una bolsa de mediodía y otra de cierre. Esa flexibilidad se traslada luego al checkout, que separa las compras por ventana horaria.

El diseño prioriza la rapidez del comerciante. Publicar no exige cargar productos individuales ni fotografías por ítem; la plantilla concentra la información que no cambia y la oferta solo declara lo que varía cada día.

### 4.3.4. Carrito y Proceso de Compra

El comprador puede explorar ofertas de distintos comercios, pero el checkout se realiza por comercio. El carrito agrupa las bolsas seleccionadas y conserva la referencia al local; si el comprador cambia de comercio, el sistema mantiene carritos separados para no mezclar órdenes ni ventanas de retiro.

La compra se divide en dos fases deliberadas. En la **preparación**, el servidor verifica que las ofertas sigan vigentes, visibles y pertenecientes al comercio, y emite un token de corta duración. Esta fase no reserva stock ni cobra: solo confirma que lo que el comprador vio sigue siendo válido. En la **confirmación**, el servidor repite las validaciones dentro de una transacción, reserva el stock, crea la venta y genera la preferencia de pago. El token impide que un doble envío del mismo formulario produzca dos compras.

La reserva de stock no se apoya en una lectura previa seguida de una escritura, sino en una operación condicional que descuenta unidades solo si la cantidad disponible alcanza. Si la condición no se cumple, la transacción se revierte completa. De este modo, dos compradores que disputan la última bolsa no pueden comprarla ambos, y el sistema no necesita bloquear manualmente la oferta mientras el usuario navega.

Cuando el carrito contiene ofertas con ventanas de retiro diferentes, la confirmación genera una venta por cada ventana, cada una con su propio código de retiro. El comprador recibe todas sus órdenes, el comercio las ve por separado y ninguna entrega queda condicionada a la otra.

### 4.3.5. Pagos, Comisiones y Reembolsos

El cobro se realiza con Mercado Pago Checkout Pro. Al confirmar la compra, el servidor crea una preferencia de pago y devuelve al comprador la dirección a la que debe dirigirse. La venta queda en estado pendiente hasta que la pasarela confirma el pago. La confirmación puede llegar por dos caminos: la notificación asíncrona de Mercado Pago o el retorno del navegador al sitio. Ambos caminos se concilian para que un pago aprobado no quede sin registrar si una de las dos vías falla.

La comisión de la plataforma se calcula al crear la venta y se guarda junto con el importe bruto, la comisión y el neto del comercio. Los reembolsos se registran por separado, de modo que los tableros puedan mostrar ingresos efectivos y no solo ventas históricas. Si una compra se dividió en varias ventas por ventana horaria, el reembolso se emite por la venta afectada y no por el total de la preferencia.

Las cancelaciones se rigen por una política de ventanas: con anticipación suficiente, el comprador puede cancelar y recibir el reintegro; si compra pocos minutos antes del retiro, dispone de una ventana de gracia acotada; y si la franja ya terminó, no corresponde cancelación. El comercio también puede cancelar por falta de mercadería, en cuyo caso el comprador recibe el reintegro completo. En ambos casos se restituye el stock cuando la operación lo permite.

### 4.3.6. Retiro, Reputación y Reclamos

El retiro se valida en el mostrador. El comprador recibe un código alfanumérico y un código QR; el vendedor puede escanear el QR o ingresar el código. El sistema verifica que la venta pertenezca al comercio, que no haya sido retirada, que esté pendiente y que el pago esté aprobado. Recién entonces marca la venta como retirada y registra la fecha y hora.

La reputación se construye únicamente sobre compras retiradas. Una reseña solo puede emitirse dentro de los catorce días posteriores al retiro y se vincula de forma única a la venta. El sistema calcula dos promedios: la media histórica y la media de los últimos treinta días. La primera refleja la trayectoria del comercio; la segunda permite que un local que mejoró su servicio no quede castigado para siempre por calificaciones antiguas.

Los reclamos siguen la misma lógica de vinculación con la compra. El comprador puede reclamar dentro de los catorce días posteriores al retiro o al fin de la franja, adjuntar evidencia fotográfica y describir el problema. Para evitar abusos, el sistema aplica cuotas: limita la cantidad de reclamos abiertos, la cantidad de reclamos en un período y los reclamos sobre compras no retiradas, y puede bloquear temporalmente a un usuario si un reclamo fue marcado como abusivo. El administrador resuelve con reembolso total, parcial o rechazo, y deja registro de la decisión.

Los reportes permiten denunciar una oferta, un comercio o un usuario. Se revisan desde el panel administrativo y pueden derivar en la desactivación de una oferta, la suspensión de un vendedor o la inhabilitación de una cuenta. El reporte conserva quién lo hizo, quién lo revisó y qué acción se tomó.

### 4.3.7. Búsqueda, Notificaciones y Administración

La búsqueda combina texto y proximidad geográfica. El comprador puede filtrar por radio de distancia, ordenar por cercanía, precio o vencimiento, y consultar el detalle de una bolsa. El índice especializado se consulta filtrando las ofertas activas y descartando las vencidas o las que aún no alcanzaron su momento de visibilidad. Cuando la consulta no requiere texto ni coordenadas, el sistema puede resolverla directamente sobre la base de datos.

Las notificaciones en tiempo real se emiten por canales privados: cada usuario recibe solo los eventos que le corresponden. Cuando una venta reduce el stock de una oferta, el sistema identifica los carritos activos que la contienen y avisa únicamente a los compradores afectados, distinguiendo entre una bolsa agotada y una reducción de disponibilidad. El resto de los usuarios no recibe notificaciones innecesarias.

El panel administrativo reúne la revisión de comercios, la moderación de ofertas y reportes, la resolución de reclamos, las métricas generales y la exportación de información. El panel del vendedor, por su parte, muestra las ventas del día, el stock disponible y los retiros pendientes, y permite validar entregas desde el mostrador.

---

## 4.4. Ciclo de Vida de las Entidades Principales

Los estados no son una etiqueta meramente descriptiva: determinan qué operaciones están permitidas y qué información ve cada actor. El sistema modela explícitamente el ciclo de vida del usuario, la oferta, la venta, el pago y el reclamo. La Tabla 4.3 resume los estados principales y su significado.

**Tabla 4.3. Estados principales del dominio.**

| Entidad | Estados | Significado |
|---|---|---|
| Usuario | Selección, registro, espera de confirmación, rechazado, activo, inactivo. | Indica en qué punto del alta se encuentra la cuenta y si puede operar. |
| Oferta | Activa, comprada, inactiva. | Disponible para la venta, agotada por ventas o retirada por el comercio o la moderación. |
| Venta | Pendiente, retirada, cancelada, expirada. | Reservada y pendiente de retiro, entregada, anulada o vencida sin retiro. |
| Pago | Pendiente, aprobado, rechazado, reembolsado, reembolsado parcialmente. | Situación financiera de la venta frente a la pasarela. |
| Reclamo | Pendiente, en revisión, aprobado, rechazado. | Estado del reclamo dentro del proceso de resolución administrativa. |

La venta y el pago se modelan por separado porque responden a dimensiones distintas. Una venta puede estar cancelada por el comprador, cancelada por el vendedor o cancelada porque el pago fue rechazado; en los tres casos el estado operativo es el mismo, pero el motivo y el estado financiero cambian. Esa separación permite conservar la trazabilidad sin multiplicar los estados de la venta.

```mermaid
stateDiagram-v2
    [*] --> Pendiente: compra reservada
    Pendiente --> Retirada: código o QR validado en mostrador
    Pendiente --> Cancelada: cancelación o pago rechazado
    Pendiente --> Expirada: fin de la franja sin retiro
    Retirada --> [*]
    Cancelada --> [*]
    Expirada --> [*]
    note right of Retirada
        Un reclamo aprobado puede generar
        un reembolso total o parcial sin
        modificar el estado de retiro.
    end note
```

El caso de la venta vencida merece una aclaración. Si el comprador no se presentó, la venta pasa a expirada y el comercio conserva su liquidación. Si el comercio desactivó la oferta o no pudo entregar, la venta se cancela y se reintegra el importe al comprador. La diferencia entre ambos desenlaces no es operativa sino de responsabilidad: el sistema no trata igual al comprador que no retira que al comercio que no entrega.

```mermaid
stateDiagram-v2
    [*] --> Pendiente: reclamo creado
    Pendiente --> EnRevision: el administrador lo toma
    Pendiente --> Aprobado: resolución con reembolso
    Pendiente --> Rechazado: resolución sin reembolso
    EnRevision --> Aprobado: resolución con reembolso
    EnRevision --> Rechazado: resolución sin reembolso
    Aprobado --> [*]
    Rechazado --> [*]
```

El estado de la oferta también es simple, pero su transición más importante ocurre por venta: cuando la cantidad disponible llega a cero, la oferta pasa a comprada y deja de mostrarse. Si una cancelación restituye stock y la franja sigue vigente, la oferta vuelve a estar activa. La oferta puede pasar a inactiva por decisión del vendedor o por una acción de moderación.

---

## 4.5. Modelo de Datos

El modelo de datos se organiza alrededor de tres núcleos: la identidad y los comercios, el catálogo y la compra, y la postventa. El siguiente diagrama presenta una versión conceptual del modelo, con las entidades principales y sus relaciones; el esquema físico completo se encuentra en el repositorio del proyecto.

```mermaid
erDiagram
    USUARIO ||--o| COMERCIO : "regenta"
    TIPO_COMERCIO ||--o{ COMERCIO : "clasifica"
    COMERCIO ||--o{ PLANTILLA : "define"
    COMERCIO ||--o{ OFERTA : "publica"
    PLANTILLA ||--o{ OFERTA : "origina"
    USUARIO ||--o{ CARRITO : "posee"
    COMERCIO ||--o{ CARRITO : "agrupa"
    CARRITO ||--o{ LINEA_CARRITO : "contiene"
    OFERTA ||--o{ LINEA_CARRITO : "se agrega"
    USUARIO ||--o{ VENTA : "compra"
    COMERCIO ||--o{ VENTA : "vende"
    VENTA ||--|{ DETALLE_VENTA : "compone"
    OFERTA ||--o{ DETALLE_VENTA : "se congela"
    VENTA ||--o| RESENA : "habilita"
    VENTA ||--o| RECLAMO : "origina"
    USUARIO ||--o{ REPORTE : "reporta"

    USUARIO {
        bigint id PK
        string email UK
        string estado
    }

    COMERCIO {
        bigint id PK
        bigint usuario_id FK
        string nombre
        decimal latitud
        decimal longitud
        string estado_verificacion
    }

    TIPO_COMERCIO {
        bigint id PK
        string nombre
    }

    PLANTILLA {
        bigint id PK
        string titulo
        string alergenos
    }

    OFERTA {
        bigint id PK
        decimal precio
        int cantidad
        string estado
        datetime inicio_retiro
        datetime fin_retiro
    }

    CARRITO {
        bigint id PK
        string estado
    }

    LINEA_CARRITO {
        bigint id PK
        int cantidad
    }

    VENTA {
        bigint id PK
        string estado
        string estado_pago
        string codigo_retiro
        decimal monto_bruto
        decimal comision
        decimal monto_neto
    }

    DETALLE_VENTA {
        bigint id PK
        int cantidad
        decimal precio_congelado
        string alergenos
    }

    RESENA {
        bigint id PK
        int puntaje
    }

    RECLAMO {
        bigint id PK
        string motivo
        string estado
        decimal monto_reembolsado
    }

    REPORTE {
        bigint id PK
        string tipo_reportado
        string estado
    }
```

El primer núcleo garantiza que cada comercio tenga un único responsable y que su ubicación sea la referencia para la búsqueda por cercanía. El segundo núcleo separa la plantilla de la oferta y conserva la relación entre el carrito, la venta y el detalle de lo comprado. El tercer núcleo vincula la reseña y el reclamo a una venta concreta, de modo que la reputación y la resolución de conflictos se apoyen en operaciones efectivamente ocurridas. Los roles de usuario no se muestran como atributo porque se administran mediante una relación separada entre usuarios y roles; los reportes tampoco tienen una relación directa en la figura porque pueden apuntar a una oferta, un comercio o un usuario.

El diseño de datos incorpora tres decisiones que merecen destacarse. La primera es la **copia histórica del detalle de la venta**: al confirmar una compra se guardan el nombre, la descripción, el precio, los alérgenos y el valor mínimo de la bolsa tal como estaban en ese momento. Si el vendedor edita o elimina la oferta, la compra conserva lo que el comprador adquirió. La segunda es el **libro mayor de confianza**: los asientos de verificación no se borran, se activan o desactivan, y el puntaje se calcula a partir de ellos. La tercera es el **borrado lógico del catálogo**: las plantillas, ofertas y tipos de comercio pueden retirarse de circulación sin perder su historial.

La integridad se apoya en claves foráneas, restricciones de unicidad y borrados en cascada donde la relación es de composición. Una compra no puede tener dos reseñas ni dos reclamos; un usuario no puede tener dos comercios; una venta debe tener al menos un detalle. El stock, en cambio, no se protege con una restricción de base de datos sino con la operación transaccional descripta: la condición de cantidad se verifica en el mismo momento en que se descuenta.

---

## 4.6. Arquitectura del Cliente Web

El cliente web se construye como una aplicación de página única. La aplicación se organiza en módulos de rutas por rol —comprador, vendedor, administrador y onboarding— y en componentes de interfaz agrupados por nivel de composición. Las pantallas operativas viven en los layouts de cada rol, mientras que los elementos reutilizables —botones, campos, tarjetas, modales— se comparten desde una biblioteca interna.

La navegación no se decide solo por la ruta: un guard global verifica la sesión, el rol y el estado de la cuenta antes de permitir el acceso. Si un vendedor todavía no completó su registro, se lo redirige al alta de comercio; si su cuenta está inactiva, se lo envía a la pantalla correspondiente. La misma matriz de decisión se usa para determinar la pantalla de inicio de cada usuario, de modo que la experiencia no dependa de enlaces manuales.

El estado del cliente se distribuye en cuatro espacios: la sesión y el perfil, el carrito, la ubicación y las notificaciones. La sesión se mantiene en memoria y se reconstruye al recargar; el carrito y la ubicación se conservan durante la sesión del navegador; y las notificaciones se actualizan por WebSocket. Las peticiones HTTP usan la cookie de sesión y un interceptor común que normaliza los errores y reacciona ante la pérdida de sesión o ante un cambio de estado de la cuenta.

La interfaz incorpora capacidades específicas del dominio: mapas interactivos para ubicar comercios y seleccionar la dirección del local, generación y lectura de códigos QR para el retiro, gráficos para los tableros de indicadores y un sistema de diseño con tokens de color, tipografía y espaciado. La aplicación cliente no toma decisiones críticas de negocio: muestra opciones, valida formas y delega la decisión final al servidor, que es la autoridad sobre el stock, los pagos y las reglas del dominio.

---

## 4.7. Atributos de Calidad y Decisiones Transversales

El diseño no se evalúa solo por la funcionalidad que entrega, sino por la calidad con la que sostiene esa funcionalidad bajo condiciones reales. La Tabla 4.4 resume los atributos priorizados y las decisiones que los abordan.

**Tabla 4.4. Atributos de calidad y decisiones de diseño.**

| Atributo | Decisión de diseño | Efecto |
|---|---|---|
| Seguridad | Sesión autenticada, roles y estados, verificación de pertenencia y archivos privados. | Un usuario no puede operar sobre recursos ajenos ni acceder a documentación sensible. |
| Consistencia | Transacciones locales, reserva atómica de stock e idempotencia en pagos. | No hay sobreventa ni pagos aplicados dos veces. |
| Rendimiento | Índice geográfico, consultas paginadas y tareas asíncronas. | La búsqueda y el catálogo responden con baja latencia y la compra no espera por el correo. |
| Disponibilidad operativa | Contenedores independientes, espera activa de la base y degradación controlada de Google Places. | El entorno se levanta de forma reproducible y el alta no se bloquea si falta una API externa. |
| Mantenibilidad | Módulos por responsabilidad, casos de uso y estados explícitos. | Las reglas se localizan con facilidad y las pruebas pueden cubrir escenarios acotados. |
| Observabilidad | Identificador de petición, contrato uniforme de errores y registro centralizado. | Una incidencia puede rastrearse desde el cliente hasta el servidor. |

La seguridad se apoya en la autenticación por sesión y en la autorización en dos niveles: el rol indica qué tipo de operaciones puede intentar un usuario y la pertenencia del recurso indica si esa operación concreta es válida. La documentación de los comercios y las evidencias de los reclamos se almacenan en un espacio privado y se sirven a través de endpoints autenticados, no mediante enlaces públicos. El webhook de la pasarela, que no pasa por una sesión de usuario, se protege consultando el estado real del pago antes de modificar la venta.

La consistencia se concentra en las operaciones que no admiten estados intermedios. La reserva de stock, la creación de la venta y el registro del detalle ocurren en una misma transacción; la confirmación de pago se aplica de forma idempotente; y la restitución de stock solo se ejecuta cuando corresponde. El sistema prefiere rechazar una operación y pedir al usuario que actualice su carrito antes que aceptar una compra con datos viejos.

El rendimiento se resuelve en los puntos de mayor presión: la búsqueda geográfica se delega a un índice especializado; los listados se paginan; los correos y el recálculo de reputación se procesan fuera del ciclo de respuesta. La operación de compra, en cambio, se mantiene deliberadamente en el camino síncrono porque el comprador necesita saber de inmediato si obtuvo la bolsa.

El diseño también tiene límites. El monolito y la base única simplifican la consistencia, pero concentran la carga y el riesgo operativo. La dependencia de Mercado Pago introduce una latencia externa que el sistema mitiga con estados pendientes y conciliación, no con una disponibilidad total. Y la búsqueda depende de un índice que debe mantenerse sincronizado con la base. Estas limitaciones son conocidas y asumidas para el alcance del proyecto, y marcan el punto de partida de una eventual evolución a mayor escala.

---

## 4.8. Trazabilidad entre Objetivos y Diseño

La Tabla 4.5 relaciona cada objetivo específico del proyecto con la respuesta de diseño que lo materializa. El propósito es mostrar que la arquitectura no es un conjunto de decisiones aisladas, sino una respuesta coherente a los objetivos planteados.

**Tabla 4.5. Trazabilidad entre objetivos específicos y decisiones de diseño.**

| Objetivo específico | Respuesta de diseño |
|---|---|
| Agilizar la publicación diaria de excedentes | Plantillas reutilizables que separan la definición de la bolsa de su publicación diaria, con carga de cupos y horarios en una sola operación. |
| Facilitar el descubrimiento por cercanía | Índice geográfico de ofertas, filtros por radio y ordenamiento por distancia, complementados con mapas en el cliente. |
| Garantizar la integridad del inventario | Reserva atómica dentro de una transacción y validación de vigencia antes de confirmar la compra. |
| Integrar pagos, comisiones y reembolsos | Checkout Pro, comisión calculada al crear la venta, conciliación por webhook y retorno, y reembolsos totales o parciales. |
| Asegurar comercios verificados y confiables | Expediente documental privado, historial auditable de confianza y aprobación administrativa con control de concurrencia. |
| Coordinar retiros y alertas en tiempo real | Código y QR de retiro, validación en mostrador y notificaciones privadas por WebSocket. |
| Establecer políticas equitativas de cancelación y reclamos | Ventanas de cancelación diferenciadas, cuotas anti-abuso, evidencia privada y resolución administrativa con trazabilidad. |
| Asegurar calidad y reproducibilidad | Pruebas automatizadas, análisis estático y despliegue reproducible con contenedores. |

El diseño resultante privilegia la coherencia entre regla de negocio y mecanismo técnico. La confianza se apoya en un historial, la reputación en compras verificadas, la consistencia del stock en una transacción y la equidad de las cancelaciones en una política explícita. Esa correspondencia es la que permite que el sistema sea comprensible para el equipo, verificable mediante pruebas y defendible ante cambios futuros.

---

# Capítulo 5: Implementación de Módulos Críticos e Infraestructura

## 5.1. Control de Concurrencia y Prevención de Sobreventa

Para erradicar las condiciones de carrera sobre lotes de 1 a 5 bolsas sorpresa, la compra no se apoya en un `SELECT` previo seguido de un `UPDATE`, sino en una **reserva atómica condicional** ejecutada dentro de una única transacción. La defensa se organiza en tres barreras complementarias:

```mermaid
sequenceDiagram
    autonumber
    actor C1 as Comprador A
    actor C2 as Comprador B
    participant API as createPreference (Laravel 12)
    participant DB as PostgreSQL 16 (Fila de Oferta)
    participant Reverb as Laravel Reverb

    C1->>API: POST /api/customer/payment/create-preference (token A)
    C2->>API: POST /api/customer/payment/create-preference (token B)

    API->>DB: (Tx A) BEGIN
    API->>DB: (Tx A) INSERT INTO sells (...)
    API->>DB: (Tx A) UPDATE offers SET quantity = quantity - 1<br/>WHERE id = 12 AND state = 'active' AND quantity >= 1
    Note over DB: PostgreSQL bloquea la fila #12 para Tx A.<br/>Tx B espera en el motor.
    DB-->>API: (Tx A) 1 fila afectada
    API->>DB: (Tx A) INSERT INTO sell_details (...)
    API->>DB: (Tx A) UPDATE offers SET state = 'purchased' WHERE id = 12 AND quantity = 0
    API->>DB: (Tx A) COMMIT
    API->>Reverb: NotifyCartStockDisruptionAction
    API-->>C1: HTTP 200 (preferencia + código de retiro)

    Note over DB: Se libera el bloqueo y Tx B reevalúa el WHERE<br/>sobre la versión actualizada de la fila.
    API->>DB: (Tx B) UPDATE ... AND quantity >= 1 → 0 filas afectadas
    API->>DB: (Tx B) ROLLBACK
    API-->>C2: HTTP 422 (stock insuficiente)
```

1. **Verificación de vigencia (`VerifyPurchaseDataFreshnessAction`).** Antes de reservar, contrasta título, descripción, precio, alérgenos y pertenencia al comercio entre el DTO preparado y la oferta actual. Si algo cambió, obliga al comprador a actualizar el carrito.
2. **Reserva atómica condicional.** `makeSellAction` ejecuta por cada oferta un `UPDATE` con dos guardas en la cláusula `WHERE`: `state = 'active'` y `quantity >= N`. PostgreSQL bloquea la fila durante la escritura; si otra transacción esperaba, al liberarse el bloqueo reevalúa el predicado sobre la versión actualizada. Cuando la cantidad ya no alcanza, el `UPDATE` afecta cero filas, la acción lanza una excepción y la transacción completa se revierte. No existe una ventana entre la lectura y la escritura porque no hay lectura previa: la condición y la escritura son una sola sentencia.
3. **Atomicidad del pedido y restitución controlada.** La venta, sus detalles y el decremento de stock se confirman o se revierten juntos. Si el pago se rechaza o la compra se cancela, `RestoreOfferStockAction` incrementa el stock y reactiva la oferta solo si estaba en `purchased` y la franja sigue vigente. Además, el token de compra se protege con `Cache::lock`, lo que impide que el mismo formulario se procese dos veces.

El esquema no incorpora una restricción `CHECK (quantity >= 0)`. La ausencia de la restricción no deja el stock sin protección: la garantía reside en la condición del `UPDATE` y en el rollback de la transacción, es decir, en el punto donde se conoce la cantidad solicitada.

---

## 5.2. Motor de Búsqueda Geoespacial con Typesense

A través del contrato `SearchServiceInterface` y su implementación `TypesenseSearchAdapter`, cada oferta indexa el par de coordenadas `[latitude, longitude]` del comercio bajo el campo geográfico `_geoloc`. Ante una consulta con latitud, longitud y radio en kilómetros, Typesense ejecuta en memoria:
```text
filter_by: state:=active && expiration_datetime:>=<now> && visible_from:<=<now> && _geoloc:(-24.7885, -65.4105, 5 km)
sort_by: _geoloc(-24.7885, -65.4105):asc
```
El filtro descarta ofertas fuera del radio, ofertas vencidas y ofertas cuya visibilidad programada aún no comenzó; el orden resultante va del comercio más cercano al más lejano. Los alérgenos no se filtran en Typesense: viajan en el documento y se exponen en el recurso para que la interfaz los muestre. Para pruebas automatizadas sin red externa, el contenedor de inversión de control enlaza `NullSearchAdapter`.

---

## 5.3. Pasarela de Pagos, Reparto de Comisiones y Reembolsos (Mercado Pago)

Mediante `PaymentServiceInterface` y `MercadoPagoPaymentAdapter`:
1. **Cálculo de Comisiones**: Sobre el importe bruto (`gross_amount`), se retiene la comisión configurable de plataforma (**15%**, `commission_amount`) y se registra el **85%** neto para el comercio (`net_amount`).
2. **Webhooks Idempotentes (`MercadoPagoWebhookController`)**: Al recibir una alerta de pago, el servidor verifica el estado real consultando la API oficial de Mercado Pago (`getPaymentDetails`), bloquea pesimistamente la fila de `Sell` (`lockForUpdate()`) e ignora entregas repetidas si la venta ya tiene `payment_status = approved` o un reembolso registrado.
3. **Reembolsos Automatizados**: En cancelaciones dentro de las ventanas horarias (2 horas antes del inicio de franja, 15 minutos de gracia previos a la franja o 5 minutos de gracia dentro de la franja) se reembolsa el 100% y se restituyen las existencias (`RestoreOfferStockAction`). En reclamos aprobados por Administración (`ResolvePurchaseClaimAction`), se reembolsa total o parcialmente sin restituir las existencias físicas y ajustando proporcionalmente las métricas netas del vendedor.

---

## 5.4. Seguridad Bromatológica: Verificación Documental y Puntaje de Confianza

El modelo `EstablishmentTrustLog` implementa un registro histórico auditable donde cada validación aprobada por un administrador suma puntos según el enumerado `TrustScoreCriterion`. Los asientos no se eliminan: se desactivan mediante `is_active`, de modo que el puntaje puede recalcularse sin perder el rastro de lo otorgado:
* **+30 puntos**: Constancia tributaria ARCA/AFIP (`tax_certificate`), Habilitación municipal/bromatológica (`municipal_permit`), Boleta de tasa municipal (`municipal_tax_receipt`) y Verificación telefónica (`phone_call_verification`).
* **+20 puntos**: Certificado de control de plagas (`pest_control_certificate`) y Ficha validada en Google Places (`google_places_profile`).
* **+10 puntos**: Fotografía de mostrador interno (`store_counter_photo`) y Fotografía de fachada exterior (`facade_photo`).

$$\text{Puntaje de Confianza} = \sum_{e \in \text{Registros Activos}} \text{puntos}(e)$$

---

## 5.5. Sistema de Reputación de Doble Media y Gestión de Reclamos

* **Doble Media Asíncrona (`RecalculateEstablishmentRatingsJob`)**: Solo las órdenes efectivamente retiradas (`SellState::PICKED_UP`) pueden calificarse dentro de los 14 días (`SellReviewPolicy`). El procesador en segundo plano calcula tanto la **Media Histórica ($M_H$)** como la **Media Reciente de los últimos 30 días ($M_R$)**, evitando que comercios mejorados queden anclados a malas calificaciones antiguas o que locales en declive vivan de rentas pasadas.
* **Reclamos con Perfil de Riesgo (`BuildCustomerClaimRiskSummaryAction`)**: Permite reportar problemas bromatológicos o de retiro hasta 14 días después de la compra, adjuntando evidencia fotográfica privada y brindando al administrador indicadores objetivos de riesgo de abuso del comprador.

---

## 5.6. Arquitectura en Tiempo Real con Laravel Reverb y Alerta Selectiva de Carritos

El contenedor `tatelestai-reverb` mantiene conexiones WebSocket autenticadas con Sanctum sobre canales privados (`private-App.Models.User.{id}`). Cuando una venta reduce las existencias de una oferta, `NotifyCartStockDisruptionAction` inspecciona únicamente los carritos activos que contienen esa oferta:
* Si las existencias remanentes llegan a $0$, emite `cart_item_sold_out`.
* Si las existencias remanentes son mayores a $0$ pero menores a la cantidad en el carrito del usuario ($0 < Q_{\text{rem}} < Q_{\text{cart}}$), emite `cart_item_stock_reduced`.
* Si las existencias alcanzan para cubrir el carrito ($Q_{\text{rem}} \ge Q_{\text{cart}}$), no interrumpe al comprador.

---

## 5.7. Arquitectura Frontend (Vue.js 3.5) y Sistema de Diseño

La aplicación cliente en `Frontend/vue-project/` comprende **136 componentes y vistas** construidos con Vue 3.5 (`<script setup>`), **Pinia** (`auth`, `cart`, `location`, `notifications`), **Composables** especializados (`useCustomerOffers`, `useCustomerHistory`, `usePickupRedemption`, `useQrScanner`), mapas interactivos con **Leaflet** y un sistema de diseño basado en variables visuales (`DESIGN.md` / `tokens.css`).

---

## 5.8. Infraestructura como Código y Orquestación Docker

El archivo `docker-compose.yml` orquesta los 7 contenedores (`tatelestai-vue`, `tatelestai-nginx`, `tatelestai-php-fpm`, `tatelestai-queue`, `tatelestai-reverb`, `tatelestai-postgres` y `tatelestai-typesense`) con scripts de arranque capaces de inicializar variables de entorno, instalar dependencias de Composer/NPM, generar claves y esperar activamente la disponibilidad de la base de datos sin intervención manual.

---

# Capítulo 6: Pruebas, Aseguramiento de Calidad y Validación

## 6.1. Estrategia y Pirámide de Pruebas

La validación del sistema se apoya en **52 suites de pruebas automatizadas en el servidor con Pest PHP** (`44 pruebas de integración/funcionales` y `8 pruebas unitarias`) y **2 archivos de prueba en la aplicación cliente con el runner nativo de Node (`node:test`)**, complementadas con verificación de estilo **PSR-12** mediante **Laravel Pint**.

## 6.2. Cobertura Funcional de las Suites de Pruebas

| Dominio Evaluado | Suites de Prueba Clave |
|---|---|
| **Concurrencia y Carrito** | `PurchaseConcurrencyTest`, `CustomerCartAndPurchaseFlowTest`, `CustomerCartTest`, `GetCustomerCartActionTest` |
| **Bolsas y Plantillas** | `PackTemplateControllerTest`, `PackSellerControllerTest`, `PackCustomerControllerTest`, `PublishPackActionTest` |
| **Búsqueda Geográfica** | `TypesenseSearchAdapterTest`, `NullSearchAdapterTest`, `OfferVisibilityTest` |
| **Pagos, Comisiones y Reembolsos** | `MercadoPagoPaymentAndCommissionTest`, `PurchaseRefundFlowTest`, `CustomerCancelPurchaseTest`, `PurchaseCancellationPolicyTest`, `CancelPurchaseActionTest`, `RestoreOfferStockActionTest` |
| **Verificación y Puntaje de Confianza** | `EstablishmentTrustLedgerTest`, `AdminDocumentReviewTest`, `AdminGooglePlacesAndPhoneReviewTest`, `RegisterEstablishmentTest`, `GooglePlacesSearchTest` |
| **Reputación y Reclamos** | `EstablishmentReviewTest`, `PurchaseClaimCreationTest`, `PurchaseClaimResolutionTest`, `PurchaseClaimMetricsImpactTest` |
| **Tiempo Real, Mostrador y QR** | `RealtimeNotificationsTest`, `SellerDashboardTest`, `SellerSellControllerTest`, `SellStateTest`, `PickupQrRequestNormalizationTest` |
| **Errores, Seguridad y Administración** | `ApiErrorHandlingTest`, `QaAuditFixesTest`, `AdmUserControllerTest`, `AdmOfferControllerTest`, `AdmReportControllerTest` |

## 6.3. Casos de Prueba Críticos Validados

1. **Contención Concurrente (`PurchaseConcurrencyTest`)**: Demuestra que ante dos compradores disputando la última bolsa (`quantity = 1`), solo el primero concreta la orden (`HTTP 200`), la oferta pasa a `PURCHASED` con `quantity = 0` y el segundo comprador recibe un rechazo controlado sin producirse jamás existencias negativas.
2. **Idempotencia de Webhooks y Comisiones (`MercadoPagoPaymentAndCommissionTest`)**: Verifica el cálculo exacto del 15% de comisión y 85% neto, y comprueba que entregas repetidas del mismo webhook de Mercado Pago no alteran ni duplican efectos secundarios.
3. **Impacto Contable de Reclamos (`PurchaseClaimMetricsImpactTest`)**: Verifica que los reembolsos totales o parciales por reclamos aprobados descuenten el importe devuelto de las estadísticas financieras del vendedor sin restituir unidades al inventario físico.
4. **Inmutabilidad del Registro de Confianza (`EstablishmentTrustLedgerTest`)**: Comprueba la suma y resta auditable de puntos de confianza ante aprobaciones y revocaciones documentales.

## 6.4. Estandarización del Manejo de Errores y Observabilidad (`X-Request-ID`)

El middleware `AssignRequestId` y el renderizador centralizado `ApiErrorRenderer` garantizan que toda respuesta de la API incluya el identificador `req_<12-hex>`, separando los datos seguros para el cliente (`publicContext`) del registro técnico detallado en Monolog (`context`) y blindando cualquier error `500` bajo el código `INTERNAL_ERROR`.

## 6.5. Calidad Estática y Flujo de Integración Continua

Todo el código PHP se valida contra las reglas **PSR-12** mediante **Laravel Pint** y se integra mediante flujos automatizados en GitHub Actions que ejecutan migraciones limpias y la suite completa de Pest PHP.

---

# Capítulo 7: Conclusiones, Evaluación de Impacto y Trabajo Futuro

## 7.1. Verificación de Cumplimiento de Objetivos

La totalidad de los ocho objetivos específicos planteados en el Capítulo 1 fueron alcanzados y verificados empíricamente mediante código en producción y suites de pruebas automatizadas (100% de los requerimientos *Imprescindibles*, *Importantes* y *Deseables* de la matriz MoSCoW completados).

## 7.2. Conclusiones Técnicas y de Producto

1. **Sinergia entre el modelo de Bolsas Sorpresa y la viabilidad operativa**: Reducir el tiempo de publicación diaria del comerciante a menos de 45 segundos y comprimir el tiempo de decisión del comprador resolvió la falla de liquidez propia de los catálogos granulares de excedentes, evitando al mismo tiempo la canibalización de ventas regulares.
2. **Idoneidad del Monolito Modular con Reserva Atómica de Stock**: Mantener los módulos transaccionales sobre una única base de datos PostgreSQL 16 permitió garantizar consistencia ACID estricta mediante transacciones locales y actualizaciones condicionales (`UPDATE ... WHERE quantity >= N`) sobre inventarios escasos, sin incurrir en la complejidad ni en la latencia de transacciones distribuidas.
3. **Seguridad alimentaria y justicia reputacional**: El registro histórico auditable de confianza (`EstablishmentTrustLog`), la doble media de calificaciones (histórica y móvil de 30 días) y los reclamos respaldados por copias inmutables (`SellDetail`) dotan a la plataforma de mecanismos robustos contra el fraude bromatológico y el abuso oportunista.
4. **Notificaciones selectivas en tiempo real**: La difusión selectiva por canales privados en **Laravel Reverb** (`NotifyCartStockDisruptionAction`) probó ser significativamente más eficiente y limpia para la experiencia de usuario que el sondeo HTTP periódico o las difusiones masivas.

## 7.3. Impacto Económico, Social y Ambiental

**Tatelestai** ofrece una herramienta concreta para evitar el descarte diario de alimentos frescos en comercios barriales, recuperar costos hundidos de producción gastronómica y facilitar el acceso ciudadano a alimentos de calidad con descuentos del 50% al 70% sin huella adicional de transporte motorizado.

## 7.4. Líneas de Trabajo Futuro

1. **Aplicaciones Móviles Nativas o Web Progresivas (PWA) con Alertas Georreferenciadas**: Empaquetamiento del cliente web como PWA o aplicación móvil con notificaciones instantáneas ante la publicación de bolsas sorpresa en comercios cercanos favoritos.
2. **Liquidación Financiera Automatizada en Pasarela y Facturación Electrónica**: Dispersión automática de fondos entre la cuenta del comercio y la plataforma mediante autorización OAuth de Mercado Pago e integración con servicios de facturación electrónica (ARCA/AFIP).
3. **Analítica Predictiva de Merma para Comercios**: Modelos de series temporales sobre el historial de ventas y horarios de agotamiento para asistir a los establecimientos gastronómicos en la planificación de su producción diaria.

---

# Anexos Técnicos

## Anexo A: Resumen de Servicios y Puertos de la Orquestación Docker

| Contenedor | Tecnología / Imagen | Puerto Expuesto | Rol en la Arquitectura |
|---|---|---|---|
| `tatelestai-vue` | `node:22-alpine` (Vite) | `3000` | Servidor de la aplicación web Vue 3.5 con recarga en caliente. |
| `tatelestai-nginx` | `nginx:alpine` | `8000` | Proxy inverso HTTP hacia el servidor de aplicación FastCGI. |
| `tatelestai-php-fpm` | `php:8.3-fpm-alpine` | `9000` (interno) | Núcleo de aplicación Laravel 12 API REST y acciones de dominio. |
| `tatelestai-reverb` | `php:8.3-fpm-alpine` | `8080` | Servidor WebSocket nativo para canales privados en tiempo real. |
| `tatelestai-queue` | `php:8.3-fpm-alpine` | N/A | Procesador en segundo plano de correos y recálculo de doble media. |
| `tatelestai-postgres` | `postgres:16-alpine` | `5432` | Motor relacional ACID con soporte de bloqueos pesimistas. |
| `tatelestai-typesense` | `typesense/typesense:30.1` | `8108` | Motor de indexación y búsqueda geográfica en memoria (`_geoloc`). |

## Anexo B: Principales Contratos de Endpoints REST de la Plataforma

| Módulo | Método y Ruta | Controlador Responsable | Descripción |
|---|---|---|---|
| **Catálogo y búsqueda (Comprador)** | `GET /api/packs`<br/>`GET /api/packs/{id}` | `PackCustomerController` | Listado con búsqueda por texto, radio (`lat`, `lng`, `radius`), orden por distancia, precio o vencimiento, y filtro de visibilidad y vigencia. |
| **Carrito (Comprador)** | `GET /api/customer-cart`<br/>`POST /api/add-to-cart`<br/>`PUT /api/customer-cart/{offerId}`<br/>`DELETE /api/customer-cart/{offerId}` | `CustomerCartController` | Carritos activos agrupados por comercio, con validación de stock y cantidades. |
| **Preparación de compra** | `POST /api/customer/pack-reservations/prepare` | `CustomerSellController` | Valida las ofertas y emite un token de compra de cinco minutos; no reserva stock. |
| **Pago y conciliación** | `POST /api/customer/payment/create-preference`<br/>`POST /api/customer/payment/verify` | `CustomerPaymentController` | Reserva stock, crea la preferencia de Checkout Pro y concilia el retorno del navegador. |
| **Webhook de pagos** | `POST /api/webhooks/mercadopago` | `MercadoPagoWebhookController` | Procesa la notificación asíncrona de Mercado Pago de forma idempotente. |
| **Cancelación voluntaria** | `POST /api/customer/pack-reservations/{sellNumber}/cancel` | `CustomerSellController` | Aplica la política de ventanas (2 h / 15 min / 5 min), reembolsa y restituye stock. |
| **Calificaciones** | `POST /api/customer/pack-reservations/{sell}/review` | `EstablishmentReviewController` | Registra una reseña de una compra retirada dentro de los 14 días y encola el recálculo de medias. |
| **Reclamos** | `POST /api/customer/pack-reservations/{sell}/claims`<br/>`PATCH /api/adm/claims/{claim}/resolve` | `CustomerPurchaseClaimController`<br/>`AdmPurchaseClaimController` | Crea el reclamo con evidencia privada y lo resuelve con reembolso total o parcial. |
| **Plantillas (Vendedor)** | `GET /api/pack-templates`<br/>`POST /api/pack-templates`<br/>`PATCH /api/pack-templates/{id}`<br/>`DELETE /api/pack-templates/{id}` | `PackTemplateController` | Administra las plantillas reutilizables de bolsas sorpresa. |
| **Publicación de packs (Vendedor)** | `POST /api/packs`<br/>`GET /api/my-packs`<br/>`PATCH /api/packs/{id}`<br/>`DELETE /api/packs/{id}` | `PackSellerController` | Publica cupos diarios, consulta y edita las ofertas propias, y las da de baja. |
| **Mostrador y tablero (Vendedor)** | `GET /api/seller/dashboard`<br/>`POST /api/check-customer-code`<br/>`POST /api/complete-sell/{sellNumber}`<br/>`POST /api/seller/sells/{sellNumber}/cancel` | `SellerDashboardController`<br/>`SellerSellController` | Métricas operativas, validación de código o QR y cancelación por parte del comercio. |
| **Verificación (Administrador)** | `POST /api/adm/establishments/{id}/files/{fileId}/review`<br/>`POST /api/adm/establishments/{id}/review-documents`<br/>`POST /api/adm/establishments/{id}/verify-phone-call`<br/>`POST /api/adm/establishments/{id}/verify-google-places`<br/>`PATCH /api/adm/establishments/{id}/verify`<br/>`PATCH /api/adm/establishments/{id}/reject` | `AdmUserController` | Auditoría documental, telefónica y de Google Places, y aprobación o rechazo del comercio. |
| **Moderación (Administrador)** | `GET /api/adm-offers`<br/>`PATCH /api/adm-offers/{id}/status`<br/>`GET /api/adm/reports`<br/>`PATCH /api/adm/reports/{id}/status`<br/>`POST /api/adm/reports/{id}/take-action` | `AdmOfferController`<br/>`AdmReportController` | Cambio de estado de ofertas y gestión de reportes con acciones sobre el objeto reportado. |
| **Métricas y exportación (Administrador)** | `GET /api/adm/export-dashboard` | `DashboardExportController` | Exportación de métricas gerenciales a planilla. |
