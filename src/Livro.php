<?php
declare(strict_types=1);

final class Livro
{
    public const CATEGORIAS = ['Romance', 'Contos', 'Poesia', 'Crônica', 'Teatro', 'Infantil', 'Ensaio', 'Técnico', 'Outros'];
    public const VAZIO = ['titulo' => '', 'autor' => '', 'codigo' => '', 'categoria' => '', 'quantidade' => '', 'preco' => ''];

    public static function ler(array $entrada): array
    {
        $livro = self::VAZIO;
        foreach ($livro as $campo => $_) {
            $valor = $entrada[$campo] ?? '';
            $livro[$campo] = is_string($valor) ? trim($valor) : '';
        }
        $livro['codigo'] = strtoupper($livro['codigo']);
        $livro['preco'] = str_replace(',', '.', $livro['preco']);
        return $livro;
    }

    public static function validar(array $livro): array
    {
        $erros = [];
        if ($livro['titulo'] === '' || mb_strlen($livro['titulo']) > 160) {
            $erros['titulo'] = 'Informe um título de até 160 caracteres.';
        }
        if ($livro['autor'] === '' || mb_strlen($livro['autor']) > 120) {
            $erros['autor'] = 'Informe o nome do autor em até 120 caracteres.';
        }
        if (!preg_match('/^[A-Z0-9][A-Z0-9-]{2,19}$/D', $livro['codigo'])) {
            $erros['codigo'] = 'Use de 3 a 20 letras, números ou hífens. Comece com letra ou número.';
        }
        if (!in_array($livro['categoria'], self::CATEGORIAS, true)) {
            $erros['categoria'] = 'Selecione um gênero da lista.';
        }
        if (!preg_match('/^[0-9]{1,5}$/D', $livro['quantidade'])) {
            $erros['quantidade'] = 'Informe um inteiro entre 0 e 99.999.';
        }
        if (!preg_match('/^[0-9]{1,7}(\.[0-9]{1,2})?$/D', $livro['preco'])) {
            $erros['preco'] = 'Informe um preço de 0 a 9.999.999,99, com até duas casas decimais.';
        }
        return $erros;
    }
}
