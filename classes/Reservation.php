<?php
    class Reservation {
        private int $id_Reservation;
        public string  $status_trip;
        public string  $date_trip;
        public int  $nombre_seats;

        public function __construct(string $status,string $date,int $seats)
        {
            $this->status_trip=$status;
            $this->date_trip=$date;
            $this->nombre_seats=$seats;
        }

        //id 
        public function getIdReservation():int
        {
            return $this->id_Reservation;
        }

    }

?>