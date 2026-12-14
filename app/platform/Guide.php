<?php
declare(strict_types=1);

namespace Cros\Platform;

use Cros\Core\Tenancy;
use Cros\Core\View;

/**
 * La guia d'ús, a guia.<domini>.
 *
 * És per a qui organitza una cursa: com es crea el web, com es prepara, què es
 * fa el dia de la cursa i després. La serveix la mateixa plataforma, de manera
 * que no cal cap servidor ni certificat a part: el comodí ja la cobreix.
 *
 * No toca la base de dades. Els textos són a app/views/guide/pages/ (un fitxer
 * per capítol) i les captures, a assets/img/guia/. Si la base de dades caigués,
 * la guia continuaria responent, que és quan més falta fa.
 */
final class Guide
{
    /**
     * Els capítols, en l'ordre de lectura i agrupats com surten al menú.
     *
     * @return array<string,array{title:string,group:string,summary:string}>
     */
    public static function chapters(): array
    {
        return [
            'crear-el-web' => ['group' => 'Començar', 'title' => 'Crear el web',
                'summary' => 'Doneu d\'alta el web de la vostra cursa en un minut, sense pagar res.'],
            'el-panell' => ['group' => 'Començar', 'title' => 'El panell i el vostre compte',
                'summary' => 'Com s\'entra, la contrasenya, el tauler i com afegir-hi més gent.'],

            'dades-i-aparenca' => ['group' => 'Preparar la cursa', 'title' => 'Dades, aparença i portada',
                'summary' => 'La data, el lloc i el mapa, el logotip i els colors, i la portada del web.'],
            'continguts' => ['group' => 'Preparar la cursa', 'title' => 'Recorreguts i altres continguts',
                'summary' => 'Recorreguts amb Wikiloc, programa, patrocinadors, preguntes, avisos i el menú.'],
            'categories' => ['group' => 'Preparar la cursa', 'title' => 'Categories i premis',
                'summary' => 'Les categories per any de naixement, els recorreguts que fan i les medalles.'],
            'inscripcions' => ['group' => 'Preparar la cursa', 'title' => 'Inscripcions',
                'summary' => 'El formulari en línia, «Les meves inscripcions» i la llista del panell.'],
            'dorsals' => ['group' => 'Preparar la cursa', 'title' => 'Dorsals',
                'summary' => 'El disseny sobre la vostra maqueta, la numeració i com imprimir-los.'],
            'cobraments' => ['group' => 'Preparar la cursa', 'title' => 'Cobrar inscripcions i tiquets',
                'summary' => 'Stripe, PayPal o el TPV del banc, i els rebuts i factures a nom vostre.'],
            'correus' => ['group' => 'Preparar la cursa', 'title' => 'Correus als inscrits',
                'summary' => 'Recordatoris i avisos a totes les famílies, amb el seu nom i el seu dorsal.'],
            'publicar' => ['group' => 'Preparar la cursa', 'title' => 'Publicar el web',
                'summary' => 'Quan tot és a punt: l\'activació i el web obert a tothom.'],

            'dia-de-la-cursa' => ['group' => 'El dia de la cursa', 'title' => 'El dia de la cursa',
                'summary' => 'La llista de comprovació, les inscripcions a la taula, els canvis i les baixes.'],
            'arribades' => ['group' => 'El dia de la cursa', 'title' => 'Arribades a meta',
                'summary' => 'Apunteu els dorsals a mesura que arriben, des d\'un mòbil o una tauleta.'],
            'resultats' => ['group' => 'El dia de la cursa', 'title' => 'Resultats i classificacions',
                'summary' => 'Repassar-los, mirar-los abans que ningú i publicar-los al web.'],
            'llistats' => ['group' => 'El dia de la cursa', 'title' => 'Imprimir llistats',
                'summary' => 'Dorsals, llistes de participants, classificacions i documents en PDF.'],
            'punt-de-recarrega' => ['group' => 'El dia de la cursa', 'title' => 'Punt de recàrrega i tiquets',
                'summary' => 'Els tiquets d\'esmorzar o de beguda, la venda a la taula i el lector de codis QR.'],

            'despres' => ['group' => 'Després', 'title' => 'Després de la cursa',
                'summary' => 'Fotos, l\'avís dels resultats, les vostres dades i la propera edició.'],
            'ajuda' => ['group' => 'Després', 'title' => 'Ajuda i preguntes freqüents',
                'summary' => 'Com demanar ajuda i les respostes als dubtes de sempre.'],
        ];
    }

