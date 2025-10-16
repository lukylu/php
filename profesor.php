<?php

    class Profesor extends Miembro {

        private $asignatura;
        private bool $titular;

        public function __construct($id, $nombre, $apellidos, $email, $asignatura)
        {
            parent::__construct($id, $nombre, $apellidos, $email);
            $this->asignatura = $asignatura;
        }

        public function __toString() {
            return "Nombre: $this->nombre $this->apellidos, Email: $this->email";
        }

        public static function crearProfesoresDeMuestra(){
            $profesor = [

            ];
            return $profesor;
        }

    }
?>