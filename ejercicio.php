<?php

abstract class Miembro {
    private int $id;
    protected $nombre;
    protected $apellidos;
    protected $email;

    public function __construct($id, $nombre, $apellidos, $email) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos =$apellidos;
        $this->email = $email;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId()
    {
        $this->id = $id;
        return $this;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre()
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getApellidos()
    {
        return $this->apellidos;
    }

    public function setApellidos()
    {
        $this->apellidos = $apellidos;
        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail()
    {
        $this->email = $email;
        return $this;
    }

    public function __toString() {
        return $this->id . " " . $this->nombre . " " . $this->apellidos . " " . $this->email;
    }

}