    /** Serveix la petició. */
    public static function serve(string $path): void
    {
        $path = '/' . trim($path, '/');
        $chapters = self::chapters();

        if ($path === '/robots.txt') {
            header('Content-Type: text/plain; charset=UTF-8');
            echo "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml') . "\n";

            return;
        }
        if ($path === '/sitemap.xml') {
            self::sitemap($chapters);

            return;
        }
        if ($path === '/cerca.json') {
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: public, max-age=3600');
            echo json_encode(self::searchIndex(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return;
        }
        if ($path === '/') {
            self::page('guide/index', [
                'title' => 'Guia d\'ús',
                'description' => 'Com crear i portar el web de la vostra cursa a ' . self::brand()
                    . ': de l\'alta fins als resultats, passant pel dia de la cursa.',
                'chapters' => $chapters,
                'slug' => '',
            ]);

            return;
        }
        if ($path === '/sencera') {
            self::page('guide/all', [
                'title' => 'La guia sencera',
                'description' => 'Tota la guia en una sola pàgina, a punt per imprimir o desar en PDF.',
                'chapters' => $chapters,
                'slug' => 'sencera',
                'noindex' => true,
            ]);

            return;
        }

        $slug = ltrim($path, '/');
        if (!isset($chapters[$slug])) {
            http_response_code(404);
            self::page('guide/not-found', [
                'title' => 'Aquesta pàgina no existeix',
                'description' => '',
                'chapters' => $chapters,
                'slug' => '',
                'noindex' => true,
            ]);

            return;
        }

        $keys = array_keys($chapters);
        $at = (int) array_search($slug, $keys, true);
        self::page('guide/chapter', [
            'title' => $chapters[$slug]['title'],
            'description' => $chapters[$slug]['summary'],
            'chapters' => $chapters,
            'slug' => $slug,
            'chapter' => $chapters[$slug],
            'body' => self::body($slug),
            'previous' => $at > 0 ? $keys[$at - 1] : null,
            'next' => $at < count($keys) - 1 ? $keys[$at + 1] : null,
        ]);
    }

    /** El text d'un capítol, amb un identificador a cada apartat. */
    public static function body(string $slug): string
    {
        $html = View::partial('guide/pages/' . $slug, self::context());

        // Cada <h2> i <h3> rep un id a partir del seu text: així es pot
        // enllaçar un apartat concret i la cerca hi pot portar directament.
        $used = [];

        return (string) preg_replace_callback('#<h([23])>(.*?)</h\1>#s', static function (array $m) use (&$used): string {
            $id = self::anchor(strip_tags($m[2]));
            $base = $id;
            $n = 2;
            while (isset($used[$id])) {
                $id = $base . '-' . $n++;
            }
            $used[$id] = true;

            return '<h' . $m[1] . ' id="' . $id . '">' . $m[2] . '</h' . $m[1] . '>';
        }, $html);
    }

    /**
     * Els apartats (h2) d'un capítol, per a l'índex de dins de la pàgina.
     *
     * @return array<int,array{id:string,title:string}>
     */
    public static function sections(string $body): array
    {
        preg_match_all('#<h2 id="([^"]+)">(.*?)</h2>#s', $body, $m, PREG_SET_ORDER);

        return array_map(static fn (array $s): array => ['id' => $s[1], 'title' => trim(strip_tags($s[2]))], $m);
    }

    /** Un identificador d'apartat a partir del seu títol. */
    public static function anchor(string $text): string
    {
        $text = mb_strtolower(trim(html_entity_decode($text, ENT_QUOTES, 'UTF-8')));
        $text = strtr($text, [
            'à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e', 'í' => 'i', 'ï' => 'i', 'ò' => 'o', 'ó' => 'o',
            'ú' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n', 'l·l' => 'll', '·' => '',
        ]);
        $text = (string) preg_replace('/[^a-z0-9]+/', '-', $text);

        return trim($text, '-') ?: 'apartat';
    }

    /**
     * Tot el text de la guia, per a la cerca de la pàgina.
     *
     * @return array<int,array{slug:string,chapter:string,id:string,title:string,text:string}>
     */
    public static function searchIndex(): array
    {
        $out = [];
        foreach (self::chapters() as $slug => $chapter) {
            $body = self::body($slug);
            // Es parteix pels <h2>: cada apartat és un resultat.
            $parts = preg_split('#(?=<h2 id=")#', $body) ?: [$body];
            foreach ($parts as $i => $part) {
                $id = '';
                $title = $chapter['title'];
                if (preg_match('#^<h2 id="([^"]+)">(.*?)</h2>#s', $part, $m)) {
                    $id = $m[1];
                    $title = trim(strip_tags($m[2]));
                }
                // Sense el títol (ja surt a part) ni els peus de les captures.
                $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(
                    (string) preg_replace(['#<figure.*?</figure>#s', '#^<h2 id="[^"]+">.*?</h2>#s'], '', $part)
                ), ENT_QUOTES, 'UTF-8')));
                if ($text === '' && $i > 0) {
                    continue;
                }
                $out[] = ['slug' => $slug, 'chapter' => $chapter['title'], 'id' => $id, 'title' => $title, 'text' => $text];
            }
        }

