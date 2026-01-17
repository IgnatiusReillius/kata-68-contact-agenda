<?php
    class Agenda {
        const ASK_NEW_NAME = "Introduce el nombre del contacto:" . PHP_EOL;
        const ASK_NEW_SURNAME = "Introduce el apellido o apellidos del contacto:" . PHP_EOL;
        const ASK_NEW_PHONE = "Introduce el teléfono del contacto:" . PHP_EOL;
        const ASK_NEW_EMAIL = "Introduce el email del contacto:" . PHP_EOL;
        const NO_VALID_NAME = "Lo siento, introduce un nombre válido." . PHP_EOL;
        const NO_VALID_SURNAME = "Lo siento, introduce un apellido válido." . PHP_EOL;
        const NO_VALID_PHONE = "Lo siento, introduce un teléfono válido." . PHP_EOL;
        const NO_VALID_EMAIL = "Lo siento, introduce un email válido." . PHP_EOL;
        const ASK_SEARCH = "Introduce lo que quieras buscar, tanto texto como número de teléfono, enteros o parciales:" . PHP_EOL;
        const FILE_EXPORT = __DIR__ . '\..\exported.txt';

        public function __construct(public array $contacts = []){}



        public function addingNewContact() : void {
            $newName = $this->introducingString(self::ASK_NEW_NAME);
            $newSurname = $this->introducingString(self::ASK_NEW_SURNAME);
            $newPhone = $this->introducingPhone();
            $newEmail = $this->introducingEmail();
            // echo $newName . " " . $newSurname . " " . $newPhone . " " . $newEmail . PHP_EOL;
            
            $newContact = new Contact($newName, $newSurname, $newPhone, $newEmail);
            
            $this->addContact($newContact);
        }

        public function addContact(Contact $contact) : void {
            // $this->contacts[] =  $contact;

            $this->contacts[] =  [
                        'index' => count($this->contacts),
                        'contact' => $contact
                    ];
            echo "Contacto añadido." . PHP_EOL;
        }



        private function introducingString(string $message) : string {
            do {
                $newString = $this->sanitizingString(readline($message));
            } while(!$newString);

            return mb_convert_case((mb_strtolower($newString)), MB_CASE_TITLE, "UTF-8");
        }

        private function sanitizingString(string $string) : string | bool {

            $string = preg_replace('/[ ]+/', ' ', trim($string));

            if(!preg_match('/^[\p{L} ]+$/u', $string)) {
                echo "Texto introducido no válido." . PHP_EOL;
                return false;
            }
            return $string;
        }



        private function introducingPhone() : string {
            do {
                $newString = $this->sanitizingNumber(readline(self::ASK_NEW_PHONE));
            } while(!$newString);
            return $newString;
        }

        private function sanitizingNumber(string $string) : string | bool {
            $string = str_replace([' ', '-'], '', $string);
            if(!preg_match('/^\+?\d+$/', $string)) {
                echo "Número no válido introducido no válido." . PHP_EOL;
                return false;
            }
            if(strlen($string) < 9 || strlen($string) > 12) {
                echo "Longitud de número no válida." . PHP_EOL;
                return false;
            }
            return $string;
        }



        private function introducingEmail() : string {
            do {
                $newString = readline(self::ASK_NEW_EMAIL);
                $newString = $this->sanitizingEmail($newString);
            } while(!$newString);
            return $newString;
        }

        private function sanitizingEmail(string $string) : string | bool {
            if (!filter_var($string, FILTER_VALIDATE_EMAIL) || !preg_match('/[a-z]/i', $string)) {
                echo "Email introducido no válido." . PHP_EOL;
                return false;
            } 
            return $string;
        }



        public function showingContacts(?array $array = null) : void {
            if($this->isAgendaEmpty()) { return; }
            
            if($array) { 
                $contactsToShow = $array; 
            } else { 
                $contactsToShow = $this->contacts; 
                echo "Contactos actuales en tu agenda:" . PHP_EOL; 
            }
            
            // $index = 0;
            foreach($contactsToShow as $index => $contact) {
                echo "Contacto nº " . ($index+1) . ":" . PHP_EOL;
                echo "\t" . $contact["contact"]->getName() . " " . $contact["contact"]->getSurname() . PHP_EOL;
                echo "\t" . $contact["contact"]->getPhone() . PHP_EOL;
                echo "\t" . $contact["contact"]->getEmail() . PHP_EOL;
            }
        }



        public function searchingContacts(string $mode) : array {
            if($this->isAgendaEmpty()) { return []; }
            
            $search = $this->introducingSearch();
            $foundContacts = $this->findSearch($search);
            $this->showingContacts($foundContacts);
            
            if($mode == 'delete') {
                return $foundContacts;
            }

            return [];
        }

        private function introducingSearch() : string {
            do{
                $searchString = readline(self::ASK_SEARCH);
                $searchString = $this->sanitizingSearch($searchString);
            } while(!$searchString);
            return $searchString;
        }

        private function sanitizingSearch(string $search) : string | bool {
            if(ctype_digit($search)) {
                return $search;
            } elseif (preg_match('/^[\p{L} ]+$/u', $search)) {
                return $this->sanitizingString($search);
            } else {
                echo "Lo siento, introduce sólo texto o sólo números.";
                return false;
            }
        }

        private function findSearch(string $searchString) : array {
            $foundContacts = [];
            foreach($this->contacts as $key => $contact) {

                if(str_contains(mb_strtolower($contact["contact"]->getName()), $searchString) 
                    || str_contains(mb_strtolower($contact["contact"]->getSurname()), $searchString)
                    || str_contains($contact["contact"]->getPhone(), $searchString)
                    || str_contains(mb_strtolower($contact["contact"]->getEmail()), $searchString)){
                    $foundContacts[] = $contact;
                }
            }
            return $foundContacts;
        }



        public function deleteContact() : void {

            $foundContacts = self::searchingContacts('delete');

            if(count($foundContacts) == 1) {

                $deleteAnswer = strtolower(readline("¿Estás seguro de querer borrar este contacto? ( S / N )" . PHP_EOL));

                if(substr($deleteAnswer, 0, 1) == "s") {
                    unset($this->contacts[$foundContacts[0]["index"]]);
                    array_values($this->contacts);
                } else if(substr($deleteAnswer, 0, 1) == "n") {
                    return;
                } else {
                    echo "No te he entendido." . PHP_EOL;
                }
            } else {
                echo "Hay más de 1 contacto con esos parámetros. Tendrás que buscar por nombre completo, teléfono o email." . PHP_EOL;
            }
        }


        public function exportContacts() : void {
            $exportFile = fopen(self::FILE_EXPORT,'w');
            foreach($this->contacts as $index => $contact) {
                $toPrint = "Contacto nº " . ($index+1) . ":\n\t" . $contact["contact"];
                fwrite($exportFile,$toPrint);
            }
            fclose($exportFile);
        }



        private function isAgendaEmpty() : bool {
            if(empty($this->contacts)) {
                echo "No hay contactos en tu agenda." . PHP_EOL;
                return true;
            } else {
                return false;
            }
        }
    }
?>