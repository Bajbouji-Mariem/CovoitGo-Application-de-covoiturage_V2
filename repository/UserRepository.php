<?php
  require __DIR__ . "classes/User.php";

   class UserRepository{
    public PDO $connexion;
    public function __construct(PDO $conn)
    {
        $this->connexion=$conn;
    }
    // Creer Compte
		public function CreerCompte(User $user):bool
		{

			try
			{
				$sql="INSERT INTO users(name,email,password,type) VALUES(?,?,?,?)";
				$stmt = $this->connexion->prepare($sql);
				return $stmt->execute([
					$user->getName(),
					$user->getEmail(),
					$user->getPassword(),
					$user->getType()]);
                
			}
			catch(PDOException $e)
			{
				echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
				return false;
			}

		}


        //Se Connecter 
        public function seConnecter(User $user)
        {
            try
            {
                $sql="SELECT * FROM users WHERE email=? ";
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$user->getEmail()]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    if(empty($result))
                    {
                        return false;

                    }
                    else
                    {
                       
                        if(!password_verify($user->getPassword(),$result["password"]))
                        {
                           return false;
                        }
                        return $result;
                    }

            }
            catch(PDOException $e)
            {
                echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
				return false;

            }
           

        }

   }




?>