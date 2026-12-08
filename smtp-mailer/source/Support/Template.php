<?php

namespace Source\Support;

use RuntimeException;

/**
 * Class Template
 * Renderiza templates HTML trocando {{variavel}} pelos valores informados.
 * @package Source\Support
 */
class Template
{
    /**
     * @param string $file caminho do arquivo .html
     * @param array $data valores das variáveis (escapados com htmlspecialchars)
     * @param array $raw nomes das variáveis que contêm HTML e não devem ser escapadas
     * @return string
     */
    public static function render(string $file, array $data, array $raw = ["content"]): string
    {
        if (!is_readable($file)) {
            throw new RuntimeException("Template não encontrado: {$file}");
        }

        $html = file_get_contents($file);
        $data += ["year" => date("Y")];

        return preg_replace_callback("/{{\s*(\w+)\s*}}/", function (array $match) use ($data, $raw): string {
            $value = (string)($data[$match[1]] ?? "");

            return in_array($match[1], $raw, true)
                ? $value
                : htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, "UTF-8");
        }, $html);
    }
}
