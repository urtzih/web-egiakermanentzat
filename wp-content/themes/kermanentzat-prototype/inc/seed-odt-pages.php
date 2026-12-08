<?php
defined('ABSPATH') || exit;

$ararteko = 'https://ararteko.eus/es/resolucion-2026r-1367-25-del-ararteko-de-25-de-mayo-de-2026';
$municipal = 'https://gasteizberri.com/2026/07/familia-kerman-villate-comision-seguridad-vitoria-mitika/';
$regulation = 'https://www.irekia.euskadi.eus/mobile/es/debates/1614-modificacion-del-decreto-reglamento-espectaculos-publicos-actividades-recreativas-tramite-informacion-publica?stage=discussion';
$parliament = 'https://www.rtve.es/play/videos/telenorte-pais-vasco/padres-kerman-villate-parlamento/16943751/';

$pages = [
    'es' => [
        'facts' => ['Los hechos', 'La madrugada del 23 de febrero de 2025, Kerman Villate Beitia murió tras una agresión en el acceso a la sala Mítika de Vitoria-Gasteiz. Esta página sigue la secuencia expuesta en el resumen del caso.', [
            ['iritsiera', 'Llegada', '<p>Kerman llegó con sus amigos. Ellos pudieron entrar al vestíbulo de Dendaraba, mientras que a él le denegaron el paso. Sus amigos trataron de interceder y después bajaron al local.</p><p><a href="/es/resumen-del-caso/#video-geldiketa">Ver la secuencia de llegada</a></p>'],
            ['itxaronaldia', 'Espera', '<p>Kerman se quedó esperando en el acceso. En las imágenes se le ve tranquilo, hablando con personas conocidas. La asociación ha reunido estas secuencias para que se pueda consultar el contexto previo a la agresión.</p><p><a href="/es/resumen-del-caso/#video-itxaronaldia">Ver la secuencia de la espera</a></p>'],
            ['bilera', 'Reunión', '<p>Poco antes del golpe, el responsable del equipo de porteros reunió a sus compañeros. El auto de instrucción recogió gestos dirigidos a la zona de la mandíbula. La familia considera que la secuencia es relevante para valorar lo que ocurrió después.</p><p><a href="/es/resumen-del-caso/#video-prestaketa">Ver la secuencia de la reunión</a></p>'],
            ['erasoa', 'Agresión', '<p>La agresión ocurrió en el acceso al local. Un portero golpeó a Kerman y este murió a consecuencia del golpe. El resumen recoge cómo se documentó la secuencia y cómo se ha valorado en el proceso judicial.</p><p><a href="/es/resumen-del-caso/#video-erasoa">Consultar la secuencia de la agresión</a></p>'],
            ['apustua', 'Indicios de una apuesta', '<p>El informe de la familia plantea si pudo haber una apuesta o un reto detrás de la agresión. La familia presenta esta posibilidad como una hipótesis que quiere aclarar.</p><p><a href="/es/resumen-del-caso/#video-apustua">Consultar los materiales de la familia</a></p>'],
        ]],
        'judicial' => ['Proceso judicial', 'Las decisiones de instrucción, el recurso de la Fiscalía, la resolución de la Audiencia Provincial y el paso por el Tribunal Supremo.', [
            ['instrukzioa', 'Instrucción', '<p>El Juzgado de Instrucción n.º 3 de Vitoria-Gasteiz acordó la prisión provisional del investigado dos días después de la agresión. En septiembre de 2025, el instructor dispuso que el procedimiento siguiera por la vía del Tribunal del Jurado ante un posible delito de asesinato u homicidio doloso.</p>'],
            ['fiskaltza', 'Fiscalía', '<p>La Fiscalía recurrió la decisión del juez instructor. La familia discrepa de la interpretación del relato del investigado y sostiene que hay elementos de las grabaciones que deben valorarse en el juicio.</p><p><a href="/es/resumen-del-caso/#video-kontakizuna">Consultar la secuencia y el contexto</a></p>'],
            ['probintzia-auzitegia', 'Audiencia Provincial', '<p>El 26 de noviembre de 2025, la Audiencia Provincial de Álava revocó la decisión del instructor. Los hechos quedaron calificados como posible homicidio imprudente en concurso con lesiones dolosas y el investigado quedó en libertad provisional tras prestar fianza.</p><p><a href="/es/resumen-del-caso/#video-probintzia_auzitegia">Consultar el contexto de la decisión</a></p>'],
            ['auzitegi-gorena', 'Tribunal Supremo', '<p>La familia recurrió la decisión de la Audiencia. El 30 de abril de 2026 se comunicó la inadmisión del recurso por una cuestión formal. La inadmisión dejó sin examinar el fondo del recurso.</p><p><a href="/es/resumen-del-caso/#tribunal-supremo">Consultar este paso en el resumen del caso</a></p>'],
        ]],
        'association' => ['Quiénes somos', 'Egia Kermanentzat Elkartea trabaja para preservar la memoria de Kerman Villate Beitia, esclarecer lo sucedido y reclamar justicia y reparación.', [
            ['elkartea', 'Egia Kermanentzat Elkartea', '<p>La asociación da continuidad al trabajo de la familia y de las personas que la acompañan. Recoge y ordena la documentación del caso, informa de su evolución y promueve acciones de memoria, sensibilización y prevención.</p>'],
            ['participar', 'Cómo participar', '<p>Puedes contactar con la asociación para colaborar, preguntar cómo hacerte socio o socia o aportar información relacionada con el caso. Las convocatorias y novedades se publican en la sección de actualidad.</p><p><a href="/es/contacto/">Contactar</a> · <a href="/es/actualidad/">Actualidad</a> · <a href="/es/aviso-legal/">Datos legales de la asociación</a></p>'],
        ]],
        'municipal' => ['Gobierno municipal', 'La familia ha pedido al Ayuntamiento de Vitoria-Gasteiz que aclare qué sabía sobre los incidentes previos en el acceso a la sala Mítika y qué medidas tomó.', [
            ['ukazioa', 'Denegación de información', "<p>El 8 de julio de 2026 la familia compareció ante la Comisión municipal de Seguridad. Allí denunció que no había recibido información que consideraba importante para el proceso judicial y cuestionó el grado de cumplimiento de las recomendaciones del Ararteko.</p><p><a href=\"{$municipal}\">Cobertura de la comparecencia en GasteizBerri</a></p>"],
            ['oztopoak', 'Obstáculos', "<p>La familia considera que la falta de una respuesta completa dificulta reconstruir qué advertencias conocía el Ayuntamiento y cómo actuó. El 25 de mayo de 2026 el Ararteko recomendó al Ayuntamiento responder expresamente y con motivación a toda la solicitud y mejorar los controles preventivos de los locales de ocio.</p><p><a href=\"{$ararteko}\">Resolución 2026R-1367-25 del Ararteko</a> · <a href=\"/es/resumen-del-caso/#respuesta-institucional\">Respuesta institucional en el resumen del caso</a></p>"],
        ]],
        'society' => ['Sociedad', 'El caso ha abierto un debate sobre la prevención de la violencia y los controles en los accesos a locales de ocio nocturno.', [
            ['legebiltzarra', 'Parlamento Vasco', "<p>El 18 de febrero de 2026 los padres de Kerman comparecieron ante la Comisión de Instituciones, Gobernanza Pública y Seguridad del Parlamento Vasco. Pidieron un juicio con todas las garantías y la colaboración de la Cámara para que hechos similares no vuelvan a ocurrir.</p><p><a href=\"{$parliament}\">Cobertura de la comparecencia en RTVE</a></p>"],
            ['segurtasun-saila', 'Departamento de Seguridad', "<p>El Departamento de Seguridad del Gobierno Vasco abrió un trámite de información pública sobre la modificación del reglamento de espectáculos públicos y actividades recreativas. La documentación recoge la petición del Parlamento de reforzar el control del cumplimiento de la normativa por los servicios de admisión y seguridad privada en el ocio nocturno.</p><p><a href=\"{$regulation}\">Consulta y documentación de la propuesta en Irekia</a></p>"],
            ['hiritarrak', 'Ciudadanía', '<p>Las concentraciones y los actos de recuerdo reúnen a personas que acompañan a la familia y mantienen viva la memoria de Kerman. La fotografía de la entrada de esta web recoge uno de esos encuentros. Puedes seguir las próximas convocatorias en Actualidad o escribir a la asociación si quieres colaborar.</p><p><a href="/es/actualidad/">Consultar la actualidad</a> · <a href="/es/contacto/">Contactar con la asociación</a></p>'],
        ]],
    ],
    'eu' => [
        'facts' => ['Gertaerak', '2025eko otsailaren 23ko goizaldean, Kerman Villate Beitia hil zen Gasteizko Mitika aretoko sarreran eraso bat jasan ondoren. Orrialde honek kasuaren laburpenean jasotako gertakarien segida azaltzen du.', [
            ['iritsiera', 'Iritsiera', '<p>Kerman lagunekin iritsi zen. Lagunei Dendarabako atarira sartzen utzi zieten, baina Kermani sarrera ukatu zioten. Lagunak egoera konpontzen saiatu ziren, eta gero lokalera jaitsi ziren.</p><p><a href="/kasuaren-laburpena/#video-geldiketa">Ikusi iritsierako sekuentzia</a></p>'],
            ['itxaronaldia', 'Itxaronaldia', '<p>Kerman sarreran geratu zen zain. Irudietan lasai ageri da, ezagunekin hizketan. Elkarteak sekuentzia horiek bildu ditu erasoaren aurreko egoera ezagutzeko.</p><p><a href="/kasuaren-laburpena/#video-itxaronaldia">Ikusi itxaronaldiko sekuentzia</a></p>'],
            ['bilera', 'Bilera', '<p>Kolpea baino pixka bat lehenago, atezainen taldeko arduradunak lankideak bildu zituen. Instrukzioko autoak masailezurraren ingurura zuzendutako keinuak jaso zituen. Familiaren iritziz, sekuentzia garrantzitsua da ondoren gertatutakoa baloratzeko.</p><p><a href="/kasuaren-laburpena/#video-prestaketa">Ikusi bilerako sekuentzia</a></p>'],
            ['erasoa', 'Erasoa', '<p>Erasoa lokaleko sarreran gertatu zen. Atezain batek Kerman jo zuen, eta Kerman kolpearen ondorioz hil zen. Kasuaren laburpenak sekuentzia nola dokumentatu eta prozesu judizialean nola baloratu den azaltzen du.</p><p><a href="/kasuaren-laburpena/#video-erasoa">Ikusi erasoaren sekuentzia</a></p>'],
            ['apustua', 'Apostuaren zantzuak', '<p>Familiaren txostenak erasoa apustu edo erronka baten ondorio izan ote zen planteatzen du. Familiak argitu nahi duen hipotesi gisa aurkezten du aukera hori.</p><p><a href="/kasuaren-laburpena/#video-apustua">Ikusi familiaren materialak</a></p>'],
        ]],
        'judicial' => ['Prozesu judiziala', 'Instrukzioko erabakiak, Fiskaltzaren errekurtsoa, Probintzia Auzitegiaren ebazpena eta Auzitegi Goreneko urratsa.', [
            ['instrukzioa', 'Instrukzioa', '<p>Gasteizko 3. Instrukzio Epaitegiak ikertua behin-behinean espetxeratzea erabaki zuen erasoa gertatu eta bi egunera. 2025eko irailean, instrukzioko epaileak prozedura Herri Epaimahaiaren bidetik jarraitzea erabaki zuen, hilketa edo dolozko giza hilketa izan zitekeelakoan.</p>'],
            ['fiskaltza', 'Fiskaltza', '<p>Fiskaltzak instrukzioko epailearen erabakiaren aurka jo zuen. Familia ez dator bat ikertuaren kontakizunari emandako interpretazioarekin, eta grabazioetan ageri diren zenbait elementu epaiketan baloratu behar direla dio.</p><p><a href="/kasuaren-laburpena/#video-kontakizuna">Ikusi sekuentzia eta testuingurua</a></p>'],
            ['probintzia-auzitegia', 'Probintzia Auzitegia', '<p>2025eko azaroaren 26an, Arabako Probintzia Auzitegiak instrukzioko epailearen erabakia baliogabetu zuen. Gertakariak arduragabekeriazko giza hilketa eta dolozko lesio gisa kalifikatu zitezkeela ebatzi zuen, eta ikertua behin-behinean aske geratu zen fidantza ordaindu ondoren.</p><p><a href="/kasuaren-laburpena/#video-probintzia_auzitegia">Ikusi erabakiaren testuingurua</a></p>'],
            ['auzitegi-gorena', 'Auzitegi Gorena', '<p>Familiak Probintzia Auzitegiaren erabakia errekurritu zuen. 2026ko apirilaren 30ean jakinarazi zen Auzitegi Gorenak errekurtsoa arrazoi formal batengatik ez onartzea erabaki zuela. Errekurtsoaren funtsa aztertu gabe geratu zen.</p><p><a href="/kasuaren-laburpena/#tribunal-supremo">Ikusi urrats hau kasuaren laburpenean</a></p>'],
        ]],
        'association' => ['Nor gara', 'Egia Kermanentzat Elkarteak Kerman Villate Beitiaren memoria zaintzeko, gertatutakoa argitzeko eta justizia eta erreparazioa eskatzeko lan egiten du.', [
            ['elkartea', 'Egia Kermanentzat Elkartea', '<p>Elkarteak familiaren eta hari laguntzen dioten pertsonen lanari jarraipena ematen dio. Kasuaren dokumentazioa bildu eta antolatzen du, haren bilakaeraren berri ematen du, eta memoria, sentsibilizazioa eta prebentzioa lantzeko ekimenak sustatzen ditu.</p>'],
            ['parte-hartu', 'Nola parte hartu', '<p>Elkartearekin harremanetan jar zaitezke lagundu nahi baduzu, bazkide nola egin galdetzeko edo kasuari buruzko informazioa emateko. Deialdiak eta berriak Berriak atalean argitaratzen ditugu.</p><p><a href="/kontaktua/">Jarri harremanetan</a> · <a href="/berriak/">Berriak</a> · <a href="/lege-oharra/">Elkartearen lege-datuak</a></p>'],
        ]],
        'municipal' => ['Udal gobernua', 'Familiak Gasteizko Udalari eskatu dio argitzeko zer zekien Mitika aretoko sarreran aurretik izandako gertakariez eta zer neurri hartu zituen.', [
            ['ukazioa', 'Ukazioa', "<p>2026ko uztailaren 8an, familiak agerraldia egin zuen Udaleko Segurtasun Batzordean. Han salatu zuen ez zuela jaso prozesu judizialerako garrantzitsutzat jotzen zuen informazioa, eta zalantzan jarri zuen Udalak Arartekoaren gomendioak zenbateraino bete zituen.</p><p><a href=\"{$municipal}\" hreflang=\"es\">Agerraldiaren kronika GasteizBerrin (gaztelaniaz)</a></p>"],
            ['oztopoak', 'Oztopoak', "<p>Familiaren iritziz, erantzun osorik gabe zaila da jakitea Udalak zer ohartarazpen jaso zituen eta nola jardun zuen. 2026ko maiatzaren 25ean, Arartekoak Udalari gomendatu zion eskabide osoari berariaz eta arrazoituta erantzuteko eta aisialdiko lokalen prebentzio-kontrolak hobetzeko.</p><p><a href=\"{$ararteko}\" hreflang=\"es\">Arartekoaren 2026R-1367-25 ebazpena</a> · <a href=\"/kasuaren-laburpena/#respuesta-institucional\">Erakundeen erantzuna kasuaren laburpenean</a></p>"],
        ]],
        'society' => ['Gizartea', 'Kasuak eztabaida ireki du gaueko aisialdiko lokaletako sarreretan indarkeria prebenitzeari eta kontrolak indartzeari buruz.', [
            ['legebiltzarra', 'Legebiltzarra', '<p>2026ko otsailaren 18an, Kermanen gurasoek agerraldia egin zuten Eusko Legebiltzarreko Erakunde, Gobernantza Publiko eta Segurtasun Batzordean. Berme guztietako epaiketa eskatu zuten, baita ganberaren laguntza ere, antzeko gertakaririk errepika ez dadin.</p><p><a href="https://orain.eus/eu/aktualitatea/gizartea/2026/02/18/kermanen-familiak-atezainen-gaineko-kontrol-gehiago-eta-epaiketa-osoa-eskatu-du-mitika-aretoko-krimenagatik/">Agerraldiaren kronika Orainen</a></p>'],
            ['segurtasun-saila', 'Segurtasun Saila', "<p>Eusko Jaurlaritzako Segurtasun Sailak jendaurreko informazio-izapidea ireki zuen ikuskizun publikoen eta jolas-jardueren erregelamendua aldatzeko. Dokumentazioak Legebiltzarraren eskaera jasotzen du, gaueko aisialdian sarrera-zerbitzuek eta segurtasun pribatuko zerbitzuek araudia betetzen dutela hobeto kontrolatzeko.</p><p><a href=\"{$regulation}\" hreflang=\"es\">Proposamena eta dokumentazioa Irekian (gaztelaniaz)</a></p>"],
            ['hiritarrak', 'Hiritarrak', '<p>Elkarretaratzeetan eta oroimen-ekitaldietan, herritarrek familiari babesa erakusten diote eta Kermanen memoria bizirik mantentzen laguntzen dute. Webguneko sarrerako argazkia topaketa horietako batekoa da. Hurrengo deialdiak Berriak atalean ikus ditzakezu, edo elkarteari idatzi lagundu nahi baduzu.</p><p><a href="/berriak/">Ikusi berriak</a> · <a href="/kontaktua/">Jarri elkartearekin harremanetan</a></p>'],
        ]],
    ],
];

