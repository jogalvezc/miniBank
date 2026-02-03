<?php

declare(strict_types= 1);

namespace Application\Model\Entity;
class Usuario{
    private ?int $id_usuario = null;
    private ?int $run = null;
    private ?string $dv = null;
    private ?string $p_nombre = null;
    private ?string $s_nombre = null;
    private ?string $p_apellido = null;
    private ?string $s_apellido = null;
    private ?string $direccion_usuario = null;
    private ?string $password = null;
    private ?string $rol = null;
    private ?bool $estado = true;
    private ?string $fechaCreacion = null;

    //GETTERS Y SETTERS
    public function getIdUsuario(): ?int
    {
        return $this->id_usuario;
    }
    public function setIdUsuario(?int $id_usuario): self{
        $this->id_usuario = $id_usuario;
        return $this;
    }
    public function getRun(): ?int{
        return $this->run;
    }
    public function setRun(?int $run): self{
        $this->run = $run;
        return $this;
    }
    public function getDv(): ?string{
        return $this->dv;
    }
    public function setDv(?string $dv): self{
        return $this->dv = $dv;
    }
    public function getPNnombre(): ?string{
        return $this->p_nombre;
    }
    public function setPNombre(?string $p_nombre): self{
        $this->p_nombre = $p_nombre;
    }
    public function getSNombre(): ?string{
        return $this->s_nombre;
    }
    public function setSNombre(?string $s_nombre): self{
        $this->s_nombre = $s_nombre;
        return $this;
    }
    public function getPApellido(): ?string{
        return $this->p_apellido;
    }
    public function setPApellido(?string $p_apellido): self{
        $this->p_apellido = $p_apellido;
        return $this;
    }
    public function getSApellido(): ?string{
        return $this ->s_apellido;
    }
    public function setSApellido( ?string $s_appellido): self{
        $this->s_appellido = $s_appellido;
        return $this;
    }
    public function getDireccionUsuario(): ?string{
        return $this-> direccion_usuario;
    }
    public function setDireccionUsuario(?string $direccion_usuario): self{
        $this->direccion_usuario = $direccion_usuario;
        return $this;
    }
    public function getPassword(): ?string{
        return $this->password;
    }
    public function setPassword(?string $password): self{
        $this->password = $password;    
        return $this;
    }
    public function getRol(): ?string{
        return $this->rol;
    }
    public function setRol(?string $rol): self{
        $this->rol = $rol;
        return $this;
    }
    public function getEstado(): ?bool{
        return $this->estado;
    }
    public function setEstado(?bool $estado): self{
        $this->estado = $estado;
        return $this;
    }
    public function getFechaCreacion(): ?string{
        return $this->fechaCreacion;
    }
    public function setFechaCreacion(?string $fechaCreacion): self{
        $this->fechaCreacion = $fechaCreacion;
        return $this;
    }
}