<?php
    // Kata 68 per l'especialitat fullstackPHP 27-11-25
    // Se trata de crea una agenda de contactos
    // Cada contacto tiene un nombre, apellido, nº de teléfono y un email.
    // Tenemos que poder:
    //     Añadir, eliminar, buscar y listar contactos de la agenda
    //     Exportar información de la agenda en un fichero.

    require('classes/Agenda.php');
    require('classes/Contact.php');

    $agenda = new Agenda();
    $actionChoice = 6;
    
    $contact1 = new Contact("nacho", "abollo", "696243888", "nacho@nacho.es");
    $agenda->addContact($contact1);
    
    $contact2 = new Contact("jose", "abollo", "696165746", "jose@jose.es");
    $agenda->addContact($contact2);

    while ($actionChoice != 0) {
        echo "Escoge una opción:" . PHP_EOL;
        echo "[0] - Salir del sistema" . PHP_EOL;
        echo "[1] - Añadir nuevo contacto a la agenda" . PHP_EOL;
        echo "[2] - Ver todos los contactos" . PHP_EOL;
        echo "[3] - Buscar contactos" . PHP_EOL;
        echo "[4] - Borrar un contacto" . PHP_EOL;
        echo "[5] - Exportar contactos" . PHP_EOL;

        $actionChoice = intval(readline());

        switch ($actionChoice) {
            case 0:
                echo "saliendo del sistema" . PHP_EOL;
                break;
            case 1:
                $agenda->addingNewContact();
                break;
            case 2:
                $agenda->showingContacts();
                break;
            case 3:
                $agenda->searchingContacts('search');
                break;
            case 4:
                $agenda->deleteContact();
                break;
            case 5:
                $agenda->exportContacts();
                break;
            default:
                echo "Por favor, escoja una de las opciones anteriores." . PHP_EOL;
        } 
    };
?>