        return $out;
    }

    /** El nom de la plataforma (EsportWeb). */
    public static function brand(): string
    {
        return (string) (Tenancy::settings(CROS_ROOT)['name'] ?? '') ?: 'EsportWeb';
    }

    /** El domini principal, per als exemples i els enllaços. */
    public static function domain(): string
    {
        return Tenancy::primary(CROS_ROOT) ?: 'esportweb.cat';
    }

    /** L'adreça de la guia (per enllaçar-la des dels panells). */
    public static function url(?string $root = null): string
    {
        $settings = Tenancy::settings($root ?? CROS_ROOT);
        $sub = (string) (((array) ($settings['guide'] ?? []))[0] ?? 'guia');
        $domain = Tenancy::primary($root ?? CROS_ROOT);

        return $domain === '' ? '' : 'https://' . $sub . '.' . $domain;
    }

    /**
     * Una captura de pantalla, amb el seu peu.
     * Les mides van posades perquè la pàgina no salti mentre es carreguen.
     */
    public static function figure(string $file, string $alt, string $caption = '', bool $mobile = false): string
    {
        $path = CROS_ROOT . '/assets/img/guia/' . $file;
        $size = is_file($path) ? @getimagesize($path) : false;
        $dims = $size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';

        return '<figure class="captura' . ($mobile ? ' captura--mobil' : '') . '"><a href="' . e(asset('img/guia/' . $file)) . '" target="_blank" rel="noopener">'
            . '<img src="' . e(asset('img/guia/' . $file)) . '" alt="' . e($alt) . '" loading="lazy" decoding="async"' . $dims . '>'
            . '</a>' . ($caption !== '' ? '<figcaption>' . $caption . '</figcaption>' : '') . '</figure>';
    }

    /** Les dades que tenen a mà els textos dels capítols. */
    private static function context(): array
    {
        $domain = self::domain();

        return [
            'brand' => self::brand(),
            'domain' => $domain,
            'home' => 'https://' . $domain,
            'example' => 'cros-de-la-granada.' . $domain,
            'fig' => static fn (string $file, string $alt, string $caption = '', bool $mobile = false): string => self::figure($file, $alt, $caption, $mobile),
            'link' => static fn (string $slug, string $text, string $section = ''): string =>
                '<a href="' . e(url('/' . $slug)) . ($section !== '' ? '#' . e($section) : '') . '">' . $text . '</a>',
        ];
    }

    /** Pinta una pàgina amb el format de la guia. */
    private static function page(string $template, array $data): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        View::render($template, $data + [
            'brand' => self::brand(),
            'domain' => self::domain(),
            'noindex' => false,
        ], 'guide/layout');
    }

    /** @param array<string,array> $chapters */
    private static function sitemap(array $chapters): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $dir = CROS_APP . '/views/guide/pages/';
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        echo '  <url><loc>' . e(url('/')) . '</loc></url>' . "\n";
        foreach (array_keys($chapters) as $slug) {
            $mtime = @filemtime($dir . $slug . '.php');
            echo '  <url><loc>' . e(url('/' . $slug)) . '</loc>'
                . ($mtime ? '<lastmod>' . date('Y-m-d', $mtime) . '</lastmod>' : '') . '</url>' . "\n";
        }
        echo '</urlset>' . "\n";
    }
}
