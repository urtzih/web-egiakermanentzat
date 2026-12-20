<?php
defined('ABSPATH') || exit;

$approvedCopy = [
    'eu' => ['Erasoa gertatu baino minutu eskas bat lehenago, porteroen jefea lokaletik atera zen, Kermanen lagunak sartu eta gutxira, eta bere gizonak bildu zituen. Instrukzioko epaileak jasotzen duenez, masailezurraren aldea bi aldiz seinalatu zuen argi eta garbi, Kerman erasotuko zuen porteroari zuzenduta. Hark, erantzunez, bi aldiz egin zuen aurpegiaren alde horretan kolpe bat emateko keinua, eta buruarekin baietz egin zuen, jefeari begira zegoen bitartean. Bilerak 23 segundo baino ez zuen iraun, eta ia denbora osoan taldeko burua aginduak ematen ikusten da. 23 segundo horietan egindako keinuek bat egiten dute erabat bilera amaitu eta 30 segundo eskasera gertatu zen erasoarekin. 23Ko BILERA GAI BAKARRAREKIN AZKEN INSTRUKZIOAK EMAN. 30 SEGUNDURA KERMAN ERASOTZEN DUTE. Ez dago irakurketa alternatiborik.', 'Zergatik planteatzen dugun apustuaren hipotesia', 'Sarrera-aretoko irudietan, golpea hurbiletik ikusi duen pertsona bat ez da batere asaldatzen ikusi duenaz. Zain egongo balitz bezala jokatzen du: golpearen ondoren bi segundora, esku zabala kopetara eramaten du, agur militar bat dirudien keinuan, eta keinu horren zain dagoen pertsona-talde bati begiratzen dio. Hirugarren aldia da keinu hori egiten duela, eta hiru aldiz baino ez du egiten: golpea baino 45 segundo lehenago, 15 segundo lehenago eta golpearen ondoren berehala, seinale bat balitz bezala. Golpetik zazpi minutu eta erdira, pertsona hori alde egiten ari denean, Kerman jada hiltzen ari denean, keinu horien zain egon den norbaitek besoak altxatzen ditu, ospakizun-keinu itxura duen mugimendu batean. Zerk azal dezake erreakzio hori? Ikerketa batek ere ez du beste azalpenik aztertu. Horregatik uste dugu posible dela Kerman muturreko apustu baten biktima izatea, erasotzaileak golpe batekin hil zezakeen ala ez zehazteko apustuarena, eta ikertu egin behar dela. Egia Kermanentzat Elkarteak eskatzen du gertaera guztiak argitzea, eragile bakoitzaren erantzukizunak zehaztea, erakundeenak ere, eta Kermanek, gutxienez, merezi duen errespetua izatea.'],
    'es' => ['Menos de un minuto antes de la agresión, el jefe del equipo de porteros salió del local, poco después de que entraran los amigos de Kerman, y reunió a sus hombres. Según recoge el juez de Instrucción, señaló claramente en dos ocasiones la zona de la mandíbula, dirigiéndose al portero que posteriormente agrediría a Kerman. Este, en respuesta, hizo dos veces el gesto de propinar un golpe en esa misma zona de su propio rostro y asintió con la cabeza mientras miraba a su jefe. La reunión duró apenas 23 segundos y, durante prácticamente todo ese tiempo, se observa al jefe del equipo dando instrucciones. Los gestos realizados durante esos 23 segundos encajan plenamente con la agresión que tuvo lugar apenas 30 segundos después de finalizar la reunión. No cabe una interpretación alternativa.', 'Por qué planteamos la hipótesis de la apuesta', 'En las imágenes del vestíbulo, una persona que ha visto el golpe de cerca no se altera lo más mínimo por lo que ha visto. Actúa como si lo estuviese esperando: dos segundos después del golpe se lleva la mano abierta a la frente, en lo que parece un saludo militar, y mira a un grupo de personas que está pendiente de ese gesto. Es la tercera vez que lo hace, y solo lo hace tres veces: 54 segundos antes del golpe, 15 segundos antes y justo después, como si fuera una señal. Siete minutos y medio después del golpe, cuando esa persona se marcha, cuando Kerman ya se está muriendo, alguien que ha estado atento a esos gestos levanta los brazos en lo que parece un festejo. ¿Qué puede explicar esta reacción? Ninguna investigación ha considerado otra explicación. Por eso creemos que es posible que Kerman fuera víctima de una apuesta extrema sobre si su agresor era capaz de matarlo de un golpe, y que debe investigarse. Desde Egia Kermanentzat Elkartea exigimos que se esclarezcan todos los hechos, que se determinen las responsabilidades de cada actor, también las institucionales, y que Kerman tenga, al menos, el respeto que merece.'],
];

foreach ($approvedCopy as $language => [$instructions, $hypothesisTitle, $hypothesis]) {
    $path = trim(kermanentzat_page_map()[$language]['facts'], '/');
    $page = get_page_by_path($path);
    if (!$page) {
        WP_CLI::error('Falta la página ' . $path);
    }
    $content = $page->post_content;
    foreach ([
        'bilera' => [$language === 'eu' ? 'Azken instrukzioak' : 'Últimas instrucciones', $instructions],
        'apustua' => [$hypothesisTitle, $hypothesis],
    ] as $anchor => [$heading, $paragraph]) {
        $pattern = '~(<section\b[^>]*id="' . $anchor . '"[^>]*>.*?<h2[^>]*>).*?(</h2><div class="reading-copy">)(.*?)(</div></div></section>)~s';
        $content = preg_replace_callback($pattern, static function (array $match) use ($heading, $paragraph): string {
            if (str_contains($match[3], 'class="case-editorial-copy"')) {
                return $match[0];
            }
            return $match[1] . $heading . $match[2] . '<p class="case-editorial-copy">' . $paragraph . '</p>' . $match[4];
        }, $content, 1, $count);
        if ($count !== 1) {
            WP_CLI::error('No se encuentra ' . $path . '#' . $anchor);
        }
    }
    if ($content !== $page->post_content) {
        $result = wp_update_post(wp_slash(['ID' => $page->ID, 'post_content' => $content]), true);
        if (is_wp_error($result) || !$result) {
            WP_CLI::error('No se pudo actualizar ' . $path);
        }
        WP_CLI::log('Actualizada /' . $path . '/');
    }
}
