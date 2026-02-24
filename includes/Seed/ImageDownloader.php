<?php
/**
 * Descarga imágenes desde Unsplash API y las importa al Media Library de WordPress.
 *
 * @package Flavor\RealEstate\Seed
 */

namespace Flavor\RealEstate\Seed;

defined('ABSPATH') || exit;

class ImageDownloader
{
    private string $api_key;
    private bool $available;

    public function __construct()
    {
        $this->api_key = get_option('flavor_re_unsplash_key', '');
        $this->available = !empty($this->api_key);
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    /**
     * Descarga múltiples imágenes de Unsplash para una propiedad.
     *
     * @param string $query    Término de búsqueda (ej: "apartment interior modern")
     * @param int    $count    Número de imágenes a descargar (3-5)
     * @param int    $post_id  ID del post para asociar las imágenes
     * @return int[] Array de attachment IDs
     */
    public function downloadPropertyImages(string $query, int $count, int $post_id): array
    {
        if (!$this->available) {
            return [];
        }

        $photos = $this->searchPhotos($query, $count);
        if (empty($photos)) {
            return [];
        }

        $attachment_ids = [];
        foreach ($photos as $photo) {
            $url = $photo['urls']['regular'] ?? $photo['urls']['small'] ?? '';
            if (empty($url)) {
                continue;
            }

            $description = $photo['description'] ?? $photo['alt_description'] ?? '';
            $author = $photo['user']['name'] ?? 'Unsplash';

            $attachment_id = $this->importImageToMediaLibrary(
                $url,
                $description,
                $author,
                $post_id
            );

            if ($attachment_id) {
                $attachment_ids[] = $attachment_id;
            }
        }

        return $attachment_ids;
    }

    /**
     * Descarga una imagen de retrato para un agente.
     *
     * @param string $query   Término de búsqueda (ej: "professional woman portrait")
     * @param int    $post_id ID del post agente
     * @return int Attachment ID o 0
     */
    public function downloadAgentPhoto(string $query, int $post_id): int
    {
        if (!$this->available) {
            return 0;
        }

        $photos = $this->searchPhotos($query, 1);
        if (empty($photos)) {
            return 0;
        }

        $photo = $photos[0];
        $url = $photo['urls']['regular'] ?? $photo['urls']['small'] ?? '';
        if (empty($url)) {
            return 0;
        }

        $description = $photo['description'] ?? $photo['alt_description'] ?? '';
        $author = $photo['user']['name'] ?? 'Unsplash';

        return $this->importImageToMediaLibrary($url, $description, $author, $post_id) ?: 0;
    }

    /**
     * Busca fotos en Unsplash API.
     */
    private function searchPhotos(string $query, int $count): array
    {
        $url = add_query_arg([
            'query'    => $query,
            'per_page' => $count,
            'orientation' => 'landscape',
        ], 'https://api.unsplash.com/search/photos');

        $response = wp_remote_get($url, [
            'headers' => [
                'Authorization' => 'Client-ID ' . $this->api_key,
                'Accept-Version' => 'v1',
            ],
            'timeout' => 15,
        ]);

        if (is_wp_error($response)) {
            return [];
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            return [];
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        return $body['results'] ?? [];
    }

    /**
     * Importa una imagen desde URL al Media Library de WordPress.
     */
    private function importImageToMediaLibrary(
        string $url,
        string $description,
        string $author,
        int $post_id
    ): ?int {
        // Necesario para media_handle_sideload
        if (!function_exists('media_handle_sideload')) {
            require_once ABSPATH . 'wp-admin/includes/media.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';
        }

        // Descargar a archivo temporal
        $tmp = download_url($url, 30);
        if (is_wp_error($tmp)) {
            return null;
        }

        $file_array = [
            'name'     => 'flavor-re-' . uniqid() . '.jpg',
            'tmp_name' => $tmp,
        ];

        $attachment_id = media_handle_sideload($file_array, $post_id, $description);

        // Limpiar temporal si hubo error
        if (is_wp_error($attachment_id)) {
            @unlink($file_array['tmp_name']);
            return null;
        }

        // Guardar créditos del autor
        update_post_meta($attachment_id, '_flavor_re_seed', '1');
        update_post_meta($attachment_id, '_unsplash_author', sanitize_text_field($author));

        return $attachment_id;
    }
}
