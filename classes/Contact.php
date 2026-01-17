<?php
    class Contact{
        
        private $contactInfo = array(
            "name" => "",
            "surname" => "",
            "phone" => "",
            "email" => "",
        );

        public function __construct(string $name, string $surname, string $phone, string $email)
        {
            $this->contactInfo["name"] = ucwords($name);
            $this->contactInfo["surname"] = ucwords($surname);
            $this->contactInfo["phone"] = $phone;
            $this->contactInfo["email"] = $email;
        }

        public function getName() : string {
            return $this->contactInfo["name"];
        }
        public function getSurname() : string {
            return $this->contactInfo["surname"];
        }
        public function getPhone() : string {
            return $this->contactInfo["phone"];
        }
        public function getEmail() : string {
            return $this->contactInfo["email"];
        }
        public function __toString() : string {
            return $this->contactInfo["name"] . " " . $this->contactInfo["surname"] . "\n\t📞 " . $this->contactInfo["phone"] . "\n\t✉️ " . $this->contactInfo["email"] . PHP_EOL;
        }
    }

    // $contact1 = new Contact("jose");

    // var_dump($contact1);
?>