<?php

declare(strict_types= 1);

namespace Application\src\DAO;
use Application\Model\Usuario;
use Laminas\Db\Adapter\AdapterInterface;

class UsuarioDAO {
    private AdapterInterface $adapter;
    private string $tabla = 'usuarios';

    public function __construct(AdapterInterface $adapter){
        $this->adapter = $adapter;
    }

    public function getAll(): array {
        $sql = "SELECT * FROM {$this->tabla}";
        $result = $this->adapter->query($sql)->execute();

        $usuarios = [];
        foreach($result as $row){
            $usuarios[] = $this ->hydrate($row);
        }
        return $usuarios;
    }
};