foreach ($pages as $language => $translations) {
    foreach ($translations as $key => [$title, $intro, $sections]) {
        $path = trim(kermanentzat_page_map()[$language][$key], '/');
        if (get_page_by_path($path)) {
            continue;
        }
        $parent = $language === 'es' ? get_page_by_path('es') : null;
        if ($language === 'es' && !$parent) {
            WP_CLI::error('La portada /es/ debe existir antes de crear sus páginas.');
        }
        $content = '<header class="page-hero content-band content-band--light"><div class="content-wrap"><h1>'
            . esc_html($title) . '</h1><p>' . esc_html($intro) . '</p></div></header>';
        foreach ($sections as [$anchor, $heading, $body]) {
            $content .= '<section class="content-band content-band--soft editorial-topic" id="' . esc_attr($anchor)
                . '"><div class="content-wrap split-grid"><h2 class="section-heading">' . esc_html($heading)
                . '</h2><div class="reading-copy">' . $body . '</div></div></section>';
        }
        $result = wp_insert_post(wp_slash([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => basename($path),
            'post_parent' => $parent ? $parent->ID : 0,
            'post_excerpt' => $intro,
            'post_content' => "<!-- wp:html -->\n{$content}\n<!-- /wp:html -->",
        ]), true);
        if (is_wp_error($result) || !$result || get_page_uri($result) !== $path) {
            WP_CLI::error('No se pudo crear la página /' . $path . '/.');
        }
        WP_CLI::log('Creada /' . $path . '/.');
    }
}
