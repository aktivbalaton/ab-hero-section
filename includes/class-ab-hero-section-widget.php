<?php
namespace AktivBalaton;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Shadow;

defined('ABSPATH') || exit;

class Hero_Section_Widget extends Widget_Base {

    public function get_name(): string     { return 'ab_hero_section'; }
    public function get_title(): string    { return 'AB – Hero Szekció'; }
    public function get_icon(): string     { return 'eicon-parallax'; }
    public function get_categories(): array { return ['general']; }
    public function get_keywords(): array  {
        return ['hero', 'banner', 'fejléc', 'háttér', 'cta', 'balaton', 'statisztika', 'hullám'];
    }

    // ═══════════════════════════════════════════════════════════════
    //  KONTROLOK
    // ═══════════════════════════════════════════════════════════════
    protected function register_controls(): void {

        // ── 1. TARTALOM ──────────────────────────────────────────────
        $this->start_controls_section('sec_content', [
            'label' => '📝 Tartalom',
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('eyebrow', [
            'label'       => 'Szemöldök szöveg',
            'type'        => Controls_Manager::TEXT,
            'default'     => 'Fedezd fel a Balatont',
            'placeholder' => 'pl. Közelgő programok',
        ]);

        $this->add_control('title', [
            'label'   => 'Főcím',
            'type'    => Controls_Manager::TEXTAREA,
            'default' => 'Programok és élmények a Balaton partján',
            'rows'    => 3,
        ]);

        $this->add_control('subtitle', [
            'label'   => 'Alcím / leírás',
            'type'    => Controls_Manager::TEXTAREA,
            'default' => 'Találd meg a neked való programot – koncertektől túrákig, gasztronómiától kulturális eseményekig.',
            'rows'    => 3,
        ]);

        $this->end_controls_section();

        // ── 2. CTA GOMBOK ────────────────────────────────────────────
        $this->start_controls_section('sec_cta', [
            'label' => '🔘 CTA Gombok',
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('btn1_show', [
            'label' => 'Elsődleges gomb', 'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Igen', 'label_off' => 'Nem',
            'return_value' => 'yes', 'default' => 'yes',
        ]);
        $this->add_control('btn1_text', [
            'label' => 'Elsődleges gomb szövege', 'type' => Controls_Manager::TEXT,
            'default' => 'Összes program →', 'condition' => ['btn1_show' => 'yes'],
        ]);
        $this->add_control('btn1_url', [
            'label' => 'Elsődleges gomb URL', 'type' => Controls_Manager::URL,
            'default' => ['url' => '/esemenyek'], 'condition' => ['btn1_show' => 'yes'],
        ]);

        $this->add_control('btn2_show', [
            'label' => 'Másodlagos gomb', 'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Igen', 'label_off' => 'Nem',
            'return_value' => 'yes', 'default' => 'no',
        ]);
        $this->add_control('btn2_text', [
            'label' => 'Másodlagos gomb szövege', 'type' => Controls_Manager::TEXT,
            'default' => 'Rólunk', 'condition' => ['btn2_show' => 'yes'],
        ]);
        $this->add_control('btn2_url', [
            'label' => 'Másodlagos gomb URL', 'type' => Controls_Manager::URL,
            'condition' => ['btn2_show' => 'yes'],
        ]);

        $this->end_controls_section();

        // ── 3. STATISZTIKÁK ──────────────────────────────────────────
        $this->start_controls_section('sec_stats', [
            'label' => '📊 Statisztikák',
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('stats_show', [
            'label' => 'Statisztikák megjelenítése', 'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Igen', 'label_off' => 'Nem',
            'return_value' => 'yes', 'default' => 'yes',
        ]);

        $this->add_control('stats_time_range', [
            'label'   => 'Időtáv',
            'type'    => Controls_Manager::SELECT,
            'default' => 'year',
            'options' => [
                'week'  => 'Aktuális hét',
                'month' => 'Aktuális hónap',
                'year'  => 'Aktuális év',
            ],
            'condition' => ['stats_show' => 'yes'],
        ]);

        $this->add_control('stat1_label', [
            'label' => '1. stat felirat', 'type' => Controls_Manager::TEXT,
            'default' => 'Esemény idén', 'condition' => ['stats_show' => 'yes'],
        ]);
        $this->add_control('stat2_label', [
            'label' => '2. stat felirat', 'type' => Controls_Manager::TEXT,
            'default' => 'Kategória', 'condition' => ['stats_show' => 'yes'],
        ]);
        $this->add_control('stat3_label', [
            'label' => '3. stat felirat', 'type' => Controls_Manager::TEXT,
            'default' => 'Helyszín a parton', 'condition' => ['stats_show' => 'yes'],
        ]);

        $this->add_control('stats_suffix', [
            'label' => 'Szám utáni jel', 'type' => Controls_Manager::TEXT,
            'default' => '+', 'condition' => ['stats_show' => 'yes'],
        ]);

        $this->add_control('stats_location_key', [
            'label'       => 'Helyszín meta kulcs',
            'type'        => Controls_Manager::TEXT,
            'default'     => '_evcal_evdata_location',
            'placeholder' => '_evcal_evdata_location',
            'condition'   => ['stats_show' => 'yes'],
        ]);

        $this->add_control('stats_cache_hours', [
            'label' => 'Cache (óra)', 'type' => Controls_Manager::NUMBER,
            'default' => 1, 'min' => 0, 'max' => 24,
            'condition' => ['stats_show' => 'yes'],
        ]);

        $this->end_controls_section();

        // ── 4. HULLÁM ────────────────────────────────────────────────
        $this->start_controls_section('sec_wave', [
            'label' => '〰️ Hullám',
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('wave_show', [
            'label' => 'Hullám az aljánál', 'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Igen', 'label_off' => 'Nem',
            'return_value' => 'yes', 'default' => 'yes',
        ]);

        $this->add_control('wave_style', [
            'label'   => 'Hullám stílusa',
            'type'    => Controls_Manager::SELECT,
            'default' => 'gentle',
            'options' => [
                'gentle'   => 'Szelíd (egyrétegű)',
                'layered'  => 'Rétegzett (kétrétegű)',
                'sharp'    => 'Éles szög',
                'curve'    => 'Egyszerű ív',
            ],
            'condition' => ['wave_show' => 'yes'],
        ]);

        $this->add_control('wave_color', [
            'label'     => 'Hullám színe',
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'description' => 'Általában ez az oldal háttérszíne alatta.',
            'condition' => ['wave_show' => 'yes'],
            'selectors' => ['{{WRAPPER}} .ab-hero-wave path, {{WRAPPER}} .ab-hero-wave polygon' => 'fill: {{VALUE}};'],
        ]);

        $this->add_control('wave_height', [
            'label'      => 'Hullám magassága (px)',
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range'      => ['px' => ['min' => 20, 'max' => 200]],
            'default'    => ['unit' => 'px', 'size' => 80],
            'condition'  => ['wave_show' => 'yes'],
            'selectors'  => ['{{WRAPPER}} .ab-hero-wave' => 'height: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_control('wave_flip', [
            'label'        => 'Hullám tükrözése (vízszintes)',
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'no',
            'condition'    => ['wave_show' => 'yes'],
        ]);

        $this->end_controls_section();

        // ── 5. ELRENDEZÉS ────────────────────────────────────────────
        $this->start_controls_section('sec_layout', [
            'label' => '📐 Elrendezés',
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('hero_height', [
            'label'   => 'Magasság',
            'type'    => Controls_Manager::SELECT,
            'default' => 'medium',
            'options' => [
                'compact'    => 'Kompakt (~320px)',
                'medium'     => 'Közepes (~480px)',
                'large'      => 'Nagy (~640px)',
                'fullscreen' => 'Teljes képernyő (100vh)',
                'custom'     => 'Egyedi',
            ],
        ]);

        $this->add_control('hero_height_custom', [
            'label'      => 'Egyedi magasság',
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px', 'vh'],
            'range'      => ['px' => ['min' => 200, 'max' => 1200], 'vh' => ['min' => 20, 'max' => 100]],
            'default'    => ['unit' => 'px', 'size' => 480],
            'condition'  => ['hero_height' => 'custom'],
            'selectors'  => ['{{WRAPPER}} .ab-hero' => 'min-height: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_control('content_align', [
            'label'   => 'Tartalom igazítása',
            'type'    => Controls_Manager::CHOOSE,
            'default' => 'center',
            'options' => [
                'left'   => ['title' => 'Bal',   'icon' => 'eicon-text-align-left'],
                'center' => ['title' => 'Közép', 'icon' => 'eicon-text-align-center'],
                'right'  => ['title' => 'Jobb',  'icon' => 'eicon-text-align-right'],
            ],
            'selectors' => ['{{WRAPPER}} .ab-hero-content' => 'text-align: {{VALUE}};',
                            '{{WRAPPER}} .ab-hero-cta'     => 'justify-content: {{VALUE === "left" ? "flex-start" : (VALUE === "right" ? "flex-end" : "center")}};'],
        ]);

        $this->add_control('content_valign', [
            'label'   => 'Függőleges pozíció',
            'type'    => Controls_Manager::SELECT,
            'default' => 'center',
            'options' => ['flex-start' => 'Felső', 'center' => 'Közép', 'flex-end' => 'Alsó'],
            'selectors' => ['{{WRAPPER}} .ab-hero-inner' => 'align-items: {{VALUE}};'],
        ]);

        $this->add_control('content_max_width', [
            'label'      => 'Szövegtartalom max. szélessége',
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range'      => ['px' => ['min' => 300, 'max' => 1400], '%' => ['min' => 30, 'max' => 100]],
            'default'    => ['unit' => 'px', 'size' => 760],
            'selectors'  => ['{{WRAPPER}} .ab-hero-text' => 'max-width: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_control('hero_padding', [
            'label'      => 'Belső margó',
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'default'    => ['top' => '80', 'right' => '40', 'bottom' => '80', 'left' => '40', 'unit' => 'px', 'isLinked' => false],
            'selectors'  => ['{{WRAPPER}} .ab-hero-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // ── 6. HÁTTÉR (Style) ────────────────────────────────────────
        $this->start_controls_section('sec_bg', [
            'label' => '🖼️ Háttér',
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'hero_bg',
            'types'    => ['classic', 'gradient', 'video'],
            'selector' => '{{WRAPPER}} .ab-hero',
        ]);

        $this->add_control('bg_parallax', [
            'label' => 'Parallax háttér', 'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes', 'default' => 'no', 'separator' => 'before',
        ]);

        $this->add_control('overlay_show', [
            'label' => 'Overlay (sötétítő réteg)', 'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Igen', 'label_off' => 'Nem',
            'return_value' => 'yes', 'default' => 'yes', 'separator' => 'before',
        ]);

        $this->add_control('overlay_color', [
            'label'     => 'Overlay szín',
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(5, 30, 60, 0.55)',
            'condition' => ['overlay_show' => 'yes'],
            'selectors' => ['{{WRAPPER}} .ab-hero-overlay' => 'background: {{VALUE}};'],
        ]);

        $this->add_control('overlay_blend', [
            'label'   => 'Overlay típusa',
            'type'    => Controls_Manager::SELECT,
            'default' => 'flat',
            'condition' => ['overlay_show' => 'yes'],
            'options' => [
                'flat'     => 'Egyszerű szín',
                'gradient' => 'Átmenetes (alul sötétebb)',
                'vignette' => 'Vignetta',
            ],
        ]);

        $this->end_controls_section();

        // ── 7. TIPOGRÁFIA (Style) ────────────────────────────────────
        $this->start_controls_section('sec_typo', [
            'label' => '✍️ Tipográfia',
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('eyebrow_color', [
            'label' => 'Szemöldök szín', 'type' => Controls_Manager::COLOR,
            'default' => '#F5A623',
            'selectors' => ['{{WRAPPER}} .ab-hero-eyebrow' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'eyebrow_typo', 'label' => 'Szemöldök tipográfia',
            'selector' => '{{WRAPPER}} .ab-hero-eyebrow',
        ]);

        $this->add_control('title_color', [
            'label' => 'Főcím szín', 'type' => Controls_Manager::COLOR,
            'default' => '#ffffff', 'separator' => 'before',
            'selectors' => ['{{WRAPPER}} .ab-hero-title' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo', 'label' => 'Főcím tipográfia',
            'selector' => '{{WRAPPER}} .ab-hero-title',
        ]);
        $this->add_group_control(Group_Control_Text_Shadow::get_type(), [
            'name' => 'title_shadow', 'selector' => '{{WRAPPER}} .ab-hero-title',
        ]);

        $this->add_control('subtitle_color', [
            'label' => 'Alcím szín', 'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.80)', 'separator' => 'before',
            'selectors' => ['{{WRAPPER}} .ab-hero-subtitle' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'subtitle_typo', 'label' => 'Alcím tipográfia',
            'selector' => '{{WRAPPER}} .ab-hero-subtitle',
        ]);

        $this->end_controls_section();

        // ── 8. GOMBOK (Style) ────────────────────────────────────────
        $this->start_controls_section('sec_btn_style', [
            'label' => '🔘 Gomb design',
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('btn1_bg', [
            'label' => 'Elsődleges gomb háttér', 'type' => Controls_Manager::COLOR,
            'default' => '#1A6EA3',
            'selectors' => ['{{WRAPPER}} .ab-hero-btn--primary' => 'background-color: {{VALUE}};'],
        ]);
        $this->add_control('btn1_color', [
            'label' => 'Elsődleges gomb szöveg', 'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .ab-hero-btn--primary' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('btn1_radius', [
            'label' => 'Elsődleges gomb sarokkerekítés', 'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'], 'range' => ['px' => ['min' => 0, 'max' => 50]],
            'default' => ['unit' => 'px', 'size' => 8],
            'selectors' => ['{{WRAPPER}} .ab-hero-btn--primary' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_control('btn2_style_opt', [
            'label' => 'Másodlagos gomb stílusa', 'type' => Controls_Manager::SELECT,
            'default' => 'outline', 'separator' => 'before',
            'options' => ['outline' => 'Outline', 'ghost' => 'Ghost (aláhúzott)', 'solid' => 'Teli háttér'],
        ]);
        $this->add_control('btn2_color', [
            'label' => 'Másodlagos gomb szín', 'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [
                '{{WRAPPER}} .ab-hero-btn--secondary' => 'color: {{VALUE}}; border-color: {{VALUE}};',
            ],
        ]);
        $this->add_control('btn2_radius', [
            'label' => 'Másodlagos gomb sarokkerekítés', 'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'], 'range' => ['px' => ['min' => 0, 'max' => 50]],
            'default' => ['unit' => 'px', 'size' => 8],
            'selectors' => ['{{WRAPPER}} .ab-hero-btn--secondary' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'btn_typo', 'label' => 'Gomb tipográfia',
            'selector' => '{{WRAPPER}} .ab-hero-btn', 'separator' => 'before',
        ]);

        $this->end_controls_section();

        // ── 9. STATISZTIKA STÍLUS (Style) ────────────────────────────
        $this->start_controls_section('sec_stats_style', [
            'label' => '📊 Statisztika design',
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('stats_num_color', [
            'label' => 'Szám színe', 'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-num' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('stats_num_size', [
            'label' => 'Szám betűmérete', 'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'], 'range' => ['px' => ['min' => 20, 'max' => 72]],
            'default' => ['unit' => 'px', 'size' => 40],
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-num' => 'font-size: {{SIZE}}{{UNIT}};'],
        ]);
        $this->add_control('stats_num_weight', [
            'label'   => 'Szám vastagság', 'type' => Controls_Manager::SELECT,
            'default' => '700',
            'options' => ['400' => 'Normal', '600' => 'Semi-bold', '700' => 'Bold', '800' => 'Extra-bold', '900' => 'Black'],
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-num' => 'font-weight: {{VALUE}};'],
        ]);
        $this->add_control('stats_label_color', [
            'label' => 'Felirat színe', 'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.65)', 'separator' => 'before',
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-label' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('stats_label_size', [
            'label' => 'Felirat betűmérete', 'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'], 'range' => ['px' => ['min' => 10, 'max' => 20]],
            'default' => ['unit' => 'px', 'size' => 13],
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-label' => 'font-size: {{SIZE}}{{UNIT}};'],
        ]);
        $this->add_control('stats_divider_color', [
            'label' => 'Elválasztó színe', 'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.25)', 'separator' => 'before',
            'selectors' => ['{{WRAPPER}} .ab-hero-stat-divider' => 'background: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    // ═══════════════════════════════════════════════════════════════
    //  STATISZTIKA LEKÉRÉS
    // ═══════════════════════════════════════════════════════════════
    private function get_date_range(string $range): array {
        $today = date('Y-m-d');
        switch ($range) {
            case 'week':  return [$today, date('Y-m-d', strtotime('sunday this week'))];
            case 'month': return [$today, date('Y-m-t')];
            default:      return [$today, date('Y-12-31')];
        }
    }

    private function count_events(string $range, int $cache_h): int {
        $key = 'ab2_hero_events_' . $range . '_' . date('Ymd');
        if ($cache_h > 0 && ($c = get_transient($key)) !== false) return (int)$c;
        [$d_from, $d_end] = $this->get_date_range($range);
        $q = new \WP_Query([
            'post_type'      => 'abe_esemeny',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                'relation' => 'AND',
                ['key' => 'abe_kezdo_datum', 'value' => $d_from, 'compare' => '>=', 'type' => 'DATE'],
                ['key' => 'abe_kezdo_datum', 'value' => $d_end,  'compare' => '<=', 'type' => 'DATE'],
            ],
        ]);
        $count = (int)$q->found_posts;
        wp_reset_postdata();
        if ($cache_h > 0) set_transient($key, $count, $cache_h * HOUR_IN_SECONDS);
        return $count;
    }

    private function count_categories(int $cache_h): int {
        $key = 'ab2_hero_cats';
        if ($cache_h > 0 && ($c = get_transient($key)) !== false) return (int)$c;
        $terms = get_terms(['taxonomy' => 'abe_kategoria', 'hide_empty' => true, 'fields' => 'ids']);
        $count = is_wp_error($terms) ? 0 : count($terms);
        if ($cache_h > 0) set_transient($key, $count, $cache_h * HOUR_IN_SECONDS);
        return $count;
    }

    private function count_locations(string $range, int $cache_h, string $loc_key): int {
        $cache_id = 'ab2_hero_locs_' . $range . '_' . date('Ymd');
        if ($cache_h > 0 && ($c = get_transient($cache_id)) !== false) return (int)$c;

        global $wpdb;
        [$d_from, $d_end] = $this->get_date_range($range);

        $count = (int)$wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(DISTINCT pm.meta_value)
             FROM {$wpdb->postmeta} AS pm
             INNER JOIN {$wpdb->postmeta} AS dt ON dt.post_id = pm.post_id
             INNER JOIN {$wpdb->posts} AS p ON p.ID = pm.post_id
             WHERE pm.meta_key    = 'abe_helyszin_id'
               AND pm.meta_value != '' AND pm.meta_value != '0'
               AND dt.meta_key    = 'abe_kezdo_datum'
               AND dt.meta_value >= %s AND dt.meta_value <= %s
               AND p.post_type    = 'abe_esemeny' AND p.post_status = 'publish'",
            $d_from, $d_end
        ));

        if ($cache_h > 0) set_transient($cache_id, $count, $cache_h * HOUR_IN_SECONDS);
        return $count;
    }

    // ═══════════════════════════════════════════════════════════════
    //  HULLÁM SVG
    // ═══════════════════════════════════════════════════════════════
    private function get_wave_svg(string $style, bool $flip): string {
        $transform = $flip ? ' style="transform:scaleX(-1)"' : '';

        switch ($style) {
            case 'layered':
                return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none"' . $transform . '>
                    <path opacity="0.4" d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z"/>
                    <path d="M0,55 C360,10 720,80 1080,30 C1260,10 1380,50 1440,55 L1440,80 L0,80 Z"/>
                </svg>';
            case 'sharp':
                return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none"' . $transform . '>
                    <polygon points="0,80 0,30 720,0 1440,30 1440,80"/>
                </svg>';
            case 'curve':
                return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none"' . $transform . '>
                    <path d="M0,80 C480,0 960,0 1440,80 L1440,80 L0,80 Z"/>
                </svg>';
            default: // gentle
                return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none"' . $transform . '>
                    <path d="M0,40 C180,80 360,0 540,30 C720,60 900,10 1080,35 C1260,60 1380,20 1440,30 L1440,80 L0,80 Z"/>
                </svg>';
        }
    }

    // ═══════════════════════════════════════════════════════════════
    //  RENDER
    // ═══════════════════════════════════════════════════════════════
    protected function render(): void {
        $s = $this->get_settings_for_display();

        // Tartalom
        $eyebrow  = esc_html($s['eyebrow']  ?? '');
        $title    = esc_html($s['title']    ?? '');
        $subtitle = esc_html($s['subtitle'] ?? '');

        // Gombok
        $btn1_show   = ($s['btn1_show'] ?? 'yes') === 'yes';
        $btn2_show   = ($s['btn2_show'] ?? 'no')  === 'yes';
        $btn1_text   = esc_html($s['btn1_text'] ?? '');
        $btn2_text   = esc_html($s['btn2_text'] ?? '');
        $btn1_url    = esc_url($s['btn1_url']['url'] ?? '#');
        $btn2_url    = esc_url($s['btn2_url']['url'] ?? '#');
        $btn1_target = !empty($s['btn1_url']['is_external']) ? ' target="_blank"' : '';
        $btn2_target = !empty($s['btn2_url']['is_external']) ? ' target="_blank"' : '';
        $btn2_style  = $s['btn2_style_opt'] ?? 'outline';

        // Statisztikák
        $stats_show  = ($s['stats_show'] ?? 'yes') === 'yes';
        $stats_range = $s['stats_time_range'] ?? 'year';
        $cache_h     = (int)($s['stats_cache_hours'] ?? 1);
        $loc_key     = trim($s['stats_location_key'] ?? '_evcal_evdata_location');
        $suffix      = esc_html($s['stats_suffix'] ?? '+');
        $l1          = esc_html($s['stat1_label'] ?? 'Esemény idén');
        $l2          = esc_html($s['stat2_label'] ?? 'Kategória');
        $l3          = esc_html($s['stat3_label'] ?? 'Helyszín a parton');

        // Hullám
        $wave_show  = ($s['wave_show']  ?? 'yes') === 'yes';
        $wave_style = $s['wave_style']  ?? 'gentle';
        $wave_flip  = ($s['wave_flip']  ?? 'no')  === 'yes';

        // Elrendezés
        $height    = $s['hero_height'] ?? 'medium';
        $parallax  = ($s['bg_parallax']   ?? 'no')  === 'yes';
        $overlay   = ($s['overlay_show']  ?? 'yes') === 'yes';
        $blend     = $s['overlay_blend']  ?? 'flat';

        // CSS osztályok
        $hero_cls    = 'ab-hero ab-hero--' . esc_attr($height) . ($parallax ? ' ab-hero--parallax' : '');
        $overlay_cls = 'ab-hero-overlay ab-overlay--' . esc_attr($blend);
        $btn2_cls    = 'ab-hero-btn ab-hero-btn--secondary'
                     . ($btn2_style === 'solid' ? ' ab-btn-solid' : '')
                     . ($btn2_style === 'ghost' ? ' ab-btn-ghost' : '');

        // Statisztika adatok
        if ($stats_show) {
            $n1 = $this->count_events($stats_range, $cache_h);
            $n2 = $this->count_categories($cache_h);
            $n3 = $this->count_locations($stats_range, $cache_h, $loc_key);
        }
        ?>

        <div class="<?php echo $hero_cls; ?>">

            <?php if ($overlay) : ?>
                <div class="<?php echo $overlay_cls; ?>" aria-hidden="true"></div>
            <?php endif; ?>

            <div class="ab-hero-inner">
                <div class="ab-hero-text">

                    <?php if ($eyebrow) : ?>
                        <div class="ab-hero-eyebrow"><?php echo $eyebrow; ?></div>
                    <?php endif; ?>

                    <?php if ($title) : ?>
                        <h1 class="ab-hero-title"><?php echo $title; ?></h1>
                    <?php endif; ?>

                    <?php if ($subtitle) : ?>
                        <p class="ab-hero-subtitle"><?php echo $subtitle; ?></p>
                    <?php endif; ?>

                    <?php if ($btn1_show || $btn2_show) : ?>
                        <div class="ab-hero-cta">
                            <?php if ($btn1_show && $btn1_text) : ?>
                                <a href="<?php echo $btn1_url; ?>" class="ab-hero-btn ab-hero-btn--primary"<?php echo $btn1_target; ?>><?php echo $btn1_text; ?></a>
                            <?php endif; ?>
                            <?php if ($btn2_show && $btn2_text) : ?>
                                <a href="<?php echo $btn2_url; ?>" class="<?php echo esc_attr($btn2_cls); ?>"<?php echo $btn2_target; ?>><?php echo $btn2_text; ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div><!-- .ab-hero-text -->

                <?php if ($stats_show) : ?>
                    <div class="ab-hero-stats-bar">
                        <div class="ab-hero-stat">
                            <span class="ab-hero-stat-num"><?php echo (int)$n1 . esc_html($suffix); ?></span>
                            <span class="ab-hero-stat-label"><?php echo $l1; ?></span>
                        </div>
                        <div class="ab-hero-stat-divider"></div>
                        <div class="ab-hero-stat">
                            <span class="ab-hero-stat-num"><?php echo (int)$n2 . esc_html($suffix); ?></span>
                            <span class="ab-hero-stat-label"><?php echo $l2; ?></span>
                        </div>
                        <div class="ab-hero-stat-divider"></div>
                        <div class="ab-hero-stat">
                            <span class="ab-hero-stat-num"><?php echo (int)$n3 . esc_html($suffix); ?></span>
                            <span class="ab-hero-stat-label"><?php echo $l3; ?></span>
                        </div>
                    </div>
                <?php endif; ?>

            </div><!-- .ab-hero-inner -->

            <?php if ($wave_show) : ?>
                <div class="ab-hero-wave" aria-hidden="true">
                    <?php echo $this->get_wave_svg($wave_style, $wave_flip); ?>
                </div>
            <?php endif; ?>

        </div><!-- .ab-hero -->

        <?php
    }
}
