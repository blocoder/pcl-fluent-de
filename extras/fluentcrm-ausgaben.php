<?php
/**
 * Texte, die am Katalog vorbeilaufen: das CRM-Profil in FluentCommunity.
 *
 * Übernommen am 30.09.2026 aus `pcl-fluentcrm-de` 1.3.0 (dort seit dessen
 * 1.2.0, 17.09.2026), zusammen mit `fluentcrm-datum.php` und aus demselben
 * Grund: Beide wirken nur auf die kostenlose FluentCRM-Oberfläche.
 *
 * 1. CRM-Profil in der Seitenleiste eines FluentCommunity-Profils.
 *    FluentCommunity Pro baut das Widget
 *    (`Integrations/FluentCRM/ContactAdvancedFilter::pushCrmProfile()`, Filter
 *    `fluent_community/activity/after_contents_user`, Priorität 10). Zwei
 *    Stellen gibt es dort ohne gettext aus: den Status auf dem Knopf
 *    (`ucfirst($profile->status)`, also „Unsubscribed“) und die drei Zähler
 *    (`ucfirst()` der Schlüssel aus `Subscriber::stats()`, „Emails“, „Opens“,
 *    „Clicks“). Dieser Filter läuft danach und ersetzt beides im fertigen
 *    HTML – den Status mit den Beschriftungen, die FluentCRM selbst dafür
 *    übersetzt (`fluentcrm_subscriber_statuses(true)`), die Zähler mit den
 *    vorhandenen Katalogeinträgen. Auf einer englischen Seite liefern beide
 *    den Originaltext, es ändert sich nichts. In FluentCommunity Pro 2.11.0
 *    unverändert (nachgemessen am 30.09.2026).
 *
 * 2. Das Suchfenster der Werkzeugleiste brauchte bis FluentCRM 3.3.5 einen
 *    Nachtrag für „Search in CRM“, „Best Matches“ und „Quick links“. Seit 3.3.7
 *    liefert `AdminBar.php` alle drei selbst über gettext; der Nachtrag ist mit
 *    2.6.38 entfallen (09.12.2026), die Texte stehen jetzt im Katalog.
 *
 * Abschaltbar über den Filter `pcl_fluentcrm_de/ausgaben_deutsch` – der Name
 * bleibt wie gehabt, nur die Funktionen heißen anders.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Liefert das alte Plugin diese Ausgaben noch selbst?
 *
 * Dieselbe Weiche wie in `fluentcrm-datum.php`, samt Begründung dort. Sie
 * steht in beiden Dateien unter `function_exists`, damit keine von beiden auf
 * die Ladereihenfolge der anderen angewiesen ist.
 *
 * @return bool
 */
if (!function_exists('pcl_fluent_de_crm_vorgaenger_liefert')) {
    function pcl_fluent_de_crm_vorgaenger_liefert() {
        return function_exists('pcl_fluentcrm_de_dayjs_ausgeben');
    }
}

/**
 * Status und Zähler im CRM-Profil übersetzen.
 *
 * @param string $content Bisheriger Inhalt der Seitenleiste.
 * @return string
 */
function pcl_fluent_de_crm_profil($content) {
    if (pcl_fluent_de_crm_vorgaenger_liefert()) {
        return $content;
    }
    if (!is_string($content) || false === strpos($content, 'fc_stats')) {
        return $content;
    }
    if (!function_exists('fluentcrm_subscriber_statuses') || !apply_filters('pcl_fluentcrm_de/ausgaben_deutsch', true)) {
        return $content;
    }

    // Status button: the link to the contact carries the raw status as text.
    $status = array();
    foreach ((array) fluentcrm_subscriber_statuses(true) as $eintrag) {
        if (isset($eintrag['slug'], $eintrag['title'])) {
            $status[ucfirst($eintrag['slug'])] = $eintrag['title'];
        }
    }
    $content = preg_replace_callback(
        '~(<a\b[^>]*href="[^"]*subscribers/\d+"[^>]*>)(\s*)([A-Za-z]+)(\s*</a>)~',
        function ($m) use ($status) {
            if (!isset($status[$m[3]])) {
                return $m[0];
            }
            return $m[1] . $m[2] . esc_html($status[$m[3]]) . $m[4];
        },
        $content,
        1
    );

    // Counters: "<span>Emails: 0</span>" and so on.
    $zaehler = array(
        'Emails' => __('Emails', 'fluent-crm'),
        'Opens'  => __('Opens', 'fluent-crm'),
        'Clicks' => __('Clicks', 'fluent-crm'),
    );
    foreach ($zaehler as $englisch => $deutsch) {
        $content = str_replace('<span>' . $englisch . ': ', '<span>' . esc_html($deutsch) . ': ', $content);
    }

    return $content;
}
add_filter('fluent_community/activity/after_contents_user', 'pcl_fluent_de_crm_profil', 20);

