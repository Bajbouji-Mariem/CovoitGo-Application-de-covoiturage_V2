<?php
      class conducteur extends User
   {
      public function __construct(string $name,string $email,string $password)
      {
        parent::__construct($name,$email,$password,"conducteur");
      }

   }
?>