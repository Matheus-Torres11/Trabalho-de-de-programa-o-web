<?php
declare(strict_types=1);

final class RepositorioLivros
{
    public const POR_PAGINA = 5;

    public function __construct(private PDO $db) {}

    public function indicadores(): array
    {
        return $this->db->query('SELECT COUNT(*) AS titulos, COALESCE(SUM(quantidade), 0) AS exemplares,
            COALESCE(SUM(quantidade * preco), 0) AS valor FROM livros')->fetch();
    }

    public function listar(string $busca, int $pagina): array
    {
        $termo = '%' . strtr($busca, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $filtro = $busca === '' ? '' : " WHERE titulo LIKE :termo ESCAPE '!'";
        $parametros = $busca === '' ? [] : ['termo' => $termo];
        $contagem = $this->db->prepare('SELECT COUNT(*) FROM livros' . $filtro);
        $contagem->execute($parametros);
        $total = (int) $contagem->fetchColumn();
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina = max(1, min($pagina, $paginas));
        $consulta = $this->db->prepare('SELECT id, codigo, titulo, autor, categoria, quantidade, preco
            FROM livros' . $filtro . ' ORDER BY id DESC LIMIT :limite OFFSET :inicio');
        if ($busca !== '') {
            $consulta->bindValue(':termo', $termo);
        }
        $consulta->bindValue(':limite', self::POR_PAGINA, PDO::PARAM_INT);
        $consulta->bindValue(':inicio', ($pagina - 1) * self::POR_PAGINA, PDO::PARAM_INT);
        $consulta->execute();
        return ['itens' => $consulta->fetchAll(), 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas];
    }

    public function obter(int $id): ?array
    {
        $consulta = $this->db->prepare('SELECT * FROM livros WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }

    public function codigoEmUso(string $codigo, int $excetoId = 0): bool
    {
        $consulta = $this->db->prepare('SELECT 1 FROM livros WHERE codigo = ? AND id <> ?');
        $consulta->execute([$codigo, $excetoId]);
        return (bool) $consulta->fetchColumn();
    }

    public function criar(array $livro): void
    {
        $consulta = $this->db->prepare('INSERT INTO livros (codigo, titulo, autor, categoria, quantidade, preco)
            VALUES (:codigo, :titulo, :autor, :categoria, :quantidade, :preco)');
        $consulta->execute($livro);
    }

    public function atualizar(int $id, int $versao, array $livro): bool
    {
        $consulta = $this->db->prepare('UPDATE livros SET codigo = :codigo, titulo = :titulo, autor = :autor,
            categoria = :categoria, quantidade = :quantidade, preco = :preco, versao = versao + 1
            WHERE id = :id AND versao = :versao');
        $consulta->execute($livro + ['id' => $id, 'versao' => $versao]);
        return $consulta->rowCount() === 1;
    }

    public function excluir(int $id, int $versao): bool
    {
        $consulta = $this->db->prepare('DELETE FROM livros WHERE id = ? AND versao = ?');
        $consulta->execute([$id, $versao]);
        return $consulta->rowCount() === 1;
    }
}
