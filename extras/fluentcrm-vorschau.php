<?php
/**
 * E-Mail-Vorschau von FluentCRM im Dark Mode lesbar halten.
 *
 * Keine Übersetzung, sondern eine Korrektur an der Oberfläche. FluentCRM
 * schreibt die E-Mail in ein `iframe` (`PreviewIframeBuilder.js`), das
 * durchsichtig bleibt. Setzt die E-Mail selbst keinen Hintergrund, steht ihre
 * schwarze Schrift im Dark Mode direkt auf der dunklen Oberfläche (gemessen am
 * 20.12.2026 auf kommunarden mit FluentCRM 3.3.7, in der Detailansicht einer
 * Kampagne und in der ausklappbaren Vorschau).
 *
 * Die E-Mail setzt mit Absicht keinen Hintergrund: Nur so passt sie sich
 * hellen und dunklen Postfächern gleichermaßen an (PC’L, 20.12.2026). Den
 * Hintergrund muss deshalb die Vorschau liefern.
 *
 * Der weiße Hintergrund liegt am `iframe` selbst, nicht am Inhalt: So bleibt
 * die E-Mail unverändert, und eine Vorlage mit eigener Hintergrundfarbe
 * überdeckt das Weiß. `body.fluent_theme_dark` und `body.fcrm-dark` sind die
 * Klassen, die FluentCRM für den Dark Mode setzt, auch in der Einstellung
 * „System“.
 *
 * @package pcl-fluent-de
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Das CSS für die Vorschau.
 *
 * @return string
 */
function pcl_fluent_de_crm_vorschau_css() {
    return 'body.fluent_theme_dark .fc_iframe_wrap iframe,'
        . 'body.fcrm-dark .fc_iframe_wrap iframe{background-color:#fff}';
}

/**
 * Das CSS nur auf den Seiten von FluentCRM ausgeben.
 */
function pcl_fluent_de_crm_vorschau_ausgeben() {
    // Read-only routing check, no state change - a nonce adds nothing here.
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $seite = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if (0 !== strpos($seite, 'fluentcrm')) {
        return;
    }
    echo '<style id="pcl-fluent-de-crm-vorschau">' . pcl_fluent_de_crm_vorschau_css() . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- static CSS
}
add_action('admin_head', 'pcl_fluent_de_crm_vorschau_ausgeben', 20);
