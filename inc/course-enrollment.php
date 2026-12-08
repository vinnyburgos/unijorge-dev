<?php
/**
 * Regras de destino dos CTAs de inscricao das paginas/listagens de curso.
 *
 * Fonte de verdade:
 * 1. Override por curso: campos_do_curso > link_do_botao_inscricao.
 * 2. Padrao por categoria configurada: qualquer categoria atribuida ao curso
 *    que tenha o ACF url_inscricao_padrao preenchido.
 *
 * Importante:
 * - Nao depende da categoria ser filha de "Tipos de Cursos".
 * - Se houver mais de uma categoria configurada com URLs diferentes,
 *   a resolucao falha de forma segura e nenhum destino e assumido.
 * - Este arquivo e carregado somente nos componentes de curso.
 */

if (!class_exists('UJ_Course_Enrollment')) {
    final class UJ_Course_Enrollment
    {
        /** @var array<int, array<int, array{term: WP_Term, url: string}>> */
        private static array $configured_categories_cache = [];

        private const TRACKING_KEYS = [
            'utm_source',
            'utm_medium',
            'utm_campaign',
            'utm_id',
            'utm_term',
            'utm_content',
            'gclid',
            'gbraid',
            'wbraid',
            'fbclid',
            'msclkid',
        ];

        /**
         * Retorna as categorias do curso que possuem URL padrao de inscricao.
         *
         * @return array<int, array{term: WP_Term, url: string}>
         */
        private static function get_configured_categories(int $course_id): array
        {
            if (array_key_exists($course_id, self::$configured_categories_cache)) {
                return self::$configured_categories_cache[$course_id];
            }

            if (!function_exists('get_field')) {
                self::$configured_categories_cache[$course_id] = [];
                return [];
            }

            $categories = get_the_category($course_id);

            if (!is_array($categories) || empty($categories)) {
                self::$configured_categories_cache[$course_id] = [];
                return [];
            }

            $configured = [];

            foreach ($categories as $category) {
                if (!($category instanceof WP_Term)) {
                    continue;
                }

                $url = trim((string) get_field(
                    'url_inscricao_padrao',
                    'category_' . $category->term_id
                ));

                if ($url === '') {
                    continue;
                }

                $url = esc_url_raw($url);

                if ($url === '') {
                    continue;
                }

                $configured[] = [
                    'term' => $category,
                    'url'  => $url,
                ];
            }

            self::$configured_categories_cache[$course_id] = $configured;
            return $configured;
        }

        /**
         * Retorna a categoria que esta atuando como Tipo de Curso para inscricao.
         *
         * Nao usa hierarquia. A categoria e identificada pelo preenchimento do
         * ACF url_inscricao_padrao.
         */
        public static function get_course_type_term(int $course_id)
        {
            $configured = self::get_configured_categories($course_id);

            if (empty($configured)) {
                return null;
            }

            $unique_urls = array_values(array_unique(array_column($configured, 'url')));

            // Mais de uma categoria apontando para destinos diferentes = ambiguo.
            if (count($unique_urls) !== 1) {
                return null;
            }

            return $configured[0]['term'];
        }

        /**
         * Retorna a URL padrao configurada nas categorias do curso.
         */
        private static function get_category_default_url(int $course_id): string
        {
            $configured = self::get_configured_categories($course_id);

            if (empty($configured)) {
                return '';
            }

            $unique_urls = array_values(array_unique(array_column($configured, 'url')));

            // Nao escolhe arbitrariamente entre URLs conflitantes.
            if (count($unique_urls) !== 1) {
                return '';
            }

            return $unique_urls[0];
        }

        /**
         * Resolve a URL-base do curso.
         *
         * O campo do curso tem prioridade sobre a URL padrao da categoria.
         */
        public static function get_base_url(int $course_id, array $fields_course = []): string
        {
            $course_override = trim((string) ($fields_course['link_do_botao_inscricao'] ?? ''));

            if ($course_override !== '') {
                return esc_url_raw($course_override);
            }

            return self::get_category_default_url($course_id);
        }

        /**
         * Adiciona tracking da pagina atual e a origem do CTA sem substituir
         * parametros que ja existam na URL-base.
         */
        public static function build_url(
            string $base_url,
            string $origin,
            array $extra_args = []
        ): string {
            if ($base_url === '') {
                return '';
            }

            $query_args = [];

            foreach (self::TRACKING_KEYS as $key) {
                if (isset($_GET[$key]) && is_scalar($_GET[$key])) {
                    $query_args[$key] = sanitize_text_field(
                        wp_unslash((string) $_GET[$key])
                    );
                }
            }

            foreach ($extra_args as $key => $value) {
                if (is_scalar($value) && $value !== '') {
                    $query_args[sanitize_key((string) $key)] = sanitize_text_field((string) $value);
                }
            }

            if ($origin !== '') {
                $query_args['origem'] = $origin;
            }

            return esc_url_raw(add_query_arg($query_args, $base_url));
        }
    }
}
