<?php

declare(strict_types= 1);

namespace Application\Model\Entity;
class Usuario{
    private ?int $id_usuario = null;
    private ?int $run_usuario = null;
    private ?string $dv_usuario = null;
    private ?string $p_nombre = null;
    private ?string $s_nombre = null;
    private ?string $p_apellido = null;
    private ?string $s_apellido = null;
    private ?string $email_usuario = null;
    private ?string $id_comuna = null;
    private ?string $id_region = null;
    private ?string $direccion_calle = null;
    private ?string $passwordHash = null;
    private ?string $rol = null;
    private ?bool $estado = true;
    private ?\DateTime $fechaCreacion = null;

    //GETTERS Y SETTERS
    public function getIdUsuario(): ?int
    {
        return $this->id_usuario;
    }
    public function setIdUsuario(?int $id_usuario): self{
        $this->id_usuario = $id_usuario;
        return $this;
    }
    public function getRunUsuario(): ?int{
        return $this->run_usuario;
    }
    public function setRunUsuario(?int $run_usuario): self{
        $this->run_usuario = $run_usuario;
        return $this;
    }
    public function getDvUsuario(): ?string{
        return $this->dv_usuario;
    }
    public function setDvUsuario(?string $dv_usuario): self{
        $this->dv_usuario = $dv_usuario;
        return $this;
    }
    public function getPNnombre(): ?string{
        return $this->p_nombre;
    }
    public function setPNombre(?string $p_nombre): self{
        $this->p_nombre = $p_nombre;
        return $this;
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
    public function getIdRegion(): ?string{
        return $this->id_region;
    }
    public function setIdRegion(?string $id_region): self{
        $this->id_region=$id_region;
        return $this;
    }
    public function getIdComuna(): ?string{
        return $this->id_comuna;
    }
    public function setIdComuna(?string $id_comuna): self{
        $this->id_comuna= $id_comuna;
        return $this;
    }
    public function getDireccionCalle(): ?string{
        return $this->direccion_calle;
    }
    public function setDireccionCalle(?string $direccion_calle): self{
        $this->direccion_calle=$direccion_calle;
        return $this;
    }
    public function getPasswordHash(): ?string{
        return $this->passwordHash;
    }
    public function setPassword(?string $passwordHash): self{
        $this->passwordHash = $passwordHash;    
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
    public function getEmailUsuario(): ?string{
        return $this->email_usuario;
    }
    public function setEmailUsuario(?string $email_usuario): self{
        $this->email_usuario = $email_usuario;
        return $this;
    }

    public function hydrate(array $data): self{
        $this->id_usuario = $data["id_usuario"] ?? null;
        $this->run_usuario = $data["run_usuario"] ?? null;
        $this->dv_usuario = $data["dv_usuario"] ?? null;
        $this->p_nombre = $data["p_nombre"] ?? null;
        $this->s_nombre = $data["s_nombre"] ?? null;
        $this->p_apellido = $data["p_apellido"] ?? null;
        $this->s_apeliido = $data["s_apellido"] ?? null;
        $this->email_usuario = $data["email_usuario"] ?? null;
        $this->id_comuna = $data["id_comuna"] ?? null;
        $this->id_region = $data["id_region"] ?? null;
        $this->direccion_calle = $data["direccion_calle"] ?? null;
        $this->passwordHash = $data["passwordHash"] ?? null;
        $this->rol = $data["rol"] ?? null;
        $this->estado = $data["estado"] ?? null;
        $this->fechaCreacion = $data["fechaCreacion"] ?? null;

        return $this;
        }

}
